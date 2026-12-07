<?php
/**
 * Homepage Hero section.
 *
 * @package Denson_Construction
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hero          = dcs_hero_image();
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
				<p class="eyebrow"><?php echo esc_html( dcs_opt( 'hero_eyebrow' ) ); ?></p>
				<h1 id="heroTitle">
					<?php echo esc_html( dcs_opt( 'hero_title_line1' ) ); ?><br><?php echo esc_html( dcs_opt( 'hero_title_line2' ) ); ?>
				</h1>
				<p class="hero__tagline"><?php echo esc_html( dcs_opt( 'tagline' ) ); ?></p>
				<p class="hero__lede"><?php echo esc_html( dcs_opt( 'hero_lede' ) ); ?></p>
				<div class="hero__actions">
					<a class="btn btn--primary" href="<?php echo esc_url( dcs_opt( 'booking_url' ) ); ?>" target="_blank" rel="noopener">
						<?php echo esc_html( dcs_opt( 'hero_primary_label' ) ); ?> <span class="arrow" aria-hidden="true">&#8599;</span>
					</a>
					<a class="btn btn--light" href="<?php echo esc_url( $secondary_url ); ?>">
						<?php echo esc_html( dcs_opt( 'hero_secondary_label' ) ); ?> <span class="arrow" aria-hidden="true">&#8599;</span>
					</a>
				</div>
				<p class="hero__license">
					<span><?php echo esc_html( dcs_opt( 'license_short' ) ); ?></span>
					<span class="dot" aria-hidden="true"></span>
					<span><?php echo esc_html( dcs_opt( 'area_served' ) ); ?></span>
				</p>
			</div>

			<div class="hero__media">
				<img
					src="<?php echo esc_url( $hero['url'] ); ?>"
					alt="<?php echo esc_attr( $hero['alt'] ); ?>"
					width="<?php echo esc_attr( (string) $hero['width'] ); ?>"
					height="<?php echo esc_attr( (string) $hero['height'] ); ?>"
					fetchpriority="high"
				>
			</div>
		</div>

		<div class="hero__caption">
			<span><?php echo esc_html( dcs_opt( 'hero_caption' ) ); ?></span>
			<button class="hero__project-link" type="button" data-gallery="<?php echo esc_attr( dcs_opt( 'hero_project_slug' ) ); ?>">
				<?php echo esc_html( dcs_opt( 'hero_project_label' ) ); ?> &nbsp;/&nbsp; <?php echo esc_html( dcs_opt( 'hero_project_type' ) ); ?> <span class="arrow" aria-hidden="true">&#8599;</span>
			</button>
		</div>
	</div>
</section>
