<?php
/**
 * 07 / In the Spotlight section (press articles + YouTube playlists from dcs_press CPT).
 *
 * @package Denson_Construction
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$press    = dcs_get_press_items();
$articles = $press['articles'];
$videos   = $press['videos'];
?>
<!-- ================= 07 / IN THE SPOTLIGHT ================= -->
<section class="section section--warm" id="media" aria-labelledby="mediaTitle">
	<div class="container">
		<div class="section-head reveal">
			<p class="eyebrow"><?php echo esc_html( dcs_opt( 'media_eyebrow' ) ); ?></p>
			<h2 class="h2" id="mediaTitle"><?php echo esc_html( dcs_opt( 'media_title' ) ); ?></h2>
		</div>

		<?php if ( ! empty( $articles ) ) : ?>
			<div class="press-grid">
				<?php foreach ( $articles as $item ) :
					$logo_class = 'press-card__logo';
					if ( 'wdet' === $item['logo_style'] ) {
						$logo_class .= ' press-card__logo--wdet';
					} elseif ( 'neideas' === $item['logo_style'] ) {
						$logo_class .= ' press-card__logo--neideas';
					}
					?>
					<a class="press-card reveal" href="<?php echo esc_url( $item['url'] ); ?>" target="_blank" rel="noopener">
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
						<h3 class="press-card__title"><?php echo esc_html( $item['title'] ); ?></h3>
						<span class="link-arrow">
							<?php echo esc_html( $item['cta_label'] ); ?> <span class="arrow" aria-hidden="true">&#8599;</span>
						</span>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $videos ) ) : ?>
			<div class="video-grid">
				<?php foreach ( $videos as $vid ) : ?>
					<a class="video-card reveal" href="<?php echo esc_url( $vid['url'] ); ?>" target="_blank" rel="noopener">
						<div class="video-card__thumb">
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
						</div>
						<div class="video-card__body">
							<p class="eyebrow"><?php echo esc_html( $vid['eyebrow'] ); ?></p>
							<h3 class="video-card__title"><?php echo esc_html( $vid['title'] ); ?></h3>
							<?php if ( ! empty( $vid['subtitle'] ) ) : ?>
								<p class="video-card__sub"><?php echo esc_html( $vid['subtitle'] ); ?></p>
							<?php endif; ?>
							<span class="link-arrow">
								<?php echo esc_html( $vid['cta_label'] ); ?> <span class="arrow" aria-hidden="true">&#8599;</span>
							</span>
						</div>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
