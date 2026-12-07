<?php
/**
 * Homepage Hero section with optional Detroit Build Reel (steady crossfade).
 *
 * @package Denson_Construction
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hero          = dcs_hero_image();
$reel_enabled  = (bool) dcs_opt( 'hero_reel_enable' );
$reel_slides   = dcs_get_hero_reel();
$badge_num     = trim( (string) dcs_opt( 'hero_badge_num' ) );
$badge_label   = trim( (string) dcs_opt( 'hero_badge_label' ) );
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

			<div
				class="hero__media<?php echo $reel_enabled ? ' hero-reel' : ''; ?> hero-enter hero-enter--media"
				<?php if ( $reel_enabled ) : ?>
					id="heroReel"
					role="region"
					aria-roledescription="<?php esc_attr_e( 'carousel', 'denson-construction' ); ?>"
					aria-label="<?php esc_attr_e( 'Detroit project build reel', 'denson-construction' ); ?>"
				<?php endif; ?>
			>
				<?php if ( $reel_enabled && ! empty( $reel_slides ) ) : ?>
					<div class="hero-reel__stage">
						<?php foreach ( $reel_slides as $idx => $slide ) : ?>
							<div
								class="hero-reel__slide<?php echo 0 === $idx ? ' is-active' : ''; ?>"
								data-slide-index="<?php echo esc_attr( (string) $idx ); ?>"
								data-gallery-slug="<?php echo esc_attr( $slide['slug'] ); ?>"
								aria-hidden="<?php echo 0 === $idx ? 'false' : 'true'; ?>"
							>
								<img
									src="<?php echo esc_url( $slide['src'] ); ?>"
									<?php if ( ! empty( $slide['srcset'] ) ) : ?>
										srcset="<?php echo esc_attr( $slide['srcset'] ); ?>" sizes="(max-width: 640px) calc(100vw - 24px), (max-width: 1440px) 92vw, 1440px"
									<?php endif; ?>
									alt="<?php echo esc_attr( $slide['alt'] ); ?>"
									width="<?php echo esc_attr( (string) $slide['w'] ); ?>"
									height="<?php echo esc_attr( (string) $slide['h'] ); ?>"
									style="object-position: <?php echo esc_attr( $slide['pos'] ); ?>;"
									<?php echo 0 === $idx ? 'fetchpriority="high"' : 'loading="eager" decoding="async"'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								>
							</div>
						<?php endforeach; ?>
						<div class="hero-reel__scrim" aria-hidden="true"></div>
					</div>

					<!-- Top chapter bar & playback controls -->
					<div class="hero-reel__top">
						<span class="hero-reel__chip" id="heroReelChip">
							<span class="hero-reel__dot" aria-hidden="true"></span>
							<span id="heroReelStage"><?php echo esc_html( $reel_slides[0]['stage'] ); ?></span>
						</span>
						<div class="hero-reel__controls">
							<span class="hero-reel__count" id="heroReelCount" aria-hidden="true">
								<?php echo esc_html( sprintf( '01 / %02d', count( $reel_slides ) ) ); ?>
							</span>
							<button class="hero-reel__btn" type="button" id="heroReelPrev" aria-label="<?php esc_attr_e( 'Previous highlight', 'denson-construction' ); ?>">
								<svg width="14" height="14" aria-hidden="true"><use href="#i-chevron-left"/></svg>
							</button>
							<button class="hero-reel__btn" type="button" id="heroReelToggle" aria-label="<?php esc_attr_e( 'Pause build reel', 'denson-construction' ); ?>" aria-pressed="false">
								<svg width="13" height="13" class="icon-pause" aria-hidden="true"><use href="#i-pause"/></svg>
								<svg width="13" height="13" class="icon-play" aria-hidden="true"><use href="#i-play"/></svg>
							</button>
							<button class="hero-reel__btn" type="button" id="heroReelNext" aria-label="<?php esc_attr_e( 'Next highlight', 'denson-construction' ); ?>">
								<svg width="14" height="14" aria-hidden="true"><use href="#i-chevron-right"/></svg>
							</button>
						</div>
					</div>

					<!-- Bottom glass metric overlay & segmented timeline -->
					<div class="hero-reel__bottom">
						<div class="hero-reel__meta-row">
							<?php if ( '' !== $badge_num ) : ?>
								<div class="hero-reel__stat">
									<strong><?php echo esc_html( $badge_num ); ?></strong>
									<span><?php echo esc_html( $badge_label ); ?></span>
								</div>
							<?php endif; ?>
							<button
								class="hero-reel__open"
								type="button"
								id="heroReelOpen"
								data-gallery="<?php echo esc_attr( $reel_slides[0]['slug'] ); ?>"
							>
								<span id="heroReelOpenLabel"><?php echo esc_html( $reel_slides[0]['project'] ); ?></span>
								<span aria-hidden="true">&#8599;</span>
							</button>
						</div>
						<div class="hero-reel__bars" role="tablist" aria-label="<?php esc_attr_e( 'Select highlight slide', 'denson-construction' ); ?>">
							<?php foreach ( $reel_slides as $idx => $slide ) : ?>
								<button
									class="hero-reel__bar<?php echo 0 === $idx ? ' is-active' : ''; ?>"
									type="button"
									role="tab"
									aria-selected="<?php echo 0 === $idx ? 'true' : 'false'; ?>"
									aria-label="<?php echo esc_attr( sprintf( __( 'Slide %1$d: %2$s', 'denson-construction' ), $idx + 1, $slide['project'] ) ); ?>"
									data-reel-goto="<?php echo esc_attr( (string) $idx ); ?>"
								>
									<span></span>
								</button>
							<?php endforeach; ?>
						</div>
					</div>
				<?php else : ?>
					<img
						src="<?php echo esc_url( $hero['url'] ); ?>"
						alt="<?php echo esc_attr( $hero['alt'] ); ?>"
						width="<?php echo esc_attr( (string) $hero['width'] ); ?>"
						height="<?php echo esc_attr( (string) $hero['height'] ); ?>"
						fetchpriority="high"
					>
				<?php endif; ?>
			</div>
		</div>

		<div class="hero__caption">
			<span><?php echo esc_html( dcs_opt( 'hero_caption' ) ); ?></span>
			<button class="hero__project-link" type="button" id="heroCaptionLink" data-gallery="<?php echo esc_attr( dcs_opt( 'hero_project_slug' ) ); ?>">
				<span id="heroCaptionText">
					<?php echo esc_html( dcs_opt( 'hero_project_label' ) ); ?> &nbsp;/&nbsp; <?php echo esc_html( dcs_opt( 'hero_project_type' ) ); ?>
				</span>
				<span class="arrow" aria-hidden="true">&#8599;</span>
			</button>
		</div>
	</div>
</section>
