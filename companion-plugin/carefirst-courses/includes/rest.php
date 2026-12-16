<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

/* -------------------------------------------------------------- helpers */
/** Turn a YouTube / Vimeo / file URL into something the dashboard can play. */
function carefirst_lms_video_embed( $url ) {
	if ( ! $url ) {
		return null;
	}
	if ( preg_match( '~(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $url, $m ) ) {
		return array( 'kind' => 'iframe', 'src' => 'https://www.youtube-nocookie.com/embed/' . $m[1] . '?rel=0&modestbranding=1' );
	}
	if ( preg_match( '~vimeo\.com/(?:video/)?(\d+)~', $url, $m ) ) {
		return array( 'kind' => 'iframe', 'src' => 'https://player.vimeo.com/video/' . $m[1] . '?dnt=1' );
	}
	return array( 'kind' => 'file', 'src' => $url );
}

/** Build the course payload the student dashboard consumes. */
function carefirst_lms_course_payload( $post ) {
	$modules = array();
	foreach ( carefirst_lms_curriculum( $post->ID ) as $module ) {
		$resources = array();
		foreach ( (array) ( isset( $module['lessons'] ) ? $module['lessons'] : array() ) as $l ) {
			$resources[] = array(
				'id'            => $l['id'],
				'title'         => $l['title'],
				'type'          => $l['type'],
				'kind'          => $l['kind'],
				'meta'          => $l['meta'],
				'minutes'       => (int) $l['minutes'],
				'video'         => carefirst_lms_video_embed( $l['videoUrl'] ),
				'fileUrl'       => $l['fileUrl'],
				'allowDownload' => ! empty( $l['allowDownload'] ),
				'sections'      => $l['sections'],
				'quiz'          => $l['quiz'],
			);
		}
		$modules[] = array(
			'id'          => $module['id'],
			'title'       => $module['title'],
			'description' => $module['description'],
			'resources'   => $resources,
		);
	}
	$short = get_post_meta( $post->ID, '_carefirst_short_title', true );
	$inst  = get_post_meta( $post->ID, '_carefirst_instructor', true );
	return array(
		'slug'        => $post->post_name,
		'title'       => $post->post_title,
		'shortTitle'  => $short ? $short : $post->post_title,
		'image'       => carefirst_lms_course_image_url( $post->ID ),
		'instructor'  => $inst ? $inst : get_bloginfo( 'name' ),
		'description' => wp_strip_all_tags( get_the_excerpt( $post ) ),
		'modules'     => $modules,
	);
}

/* --------------------------------------------------------------- routes */
add_action( 'rest_api_init', function () {
	$ns = 'carefirst/v1';

	register_rest_route( $ns, '/register', array(
		'methods'             => 'POST',
		'callback'            => 'carefirst_lms_rest_register',
		'permission_callback' => '__return_true',
	) );
	register_rest_route( $ns, '/checkout', array(
		'methods'             => 'POST',
		'callback'            => 'carefirst_lms_rest_checkout',
		'permission_callback' => '__return_true',
	) );
	register_rest_route( $ns, '/stripe-webhook', array(
		'methods'             => 'POST',
		'callback'            => 'carefirst_lms_rest_webhook',
		'permission_callback' => '__return_true',
	) );
	register_rest_route( $ns, '/me', array(
		'methods'             => 'GET',
		'callback'            => 'carefirst_lms_rest_me',
		'permission_callback' => function () { return is_user_logged_in(); },
	) );
	register_rest_route( $ns, '/progress', array(
		'methods'             => 'POST',
		'callback'            => 'carefirst_lms_rest_progress',
		'permission_callback' => function () { return is_user_logged_in(); },
	) );
} );

/** Create a student account without enrolling them in a course. */
function carefirst_lms_rest_register( WP_REST_Request $req ) {
	if ( is_user_logged_in() ) {
		return new WP_REST_Response( array( 'message' => __( 'You are already signed in.', 'carefirst-courses' ), 'redirect' => carefirst_lms_dashboard_url() ), 200 );
	}
	$key   = 'carefirst_reg_' . md5( carefirst_lms_client_ip() );
	$tries = (int) get_transient( $key );
	if ( $tries >= 5 ) {
		return new WP_REST_Response( array( 'message' => __( 'Too many attempts. Please wait and try again.', 'carefirst-courses' ) ), 429 );
	}
	set_transient( $key, $tries + 1, 15 * MINUTE_IN_SECONDS );
	$name  = sanitize_text_field( (string) $req->get_param( 'name' ) );
	$email = sanitize_email( (string) $req->get_param( 'email' ) );
	if ( '' === trim( $name ) || ! is_email( $email ) ) {
		return new WP_REST_Response( array( 'message' => __( 'Enter your name and a valid email address.', 'carefirst-courses' ) ), 400 );
	}
	if ( get_user_by( 'email', $email ) ) {
		return new WP_REST_Response( array( 'message' => __( 'An account may already exist for this email. Try signing in or resetting your password.', 'carefirst-courses' ), 'login' => carefirst_lms_student_login_url( carefirst_lms_dashboard_url() ) ), 200 );
	}
	list( $user_id, $created ) = carefirst_lms_find_or_create_user( $email, $name, '' );
	if ( is_wp_error( $user_id ) || ! $created ) {
		return new WP_REST_Response( array( 'message' => __( 'We could not create your account. Please try again.', 'carefirst-courses' ) ), 400 );
	}
	delete_user_meta( $user_id, 'carefirst_welcome_pending' );
	$email_enabled = 'no' !== carefirst_lms_option( 'send_emails', 'yes' );
	if ( $email_enabled ) {
		wp_new_user_notification( $user_id, null, 'user' );
	}
	$message = $email_enabled
		? __( 'Account created. We sent a password-setup link to your email. If it does not arrive, check your spam folder or use Forgot your password on Student Login.', 'carefirst-courses' )
		: __( 'Your account was created, but Academy emails are disabled. Open Student Login and use Forgot your password to set a password before signing in.', 'carefirst-courses' );
	$response = array( 'created' => true, 'message' => $message );
	if ( ! $email_enabled ) {
		$response['login'] = carefirst_lms_student_login_url( carefirst_lms_dashboard_url() );
	}
	return new WP_REST_Response( $response, 201 );
}

function carefirst_lms_rest_checkout( WP_REST_Request $req ) {
	// Light rate limit: 12 attempts per 10 minutes per IP.
	$key   = 'carefirst_rl_' . md5( carefirst_lms_client_ip() );
	$tries = (int) get_transient( $key );
	if ( $tries >= 12 ) {
		return new WP_REST_Response( array( 'message' => __( 'Too many attempts. Please wait a few minutes and try again.', 'carefirst-courses' ) ), 429 );
	}
	set_transient( $key, $tries + 1, 10 * MINUTE_IN_SECONDS );

	$course = carefirst_lms_get_course( $req->get_param( 'course' ) );
	if ( ! $course ) {
		return new WP_REST_Response( array( 'message' => __( 'Course not found.', 'carefirst-courses' ) ), 404 );
	}

	if ( is_user_logged_in() ) {
		$user  = wp_get_current_user();
		$buyer = array(
			'user_id' => $user->ID,
			'email'   => $user->user_email,
			'name'    => trim( $user->first_name . ' ' . $user->last_name ) ? trim( $user->first_name . ' ' . $user->last_name ) : $user->display_name,
			'phone'   => (string) get_user_meta( $user->ID, 'carefirst_phone', true ),
		);
		if ( carefirst_lms_user_has_access( $user->ID, $course->ID ) ) {
			return new WP_REST_Response( array( 'message' => __( 'You already have access to this course.', 'carefirst-courses' ), 'redirect' => carefirst_lms_dashboard_url( $course->post_name ) ), 409 );
		}
	} else {
		$buyer = array(
			'user_id' => 0,
			'email'   => sanitize_email( (string) $req->get_param( 'email' ) ),
			'name'    => sanitize_text_field( (string) $req->get_param( 'name' ) ),
			'phone'   => sanitize_text_field( (string) $req->get_param( 'phone' ) ),
		);
		if ( '' === trim( $buyer['name'] ) ) {
			return new WP_REST_Response( array( 'message' => __( 'Please enter your full name.', 'carefirst-courses' ) ), 400 );
		}
	}

	$result = carefirst_lms_create_checkout( $course, $buyer, (string) $req->get_param( 'return_url' ) );
	if ( is_wp_error( $result ) ) {
		$data   = $result->get_error_data();
		$status = ( is_array( $data ) && isset( $data['status'] ) ) ? (int) $data['status'] : 400;
		$body   = array( 'message' => $result->get_error_message() );
		if ( is_array( $data ) && isset( $data['login'] ) ) {
			$body['login'] = $data['login'];
		}
		// Do not leak Stripe internals to the public.
		if ( 'stripe_error' === $result->get_error_code() && ! current_user_can( 'manage_options' ) ) {
			$body['message'] = __( 'We could not start checkout. Please try again or contact support.', 'carefirst-courses' );
		}
		return new WP_REST_Response( $body, $status >= 400 && $status < 600 ? $status : 400 );
	}
	return new WP_REST_Response( array( 'url' => $result['url'] ), 200 );
}

function carefirst_lms_rest_webhook( WP_REST_Request $req ) {
	$secret = carefirst_lms_option( 'stripe_webhook_secret' );
	$body   = $req->get_body();
	$sig    = $req->get_header( 'stripe-signature' );
	if ( ! carefirst_lms_verify_stripe_signature( $body, (string) $sig, $secret ) ) {
		return new WP_REST_Response( array( 'error' => 'invalid signature' ), 400 );
	}
	$event = json_decode( $body, true );
	if ( ! is_array( $event ) ) {
		return new WP_REST_Response( array( 'error' => 'invalid payload' ), 400 );
	}
	carefirst_lms_handle_stripe_event( $event );
	return new WP_REST_Response( array( 'received' => true ), 200 );
}

function carefirst_lms_rest_me() {
	$user    = wp_get_current_user();
	$first   = $user->first_name ? $user->first_name : $user->display_name;
	$full    = trim( $user->first_name . ' ' . $user->last_name );
	$full    = $full ? $full : $user->display_name;
	$initial = '';
	foreach ( array_slice( preg_split( '/\s+/', $full ), 0, 2 ) as $part ) {
		$initial .= function_exists( 'mb_strtoupper' ) ? mb_strtoupper( mb_substr( $part, 0, 1 ) ) : strtoupper( substr( $part, 0, 1 ) );
	}

	if ( current_user_can( 'manage_options' ) ) {
		$ids = get_posts( array( 'post_type' => 'carefirst_course', 'post_status' => 'publish', 'posts_per_page' => -1, 'fields' => 'ids', 'orderby' => 'menu_order date', 'order' => 'ASC' ) );
	} else {
		$ids = carefirst_lms_user_course_ids( $user->ID );
	}
	$courses = array();
	foreach ( $ids as $id ) {
		$post = get_post( $id );
		if ( $post && 'carefirst_course' === $post->post_type && in_array( $post->post_status, array( 'publish', 'private' ), true ) ) {
			$courses[] = carefirst_lms_course_payload( $post );
		}
	}

	$response = new WP_REST_Response( array(
		'user'     => array( 'id' => $user->ID, 'firstName' => $first, 'initials' => $initial ? $initial : 'ST' ),
		'courses'  => $courses,
		'progress' => (object) carefirst_lms_get_progress( $user->ID ),
		'homeUrl'  => home_url( '/' ),
		'preview'  => current_user_can( 'manage_options' ),
	), 200 );
	$response->header( 'Cache-Control', 'no-store, private' );
	return $response;
}

function carefirst_lms_rest_progress( WP_REST_Request $req ) {
	$user   = wp_get_current_user();
	$course = carefirst_lms_get_course( (string) $req->get_param( 'course' ) );
	if ( ! $course ) {
		return new WP_REST_Response( array( 'message' => 'Course not found.' ), 404 );
	}
	// Admins previewing a course do not create student progress rows.
	if ( ! carefirst_lms_user_has_access( $user->ID, $course->ID ) ) {
		return new WP_REST_Response( array( 'saved' => false ), 200 );
	}
	$data = $req->get_param( 'data' );
	if ( ! is_array( $data ) || strlen( wp_json_encode( $data ) ) > 400000 ) {
		return new WP_REST_Response( array( 'message' => 'Invalid progress.' ), 400 );
	}
	carefirst_lms_save_progress( $user->ID, $course->ID, $data, (int) $req->get_param( 'percent' ), (int) $req->get_param( 'seconds' ) );
	return new WP_REST_Response( array( 'saved' => true ), 200 );
}
