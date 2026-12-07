<?php
/**
 * Shared lightbox gallery modal and content modal (services, bio, waitlist).
 *
 * @package Denson_Construction
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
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
