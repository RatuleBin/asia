<?php
/**
 * 03 / Process section (dark band).
 *
 * @package Denson_Construction
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- ================= 03 / PROCESS ================= -->
<section class="section section--dark" id="process" aria-labelledby="processTitle">
	<div class="container">
		<div class="section-head reveal">
			<p class="eyebrow"><?php echo esc_html( dcs_opt( 'process_eyebrow' ) ); ?></p>
			<h2 class="h2" id="processTitle"><?php echo esc_html( dcs_opt( 'process_title' ) ); ?></h2>
		</div>

		<ol class="process-grid">
			<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
				<li class="process-step reveal">
					<div class="process-step__num"><?php echo esc_html( sprintf( '%02d', $i ) ); ?></div>
					<h3 class="process-step__title"><?php echo esc_html( dcs_opt( "process_{$i}_title" ) ); ?></h3>
					<p class="process-step__desc"><?php echo esc_html( dcs_opt( "process_{$i}_desc" ) ); ?></p>
				</li>
			<?php endfor; ?>
		</ol>
	</div>
</section>
