<?php
/**
 * Theme setup: supports, nav menus, image sizes, and title formatting.
 *
 * @package Denson_Construction
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Set up theme defaults and register WordPress features.
 */
function dcs_theme_setup() {
	load_theme_textdomain( 'denson-construction', DCS_THEME_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'customize-selective-refresh-widgets' );

	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
			'navigation-widgets',
		)
	);

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 98,
			'width'       => 104,
			'flex-height' => true,
			'flex-width'  => true,
			'header-text' => array( 'brand__name', 'brand__sub' ),
		)
	);

	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/main.css' );

	register_nav_menus(
		array(
			'primary'         => __( 'Primary Navigation (Header)', 'denson-construction' ),
			'mobile'          => __( 'Mobile Drawer Navigation', 'denson-construction' ),
			'footer_explore'  => __( 'Footer — Explore Column', 'denson-construction' ),
			'footer_services' => __( 'Footer — Services Column', 'denson-construction' ),
		)
	);

	add_image_size( 'dcs-card', 900, 600, true );
	add_image_size( 'dcs-gallery', 1600, 1200, false );
	add_image_size( 'dcs-hero', 1440, 810, false );
}
add_action( 'after_setup_theme', 'dcs_theme_setup' );

/**
 * Define global content width for embedded media.
 */
function dcs_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'dcs_content_width', 1296 );
}
add_action( 'after_setup_theme', 'dcs_content_width', 0 );

/**
 * Use pipe separator in document title to match brand typography.
 *
 * @return string
 */
function dcs_title_separator() {
	return '|';
}
add_filter( 'document_title_separator', 'dcs_title_separator' );

/**
 * Keep clean title on the front page when site tagline matches default WordPress placeholder.
 *
 * @param array<string, string> $parts Document title parts.
 * @return array<string, string>
 */
function dcs_document_title_parts( $parts ) {
	if ( is_front_page() ) {
		if ( empty( $parts['tagline'] ) || 'Just another WordPress site' === $parts['tagline'] ) {
			$parts['tagline'] = __( 'Detroit General Contractor', 'denson-construction' );
		}
		if ( empty( $parts['title'] ) || 'WordPress' === $parts['title'] ) {
			$parts['title'] = dcs_opt( 'company_short' );
		}
	}
	return $parts;
}
add_filter( 'document_title_parts', 'dcs_document_title_parts' );

/**
 * Render clean anchor-only markup when admins assign custom menus to primary/mobile locations.
 *
 * @param array<string, mixed> $args wp_nav_menu arguments.
 * @return array<string, mixed>
 */
function dcs_nav_menu_anchor_fix( $atts, $item, $args ) {
	if ( ! empty( $atts['href'] ) && '#' === substr( $atts['href'], 0, 1 ) && ! is_front_page() ) {
		$atts['href'] = home_url( '/' ) . $atts['href'];
	}
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'dcs_nav_menu_anchor_fix', 10, 3 );

/**
 * Append optional step number badge in the mobile drawer when menu item Description is filled.
 *
 * @param string   $title Menu item title.
 * @param WP_Post  $item  Menu item object.
 * @param stdClass $args  wp_nav_menu args.
 * @return string
 */
function dcs_mobile_menu_item_title( $title, $item, $args ) {
	if ( isset( $args->theme_location ) && 'mobile' === $args->theme_location && ! empty( $item->description ) ) {
		$title .= ' <span>' . esc_html( trim( $item->description ) ) . '</span>';
	}
	return $title;
}
add_filter( 'nav_menu_item_title', 'dcs_mobile_menu_item_title', 10, 3 );

/**
 * Custom lightweight walker that outputs bare <a> elements inside <nav class="nav__links">
 * or <nav class="mobile-menu__links"> so styling matches the exact Figma design.
 */
class DCS_Flat_Nav_Walker extends Walker_Nav_Menu {
	public function start_lvl( &$output, $depth = 0, $args = null ) {}
	public function end_lvl( &$output, $depth = 0, $args = null ) {}

	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		if ( $depth > 0 ) {
			return;
		}
		$item           = $data_object;
		$atts           = array();
		$atts['title']  = ! empty( $item->attr_title ) ? $item->attr_title : '';
		$atts['target'] = ! empty( $item->target ) ? $item->target : '';
		if ( '_blank' === $item->target && empty( $item->xfn ) ) {
			$atts['rel'] = 'noopener';
		} else {
			$atts['rel'] = $item->xfn;
		}
		$atts['href']         = ! empty( $item->url ) ? $item->url : '';
		$atts['aria-current'] = $item->current ? 'page' : '';
		if ( $item->current ) {
			$atts['class'] = 'is-active';
		}
		$atts = apply_filters( 'nav_menu_link_attributes', $atts, $item, $args, $depth );

		$attributes = '';
		foreach ( $atts as $attr => $value ) {
			if ( is_scalar( $value ) && '' !== $value && false !== $value ) {
				$value       = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
				$attributes .= ' ' . $attr . '="' . $value . '"';
			}
		}

		$title   = apply_filters( 'the_title', $item->title, $item->ID );
		$title   = apply_filters( 'nav_menu_item_title', $title, $item, $args, $depth );
		$output .= '<a' . $attributes . '>' . $title . '</a>';
	}

	public function end_el( &$output, $data_object, $depth = 0, $args = null ) {}
}

/**
 * Flush rewrite rules cleanly on theme switch so CPT single/archive URLs work immediately.
 */
function dcs_flush_rewrites_on_switch() {
	dcs_register_post_types();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'dcs_flush_rewrites_on_switch', 20 );
