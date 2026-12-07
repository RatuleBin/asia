<?php
/**
 * Homepage Credentials bar section.
 *
 * @package Denson_Construction
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- ================= CREDENTIALS ================= -->
<section class="credentials" aria-label="<?php esc_attr_e( 'Company credentials', 'denson-construction' ); ?>">
	<div class="container credentials__grid">
		<?php for ( $i = 1; $i <= 4; $i++ ) :
			$title = dcs_opt( "cred_{$i}_title" );
			$sub   = dcs_opt( "cred_{$i}_sub" );
			if ( '' === trim( (string) $title ) && '' === trim( (string) $sub ) ) {
				continue;
			}
			?>
			<div class="credential reveal">
				<span class="credential__title"><?php echo esc_html( $title ); ?></span>
				<span class="credential__sub"><?php echo esc_html( $sub ); ?></span>
			</div>
		<?php endfor; ?>
	</div>
</section>
