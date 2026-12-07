<?php
/**
 * Homepage hero with an original animated architectural illustration.
 *
 * @package Denson_Construction
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$secondary_url = dcs_opt( 'hero_secondary_url' );
if ( '#' === substr( (string) $secondary_url, 0, 1 ) ) {
	$secondary_url = dcs_anchor_url( $secondary_url );
}
?>
<!-- ================= HERO ================= -->
<section class="hero" aria-labelledby="heroTitle">
	<div class="container">
		<div class="hero__grid">
			<div class="hero__story">
				<p class="eyebrow hero-enter hero-enter--1"><?php echo esc_html( dcs_opt( 'hero_eyebrow' ) ); ?></p>
				<h1 id="heroTitle" class="hero-enter hero-enter--2">
					<?php echo esc_html( dcs_opt( 'hero_title_line1' ) ); ?><br><span class="hero__title-accent"><?php echo esc_html( dcs_opt( 'hero_title_line2' ) ); ?></span>
				</h1>
				<p class="hero__tagline hero-enter hero-enter--3"><?php echo esc_html( dcs_opt( 'tagline' ) ); ?></p>
				<p class="hero__lede hero-enter hero-enter--4"><?php echo esc_html( dcs_opt( 'hero_lede' ) ); ?></p>
				<div class="hero__actions hero-enter hero-enter--5">
					<a class="btn btn--primary" href="<?php echo esc_url( dcs_anchor_url( 'contact' ) ); ?>">
						<?php echo esc_html( dcs_opt( 'hero_primary_label' ) ); ?> <span class="arrow" aria-hidden="true">&#8599;</span>
					</a>
					<a class="btn btn--light" href="<?php echo esc_url( $secondary_url ); ?>">
						<?php echo esc_html( dcs_opt( 'hero_secondary_label' ) ); ?> <span class="arrow" aria-hidden="true">&#8599;</span>
					</a>
				</div>
				<p class="hero__next-step hero-enter hero-enter--6"><?php esc_html_e( 'Have a property, but no plans yet?', 'denson-construction' ); ?> <a href="<?php echo esc_url( dcs_opt( 'booking_url' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Book a walkthrough', 'denson-construction' ); ?> &#8599;</a></p>
				<div class="hero__license hero-enter hero-enter--6">
					<span class="hero__trust-item">
						<svg width="13" height="13" aria-hidden="true"><use href="#i-shield"/></svg>
						<span><?php echo esc_html( dcs_opt( 'license_short' ) ); ?></span>
					</span>
					<span class="hero__trust-item">
						<svg width="13" height="13" aria-hidden="true"><use href="#i-map-pin"/></svg>
						<span><?php echo esc_html( dcs_opt( 'area_served' ) ); ?></span>
					</span>
				</div>
			</div>

			<?php get_template_part( 'template-parts/hero-build-scene' ); ?>
		</div>

		<div class="hero__caption"><span><?php esc_html_e( 'Thoughtfully planned. Carefully built. Detroit proud.', 'denson-construction' ); ?></span><a href="<?php echo esc_url( dcs_anchor_url( 'work' ) ); ?>"><?php esc_html_e( 'Explore our real projects ↗', 'denson-construction' ); ?></a></div>
	</div>
</section>
