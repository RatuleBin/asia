<?php
/**
 * Homepage Credentials bar section with animated stat counters & scrolling marquee.
 *
 * @package Denson_Construction
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$marquee_enabled = (bool) dcs_opt( 'marquee_enable' );
$marquee_items   = dcs_split_lines( dcs_opt( 'marquee_items' ) );
?>
<!-- ================= CREDENTIALS ================= -->
<section class="credentials" aria-label="<?php esc_attr_e( 'Company credentials', 'denson-construction' ); ?>">
	<div class="container credentials__grid">
		<?php for ( $i = 1; $i <= 4; $i++ ) :
			$title = trim( (string) dcs_opt( "cred_{$i}_title" ) );
			$sub   = trim( (string) dcs_opt( "cred_{$i}_sub" ) );
			if ( '' === $title && '' === $sub ) {
				continue;
			}
			// Detect numeric tokens like "16+", "150+", "$2M+" for smooth count-up animation.
			$count_attr = '';
			if ( preg_match( '/^(\$?)(\d+)(M?\+?)$/i', $title, $m ) ) {
				$count_attr = sprintf(
					' data-count-prefix="%s" data-count-target="%s" data-count-suffix="%s"',
					esc_attr( $m[1] ),
					esc_attr( $m[2] ),
					esc_attr( $m[3] )
				);
			}
			?>
			<div class="credential reveal" style="--reveal-delay: <?php echo esc_attr( (string) ( ( $i - 1 ) * 70 ) ); ?>ms;">
				<span class="credential__title"<?php echo $count_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $title ); ?></span>
				<span class="credential__sub"><?php echo esc_html( $sub ); ?></span>
			</div>
		<?php endfor; ?>
	</div>

	<?php if ( $marquee_enabled && ! empty( $marquee_items ) ) : ?>
		<div class="cred-marquee" aria-label="<?php esc_attr_e( 'Verified licenses and certifications', 'denson-construction' ); ?>">
			<div class="cred-marquee__track">
				<?php for ( $loop = 0; $loop < 1; $loop++ ) : ?>
					<ul class="cred-marquee__list"<?php echo 1 === $loop ? ' aria-hidden="true"' : ''; ?>>
						<?php foreach ( $marquee_items as $badge ) : ?>
							<li>
								<span class="cred-marquee__dot" aria-hidden="true"></span>
								<span><?php echo esc_html( $badge ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endfor; ?>
			</div>
		</div>
	<?php endif; ?>
</section>
