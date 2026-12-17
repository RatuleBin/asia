<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Unicode aware string clipping that remains compatible with PHP installs without mbstring. */
function carefirst_lms_substr( $value, $start, $length = null ) {
	$value = (string) $value;
	if ( function_exists( 'mb_substr' ) ) {
		return null === $length ? mb_substr( $value, $start ) : mb_substr( $value, $start, $length );
	}
	return null === $length ? substr( $value, $start ) : substr( $value, $start, $length );
}

/* ---------------------------------------------------------------- options */
/** URL for the theme's branded student login page, preserving an internal return destination. */
function carefirst_lms_student_login_url( $redirect_to = '' ) {
	// The branded page template only resolves if the site has a published page at this slug.
	// Fall back to WordPress's built-in login instead of sending learners to a 404.
	$page = get_page_by_path( 'student-login', OBJECT, 'page' );
	$has_branded_login = $page instanceof WP_Post
		&& 'publish' === $page->post_status
		&& 'page-student-login.php' === get_page_template_slug( $page->ID );
	$url  = $has_branded_login ? get_permalink( $page ) : wp_login_url( $redirect_to );

	if ( $redirect_to && $has_branded_login ) {
		$url = add_query_arg( 'redirect_to', $redirect_to, $url );
	}
	return $url;
}

function carefirst_lms_option( $key, $default = '' ) {
	// Secrets can live in wp-config.php instead of the database:
	//   define( 'CAREFIRST_LMS_STRIPE_SECRET', 'sk_live_...' );
	//   define( 'CAREFIRST_LMS_STRIPE_WEBHOOK_SECRET', 'whsec_...' );
	if ( 'stripe_secret' === $key && defined( 'CAREFIRST_LMS_STRIPE_SECRET' ) && CAREFIRST_LMS_STRIPE_SECRET ) {
		return CAREFIRST_LMS_STRIPE_SECRET;
	}
	if ( 'stripe_webhook_secret' === $key && defined( 'CAREFIRST_LMS_STRIPE_WEBHOOK_SECRET' ) && CAREFIRST_LMS_STRIPE_WEBHOOK_SECRET ) {
		return CAREFIRST_LMS_STRIPE_WEBHOOK_SECRET;
	}
	$opts = get_option( 'carefirst_lms_settings', array() );
	return isset( $opts[ $key ] ) && '' !== $opts[ $key ] ? $opts[ $key ] : $default;
}

/**
 * Demo mode is available only when Automatic mode is explicitly selected and no valid Stripe secret is configured.
 * Stripe only is the safe default; approved zero price complimentary courses remain available in either mode.
 */
function carefirst_lms_stripe_secret_is_valid() {
	return (bool) preg_match( '/^(sk|rk)_(test|live)_[A-Za-z0-9]+$/', (string) carefirst_lms_option( 'stripe_secret' ) );
}

function carefirst_lms_demo_mode() {
	$demo = 'auto' === carefirst_lms_option( 'payment_mode', 'stripe' ) && ! carefirst_lms_stripe_secret_is_valid();
	return (bool) apply_filters( 'carefirst_lms_demo_mode', $demo );
}

function carefirst_lms_default_currency() {
	return strtolower( carefirst_lms_option( 'currency', 'usd' ) );
}

/* ----------------------------------------------------------------- money */
/** Zero-decimal currencies per Stripe. */
function carefirst_lms_is_zero_decimal( $currency ) {
	return in_array( strtolower( $currency ), array( 'bif', 'clp', 'djf', 'gnf', 'jpy', 'kmf', 'krw', 'mga', 'pyg', 'rwf', 'ugx', 'vnd', 'vuv', 'xaf', 'xof', 'xpf' ), true );
}

function carefirst_lms_to_minor_units( $amount, $currency ) {
	return carefirst_lms_is_zero_decimal( $currency ) ? (int) round( (float) $amount ) : (int) round( (float) $amount * 100 );
}

function carefirst_lms_from_minor_units( $minor, $currency ) {
	return carefirst_lms_is_zero_decimal( $currency ) ? (float) $minor : ( (float) $minor ) / 100;
}

function carefirst_lms_money( $minor, $currency = 'usd' ) {
	$amount = carefirst_lms_from_minor_units( $minor, $currency );
	$symbols = array( 'usd' => '$', 'eur' => '€', 'gbp' => '£', 'cad' => 'CA$', 'aud' => 'A$', 'htg' => 'G', 'bdt' => '৳' );
	$cur    = strtolower( $currency );
	$dec    = carefirst_lms_is_zero_decimal( $cur ) ? 0 : 2;
	$num    = number_format_i18n( $amount, $dec );
	return isset( $symbols[ $cur ] ) ? $symbols[ $cur ] . $num : strtoupper( $cur ) . ' ' . $num;
}

/* ---------------------------------------------------------------- courses */
function carefirst_lms_get_course( $id_or_slug ) {
	if ( is_numeric( $id_or_slug ) ) {
		$post = get_post( (int) $id_or_slug );
	} else {
		$post = get_page_by_path( sanitize_title( $id_or_slug ), OBJECT, 'carefirst_course' );
	}
	return ( $post && 'carefirst_course' === $post->post_type ) ? $post : null;
}

function carefirst_lms_course_price_minor( $course_id ) {
	$price = (float) get_post_meta( $course_id, '_carefirst_price', true );
	return carefirst_lms_to_minor_units( $price, carefirst_lms_course_currency( $course_id ) );
}

function carefirst_lms_course_currency( $course_id ) {
	$cur = get_post_meta( $course_id, '_carefirst_currency', true );
	return $cur ? strtolower( $cur ) : carefirst_lms_default_currency();
}

function carefirst_lms_curriculum( $course_id ) {
	$raw = get_post_meta( $course_id, '_carefirst_curriculum', true );
	$arr = is_string( $raw ) ? json_decode( $raw, true ) : $raw;
	return is_array( $arr ) ? $arr : array();
}

function carefirst_lms_lesson_count( $course_id ) {
	$n = 0;
	foreach ( carefirst_lms_curriculum( $course_id ) as $module ) {
		$n += isset( $module['lessons'] ) ? count( $module['lessons'] ) : 0;
	}
	return $n;
}

function carefirst_lms_course_image_url( $course_id, $size = 'large' ) {
	$url = get_the_post_thumbnail_url( $course_id, $size );
	return $url ? $url : '';
}

/* ------------------------------------------------------------- dashboard */
/**
 * The student dashboard is a page that holds the [carefirst_dashboard] shortcode. The plugin creates it on
 * activation ("Student Dashboard") and shows it full screen, without the theme's header and footer.
 */
function carefirst_lms_dashboard_page_id() {
	$id = (int) get_option( 'carefirst_lms_dashboard_page', 0 );
	if ( $id && 'publish' === get_post_status( $id ) ) {
		return $id;
	}
	// The page may have been recreated by hand: find any published page that carries the shortcode.
	global $wpdb;
	$found = (int) $wpdb->get_var( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'page' AND post_status = 'publish' AND post_content LIKE '%[carefirst_dashboard%' ORDER BY ID ASC LIMIT 1" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	if ( $found ) {
		update_option( 'carefirst_lms_dashboard_page', $found );
	}
	return $found;
}

/** Create the dashboard page when it does not exist yet. Never overwrites an existing page. */
function carefirst_lms_ensure_dashboard_page() {
	if ( carefirst_lms_dashboard_page_id() ) {
		return;
	}
	$id = wp_insert_post( array(
		'post_type'      => 'page',
		'post_status'    => 'publish',
		'post_title'     => __( 'Student Dashboard', 'carefirst-courses' ),
		'post_name'      => 'student-dashboard',
		'post_content'   => '[carefirst_dashboard]',
		'comment_status' => 'closed',
	) );
	if ( $id && ! is_wp_error( $id ) ) {
		update_option( 'carefirst_lms_dashboard_page', (int) $id );
	}
}

function carefirst_is_dashboard_page() {
	if ( is_admin() ) {
		return false;
	}
	$id = carefirst_lms_dashboard_page_id();
	return $id && is_page( $id );
}

/** URL of the student dashboard; with a course slug it opens that course. */
function carefirst_lms_dashboard_url( $slug = '' ) {
	$id  = carefirst_lms_dashboard_page_id();
	$url = $id ? get_permalink( $id ) : home_url( '/student-dashboard/' );
	$url = apply_filters( 'carefirst_lms_dashboard_url', $url );
	// With "plain" permalinks the URL already has a query string (?page_id=4): do not add a slash after it.
	$base = false === strpos( $url, '?' ) ? trailingslashit( $url ) : $url;
	return $slug ? $base . '#/' . rawurlencode( $slug ) : $url;
}

/* ----------------------------------------------------------- enrollments */
/** Does the user have active access to the course? */
function carefirst_lms_user_has_access( $user_id, $course_id ) {
	if ( ! $user_id ) {
		return false;
	}
	global $wpdb;
	$t = carefirst_lms_table( 'enrollments' );
	return (bool) $wpdb->get_var( $wpdb->prepare( "SELECT id FROM $t WHERE user_id = %d AND course_id = %d AND status = 'active' LIMIT 1", $user_id, $course_id ) ); // phpcs:ignore WordPress.DB.PreparedSQL
}

function carefirst_lms_user_course_ids( $user_id ) {
	global $wpdb;
	$t = carefirst_lms_table( 'enrollments' );
	return array_map( 'intval', (array) $wpdb->get_col( $wpdb->prepare( "SELECT DISTINCT course_id FROM $t WHERE user_id = %d AND status = 'active'", $user_id ) ) ); // phpcs:ignore WordPress.DB.PreparedSQL
}

/* ----------------------------------------------------------------- misc */
function carefirst_lms_client_ip() {
	return isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '0';
}

/** Allowed capability for the admin screens. */
function carefirst_lms_cap() {
	return 'manage_options';
}
