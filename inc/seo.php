<?php
/**
 * SEO meta tags, Open Graph / Twitter cards, fallback favicons, and GeneralContractor JSON-LD.
 * Yields automatically when a major SEO plugin (Yoast, Rank Math, AIOSEO, SEOPress) is active.
 *
 * @package Denson_Construction
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Detect whether a third-party SEO plugin is handling meta/schema tags.
 *
 * @return bool
 */
function dcs_has_seo_plugin() {
	return defined( 'WPSEO_VERSION' )
		|| defined( 'RANK_MATH_VERSION' )
		|| defined( 'AIOSEO_VERSION' )
		|| defined( 'SEOPRESS_VERSION' );
}

/**
 * Output theme-color and fallback favicons when WordPress Site Icon is not set.
 */
function dcs_output_icons_and_theme_color() {
	echo '<meta name="theme-color" content="#ffffff">' . "\n";

	if ( ! has_site_icon() ) {
		printf(
			'<link rel="icon" type="image/png" href="%s">' . "\n",
			esc_url( dcs_asset_url( 'assets/img/favicon.png' ) )
		);
		printf(
			'<link rel="apple-touch-icon" href="%s">' . "\n",
			esc_url( dcs_asset_url( 'assets/img/apple-touch-icon.png' ) )
		);
	}
}
add_action( 'wp_head', 'dcs_output_icons_and_theme_color', 2 );

/**
 * Output meta description, Open Graph, and Twitter Card metadata.
 */
function dcs_output_seo_meta() {
	if ( ! dcs_opt( 'seo_enable_meta' ) || dcs_has_seo_plugin() ) {
		return;
	}

	$site_name = dcs_opt( 'company_short' );
	$hero      = dcs_hero_image();
	$og_id     = absint( dcs_opt( 'seo_og_image_id' ) );
	$og_image  = $og_id ? wp_get_attachment_image_url( $og_id, 'full' ) : $hero['url'];
	$og_w      = $hero['width'];
	$og_h      = $hero['height'];
	$og_alt    = $hero['alt'];
	if ( $og_id ) {
		$og_data = wp_get_attachment_image_src( $og_id, 'full' );
		if ( $og_data ) {
			$og_image = $og_data[0];
			$og_w = (int) $og_data[1];
			$og_h = (int) $og_data[2];
			$og_alt = get_post_meta( $og_id, '_wp_attachment_image_alt', true ) ?: $site_name;
		}
	}

	if ( is_front_page() ) {
		$description = dcs_opt( 'seo_meta_description' );
		$og_title    = dcs_opt( 'seo_og_title' );
		$og_desc     = dcs_opt( 'seo_og_description' );
		$og_url      = home_url( '/' );
		$og_type     = 'website';
	} elseif ( is_singular() ) {
		$post_id     = get_queried_object_id();
		$excerpt     = trim( wp_strip_all_tags( get_the_excerpt( $post_id ) ) );
		$description = $excerpt ? $excerpt : dcs_opt( 'seo_meta_description' );
		$og_title    = wp_get_document_title();
		$og_desc     = $description;
		$og_url      = get_permalink( $post_id );
		$og_type     = is_singular( 'post' ) ? 'article' : 'website';

		if ( has_post_thumbnail( $post_id ) ) {
			$src = wp_get_attachment_image_src( get_post_thumbnail_id( $post_id ), 'full' );
			if ( $src ) {
				$og_image = $src[0];
				$og_w     = (int) $src[1];
				$og_h     = (int) $src[2];
				$alt      = get_post_meta( get_post_thumbnail_id( $post_id ), '_wp_attachment_image_alt', true );
				if ( $alt ) {
					$og_alt = $alt;
				}
			}
		}
	} else {
		$description = get_the_archive_description();
		$description = $description ? wp_strip_all_tags( $description ) : dcs_opt( 'seo_meta_description' );
		$og_title    = wp_get_document_title();
		$og_desc     = $description;
		$og_url      = home_url( add_query_arg( array() ) );
		$og_type     = 'website';
	}

	if ( $description ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( wp_trim_words( $description, 36, '' ) ) );
	}
	if ( is_front_page() && ! is_singular() ) {
		printf( '<link rel="canonical" href="%s">' . "\n", esc_url( home_url( '/' ) ) );
	}
	printf( '<meta property="og:type" content="%s">' . "\n", esc_attr( $og_type ) );
	printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( $site_name ) );
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $og_title ) );
	printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $og_desc ) );
	printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $og_url ) );
	if ( $og_image ) {
		printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $og_image ) );
		printf( '<meta property="og:image:width" content="%d">' . "\n", absint( $og_w ) );
		printf( '<meta property="og:image:height" content="%d">' . "\n", absint( $og_h ) );
		printf( '<meta property="og:image:alt" content="%s">' . "\n", esc_attr( $og_alt ) );
	}
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
}
add_action( 'wp_head', 'dcs_output_seo_meta', 3 );

/**
 * Output GeneralContractor Schema.org JSON-LD structured data on the front page.
 */
function dcs_output_json_ld() {
	if ( ! dcs_opt( 'seo_enable_schema' ) || ! is_front_page() ) {
		return;
	}

	$hero    = dcs_hero_image();
	$same_as = array_map(
		static function ( $item ) {
			return $item['url'];
		},
		dcs_get_social_links( true )
	);

	$street = trim( dcs_opt( 'address_line1' ) . ', ' . dcs_opt( 'address_line2' ), ', ' );
	$naics  = array_map(
		static function ( $item ) {
			return $item['code'];
		},
		dcs_get_naics_codes()
	);

	$schema = array(
		'@context'     => 'https://schema.org',
		'@type'        => 'GeneralContractor',
		'name'         => dcs_opt( 'company_legal' ),
		'slogan'       => dcs_opt( 'tagline' ),
		'description'  => dcs_opt( 'seo_meta_description' ),
		'foundingDate' => '2010-12-10',
		'url'          => home_url( '/' ),
		'logo'         => dcs_logo_url(),
		'image'        => $hero['url'],
		'telephone'    => dcs_opt( 'phone_schema' ),
		'email'        => dcs_opt( 'email_info' ),
		'naics'        => implode( ', ', $naics ),
		'founder'      => array(
			'@type'     => 'Person',
			'name'      => dcs_opt( 'founder_name' ),
			'jobTitle'  => dcs_opt( 'founder_job_title' ),
			'alumniOf'  => array(
				array(
					'@type' => 'CollegeOrUniversity',
					'name'  => 'Jackson State University',
				),
				array(
					'@type' => 'CollegeOrUniversity',
					'name'  => 'Eastern Michigan University',
				),
			),
		),
		'address'      => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => $street,
			'addressLocality' => dcs_opt( 'address_city' ),
			'addressRegion'   => dcs_opt( 'address_state' ),
			'postalCode'      => dcs_opt( 'address_zip' ),
			'addressCountry'  => 'US',
		),
		'areaServed'   => array(
			array( '@type' => 'City', 'name' => 'Detroit, MI' ),
			array( '@type' => 'AdministrativeArea', 'name' => 'Wayne County, MI' ),
			array( '@type' => 'AdministrativeArea', 'name' => 'Oakland County, MI' ),
			array( '@type' => 'AdministrativeArea', 'name' => 'Macomb County, MI' ),
		),
		'award'        => array(
			'Detroit Hustle Awards Winner — Detroit Historical Society',
			'Pro Remodeler Forty Under 40 Honoree',
			'NEIdeas 2018 $10K Challenge Winner',
			'Yahoo Finance Top Real Estate Entrepreneurs to Know (2020)',
		),
		'knowsAbout'   => array(
			'Residential Renovations & Rehabs',
			'General Contracting',
			'SIP New Construction',
			'BPI Energy Efficiency Retrofits',
			'FHA 203(k) Renovation Loan Consulting',
			'HUD & Section 8 HQS Compliance',
			'HVAC, Electrical & Plumbing',
			'Construction Management',
		),
		'sameAs'       => array_values( $same_as ),
	);

	/**
	 * Filter the GeneralContractor JSON-LD payload.
	 *
	 * @param array<string, mixed> $schema Schema data.
	 */
	$schema = apply_filters( 'dcs_json_ld_schema', $schema );

	printf(
		'<script type="application/ld+json">%s</script>' . "\n",
		wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT )
	);

	// Emit FAQPage structured data when the FAQ section is active.
	if ( dcs_opt( 'faq_enable' ) ) {
		$faqs = dcs_get_faqs();
		if ( ! empty( $faqs ) ) {
			$entities = array();
			foreach ( $faqs as $faq ) {
				$entities[] = array(
					'@type'          => 'Question',
					'name'           => $faq['q'],
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => $faq['a'],
					),
				);
			}
			$faq_schema = array(
				'@context'   => 'https://schema.org',
				'@type'      => 'FAQPage',
				'mainEntity' => $entities,
			);
			printf(
				'<script type="application/ld+json">%s</script>' . "\n",
				wp_json_encode( $faq_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT )
			);
		}
	}
}
add_action( 'wp_head', 'dcs_output_json_ld', 6 );
