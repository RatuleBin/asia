<?php
/**
 * 04 / Who We Build For section.
 *
 * @package Denson_Construction
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- ================= 04 / WHO WE BUILD FOR ================= -->
<section class="section" id="partners" aria-labelledby="partnersTitle">
	<div class="container audience">
		<div class="audience__intro reveal">
			<p class="eyebrow"><?php echo esc_html( dcs_opt( 'audience_eyebrow' ) ); ?></p>
			<h2 class="h2" id="partnersTitle">
				<?php echo esc_html( dcs_opt( 'audience_title_line1' ) ); ?><br><?php echo esc_html( dcs_opt( 'audience_title_line2' ) ); ?>
			</h2>
			<p><?php echo esc_html( dcs_opt( 'audience_lede' ) ); ?></p>
			<a class="link-arrow" href="<?php echo esc_url( dcs_anchor_url( 'contact' ) ); ?>">
				<?php echo esc_html( dcs_opt( 'audience_cta_label' ) ); ?> <span class="arrow" aria-hidden="true">&#8599;</span>
			</a>
		</div>

		<div class="audience-list reveal">
			<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
				<a
					class="audience-row"
					href="<?php echo esc_url( dcs_anchor_url( 'contact' ) ); ?>"
					data-project-type="<?php echo esc_attr( dcs_opt( "audience_{$i}_type" ) ); ?>"
				>
					<span class="audience-row__num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $i ) ); ?></span>
					<div class="audience-row__content">
						<h3 class="audience-row__title"><?php echo esc_html( dcs_opt( "audience_{$i}_title" ) ); ?></h3>
						<p class="audience-row__desc"><?php echo esc_html( dcs_opt( "audience_{$i}_desc" ) ); ?></p>
					</div>
					<span class="arrow-circle" aria-hidden="true"><span class="arrow">&#8599;</span></span>
				</a>
			<?php endfor; ?>
		</div>
	</div>
</section>
