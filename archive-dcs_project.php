<?php
/**
 * Projects portfolio archive template (/projects/).
 *
 * @package Denson_Construction
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$projects = dcs_get_projects();
?>
<section class="page-hero">
	<div class="container">
		<p class="eyebrow"><?php echo esc_html( dcs_opt( 'work_eyebrow' ) ); ?></p>
		<h1 class="h2"><?php echo esc_html( dcs_opt( 'work_title' ) ); ?></h1>
		<p class="page-hero__lede"><?php echo esc_html( dcs_opt( 'work_lede' ) ); ?></p>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="work-grid work-grid--archive">
			<?php foreach ( $projects as $proj ) :
				$badge_text = sprintf(
					/* translators: 1: photo count, 2: badge suffix */
					__( '%1$d photos · %2$s', 'denson-construction' ),
					count( $proj['images'] ),
					$proj['badge_label']
				);
				?>
				<a class="work-card" href="<?php echo esc_url( $proj['permalink'] ); ?>">
					<div class="work-card__media">
						<?php if ( ! empty( $proj['cover'] ) ) : ?>
							<img src="<?php echo esc_url( $proj['cover'] ); ?>" alt="<?php echo esc_attr( $proj['cover_alt'] ); ?>" width="1600" height="1067" loading="lazy">
						<?php endif; ?>
						<span class="work-card__badge"><?php echo esc_html( $badge_text ); ?></span>
					</div>
					<div class="work-card__body">
						<p class="work-card__meta"><?php echo esc_html( $proj['type'] ); ?> &nbsp;/&nbsp; <?php echo esc_html( $proj['location'] ); ?></p>
						<h2 class="work-card__title">
							<span><?php echo esc_html( $proj['title'] ); ?></span>
							<span class="arrow-circle" aria-hidden="true"><span class="arrow">&#8599;</span></span>
						</h2>
					</div>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php
get_template_part( 'template-parts/section-contact' );
get_footer();
