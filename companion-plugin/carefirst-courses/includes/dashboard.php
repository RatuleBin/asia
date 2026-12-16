<?php
/**
 * Student dashboard: a full-screen learning area where students open their courses, watch lessons,
 * take quizzes and track progress. Lives on the "Student Dashboard" page ([carefirst_dashboard]).
 * It is drawn by the plugin itself, so it works with any theme.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/* Show the dashboard without the theme's header and footer. */
add_filter( 'template_include', function ( $template ) {
	if ( function_exists( 'carefirst_is_dashboard_page' ) && carefirst_is_dashboard_page() && apply_filters( 'carefirst_lms_dashboard_fullscreen', true ) ) {
		return CAREFIRST_LMS_DIR . 'templates/dashboard.php';
	}
	return $template;
}, 99 );

/* Private page: never cached, never indexed. */
add_action( 'template_redirect', function () {
	if ( carefirst_is_dashboard_page() ) {
		nocache_headers();
		if ( ! defined( 'DONOTCACHEPAGE' ) ) { define( 'DONOTCACHEPAGE', true ); }
	}
} );
add_filter( 'wp_robots', function ( $robots ) {
	if ( carefirst_is_dashboard_page() ) {
		$robots['noindex']  = true;
		$robots['nofollow'] = true;
	}
	return $robots;
} );

add_shortcode( 'carefirst_dashboard', function () {
	carefirst_lms_dashboard_enqueue();
	return '<div id="cfd-app" class="cfd-app" aria-live="polite"></div><noscript>' . esc_html__( 'Please turn on JavaScript to use your dashboard.', 'carefirst-courses' ) . '</noscript>';
} );

function carefirst_lms_dashboard_enqueue() {
	static $done = false;
	if ( $done ) { return; }
	$done = true;
	carefirst_lms_enqueue_fonts();
	wp_enqueue_style( 'carefirst-dash', CAREFIRST_LMS_URL . 'assets/dashboard.css', array(), CAREFIRST_LMS_VERSION );
	wp_enqueue_script( 'carefirst-dash', CAREFIRST_LMS_URL . 'assets/dashboard.js', array(), CAREFIRST_LMS_VERSION, true );
	// Brand logo: the existing logo already uploaded to the site's media library.
	$logo = apply_filters( 'carefirst_lms_logo_url', get_theme_file_uri( '/assets/images/lakecare-logo.png' ) );
	wp_localize_script( 'carefirst-dash', 'CareFirstDash', array(
		'rest'      => esc_url_raw( rest_url( 'carefirst/v1/' ) ),
		'nonce'     => wp_create_nonce( 'wp_rest' ),
		'loggedIn'  => is_user_logged_in(),
		'loginUrl'  => add_query_arg( 'redirect_to', carefirst_lms_dashboard_url(), home_url( '/student-login/' ) ),
		'lostPasswordUrl' => wp_lostpassword_url( carefirst_lms_dashboard_url() ),
		'coursePlatformUrl' => home_url( '/academy-courses/' ),
		'logoutUrl' => wp_logout_url(),
		'homeUrl'   => home_url( '/' ),
		'siteName'  => get_bloginfo( 'name' ),
		'logo'      => $logo ? $logo : '',
		'passMark'  => (int) apply_filters( 'carefirst_lms_pass_mark', 70 ),
	) );
}

/* On the dashboard page, start from a clean slate so the theme's styles cannot disturb the layout. */
add_action( 'wp_enqueue_scripts', function () {
	if ( ! carefirst_is_dashboard_page() ) { return; }
	carefirst_lms_dashboard_enqueue();
	if ( ! apply_filters( 'carefirst_lms_dashboard_fullscreen', true ) ) { return; }
	global $wp_styles;
	if ( $wp_styles instanceof WP_Styles ) {
		foreach ( (array) $wp_styles->queue as $handle ) {
			if ( 0 !== strpos( $handle, 'carefirst' ) && ! in_array( $handle, array( 'admin-bar', 'dashicons' ), true ) ) {
				wp_dequeue_style( $handle );
			}
		}
	}
}, 999 );
