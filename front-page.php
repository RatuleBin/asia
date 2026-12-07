<?php
/**
 * Front page template rendering all Denson homepage sections.
 * Works out of the box with both "Your latest posts" and a Static Front Page.
 *
 * @package Denson_Construction
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

get_template_part( 'template-parts/section-hero' );
get_template_part( 'template-parts/section-credentials' );
get_template_part( 'template-parts/section-pathways' );
get_template_part( 'template-parts/section-work' );
get_template_part( 'template-parts/section-services' );
get_template_part( 'template-parts/section-process' );
get_template_part( 'template-parts/section-audience' );
get_template_part( 'template-parts/section-about' );
get_template_part( 'template-parts/section-invest' );
get_template_part( 'template-parts/section-media' );
get_template_part( 'template-parts/section-faq' );

if ( dcs_opt( 'front_show_page_content' ) && 'page' === get_option( 'show_on_front' ) ) {
	while ( have_posts() ) {
		the_post();
		$raw = trim( get_the_content() );
		if ( '' !== $raw ) {
			echo '<section class="section"><div class="container entry-content">';
			the_content();
			echo '</div></section>';
		}
	}
}

get_template_part( 'template-parts/section-contact' );

get_footer();
