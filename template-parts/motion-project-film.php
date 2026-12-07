<?php
/** A silent film assembled from real project photographs, not live-action footage. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="motion-feature reveal">
	<div class="motion-feature__copy">
		<p class="eyebrow"><?php esc_html_e( 'Detroit / In motion', 'denson-construction' ); ?></p>
		<h3><?php esc_html_e( 'Real places.', 'denson-construction' ); ?><br><span><?php esc_html_e( 'New possibilities.', 'denson-construction' ); ?></span></h3>
		<p id="projectFilmDescription"><?php esc_html_e( 'A short photo film of Harrison, Glastonbury, Morrell and Balfour. Real Denson projects, brought together in a cinematic edit.', 'denson-construction' ); ?></p>
		<span class="motion-feature__meta"><?php esc_html_e( '12 seconds · Silent project photo film', 'denson-construction' ); ?></span>
		<button class="motion-toggle" type="button" data-motion-toggle="projectFilm" hidden aria-controls="projectFilm" aria-pressed="false" data-play-label="<?php esc_attr_e( 'Play project film', 'denson-construction' ); ?>" data-pause-label="<?php esc_attr_e( 'Pause project film', 'denson-construction' ); ?>"><?php esc_html_e( 'Play project film', 'denson-construction' ); ?> <span aria-hidden="true">&#9654;</span></button>
	</div>
	<div class="motion-stage">
		<video id="projectFilm" data-motion-video controls muted playsinline loop preload="none" width="1280" height="720" poster="<?php echo esc_url( dcs_asset_url( 'assets/video/detroit-project-poster.webp' ) ); ?>" aria-label="<?php esc_attr_e( 'Denson Detroit project photo film', 'denson-construction' ); ?>" aria-describedby="projectFilmDescription">
			<source src="<?php echo esc_url( dcs_asset_url( 'assets/video/detroit-project-film.mp4' ) ); ?>" type="video/mp4">
			<?php esc_html_e( 'Your browser does not support video. Explore the project photo galleries below instead.', 'denson-construction' ); ?>
		</video>
	</div>
</div>
