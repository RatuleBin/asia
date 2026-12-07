<?php
/**
 * 01 / Services section (populated from dcs_service CPT or defaults).
 *
 * @package Denson_Construction
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$services = dcs_get_services();
// Give all seven services the current site's image-led treatment.
$featured = array_values( $services );
$compact  = array();
?>
<!-- ================= 01 / SERVICES ================= -->
<section class="section" id="services" aria-labelledby="servicesTitle">
	<div class="container">
		<div class="section-head reveal">
			<p class="eyebrow"><?php echo esc_html( dcs_opt( 'services_eyebrow' ) ); ?></p>
			<div class="section-head__row">
				<h2 class="h2" id="servicesTitle"><?php echo esc_html( dcs_opt( 'services_title' ) ); ?></h2>
				<p class="section-head__lede"><?php echo esc_html( dcs_opt( 'services_lede' ) ); ?></p>
			</div>
		</div>

		<?php if ( ! empty( $featured ) ) : ?>
			<div class="services-grid">
				<?php foreach ( $featured as $idx => $svc ) : ?>
					<a
						class="service-card reveal"
						style="--reveal-delay: <?php echo esc_attr( (string) ( $idx * 80 ) ); ?>ms;"
						href="<?php echo esc_url( $svc['permalink'] ); ?>"
						data-service="<?php echo esc_attr( $svc['slug'] ); ?>"
					>
						<div class="service-card__media">
							<?php if ( ! empty( $svc['img'] ) ) : ?>
								<img
									src="<?php echo esc_url( $svc['img'] ); ?>"
									alt="<?php echo esc_attr( $svc['alt'] ); ?>"
									width="900"
									height="600"
									loading="lazy"
								>
							<?php endif; ?>
							<span class="service-card__index" aria-hidden="true"><?php echo esc_html( $svc['num'] ); ?></span>
							<span class="service-card__peek" aria-hidden="true"><?php esc_html_e( 'View scope', 'denson-construction' ); ?> &#8599;</span>
							<div class="service-card__reverse" aria-hidden="true"><span><?php echo esc_html( $svc['num'] ); ?> / Denson Construction</span><strong><?php echo esc_html( $svc['title'] ); ?></strong><p><?php echo esc_html( $svc['short_desc'] ); ?></p><span><?php esc_html_e( 'Explore this service ↗', 'denson-construction' ); ?></span></div>
						</div>
						<div class="service-card__body">
							<h3 class="service-card__title">
								<span><?php echo esc_html( $svc['title'] ); ?></span>
								<span class="arrow-circle" aria-hidden="true"><span class="arrow">&#8599;</span></span>
							</h3>
							<p class="service-card__desc"><?php echo esc_html( $svc['short_desc'] ); ?></p>
						</div>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $compact ) ) : ?>
			<div class="services-subgrid">
				<?php foreach ( $compact as $idx => $svc ) : ?>
					<a
						class="mini-service reveal"
						style="--reveal-delay: <?php echo esc_attr( (string) ( $idx * 65 ) ); ?>ms;"
						href="<?php echo esc_url( $svc['permalink'] ); ?>"
						data-service="<?php echo esc_attr( $svc['slug'] ); ?>"
					>
						<span class="mini-service__top">
							<span class="mini-service__num"><?php echo esc_html( $svc['num'] ); ?></span>
							<span class="mini-service__arrow" aria-hidden="true">&#8599;</span>
						</span>
						<span class="mini-service__title"><?php echo esc_html( $svc['title'] ); ?></span>
						<span class="mini-service__desc"><?php echo esc_html( $svc['short_desc'] ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<div class="capability-link reveal"><a class="link-arrow" href="<?php echo esc_url( get_post_type_archive_link( 'dcs_service' ) ); ?>"><?php esc_html_e( 'Explore all services in detail', 'denson-construction' ); ?> <span aria-hidden="true">&#8599;</span></a><span><?php esc_html_e( 'Scope. Capabilities. Your next step.', 'denson-construction' ); ?></span></div>
		<div class="section-cta reveal">
			<p><?php echo esc_html( dcs_opt( 'services_cta_text' ) ); ?></p>
			<a class="link-arrow" href="<?php echo esc_url( dcs_opt( 'booking_url' ) ); ?>" target="_blank" rel="noopener">
				<?php echo esc_html( dcs_opt( 'services_cta_label' ) ); ?> <span class="arrow" aria-hidden="true">&#8599;</span>
			</a>
		</div>
	</div>
</section>
