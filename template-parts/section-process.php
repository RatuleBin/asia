<?php
/**
 * 03 / Process section (dark band) with interactive Build Progress indicator.
 *
 * @package Denson_Construction
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$deliverables = array();
for ( $i = 1; $i <= 4; $i++ ) {
	$deliverables[ $i ] = dcs_opt( "process_{$i}_deliverable" );
}
?>
<!-- ================= 03 / PROCESS ================= -->
<section class="section section--dark" id="process" aria-labelledby="processTitle">
	<div class="container">
		<div class="process-head reveal">
			<div class="section-head">
				<p class="eyebrow"><?php echo esc_html( dcs_opt( 'process_eyebrow' ) ); ?></p>
				<h2 class="h2" id="processTitle"><?php echo esc_html( dcs_opt( 'process_title' ) ); ?></h2>
			</div>

			<div class="process-meter" id="processMeter" aria-live="polite">
				<div class="process-meter__row">
					<span class="process-meter__label"><?php esc_html_e( 'Build progress', 'denson-construction' ); ?></span>
					<strong class="process-meter__pct" id="processPct">25%</strong>
				</div>
				<div class="process-meter__track" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="25" id="processTrack" aria-label="<?php esc_attr_e( 'Four-step project progress', 'denson-construction' ); ?>">
					<div class="process-meter__fill" id="processFill" style="width: 25%;"></div>
				</div>
				<div class="process-meter__ticks" aria-hidden="true">
					<span>01 · Scope</span>
					<span>02 · Quote</span>
					<span>03 · Build</span>
					<span>04 · Keys</span>
				</div>
				<p class="process-meter__deliverable">
					<span><?php esc_html_e( 'Milestone:', 'denson-construction' ); ?></span>
					<strong id="processDeliverable"><?php echo esc_html( $deliverables[1] ); ?></strong>
				</p>
			</div>
		</div>

		<figure class="blueprint-film reveal">
			<video id="blueprintFilm" data-motion-video data-motion-autoplay controls muted playsinline loop preload="none" width="960" height="540" poster="<?php echo esc_url( dcs_asset_url( 'assets/video/blueprint-poster.webp' ) ); ?>" aria-label="<?php esc_attr_e( 'Animated house blueprint concept', 'denson-construction' ); ?>" aria-describedby="blueprintDescription">
				<source src="<?php echo esc_url( dcs_asset_url( 'assets/video/blueprint-build.mp4' ) ); ?>" type="video/mp4">
				<?php esc_html_e( 'A house outline illustrates the move from initial scope to a completed build.', 'denson-construction' ); ?>
			</video>
			<figcaption>
				<div><strong><?php esc_html_e( 'Every great build begins with a clear plan.', 'denson-construction' ); ?></strong><p id="blueprintDescription"><?php esc_html_e( 'An original animated concept illustration—not a technical drawing of a client property.', 'denson-construction' ); ?></p></div>
				<button class="motion-toggle" type="button" data-motion-toggle="blueprintFilm" hidden aria-controls="blueprintFilm" aria-pressed="false" data-play-label="<?php esc_attr_e( 'Play blueprint animation', 'denson-construction' ); ?>" data-pause-label="<?php esc_attr_e( 'Pause blueprint animation', 'denson-construction' ); ?>"><?php esc_html_e( 'Play blueprint animation', 'denson-construction' ); ?></button>
			</figcaption>
		</figure>
		<ol class="process-grid" id="processSteps">
			<?php for ( $i = 1; $i <= 4; $i++ ) :
				$pct = $i * 25;
				?>
				<li
					class="process-step reveal<?php echo 1 === $i ? ' is-active' : ''; ?>"
					style="--reveal-delay: <?php echo esc_attr( (string) ( ( $i - 1 ) * 80 ) ); ?>ms;"
					data-step="<?php echo esc_attr( (string) $i ); ?>"
					data-pct="<?php echo esc_attr( (string) $pct ); ?>"
					data-deliverable="<?php echo esc_attr( $deliverables[ $i ] ); ?>"
					tabindex="0"
				>
					<div class="process-step__num">
						<span><?php echo esc_html( sprintf( '%02d', $i ) ); ?></span>
						<span class="process-step__pct"><?php echo esc_html( $pct . '%' ); ?></span>
					</div>
					<h3 class="process-step__title"><?php echo esc_html( dcs_opt( "process_{$i}_title" ) ); ?></h3>
					<p class="process-step__desc"><?php echo esc_html( dcs_opt( "process_{$i}_desc" ) ); ?></p>
					<?php if ( ! empty( $deliverables[ $i ] ) ) : ?>
						<p class="process-step__chip"><?php echo esc_html( $deliverables[ $i ] ); ?></p>
					<?php endif; ?>
				</li>
			<?php endfor; ?>
		</ol>
	</div>
</section>
