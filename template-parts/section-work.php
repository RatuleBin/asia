<?php
/**
 * 02 / Selected Work section (populated from dcs_project CPT or defaults).
 *
 * @package Denson_Construction
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$projects = array_values(
	array_filter(
		dcs_get_projects(),
		static function ( $proj ) {
			return ! empty( $proj['show_in_grid'] );
		}
	)
);
?>
<!-- ================= 02 / SELECTED WORK ================= -->
<section class="section section--warm" id="work" aria-labelledby="workTitle">
	<div class="container">
		<div class="section-head reveal">
			<p class="eyebrow"><?php echo esc_html( dcs_opt( 'work_eyebrow' ) ); ?></p>
			<div class="section-head__row">
				<h2 class="h2" id="workTitle"><?php echo esc_html( dcs_opt( 'work_title' ) ); ?></h2>
				<p class="section-head__lede"><?php echo esc_html( dcs_opt( 'work_lede' ) ); ?></p>
			</div>
		</div>

		<div class="work-grid">
			<?php foreach ( $projects as $proj ) :
				$photo_count = count( $proj['images'] );
				$badge_text  = sprintf(
					/* translators: 1: photo count, 2: badge suffix */
					__( '%1$d photos · %2$s', 'denson-construction' ),
					$photo_count,
					$proj['badge_label']
				);
				?>
				<button
					class="work-card reveal"
					type="button"
					data-gallery="<?php echo esc_attr( $proj['slug'] ); ?>"
					aria-label="<?php echo esc_attr( sprintf( __( 'View %s project gallery', 'denson-construction' ), $proj['title'] ) ); ?>"
				>
					<div class="work-card__media">
						<?php if ( ! empty( $proj['cover'] ) ) : ?>
							<img
								src="<?php echo esc_url( $proj['cover'] ); ?>"
								alt="<?php echo esc_attr( $proj['cover_alt'] ); ?>"
								width="1600"
								height="1067"
								loading="lazy"
							>
						<?php endif; ?>
						<span class="work-card__badge"><?php echo esc_html( $badge_text ); ?></span>
					</div>
					<p class="work-card__meta">
						<?php echo esc_html( $proj['type'] ); ?> &nbsp;/&nbsp; <?php echo esc_html( $proj['location'] ); ?>
					</p>
					<h3 class="work-card__title">
						<?php echo esc_html( $proj['title'] ); ?> <span class="arrow" aria-hidden="true">&#8599;</span>
					</h3>
				</button>
			<?php endforeach; ?>
		</div>

		<div class="section-cta reveal">
			<p><?php echo esc_html( dcs_opt( 'work_cta_text' ) ); ?></p>
			<a class="link-arrow" href="<?php echo esc_url( dcs_anchor_url( 'contact' ) ); ?>" data-project-type="<?php echo esc_attr( dcs_opt( 'work_cta_type' ) ); ?>">
				<?php echo esc_html( dcs_opt( 'work_cta_label' ) ); ?> <span class="arrow" aria-hidden="true">&#8599;</span>
			</a>
		</div>
	</div>
</section>
