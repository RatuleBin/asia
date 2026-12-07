<?php
/**
 * 08 / Common Questions (FAQ) section with smooth animated accordion.
 * Paired with FAQPage JSON-LD structured data in inc/seo.php.
 *
 * @package Denson_Construction
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! dcs_opt( 'faq_enable' ) ) {
	return;
}

$faqs = dcs_get_faqs();
if ( empty( $faqs ) ) {
	return;
}
?>
<!-- ================= 08 / COMMON QUESTIONS ================= -->
<section class="section" id="faq" aria-labelledby="faqTitle">
	<div class="container faq-layout">
		<div class="faq-intro reveal">
			<p class="eyebrow"><?php echo esc_html( dcs_opt( 'faq_eyebrow' ) ); ?></p>
			<h2 class="h2" id="faqTitle">
				<?php echo esc_html( dcs_opt( 'faq_title_line1' ) ); ?><br><?php echo esc_html( dcs_opt( 'faq_title_line2' ) ); ?>
			</h2>
			<p><?php echo esc_html( dcs_opt( 'faq_lede' ) ); ?></p>
			<a class="link-arrow" href="<?php echo esc_url( dcs_anchor_url( 'contact' ) ); ?>">
				<?php echo esc_html( dcs_opt( 'faq_cta_label' ) ); ?> <span class="arrow" aria-hidden="true">&#8599;</span>
			</a>
			<?php $faq_phone = dcs_opt( 'phone_display' ); ?>
			<div class="faq-helper">
				<p class="faq-helper__label"><?php esc_html_e( 'Need a quick answer?', 'denson-construction' ); ?></p>
				<p class="faq-helper__text"><?php esc_html_e( 'Reach our Detroit office directly — replies within one business day.', 'denson-construction' ); ?></p>
				<div class="faq-helper__actions">
					<a class="faq-helper__chip" href="<?php echo esc_url( dcs_phone_href( $faq_phone ) ); ?>">
						<svg width="13" height="13" aria-hidden="true"><use href="#i-phone"/></svg>
						<span><?php echo esc_html( $faq_phone ); ?></span>
					</a>
					<a class="faq-helper__chip faq-helper__chip--accent" href="<?php echo esc_url( dcs_sms_href( $faq_phone ) ); ?>">
						<svg width="13" height="13" aria-hidden="true"><use href="#i-sms"/></svg>
						<span><?php esc_html_e( 'Text us', 'denson-construction' ); ?></span>
					</a>
				</div>
			</div>
		</div>

		<div class="faq-list" id="faqAccordion">
			<?php foreach ( $faqs as $idx => $faq ) :
				$is_first = ( 0 === $idx );
				$panel_id = 'faq-panel-' . ( $idx + 1 );
				$btn_id   = 'faq-btn-' . ( $idx + 1 );
				?>
				<div class="faq-item reveal<?php echo $is_first ? ' is-open' : ''; ?>" style="--reveal-delay: <?php echo esc_attr( (string) ( $idx * 45 ) ); ?>ms;">
					<h3 class="faq-item__heading">
						<button
							class="faq-item__btn"
							type="button"
							id="<?php echo esc_attr( $btn_id ); ?>"
							aria-expanded="<?php echo $is_first ? 'true' : 'false'; ?>"
							aria-controls="<?php echo esc_attr( $panel_id ); ?>"
						>
							<span class="faq-item__num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $idx + 1 ) ); ?></span>
							<span class="faq-item__q"><?php echo esc_html( $faq['q'] ); ?></span>
							<span class="faq-item__icon" aria-hidden="true">
								<svg width="16" height="16"><use href="#i-plus"/></svg>
							</span>
						</button>
					</h3>
					<div
						class="faq-item__panel"
						id="<?php echo esc_attr( $panel_id ); ?>"
						role="region"
						aria-labelledby="<?php echo esc_attr( $btn_id ); ?>"
					>
						<div class="faq-item__inner">
							<p><?php echo esc_html( $faq['a'] ); ?></p>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
