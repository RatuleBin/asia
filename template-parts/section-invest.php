<?php
/**
 * 06 / Invest & Learn section with verified offering descriptions.
 *
 * @package Denson_Construction
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$invest_rows = array(
	array(
		'label'  => dcs_opt( 'invest_row1_label' ),
		'desc'   => dcs_opt( 'invest_row1_desc' ),
		'url'    => trim( (string) dcs_opt( 'invest_row1_url' ) ),
		'action' => dcs_opt( 'invest_row1_action' ),
	),
	array(
		'label'  => dcs_opt( 'invest_row2_label' ),
		'desc'   => dcs_opt( 'invest_row2_desc' ),
		'url'    => trim( (string) dcs_opt( 'invest_row2_url' ) ),
		'action' => dcs_opt( 'invest_row2_action' ),
	),
);

$learn_rows = array(
	array(
		'label'  => dcs_opt( 'learn_row1_label' ),
		'desc'   => dcs_opt( 'learn_row1_desc' ),
		'url'    => trim( (string) dcs_opt( 'coaching_url' ) ),
		'action' => dcs_opt( 'learn_row1_action' ),
	),
	array(
		'label'  => dcs_opt( 'learn_row2_label' ),
		'desc'   => dcs_opt( 'learn_row2_desc' ),
		'url'    => trim( (string) dcs_opt( 'courses_url' ) ),
		'action' => dcs_opt( 'learn_row2_action' ),
	),
	array(
		'label'  => dcs_opt( 'learn_row3_label' ),
		'desc'   => dcs_opt( 'learn_row3_desc' ),
		'url'    => trim( (string) dcs_opt( 'ebooks_url' ) ),
		'action' => dcs_opt( 'learn_row3_action' ),
	),
	array(
		'label'  => dcs_opt( 'learn_row4_label' ),
		'desc'   => dcs_opt( 'learn_row4_desc' ),
		'url'    => trim( (string) dcs_opt( 'learn_row4_url' ) ),
		'action' => dcs_opt( 'learn_row4_action' ),
	),
);

$render_row = static function ( $row ) {
	if ( '' === trim( (string) $row['label'] ) ) {
		return;
	}
	$desc_html = '';
	if ( ! empty( $row['desc'] ) ) {
		$desc_html = '<span class="invest-row__desc">' . esc_html( $row['desc'] ) . '</span>';
	}
	$text_col = '<span class="invest-row__text"><span class="invest-row__label">' . esc_html( $row['label'] ) . '</span>' . $desc_html . '</span>';

	if ( '' !== $row['url'] ) {
		printf(
			'<a class="invest-row" href="%s" target="_blank" rel="noopener">%s<span class="invest-row__action">%s &#8599;</span></a>',
			esc_url( $row['url'] ),
			$text_col, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			esc_html( $row['action'] )
		);
	} else {
		printf(
			'<button class="invest-row" type="button" data-waitlist="%s">%s<span class="invest-row__action">%s</span></button>',
			esc_attr( $row['label'] ),
			$text_col, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			esc_html( $row['action'] )
		);
	}
};
?>
<!-- ================= 06 / INVEST & LEARN ================= -->
<section class="section" id="invest-learn" aria-labelledby="investTitle">
	<div class="container">
		<div class="invest-head reveal">
			<p class="eyebrow"><?php echo esc_html( dcs_opt( 'invest_eyebrow' ) ); ?></p>
			<h2 class="h2" id="investTitle"><?php echo esc_html( dcs_opt( 'invest_title' ) ); ?></h2>
			<p class="invest-head__sub"><?php echo esc_html( dcs_opt( 'invest_sub' ) ); ?></p>
		</div>

		<div class="invest-grid">
			<div class="invest-card invest-card--neutral reveal">
				<h3 class="invest-card__title"><?php echo esc_html( dcs_opt( 'invest_card_title' ) ); ?></h3>
				<p class="invest-card__lede"><?php echo esc_html( dcs_opt( 'invest_card_lede' ) ); ?></p>
				<div class="invest-rows">
					<?php foreach ( $invest_rows as $row ) : ?>
						<?php $render_row( $row ); ?>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="invest-card invest-card--pink reveal" style="--reveal-delay: 90ms;">
				<h3 class="invest-card__title"><?php echo esc_html( dcs_opt( 'learn_card_title' ) ); ?></h3>
				<p class="invest-card__lede"><?php echo esc_html( dcs_opt( 'learn_card_lede' ) ); ?></p>
				<div class="invest-rows">
					<?php foreach ( $learn_rows as $row ) : ?>
						<?php $render_row( $row ); ?>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</div>
</section>
