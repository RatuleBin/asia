<?php
/**
 * Single Service SEO landing page template (/services/{slug}/).
 *
 * @package Denson_Construction
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$all_services = dcs_get_services();

while ( have_posts() ) :
	the_post();
	$post_id = get_the_ID();
	$current = null;
	foreach ( $all_services as $s ) {
		if ( (int) $s['id'] === (int) $post_id ) {
			$current = $s;
			break;
		}
	}
	$num       = $current ? $current['num'] : '';
	$img       = $current ? $current['img'] : '';
	$alt       = $current ? $current['alt'] : get_the_title();
	$form_type = $current ? $current['form_type'] : 'General contracting';
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
		<header class="page-hero">
			<div class="container">
				<p class="eyebrow">
					<a href="<?php echo esc_url( get_post_type_archive_link( 'dcs_service' ) ); ?>"><?php esc_html_e( 'Services', 'denson-construction' ); ?></a>
					<?php if ( $num ) : ?>
						&nbsp;/&nbsp; <?php echo esc_html( $num ); ?>
					<?php endif; ?>
				</p>
				<h1 class="h2"><?php the_title(); ?></h1>
				<?php if ( $current && ! empty( $current['short_desc'] ) ) : ?>
					<p class="page-hero__lede"><?php echo esc_html( $current['short_desc'] ); ?></p>
				<?php endif; ?>
				<div class="hero__actions" style="margin-top:24px;">
					<a class="btn btn--primary" href="<?php echo esc_url( dcs_opt( 'booking_url' ) ); ?>" target="_blank" rel="noopener">
						<?php esc_html_e( 'Schedule an estimate', 'denson-construction' ); ?> <span class="arrow" aria-hidden="true">&#8599;</span>
					</a>
					<a class="btn btn--light" href="#contact" data-project-type="<?php echo esc_attr( $form_type ); ?>">
						<?php esc_html_e( 'Send plans for review', 'denson-construction' ); ?> <span class="arrow" aria-hidden="true">&#8599;</span>
					</a>
				</div>
			</div>
		</header>

		<section class="section">
			<div class="container service-detail">
				<div class="service-detail__story">
				<?php if ( $img ) : ?>
					<figure class="page-featured-media">
						<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $alt ); ?>" width="900" height="600">
					</figure>
				<?php endif; ?>

				<div class="entry-content">
					<?php the_content(); ?>
				</div>
				</div>
				<aside class="service-brief" aria-labelledby="serviceBriefTitle">
					<p class="eyebrow"><?php esc_html_e( 'Your next step', 'denson-construction' ); ?></p>
					<h2 id="serviceBriefTitle"><?php esc_html_e( 'A clear scope comes first.', 'denson-construction' ); ?></h2>
					<p><?php esc_html_e( 'Tell us where the property is, what you want to change and your target timeline. Share drawings or photos if you have them.', 'denson-construction' ); ?></p>
					<ol>
						<li><?php esc_html_e( 'Share your project details', 'denson-construction' ); ?></li>
						<li><?php esc_html_e( 'Discuss a walkthrough and scope', 'denson-construction' ); ?></li>
						<li><?php esc_html_e( 'Review an itemized written quote', 'denson-construction' ); ?></li>
					</ol>
					<a class="btn btn--primary" href="#contact" data-project-type="<?php echo esc_attr( $form_type ); ?>"><?php esc_html_e( 'Discuss this service', 'denson-construction' ); ?> <span aria-hidden="true">&#8599;</span></a>
					<p class="booking-note"><?php esc_html_e( 'Walkthroughs and consultations are paid appointments. Pricing and terms are available on Square.', 'denson-construction' ); ?></p>
					<a class="link-arrow" href="<?php echo esc_url( dcs_capability_pdf_url() ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Capability statement', 'denson-construction' ); ?> &darr;</a>
				</aside>
			</div>
		</section>

		<section class="section section--warm">
			<div class="container">
				<div class="section-head">
					<p class="eyebrow"><?php esc_html_e( 'Explore more capabilities', 'denson-construction' ); ?></p>
					<h2 class="h2"><?php esc_html_e( 'Other services', 'denson-construction' ); ?></h2>
				</div>
				<div class="services-subgrid">
					<?php foreach ( $all_services as $s ) :
						if ( (int) $s['id'] === (int) $post_id ) {
							continue;
						}
						?>
						<a class="mini-service" href="<?php echo esc_url( $s['permalink'] ); ?>">
							<span class="mini-service__top">
								<span class="mini-service__num"><?php echo esc_html( $s['num'] ); ?></span>
								<span class="mini-service__arrow" aria-hidden="true">&#8599;</span>
							</span>
							<span class="mini-service__title"><?php echo esc_html( $s['title'] ); ?></span>
							<span class="mini-service__desc"><?php echo esc_html( $s['short_desc'] ); ?></span>
						</a>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	</article>
	<?php
endwhile;

get_template_part( 'template-parts/section-contact' );

get_footer();
