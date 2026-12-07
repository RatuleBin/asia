<?php
/**
 * 02 / Selected Work section:
 * - Interactive matched-angle Before & After comparison slider (3 real Detroit pairs)
 * - Project gallery cards (populated from dcs_project CPT)
 * - Featured Harrison St. / North Corktown SIP ground-up showcase strip
 *
 * @package Denson_Construction
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$all_projects = dcs_get_projects();
$projects     = array_values(
	array_filter(
		$all_projects,
		static function ( $proj ) {
			return ! empty( $proj['show_in_grid'] );
		}
	)
);

$slider_enabled    = (bool) dcs_opt( 'work_slider_enable' );
$ba_pairs          = dcs_get_before_after_pairs();
$first_pair        = ! empty( $ba_pairs ) ? $ba_pairs[0] : null;
$spotlight_enabled = (bool) dcs_opt( 'work_spotlight_enable' ) && isset( $all_projects['harrison'] );
$harrison          = $spotlight_enabled ? $all_projects['harrison'] : null;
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


		<?php if ( $slider_enabled && $first_pair ) : ?>
			<div class="ba-showcase reveal" id="baShowcase">
				<div class="ba-showcase__bar">
					<div class="ba-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Select Detroit transformation', 'denson-construction' ); ?>">
						<?php foreach ( $ba_pairs as $idx => $pair ) : ?>
							<button
								class="ba-tab<?php echo 0 === $idx ? ' is-active' : ''; ?>"
								type="button"
								role="tab"
								aria-selected="<?php echo 0 === $idx ? 'true' : 'false'; ?>"
								data-ba-index="<?php echo esc_attr( (string) $idx ); ?>"
							>
								<?php echo esc_html( $pair['label'] ); ?>
							</button>
						<?php endforeach; ?>
					</div>
					<div class="ba-showcase__tools">
						<span class="ba-hint" aria-hidden="true">
							<svg width="13" height="13"><use href="#i-arrows-h"/></svg>
							<span><?php esc_html_e( 'Drag to compare', 'denson-construction' ); ?></span>
						</span>
						<button
							class="ba-sweep-btn"
							type="button"
							id="baSweepBtn"
							aria-pressed="false"
						>
							<svg width="12" height="12" class="icon-play" aria-hidden="true"><use href="#i-play"/></svg>
							<svg width="12" height="12" class="icon-pause" aria-hidden="true"><use href="#i-pause"/></svg>
							<span><?php esc_html_e( 'Auto-compare', 'denson-construction' ); ?></span>
						</button>
					</div>
				</div>

				<div class="ba-stage" id="baStage" style="--ba-pos: <?php echo esc_attr( (string) $first_pair['start_pct'] ); ?>%;">
					<img
						class="ba-stage__img ba-stage__img--after"
						id="baAfterImg"
						src="<?php echo esc_url( $first_pair['after_src'] ); ?>"
						alt="<?php echo esc_attr( $first_pair['after_alt'] ); ?>"
						width="1600"
						height="1067"
						loading="lazy"
					>
					<div class="ba-stage__before-wrap" id="baBeforeWrap">
						<img
							class="ba-stage__img ba-stage__img--before"
							id="baBeforeImg"
							src="<?php echo esc_url( $first_pair['before_src'] ); ?>"
							alt="<?php echo esc_attr( $first_pair['before_alt'] ); ?>"
							width="1600"
							height="1067"
							loading="lazy"
						>
					</div>

					<span class="ba-label ba-label--before" id="baBeforeLabel"><?php echo esc_html( $first_pair['before_label'] ); ?></span>
					<span class="ba-label ba-label--after" id="baAfterLabel"><?php echo esc_html( $first_pair['after_label'] ); ?></span>

					<div class="ba-divider" aria-hidden="true">
						<span class="ba-handle">
							<svg width="18" height="18"><use href="#i-arrows-h"/></svg>
						</span>
					</div>

					<input
						class="ba-range"
						id="baRange"
						type="range"
						min="2"
						max="98"
						value="<?php echo esc_attr( (string) $first_pair['start_pct'] ); ?>"
						aria-label="<?php esc_attr_e( 'Drag to compare before and after renovation photo', 'denson-construction' ); ?>"
					>
				</div>

				<div class="ba-showcase__foot">
					<div>
						<h3 class="ba-showcase__title" id="baTitle"><?php echo esc_html( $first_pair['title'] ); ?></h3>
						<p class="ba-showcase__scope" id="baScope"><?php echo esc_html( $first_pair['scope'] ); ?></p>
					</div>
					<button
						class="btn btn--light btn--sm"
						type="button"
						id="baOpenGallery"
						data-gallery="<?php echo esc_attr( $first_pair['gallery_slug'] ); ?>"
					>
						<?php esc_html_e( 'Open full photo gallery', 'denson-construction' ); ?> <span class="arrow" aria-hidden="true">&#8599;</span>
					</button>
				</div>
			</div>
		<?php endif; ?>

		<div class="work-grid">
			<?php foreach ( $projects as $idx => $proj ) :
				$photo_count = count( $proj['images'] );
				$badge_text  = sprintf(
					/* translators: 1: photo count, 2: badge suffix */
					__( '%1$d photos · %2$s', 'denson-construction' ),
					$photo_count,
					$proj['badge_label']
				);
				?>
				<a
					class="work-card reveal"
					style="--reveal-delay: <?php echo esc_attr( (string) ( $idx * 85 ) ); ?>ms;"
					href="<?php echo esc_url( $proj['permalink'] ); ?>"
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
					<div class="work-card__body">
						<p class="work-card__meta">
							<?php echo esc_html( $proj['type'] ); ?> &nbsp;/&nbsp; <?php echo esc_html( $proj['location'] ); ?>
						</p>
						<h3 class="work-card__title">
							<span><?php echo esc_html( $proj['title'] ); ?></span>
							<span class="arrow-circle" aria-hidden="true"><span class="arrow">&#8599;</span></span>
						</h3>
					</div>
				</a>
			<?php endforeach; ?>
		</div>

		<div class="capability-link reveal">
			<a class="link-arrow" href="<?php echo esc_url( get_post_type_archive_link( 'dcs_project' ) ); ?>"><?php esc_html_e( 'Explore the project journals', 'denson-construction' ); ?> <span aria-hidden="true">&#8599;</span></a>
			<span><?php esc_html_e( 'Real Detroit properties. Before, during and after.', 'denson-construction' ); ?></span>
		</div>
		<?php if ( $harrison ) :
			$harrison_count = count( $harrison['images'] );
			$frames         = array(
				array(
					'stage' => __( '01 · Framing', 'denson-construction' ),
					'src'   => dcs_asset_url( 'assets/img/work/harrison-new-construction-detroit-1.webp' ),
					'alt'   => __( 'Interior wood framing inside Harrison St. new construction in Detroit', 'denson-construction' ),
					'index' => 1,
				),
				array(
					'stage' => __( '02 · ZIP Envelope', 'denson-construction' ),
					'src'   => dcs_asset_url( 'assets/img/work/harrison-new-construction-detroit-11.webp' ),
					'alt'   => __( 'Harrison St. exterior sealed in green ZIP System sheathing', 'denson-construction' ),
					'index' => 11,
				),
				array(
					'stage' => __( '03 · Finished', 'denson-construction' ),
					'src'   => dcs_asset_url( 'assets/img/hero-harrison.webp' ),
					'alt'   => __( 'Completed Harrison St. modern black-clad home with glass rooftop deck', 'denson-construction' ),
					'index' => 0,
				),
			);
			?>
			<div class="build-spotlight build-spotlight--dark reveal">
				<div class="build-spotlight__copy">
					<p class="eyebrow"><?php echo esc_html( dcs_opt( 'work_spotlight_eyebrow' ) ); ?></p>
					<h3 class="build-spotlight__title"><?php echo esc_html( dcs_opt( 'work_spotlight_title' ) ); ?></h3>
					<p class="build-spotlight__desc"><?php echo esc_html( dcs_opt( 'work_spotlight_desc' ) ); ?></p>
					<button
						class="btn btn--ghost-dark btn--sm"
						type="button"
						data-gallery="harrison"
					>
						<?php
						echo esc_html(
							sprintf(
								/* translators: %d: number of Harrison St. photos */
								__( 'Explore all %d build photos', 'denson-construction' ),
								$harrison_count
							)
						);
						?>
						<span class="arrow" aria-hidden="true">&#8599;</span>
					</button>
				</div>
				<div class="build-spotlight__strip">
					<?php foreach ( $frames as $fr ) : ?>
						<button
							class="spotlight-frame"
							type="button"
							data-gallery="harrison"
							data-gallery-index="<?php echo esc_attr( (string) $fr['index'] ); ?>"
							aria-label="<?php echo esc_attr( sprintf( __( 'Open Harrison St. gallery at %s', 'denson-construction' ), $fr['stage'] ) ); ?>"
						>
							<img src="<?php echo esc_url( $fr['src'] ); ?>" alt="<?php echo esc_attr( $fr['alt'] ); ?>" width="640" height="427" loading="lazy">
							<span><?php echo esc_html( $fr['stage'] ); ?></span>
						</button>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>

		<div class="section-cta reveal">
			<p><?php echo esc_html( dcs_opt( 'work_cta_text' ) ); ?></p>
			<a class="link-arrow" href="<?php echo esc_url( dcs_anchor_url( 'contact' ) ); ?>" data-project-type="<?php echo esc_attr( dcs_opt( 'work_cta_type' ) ); ?>">
				<?php echo esc_html( dcs_opt( 'work_cta_label' ) ); ?> <span class="arrow" aria-hidden="true">&#8599;</span>
			</a>
		</div>
		<details class="project-film-disclosure">
			<summary><?php esc_html_e( 'A closer look: watch the 12-second project photo film', 'denson-construction' ); ?><span aria-hidden="true">＋</span></summary>
			<?php get_template_part( 'template-parts/motion-project-film' ); ?>
		</details>

	</div>
</section>
