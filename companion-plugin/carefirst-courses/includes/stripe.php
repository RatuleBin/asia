<?php
/**
 * Stripe Checkout integration (no SDK, plain WordPress HTTP API).
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/* ----------------------------------------------------------- API client */
function carefirst_lms_stripe_request( $method, $path, $body = null ) {
	$key = carefirst_lms_option( 'stripe_secret' );
	if ( ! $key ) {
		return new WP_Error( 'no_key', __( 'Stripe is not configured.', 'carefirst-courses' ) );
	}
	$args = array(
		'method'  => $method,
		'timeout' => 30,
		'headers' => array( 'Authorization' => 'Bearer ' . $key ),
	);
	if ( null !== $body ) {
		$args['body']                    = http_build_query( $body, '', '&' );
		$args['headers']['Content-Type'] = 'application/x-www-form-urlencoded';
	}
	$res = wp_remote_request( 'https://api.stripe.com/v1/' . ltrim( $path, '/' ), $args );
	if ( is_wp_error( $res ) ) {
		return $res;
	}
	$code = wp_remote_retrieve_response_code( $res );
	$json = json_decode( wp_remote_retrieve_body( $res ), true );
	if ( $code < 200 || $code >= 300 ) {
		$msg = isset( $json['error']['message'] ) ? $json['error']['message'] : __( 'Stripe request failed.', 'carefirst-courses' );
		return new WP_Error( 'stripe_error', $msg, array( 'status' => $code ) );
	}
	return is_array( $json ) ? $json : array();
}

/* ---------------------------------------------------------- checkout */
function carefirst_lms_set_checkout_cookie( $token ) {
	if ( headers_sent() ) {
		return;
	}
	setcookie( 'carefirst_co', $token, array(
		'expires'  => time() + HOUR_IN_SECONDS * 2,
		'path'     => COOKIEPATH ? COOKIEPATH : '/',
		'domain'   => COOKIE_DOMAIN,
		'secure'   => is_ssl(),
		'httponly' => true,
		'samesite' => 'Lax',
	) );
}

/**
 * Create a Stripe Checkout Session for a course.
 *
 * @return array|WP_Error [ 'url' => ..., 'session_id' => ... ]
 */
function carefirst_lms_create_checkout( $course, $buyer, $return_url = '' ) {
	$course_id = (int) $course->ID;
	$price     = carefirst_lms_course_price_minor( $course_id );
	$currency  = carefirst_lms_course_currency( $course_id );

	if ( 'publish' !== $course->post_status ) {
		return new WP_Error( 'unavailable', __( 'This course is not available.', 'carefirst-courses' ) );
	}
	if ( 'yes' === get_post_meta( $course_id, '_carefirst_demo_course', true ) ) {
		return new WP_Error( 'demo_preview', __( 'This sample card is a layout preview only and is not available for enrollment.', 'carefirst-courses' ) );
	}
	if ( 'no' === get_post_meta( $course_id, '_carefirst_enrollment_open', true ) ) {
		return new WP_Error( 'closed', __( 'Enrollment for this course is closed.', 'carefirst-courses' ) );
	}
	$email = sanitize_email( $buyer['email'] );
	if ( ! is_email( $email ) ) {
		return new WP_Error( 'bad_email', __( 'Please enter a valid email address.', 'carefirst-courses' ) );
	}
	$user_id  = isset( $buyer['user_id'] ) ? (int) $buyer['user_id'] : 0;
	$existing = get_user_by( 'email', $email );
	if ( ! $user_id && $existing ) {
		return new WP_Error( 'account_exists', __( 'An account already uses this email. Please sign in before purchasing so course access is added to the correct account.', 'carefirst-courses' ), array( 'login' => carefirst_lms_student_login_url( carefirst_lms_dashboard_url( $course->post_name ) ) ) );
	}
	if ( $existing && carefirst_lms_user_has_access( $existing->ID, $course_id ) ) {
		return new WP_Error( 'already', __( 'This email already has access to the course. Please sign in to open your dashboard.', 'carefirst-courses' ), array( 'login' => carefirst_lms_student_login_url( carefirst_lms_dashboard_url( $course->post_name ) ) ) );
	}

	// Only an explicitly approved zero price course is complimentary.
	$is_free = 0 === $price && 'yes' === get_post_meta( $course_id, '_carefirst_complimentary', true );
	if ( $is_free ) {
		return carefirst_lms_free_enroll( $course, $buyer, $email );
	}
	if ( 0 === $price ) {
		return new WP_Error( 'no_price', __( 'This course is not configured for complimentary access.', 'carefirst-courses' ) );
	}
	if ( ! carefirst_lms_demo_mode() && ! carefirst_lms_stripe_secret_is_valid() ) {
		return new WP_Error( 'stripe_unavailable', __( 'Secure payment is not available yet. Please contact LakeCare for assistance.', 'carefirst-courses' ) );
	}
	if ( $price < 50 && ! carefirst_lms_demo_mode() ) {
		return new WP_Error( 'no_price', __( 'This course does not have a valid price yet.', 'carefirst-courses' ) );
	}

	// Demo / test mode: no Stripe, no money. Enroll right away.
	if ( carefirst_lms_demo_mode() ) {
		return carefirst_lms_demo_enroll( $course, $buyer, $email );
	}

	$return = $return_url ? wp_validate_redirect( $return_url, home_url( '/' ) ) : home_url( '/' );
	$token  = wp_generate_password( 32, false, false );

	$params = array(
		'mode'                => 'payment',
		'customer_email'      => $email,
		'client_reference_id' => (string) $course_id,
		// admin-post.php is never served from a page cache, unlike a front-end URL.
		'success_url'         => admin_url( 'admin-post.php' ) . '?action=carefirst_checkout_return&session_id={CHECKOUT_SESSION_ID}',
		'cancel_url'          => add_query_arg( 'carefirst_notice', 'cancelled', $return ),
		'line_items'          => array(
			array(
				'quantity'   => 1,
				'price_data' => array(
					'currency'     => $currency,
					'unit_amount'  => $price,
					'product_data' => array(
						'name'        => wp_strip_all_tags( $course->post_title ),
						'description' => wp_strip_all_tags( get_the_excerpt( $course ) ) ? carefirst_lms_substr( wp_strip_all_tags( get_the_excerpt( $course ) ), 0, 300 ) : null,
					),
				),
			),
		),
		'metadata'            => array(
			'course_id'  => (string) $course_id,
			'user_id'    => (string) (int) $buyer['user_id'],
			'name'       => carefirst_lms_substr( $buyer['name'], 0, 190 ),
			'phone'      => carefirst_lms_substr( $buyer['phone'], 0, 60 ),
			'token_hash' => hash( 'sha256', $token ),
			'site'       => home_url(),
		),
		'payment_intent_data' => array(
			'metadata'    => array( 'course_id' => (string) $course_id ),
			'description' => wp_strip_all_tags( $course->post_title ),
		),
	);
	// An empty selection lets Stripe use the account's active/dynamic payment methods.
	$payment_methods = (array) carefirst_lms_option( 'stripe_payment_methods', array() );
	if ( $payment_methods ) {
		$params['payment_method_types'] = array_values( $payment_methods );
	}

	// Remove empty description (Stripe rejects empty strings for some fields).
	if ( empty( $params['line_items'][0]['price_data']['product_data']['description'] ) ) {
		unset( $params['line_items'][0]['price_data']['product_data']['description'] );
	}
	if ( '' === $buyer['phone'] ) {
		unset( $params['metadata']['phone'] );
	}
	if ( '' === $buyer['name'] ) {
		unset( $params['metadata']['name'] );
	}

	$session = carefirst_lms_stripe_request( 'POST', 'checkout/sessions', $params );
	if ( is_wp_error( $session ) ) {
		return $session;
	}
	if ( empty( $session['url'] ) || empty( $session['id'] ) ) {
		return new WP_Error( 'stripe_error', __( 'Could not start checkout. Please try again.', 'carefirst-courses' ) );
	}

	carefirst_lms_insert_enrollment( array(
		'user_id'        => (int) $buyer['user_id'],
		'course_id'      => $course_id,
		'status'         => 'pending',
		'source'         => 'stripe',
		'amount'         => $price,
		'currency'       => $currency,
		'email'          => $email,
		'name'           => $buyer['name'],
		'phone'          => $buyer['phone'],
		'stripe_session' => $session['id'],
	) );
	carefirst_lms_set_checkout_cookie( $token );

	return array( 'url' => $session['url'], 'session_id' => $session['id'] );
}

/* ------------------------------------------------------- complimentary access */
/** Enroll a visitor in a published zero price course without creating a Stripe session. */
function carefirst_lms_free_enroll( $course, $buyer, $email ) {
	$user_id = isset( $buyer['user_id'] ) ? (int) $buyer['user_id'] : 0;
	$created = false;

	if ( ! $user_id ) {
		if ( get_user_by( 'email', $email ) ) {
			return new WP_Error(
				'account_exists',
				__( 'An account with this email already exists. Please sign in first, then request complimentary access.', 'carefirst-courses' ),
				array( 'login' => carefirst_lms_student_login_url( carefirst_lms_dashboard_url( $course->post_name ) ) )
			);
		}
		list( $user_id, $created ) = carefirst_lms_find_or_create_user( $email, $buyer['name'], $buyer['phone'] );
		if ( is_wp_error( $user_id ) ) {
			return $user_id;
		}
		if ( ! $created ) {
			return new WP_Error(
				'account_exists',
				__( 'An account with this email was just created. Please sign in before requesting complimentary access.', 'carefirst-courses' ),
				array( 'login' => carefirst_lms_student_login_url( carefirst_lms_dashboard_url( $course->post_name ) ) )
			);
		}
	}

	if ( carefirst_lms_user_has_access( $user_id, $course->ID ) ) {
		return array( 'url' => carefirst_lms_dashboard_url( $course->post_name ), 'free' => true );
	}

	$demo_course  = 'yes' === get_post_meta( $course->ID, '_carefirst_demo_course', true );
	$enrollment_id = carefirst_lms_insert_enrollment( array(
		'user_id'   => $user_id,
		'course_id' => (int) $course->ID,
		'status'    => 'active',
		'source'    => $demo_course ? 'demo' : 'free',
		'amount'    => 0,
		'currency'  => carefirst_lms_course_currency( $course->ID ),
		'email'     => $email,
		'name'      => sanitize_text_field( (string) $buyer['name'] ),
		'phone'     => sanitize_text_field( (string) $buyer['phone'] ),
	) );
	if ( ! $enrollment_id ) {
		return new WP_Error( 'free_enrollment_failed', __( 'We could not complete your enrollment. Please try again or contact LakeCare.', 'carefirst-courses' ) );
	}

	if ( $created ) {
		delete_user_meta( $user_id, 'carefirst_welcome_pending' );
		if ( 'no' !== carefirst_lms_option( 'send_emails', 'yes' ) ) {
			wp_new_user_notification( $user_id, null, 'user' );
		}
	}
	do_action( 'carefirst_lms_enrolled', $user_id, (int) $course->ID, $enrollment_id );

	if ( $created ) {
		wp_clear_auth_cookie();
		wp_set_current_user( $user_id );
		wp_set_auth_cookie( $user_id, true );
	}

	return array(
		'url'        => carefirst_lms_dashboard_url( $course->post_name ),
		'session_id' => 'free',
		'free'       => true,
	);
}

/* --------------------------------------------------------- demo / test mode */
/**
 * Enroll a student without payment (demo mode). Recorded with source "demo" and amount 0, so it never counts as revenue.
 *
 * @return array|WP_Error [ 'url' => dashboard url, 'demo' => true ]
 */
function carefirst_lms_demo_enroll( $course, $buyer, $email ) {
	$course_id = (int) $course->ID;
	$user_id   = (int) $buyer['user_id'];
	$created   = false;

	if ( ! $user_id ) {
		// Never sign someone into an existing account just because they typed its email address.
		if ( get_user_by( 'email', $email ) ) {
			return new WP_Error(
				'account_exists',
				__( 'An account with this email already exists. Please sign in first, then click Enroll.', 'carefirst-courses' ),
				array( 'login' => carefirst_lms_student_login_url( carefirst_lms_dashboard_url( $course->post_name ) ) )
			);
		}
		list( $user_id, $created ) = carefirst_lms_find_or_create_user( $email, $buyer['name'], $buyer['phone'] );
		if ( is_wp_error( $user_id ) ) {
			return $user_id;
		}
		if ( ! $created ) {
			return new WP_Error(
				'account_exists',
				__( 'An account with this email was just created. Please sign in before enrolling.', 'carefirst-courses' ),
				array( 'login' => carefirst_lms_student_login_url( carefirst_lms_dashboard_url( $course->post_name ) ) )
			);
		}
	}

	$enrollment_id = carefirst_lms_insert_enrollment( array(
		'user_id'   => $user_id,
		'course_id' => $course_id,
		'status'	=> 'active',
		'source'	=> 'demo',
		'amount'	=> 0,
		'currency'  => carefirst_lms_course_currency( $course_id ),
		'email'	 => $email,
		'name'	  => $buyer['name'],
		'phone'	 => $buyer['phone'],
	) );
	if ( ! $enrollment_id ) {
		return new WP_Error( 'demo_failed', __( 'Could not enroll you. Please try again.', 'carefirst-courses' ) );
	}

	// Brand-new accounts get the "set your password" email, as after a real purchase.
	if ( get_user_meta( $user_id, 'carefirst_welcome_pending', true ) ) {
		delete_user_meta( $user_id, 'carefirst_welcome_pending' );
		if ( 'no' !== carefirst_lms_option( 'send_emails', 'yes' ) ) {
			wp_new_user_notification( $user_id, null, 'user' );
		}
	}
	do_action( 'carefirst_lms_enrolled', $user_id, $course_id, $enrollment_id );

	// Only the account we just created is signed in automatically.
	if ( $created ) {
		wp_clear_auth_cookie();
		wp_set_current_user( $user_id );
		wp_set_auth_cookie( $user_id, true );
	}

	return array(
		'url'        => carefirst_lms_dashboard_url( $course->post_name ),
		'session_id' => 'demo',
		'demo'	   => true,
	);
}

/* ------------------------------------------------------------- fulfil */
/**
 * Turn a paid Checkout Session into an active enrollment. Safe to call many times
 * (webhook and success page both call it).
 *
 * @param array $session Stripe Checkout Session object.
 * @return int|false Enrollment id when access is active, false otherwise.
 */
function carefirst_lms_fulfil_session( $session ) {
	global $wpdb;
	if ( empty( $session['id'] ) || ( isset( $session['payment_status'] ) && 'paid' !== $session['payment_status'] ) ) {
		return false;
	}
	$meta      = isset( $session['metadata'] ) && is_array( $session['metadata'] ) ? $session['metadata'] : array();
	$course_id = isset( $meta['course_id'] ) ? (int) $meta['course_id'] : (int) ( isset( $session['client_reference_id'] ) ? $session['client_reference_id'] : 0 );
	$course    = $course_id ? get_post( $course_id ) : null;
	if ( ! $course || 'carefirst_course' !== $course->post_type ) {
		return false;
	}

	$email = '';
	if ( ! empty( $session['customer_details']['email'] ) ) {
		$email = $session['customer_details']['email'];
	} elseif ( ! empty( $session['customer_email'] ) ) {
		$email = $session['customer_email'];
	}
	$name  = isset( $meta['name'] ) ? $meta['name'] : ( isset( $session['customer_details']['name'] ) ? $session['customer_details']['name'] : '' );
	$phone = isset( $meta['phone'] ) ? $meta['phone'] : '';

	$row = carefirst_lms_get_enrollment_by_session( $session['id'] );
	if ( $row && 'active' === $row->status ) {
		return (int) $row->id; // Already fulfilled.
	}

	// Resolve the student account.
	$user_id = isset( $meta['user_id'] ) ? (int) $meta['user_id'] : 0;
	if ( ! $user_id || ! get_userdata( $user_id ) ) {
		list( $user_id ) = carefirst_lms_find_or_create_user( $email, $name, $phone );
		if ( is_wp_error( $user_id ) ) {
			return false;
		}
	}

	$fields = array(
		'user_id'   => $user_id,
		'status'    => 'active',
		'amount'    => isset( $session['amount_total'] ) ? (int) $session['amount_total'] : 0,
		'currency'  => isset( $session['currency'] ) ? strtolower( $session['currency'] ) : carefirst_lms_course_currency( $course_id ),
		'email'     => $email,
		'name'      => $name,
		'phone'     => $phone,
		'stripe_pi' => isset( $session['payment_intent'] ) && is_string( $session['payment_intent'] ) ? $session['payment_intent'] : null,
	);

	if ( $row ) {
		// Only the process that flips pending -> active continues (prevents double emails).
		$t       = carefirst_lms_table( 'enrollments' );
		$changed = $wpdb->query( $wpdb->prepare( "UPDATE $t SET status = 'active' WHERE id = %d AND status <> 'active'", $row->id ) ); // phpcs:ignore WordPress.DB.PreparedSQL
		if ( ! $changed ) {
			return (int) $row->id;
		}
		unset( $fields['status'] );
		carefirst_lms_update_enrollment( $row->id, $fields );
		$enrollment_id = (int) $row->id;
	} else {
		$fields['course_id']      = $course_id;
		$fields['source']         = 'stripe';
		$fields['status']         = 'active';
		$fields['stripe_session'] = $session['id'];
		$enrollment_id            = carefirst_lms_insert_enrollment( $fields );
	}

	// New accounts get the "set your password" email once, by whichever request activated the enrollment.
	if ( get_user_meta( $user_id, 'carefirst_welcome_pending', true ) ) {
		delete_user_meta( $user_id, 'carefirst_welcome_pending' );
		if ( 'no' !== carefirst_lms_option( 'send_emails', 'yes' ) ) {
			wp_new_user_notification( $user_id, null, 'user' );
		}
	}
	do_action( 'carefirst_lms_enrolled', $user_id, $course_id, $enrollment_id );
	return $enrollment_id;
}

/* ------------------------------------------------------------ webhooks */
/**
 * Verify a Stripe-Signature header. Pure function (easy to test).
 */
function carefirst_lms_verify_stripe_signature( $payload, $header, $secret, $tolerance = 300, $now = null ) {
	if ( ! $header || ! $secret ) {
		return false;
	}
	$now       = null === $now ? time() : $now;
	$timestamp = 0;
	$sigs      = array();
	foreach ( explode( ',', $header ) as $part ) {
		$kv = explode( '=', trim( $part ), 2 );
		if ( 2 !== count( $kv ) ) { continue; }
		if ( 't' === $kv[0] ) { $timestamp = (int) $kv[1]; }
		if ( 'v1' === $kv[0] ) { $sigs[] = $kv[1]; }
	}
	if ( ! $timestamp || ! $sigs || abs( $now - $timestamp ) > $tolerance ) {
		return false;
	}
	$expected = hash_hmac( 'sha256', $timestamp . '.' . $payload, $secret );
	foreach ( $sigs as $sig ) {
		if ( hash_equals( $expected, $sig ) ) {
			return true;
		}
	}
	return false;
}

function carefirst_lms_handle_stripe_event( $event ) {
	global $wpdb;
	$type   = isset( $event['type'] ) ? $event['type'] : '';
	$object = isset( $event['data']['object'] ) ? $event['data']['object'] : array();
	$t      = carefirst_lms_table( 'enrollments' );

	switch ( $type ) {
		case 'checkout.session.completed':
		case 'checkout.session.async_payment_succeeded':
			carefirst_lms_fulfil_session( $object );
			break;

		case 'checkout.session.expired':
			if ( ! empty( $object['id'] ) ) {
				$wpdb->query( $wpdb->prepare( "UPDATE $t SET status = 'expired', updated_at = %s WHERE stripe_session = %s AND status = 'pending'", current_time( 'mysql', true ), $object['id'] ) ); // phpcs:ignore WordPress.DB.PreparedSQL
			}
			break;

		case 'checkout.session.async_payment_failed':
			if ( ! empty( $object['id'] ) ) {
				$wpdb->query( $wpdb->prepare( "UPDATE $t SET status = 'failed', updated_at = %s WHERE stripe_session = %s AND status = 'pending'", current_time( 'mysql', true ), $object['id'] ) ); // phpcs:ignore WordPress.DB.PreparedSQL
			}
			break;

		case 'charge.refunded':
			if ( ! empty( $object['payment_intent'] ) && ! empty( $object['refunded'] ) ) {
				$wpdb->query( $wpdb->prepare( "UPDATE $t SET status = 'refunded', updated_at = %s WHERE stripe_pi = %s", current_time( 'mysql', true ), $object['payment_intent'] ) ); // phpcs:ignore WordPress.DB.PreparedSQL
			}
			break;

		case 'charge.dispute.created':
			if ( ! empty( $object['payment_intent'] ) ) {
				$wpdb->query( $wpdb->prepare( "UPDATE $t SET status = 'disputed', updated_at = %s WHERE stripe_pi = %s", current_time( 'mysql', true ), $object['payment_intent'] ) ); // phpcs:ignore WordPress.DB.PreparedSQL
			}
			break;
	}
	do_action( 'carefirst_lms_stripe_event', $type, $object );
}

/* --------------------------------------------- success / cancel landing */
add_action( 'admin_post_nopriv_carefirst_checkout_return', 'carefirst_lms_handle_return' );
add_action( 'admin_post_carefirst_checkout_return', 'carefirst_lms_handle_return' );
function carefirst_lms_handle_return() {
	if ( empty( $_GET['session_id'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		wp_safe_redirect( home_url( '/' ) );
		exit;
	}
	$session_id = sanitize_text_field( wp_unslash( $_GET['session_id'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
	if ( 0 !== strpos( $session_id, 'cs_' ) ) {
		wp_safe_redirect( home_url( '/' ) );
		exit;
	}

	$session = carefirst_lms_stripe_request( 'GET', 'checkout/sessions/' . rawurlencode( $session_id ) );
	if ( is_wp_error( $session ) ) {
		wp_safe_redirect( add_query_arg( 'carefirst_notice', 'processing', home_url( '/' ) ) );
		exit;
	}

	$enrollment_id = carefirst_lms_fulfil_session( $session );
	if ( ! $enrollment_id ) {
		wp_safe_redirect( add_query_arg( 'carefirst_notice', 'processing', home_url( '/' ) ) );
		exit;
	}

	$enrollment = carefirst_lms_get_enrollment( $enrollment_id );
	if ( ! $enrollment ) {
		wp_safe_redirect( home_url( '/' ) );
		exit;
	}
	$course     = get_post( $enrollment->course_id );
	$target     = carefirst_lms_dashboard_url( $course ? $course->post_name : '' );

	if ( is_user_logged_in() && (int) get_current_user_id() === (int) $enrollment->user_id ) {
		wp_safe_redirect( $target );
		exit;
	}

	// Sign the buyer in only if this is the same browser that started the checkout.
	$meta  = isset( $session['metadata'] ) ? $session['metadata'] : array();
	$token = isset( $_COOKIE['carefirst_co'] ) ? sanitize_text_field( wp_unslash( $_COOKIE['carefirst_co'] ) ) : '';
	$user  = get_userdata( (int) $enrollment->user_id );
	if ( $user && $token && ! empty( $meta['token_hash'] ) && hash_equals( $meta['token_hash'], hash( 'sha256', $token ) ) ) {
		$roles   = (array) $user->roles;
		$allowed = array_diff( $roles, array( 'carefirst_student', 'subscriber', 'customer' ) );
		if ( ! $allowed ) {
			wp_clear_auth_cookie();
			wp_set_current_user( $user->ID );
			wp_set_auth_cookie( $user->ID, true );
			wp_safe_redirect( add_query_arg( 'carefirst_notice', 'paid', $target ) );
			exit;
		}
	}

	wp_safe_redirect( add_query_arg( 'carefirst_notice', 'paid_login', carefirst_lms_student_login_url( $target ) ) );
	exit;
}
