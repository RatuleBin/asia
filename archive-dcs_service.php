<?php
/**
 * Services directory archive template (/services/).
 *
 * @package Denson_Construction
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$services = dcs_get_services();
?>
<section class="page-hero">
	<div class="container">
		<p class="eyebrow"><?php echo esc_html( dcs_opt( 'services_eyebrow' ) ); ?></p>
		<h1 class="h2"><?php echo esc_html( dcs_opt( 'services_title' ) ); ?></h1>
		<p class="page-hero__lede"><?php echo esc_html( dcs_opt( 'services_lede' ) ); ?></p>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="services-grid services-grid--archive">
			<?php foreach ( $services as $svc ) : ?>
				<a class="service-card" href="<?php echo esc_url( $svc['permalink'] ); ?>">
					<div class="service-card__media">
						<?php if ( ! empty( $svc['img'] ) ) : ?>
							<img src="<?php echo esc_url( $svc['img'] ); ?>" alt="<?php echo esc_attr( $svc['alt'] ); ?>" width="900" height="600" loading="lazy">
						<?php endif; ?>
						<span class="service-card__index" aria-hidden="true"><?php echo esc_html( $svc['num'] ); ?></span>
						<span class="service-card__peek" aria-hidden="true"><?php esc_html_e( 'View details', 'denson-construction' ); ?> &#8599;</span>
					</div>
					<div class="service-card__body">
						<h2 class="service-card__title">
							<span><?php echo esc_html( $svc['title'] ); ?></span>
							<span class="arrow-circle" aria-hidden="true"><span class="arrow">&#8599;</span></span>
						</h2>
						<p class="service-card__desc"><?php echo esc_html( $svc['short_desc'] ); ?></p>
					</div>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php
get_template_part( 'template-parts/section-contact' );
get_footer();
