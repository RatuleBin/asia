<?php
/**
 * Shared interactive layers:
 * - Project gallery lightbox modal (#galleryModal)
 * - Content modal (#contentModal — services, bio, waitlist)
 * - YouTube video cinema modal (#videoModal)
 * - Floating Accessibility toolbar (#a11yWidget)
 * - Mobile sticky quick-action bar (#mobileBar)
 *
 * @package Denson_Construction
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$phone = dcs_opt( 'phone_display' );
?>
<!-- ================= PROJECT GALLERY MODAL ================= -->
<div class="modal" id="galleryModal" aria-hidden="true">
	<div class="modal__backdrop" data-close-modal></div>
	<div class="modal__dialog" role="dialog" aria-modal="true" aria-labelledby="galleryTitle">
		<button class="modal__close" type="button" data-close-modal aria-label="<?php esc_attr_e( 'Close gallery', 'denson-construction' ); ?>">
			<svg width="18" height="18" aria-hidden="true"><use href="#i-close"/></svg>
		</button>
		<div class="gallery">
			<div class="gallery__stage-wrap">
				<div class="gallery__stage">
					<img id="galleryImg" src="" alt="">
					<span class="gallery__stage-badge" id="galleryBadge"><?php esc_html_e( 'After', 'denson-construction' ); ?></span>
					<button class="gallery__nav gallery__nav--prev" id="galleryPrev" type="button" aria-label="<?php esc_attr_e( 'Previous photo', 'denson-construction' ); ?>">
						<svg width="20" height="20" aria-hidden="true"><use href="#i-chevron-left"/></svg>
					</button>
					<button class="gallery__nav gallery__nav--next" id="galleryNext" type="button" aria-label="<?php esc_attr_e( 'Next photo', 'denson-construction' ); ?>">
						<svg width="20" height="20" aria-hidden="true"><use href="#i-chevron-right"/></svg>
					</button>
				</div>
				<div class="gallery__thumbs" id="galleryThumbs" aria-label="<?php esc_attr_e( 'Project photos', 'denson-construction' ); ?>"></div>
			</div>
			<div class="gallery__side">
				<p class="eyebrow" id="galleryMeta"></p>
				<h3 class="gallery__title" id="galleryTitle"></h3>
				<p class="gallery__desc" id="galleryDesc"></p>
				<div class="gallery__filters" id="galleryFilters" role="group" aria-label="<?php esc_attr_e( 'Filter photos by stage', 'denson-construction' ); ?>"></div>
				<p class="gallery__counter" id="galleryCounter"></p>
				<a class="btn btn--primary" href="<?php echo esc_url( dcs_anchor_url( 'contact' ) ); ?>" id="galleryCta" data-close-modal>
					<?php esc_html_e( 'Start a similar project', 'denson-construction' ); ?> <span class="arrow" aria-hidden="true">&#8599;</span>
				</a>
			</div>
		</div>
	</div>
</div>

<!-- ================= CONTENT MODAL (Services / Bio / Waitlist) ================= -->
<div class="modal" id="contentModal" aria-hidden="true">
	<div class="modal__backdrop" data-close-modal></div>
	<div class="modal__dialog modal__dialog--sm" role="dialog" aria-modal="true" aria-labelledby="contentModalTitle">
		<button class="modal__close" type="button" data-close-modal aria-label="<?php esc_attr_e( 'Close dialog', 'denson-construction' ); ?>">
			<svg width="18" height="18" aria-hidden="true"><use href="#i-close"/></svg>
		</button>
		<div id="contentModalBody"></div>
	</div>
</div>

<!-- ================= VIDEO CINEMA MODAL (Lazy privacy-enhanced YouTube) ================= -->
<div class="modal modal--cinema" id="videoModal" aria-hidden="true">
	<div class="modal__backdrop" data-close-modal></div>
	<div class="modal__dialog modal__dialog--video" role="dialog" aria-modal="true" aria-labelledby="videoModalTitle">
		<button class="modal__close" type="button" data-close-modal aria-label="<?php esc_attr_e( 'Close video player', 'denson-construction' ); ?>">
			<svg width="18" height="18" aria-hidden="true"><use href="#i-close"/></svg>
		</button>
		<div class="cinema__frame" id="videoModalFrame"></div>
		<div class="cinema__bar">
			<div>
				<span class="cinema__eyebrow"><?php esc_html_e( 'Watch / YouTube Playlist', 'denson-construction' ); ?></span>
				<h3 class="cinema__title" id="videoModalTitle"></h3>
			</div>
			<a class="cinema__ext" id="videoModalExt" href="#" target="_blank" rel="noopener">
				<?php esc_html_e( 'Open on YouTube', 'denson-construction' ); ?> &#8599;
			</a>
		</div>
	</div>
</div>

<?php if ( dcs_opt( 'a11y_widget_enable' ) ) : ?>
	<!-- ================= ACCESSIBILITY TOOLBAR ================= -->
	<div class="a11y-widget" id="a11yWidget">
		<button
			class="a11y-fab"
			type="button"
			id="a11yToggle"
			aria-expanded="false"
			aria-controls="a11yPanel"
			aria-label="<?php esc_attr_e( 'Accessibility options', 'denson-construction' ); ?>"
			title="<?php esc_attr_e( 'Accessibility options', 'denson-construction' ); ?>"
		>
			<svg width="18" height="18" aria-hidden="true"><use href="#i-a11y"/></svg>
			<span class="a11y-fab__label"><?php esc_html_e( 'Accessibility', 'denson-construction' ); ?></span>
			<span class="a11y-fab__dot" id="a11yDot" aria-hidden="true"></span>
		</button>

		<div class="a11y-panel" id="a11yPanel" role="dialog" aria-label="<?php esc_attr_e( 'Display and motion preferences', 'denson-construction' ); ?>" hidden>
			<div class="a11y-panel__head">
				<strong><?php esc_html_e( 'Accessibility', 'denson-construction' ); ?></strong>
				<button type="button" class="a11y-panel__close" id="a11yClose" aria-label="<?php esc_attr_e( 'Close accessibility panel', 'denson-construction' ); ?>">
					<svg width="14" height="14" aria-hidden="true"><use href="#i-close"/></svg>
				</button>
			</div>
			<div class="a11y-panel__list">
				<button type="button" class="a11y-opt" data-a11y="large-text" aria-pressed="false">
					<span><?php esc_html_e( 'Larger text', 'denson-construction' ); ?></span>
					<span class="a11y-opt__pill" aria-hidden="true">Off</span>
				</button>
				<button type="button" class="a11y-opt" data-a11y="high-contrast" aria-pressed="false">
					<span><?php esc_html_e( 'High contrast', 'denson-construction' ); ?></span>
					<span class="a11y-opt__pill" aria-hidden="true">Off</span>
				</button>
				<button type="button" class="a11y-opt" data-a11y="stop-motion" aria-pressed="false">
					<span><?php esc_html_e( 'Stop animations', 'denson-construction' ); ?></span>
					<span class="a11y-opt__pill" aria-hidden="true">Off</span>
				</button>
				<button type="button" class="a11y-opt" data-a11y="readable-font" aria-pressed="false">
					<span><?php esc_html_e( 'Readable spacing', 'denson-construction' ); ?></span>
					<span class="a11y-opt__pill" aria-hidden="true">Off</span>
				</button>
			</div>
			<button type="button" class="a11y-reset" id="a11yReset">
				<?php esc_html_e( 'Reset preferences', 'denson-construction' ); ?>
			</button>
		</div>
	</div>
<?php endif; ?>

<?php if ( dcs_opt( 'mobile_bar_enable' ) ) : ?>
	<!-- ================= MOBILE STICKY ACTION BAR ================= -->
	<div class="mobile-bar" id="mobileBar" aria-label="<?php esc_attr_e( 'Quick contact actions', 'denson-construction' ); ?>">
		<a class="mobile-bar__btn mobile-bar__btn--ghost" href="<?php echo esc_url( dcs_phone_href( $phone ) ); ?>">
			<svg width="16" height="16" aria-hidden="true"><use href="#i-phone"/></svg>
			<span><?php esc_html_e( 'Call', 'denson-construction' ); ?></span>
		</a>
		<a class="mobile-bar__btn mobile-bar__btn--ghost" href="<?php echo esc_url( dcs_sms_href( $phone ) ); ?>">
			<svg width="16" height="16" aria-hidden="true"><use href="#i-sms"/></svg>
			<span><?php esc_html_e( 'Text', 'denson-construction' ); ?></span>
		</a>
		<a class="mobile-bar__btn mobile-bar__btn--primary" href="<?php echo esc_url( dcs_opt( 'booking_url' ) ); ?>" target="_blank" rel="noopener">
			<span><?php esc_html_e( 'Schedule estimate', 'denson-construction' ); ?></span>
			<span aria-hidden="true">&#8599;</span>
		</a>
	</div>
<?php endif; ?>

<div class="dcs-toast" id="dcsToast" role="status" aria-live="polite" aria-hidden="true"></div>
