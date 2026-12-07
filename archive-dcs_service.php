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
					</div>
					<p class="work-card__meta"><?php echo esc_html( $svc['num'] ); ?></p>
					<h2 class="service-card__title"><?php echo esc_html( $svc['title'] ); ?> <span class="arrow" aria-hidden="true">&#8599;</span></h2>
					<p class="service-card__desc"><?php echo esc_html( $svc['short_desc'] ); ?></p>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php
get_template_part( 'template-parts/section-contact' );
get_footer();
