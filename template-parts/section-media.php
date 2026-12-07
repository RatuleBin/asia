<?php
/**
 * 07 / In the Spotlight section:
 * - 3 flagship publication logo cards
 * - Full verified Awards & Additional Coverage editorial roster (8 mentions = 11 total)
 * - 2 YouTube Video Playlist cards with inline cinema lightbox playback
 *
 * @package Denson_Construction
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$press    = dcs_get_press_items();
$articles = $press['articles'];
$mentions = isset( $press['mentions'] ) ? $press['mentions'] : array();
$videos   = $press['videos'];
$yt_url   = trim( (string) dcs_opt( 'social_youtube' ) );
?>
<!-- ================= 07 / IN THE SPOTLIGHT ================= -->
<section class="section section--warm" id="media" aria-labelledby="mediaTitle">
	<div class="container">
		<div class="section-head reveal">
			<p class="eyebrow"><?php echo esc_html( dcs_opt( 'media_eyebrow' ) ); ?></p>
			<div class="section-head__row">
				<h2 class="h2" id="mediaTitle"><?php echo esc_html( dcs_opt( 'media_title' ) ); ?></h2>
				<p class="section-head__lede">
					<?php
					echo esc_html(
						sprintf(
							/* translators: %d: total press & award features count */
							__( '%d press features, national awards and interviews across Detroit business media and industry publications.', 'denson-construction' ),
							count( $articles ) + count( $mentions )
						)
					);
					?>
				</p>
			</div>
		</div>

		<?php if ( ! empty( $articles ) ) : ?>
			<div class="press-grid">
				<?php foreach ( $articles as $idx => $item ) :
					$logo_class = 'press-card__logo';
					if ( 'wdet' === $item['logo_style'] ) {
						$logo_class .= ' press-card__logo--wdet';
					} elseif ( 'neideas' === $item['logo_style'] ) {
						$logo_class .= ' press-card__logo--neideas';
					}
					?>
					<a
						class="press-card reveal"
						style="--reveal-delay: <?php echo esc_attr( (string) ( $idx * 75 ) ); ?>ms;"
						href="<?php echo esc_url( $item['url'] ); ?>"
						target="_blank"
						rel="noopener"
					>
						<div class="press-card__top">
							<div class="<?php echo esc_attr( $logo_class ); ?>">
								<?php if ( ! empty( $item['img'] ) ) : ?>
									<img
										src="<?php echo esc_url( $item['img'] ); ?>"
										alt="<?php echo esc_attr( $item['img_alt'] ); ?>"
										width="<?php echo esc_attr( (string) $item['img_w'] ); ?>"
										height="<?php echo esc_attr( (string) $item['img_h'] ); ?>"
										loading="lazy"
									>
								<?php endif; ?>
							</div>
							<span class="press-card__badge"><?php echo esc_html( ! empty( $item['eyebrow'] ) ? $item['eyebrow'] : __( 'Featured', 'denson-construction' ) ); ?></span>
						</div>
						<h3 class="press-card__title"><?php echo esc_html( $item['title'] ); ?></h3>
						<span class="link-arrow">
							<?php echo esc_html( $item['cta_label'] ); ?> <span class="arrow" aria-hidden="true">&#8599;</span>
						</span>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $mentions ) ) : ?>
			<div class="press-roster reveal">
				<div class="press-roster__head">
					<h3 class="press-roster__title">
						<svg width="16" height="16" aria-hidden="true"><use href="#i-award"/></svg>
						<span><?php echo esc_html( dcs_opt( 'media_mentions_title' ) ); ?></span>
					</h3>
					<span class="press-roster__count">
						<?php
						echo esc_html(
							sprintf(
								/* translators: %d: number of awards and mentions */
								__( '%d verified features', 'denson-construction' ),
								count( $mentions )
							)
						);
						?>
					</span>
				</div>
				<div class="press-roster__grid">
					<?php foreach ( $mentions as $m ) : ?>
						<a
							class="mention-row"
							href="<?php echo esc_url( $m['url'] ); ?>"
							target="_blank"
							rel="noopener"
						>
							<div class="mention-row__meta">
								<span class="mention-row__outlet"><?php echo esc_html( $m['eyebrow'] ); ?></span>
								<?php if ( ! empty( $m['subtitle'] ) ) : ?>
									<span class="mention-row__tag"><?php echo esc_html( $m['subtitle'] ); ?></span>
								<?php endif; ?>
							</div>
							<div class="mention-row__body">
								<span class="mention-row__title"><?php echo esc_html( $m['title'] ); ?></span>
								<span class="arrow" aria-hidden="true">&#8599;</span>
							</div>
						</a>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $videos ) ) : ?>
			<div class="video-grid">
				<?php foreach ( $videos as $idx => $vid ) :
					$embed = dcs_youtube_embed_info( $vid['url'] );
					?>
					<div class="video-card video-card--interactive reveal" style="--reveal-delay: <?php echo esc_attr( (string) ( $idx * 90 ) ); ?>ms;">
						<a
							class="video-card__thumb"
							href="<?php echo esc_url( $vid['url'] ); ?>"
							target="_blank"
							rel="noopener"
							<?php if ( $embed ) : ?>
								data-video-embed="<?php echo esc_attr( $embed['embed_url'] ); ?>"
								data-video-title="<?php echo esc_attr( $vid['title'] ); ?>"
								data-video-external="<?php echo esc_url( $vid['url'] ); ?>"
							<?php endif; ?>
							aria-label="<?php echo esc_attr( sprintf( __( 'Play %s video', 'denson-construction' ), $vid['title'] ) ); ?>"
						>
							<?php if ( ! empty( $vid['img'] ) ) : ?>
								<img
									src="<?php echo esc_url( $vid['img'] ); ?>"
									alt="<?php echo esc_attr( $vid['img_alt'] ); ?>"
									width="<?php echo esc_attr( (string) $vid['img_w'] ); ?>"
									height="<?php echo esc_attr( (string) $vid['img_h'] ); ?>"
									loading="lazy"
								>
							<?php endif; ?>
							<div class="video-card__play" aria-hidden="true">
								<span><svg width="18" height="18"><use href="#i-play"/></svg></span>
							</div>
						</a>
						<div class="video-card__body">
							<p class="eyebrow"><?php echo esc_html( $vid['eyebrow'] ); ?></p>
							<h3 class="video-card__title"><?php echo esc_html( $vid['title'] ); ?></h3>
							<?php if ( ! empty( $vid['subtitle'] ) ) : ?>
								<p class="video-card__sub"><?php echo esc_html( $vid['subtitle'] ); ?></p>
							<?php endif; ?>
							<div class="video-card__links">
								<?php if ( $embed ) : ?>
									<button
										class="link-arrow"
										type="button"
										data-video-embed="<?php echo esc_attr( $embed['embed_url'] ); ?>"
										data-video-title="<?php echo esc_attr( $vid['title'] ); ?>"
										data-video-external="<?php echo esc_url( $vid['url'] ); ?>"
									>
										<?php esc_html_e( 'Play here', 'denson-construction' ); ?> <span class="arrow" aria-hidden="true">&#9656;</span>
									</button>
								<?php endif; ?>
								<a class="video-card__ext" href="<?php echo esc_url( $vid['url'] ); ?>" target="_blank" rel="noopener">
									<?php esc_html_e( 'Open on YouTube', 'denson-construction' ); ?> &#8599;
								</a>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( '' !== $yt_url ) : ?>
			<div class="section-cta reveal">
				<p><?php esc_html_e( 'Full job-site tours, investor lessons and podcast conversations.', 'denson-construction' ); ?></p>
				<a class="link-arrow" href="<?php echo esc_url( $yt_url ); ?>" target="_blank" rel="noopener">
					<?php echo esc_html( dcs_opt( 'media_channel_label' ) ); ?> <span class="arrow" aria-hidden="true">&#8599;</span>
				</a>
			</div>
		<?php endif; ?>
	</div>
</section>
