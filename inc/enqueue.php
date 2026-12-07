<?php
/**
 * Script & stylesheet registration, font/image preloads, and front-end data bridge.
 *
 * @package Denson_Construction
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Preload self-hosted Inter font and front-page hero image for fast LCP.
 */
function dcs_head_preloads() {
	$font_url = dcs_asset_url( 'assets/fonts/inter-latin.woff2' );
	printf(
		'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
		esc_url( $font_url )
	);

	if ( is_front_page() ) {
		$hero = dcs_hero_image();
		$type = preg_match( '/\.webp(\?.*)?$/i', $hero['url'] ) ? ' type="image/webp"' : '';
		printf(
			'<link rel="preload" href="%s" as="image"%s>' . "\n",
			esc_url( $hero['url'] ),
			$type // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		);
	}
}
add_action( 'wp_head', 'dcs_head_preloads', 4 );

/**
 * Enqueue front-end styles and deferred vanilla JS.
 */
function dcs_enqueue_assets() {
	$css_path = DCS_THEME_DIR . '/assets/css/main.css';
	$css_ver  = file_exists( $css_path ) ? (string) filemtime( $css_path ) : DCS_THEME_VERSION;

	wp_enqueue_style(
		'dcs-main',
		DCS_THEME_URI . '/assets/css/main.css',
		array(),
		$css_ver
	);

	$refinements_path = DCS_THEME_DIR . '/assets/css/refinements.css';
	wp_enqueue_style(
		'dcs-refinements',
		DCS_THEME_URI . '/assets/css/refinements.css',
		array( 'dcs-main' ),
		file_exists( $refinements_path ) ? (string) filemtime( $refinements_path ) : DCS_THEME_VERSION
	);

	$js_path = DCS_THEME_DIR . '/assets/js/app.js';
	$js_ver  = file_exists( $js_path ) ? (string) filemtime( $js_path ) : DCS_THEME_VERSION;

	wp_enqueue_script(
		'dcs-app',
		DCS_THEME_URI . '/assets/js/app.js',
		array(),
		$js_ver,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	if ( is_front_page() ) {
		$motion_path = DCS_THEME_DIR . '/assets/js/motion.js';
		wp_enqueue_script( 'dcs-motion', DCS_THEME_URI . '/assets/js/motion.js', array( 'dcs-app' ), file_exists( $motion_path ) ? (string) filemtime( $motion_path ) : DCS_THEME_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	}

	// Prepare normalized Projects map for lightbox galleries.
	$projects_js = array();
	foreach ( dcs_get_projects() as $slug => $proj ) {
		$projects_js[ $slug ] = array(
			'title'     => $proj['title'],
			'type'      => $proj['type'],
			'location'  => $proj['location'],
			'formType'  => $proj['form_type'],
			'desc'      => $proj['desc'],
			'cover'     => $proj['cover'],
			'permalink' => $proj['permalink'],
			'images'    => $proj['images'],
		);
	}

	// Prepare normalized Services map for interactive detail modals.
	$services_js = array();
	foreach ( dcs_get_services() as $svc ) {
		$services_js[ $svc['slug'] ] = array(
			'num'       => $svc['num'] . ' / ' . $svc['title'],
			'title'     => $svc['title'],
			'img'       => $svc['img'],
			'alt'       => $svc['alt'],
			'formType'  => $svc['form_type'],
			'permalink' => $svc['permalink'],
			'desc'      => $svc['desc'],
		);
	}

	$external_endpoint = trim( (string) dcs_opt( 'form_external_endpoint' ) );
	$quote_endpoint    = '' !== $external_endpoint ? $external_endpoint : rest_url( 'dcs/v1/quote' );

	$config = array(
		'isFrontPage'      => is_front_page(),
		'homeUrl'          => home_url( '/' ),
		'contactUrl'       => dcs_anchor_url( 'contact' ),
		'bookingUrl'       => dcs_opt( 'booking_url' ),
		'coachingUrl'      => dcs_opt( 'coaching_url' ),
		'capabilityPdfUrl' => dcs_capability_pdf_url(),
		'phoneDisplay'     => dcs_opt( 'phone_display' ),
		'phoneHref'        => dcs_phone_href( dcs_opt( 'phone_display' ) ),
		'smsHref'          => dcs_sms_href( dcs_opt( 'phone_display' ) ),
		'emailInfo'        => dcs_opt( 'email_info' ),
		'emailEstimates'   => dcs_opt( 'email_estimates' ),
		'youtubeChannel'   => dcs_opt( 'social_youtube' ),
		'quoteEndpoint'    => $quote_endpoint,
		'isExternalQuote'  => '' !== $external_endpoint,
		'waitlistEndpoint' => rest_url( 'dcs/v1/waitlist' ),
		'nonceEndpoint'    => rest_url( 'dcs/v1/nonce' ),
		'formNonce'        => wp_create_nonce( 'dcs_public_form' ),
		'maxFiles'         => 8,
		'maxFileSizeMb'    => 25,
		'heroReelEnabled'  => (bool) dcs_opt( 'hero_reel_enable' ),
		'heroReel'         => dcs_get_hero_reel(),
		'beforeAfter'      => dcs_get_before_after_pairs(),
		'services'         => $services_js,
		'bio'              => array(
			'eyebrow'     => __( 'About the founder', 'denson-construction' ),
			'name'        => dcs_opt( 'founder_name' ),
			'role'        => dcs_opt( 'founder_role' ),
			'quote'       => dcs_opt( 'founder_quote' ),
			'intro'       => dcs_opt( 'founder_modal_intro' ),
			'edTitle'     => dcs_opt( 'founder_modal_ed_title' ),
			'edBody'      => dcs_opt( 'founder_modal_ed_body' ),
			'beyondTitle' => dcs_opt( 'founder_modal_beyond_title' ),
			'beyondP1'    => dcs_opt( 'founder_modal_beyond_p1' ),
			'beyondP2'    => dcs_opt( 'founder_modal_beyond_p2' ),
		),
	);

	$inline = 'window.DCS_PROJECTS = ' . wp_json_encode( $projects_js ) . ';' . "\n"
		. 'window.DCS_CONFIG = ' . wp_json_encode( $config ) . ';';

	wp_add_inline_script( 'dcs-app', $inline, 'before' );
}
add_action( 'wp_enqueue_scripts', 'dcs_enqueue_assets', 20 );

/**
 * Enqueue WP Admin styles/scripts for Project Gallery meta box and submission tables.
 *
 * @param string $hook Current admin page hook suffix.
 */
function dcs_enqueue_admin_assets( $hook ) {
	$screen = get_current_screen();
	if ( ! $screen ) {
		return;
	}

	$our_types = array( 'dcs_project', 'dcs_service', 'dcs_press', 'dcs_quote', 'dcs_waitlist' );
	$is_ours   = in_array( $screen->post_type, $our_types, true )
		|| 'appearance_page_dcs-setup' === $hook;

	if ( ! $is_ours ) {
		return;
	}

	$admin_css = DCS_THEME_DIR . '/assets/css/admin.css';
	if ( file_exists( $admin_css ) ) {
		wp_enqueue_style(
			'dcs-admin',
			DCS_THEME_URI . '/assets/css/admin.css',
			array(),
			(string) filemtime( $admin_css )
		);
	}

	if ( 'dcs_project' === $screen->post_type && in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		wp_enqueue_media();
		$gallery_js = DCS_THEME_DIR . '/assets/js/admin-gallery.js';
		if ( file_exists( $gallery_js ) ) {
			wp_enqueue_script(
				'dcs-admin-gallery',
				DCS_THEME_URI . '/assets/js/admin-gallery.js',
				array( 'jquery' ),
				(string) filemtime( $gallery_js ),
				true
			);
			wp_localize_script(
				'dcs-admin-gallery',
				'dcsAdminGallery',
				array(
					'title'  => __( 'Select Project Gallery Photos', 'denson-construction' ),
					'button' => __( 'Add to Gallery', 'denson-construction' ),
					'stages' => array( 'Before', 'During', 'After', 'Framing', 'Exterior', 'Finished' ),
				)
			);
		}
	}
}
add_action( 'admin_enqueue_scripts', 'dcs_enqueue_admin_assets' );
