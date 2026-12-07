<?php
/**
 * 404 Not Found template.
 *
 * @package Denson_Construction
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<section class="section section--warm">
	<div class="container empty-state">
		<p class="eyebrow"><?php esc_html_e( '404 / Page not found', 'denson-construction' ); ?></p>
		<h1 class="h2"><?php esc_html_e( 'We couldn’t find that page.', 'denson-construction' ); ?></h1>
		<p><?php esc_html_e( 'The link may have moved or been updated. Explore our services, Detroit project galleries, or request an estimate below.', 'denson-construction' ); ?></p>
		<div class="hero__actions">
			<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php esc_html_e( 'Back to homepage', 'denson-construction' ); ?> <span class="arrow" aria-hidden="true">&#8599;</span>
			</a>
			<a class="btn btn--light" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">
				<?php esc_html_e( 'Request an estimate', 'denson-construction' ); ?> <span class="arrow" aria-hidden="true">&#8599;</span>
			</a>
		</div>
	</div>
</section>
<?php
get_footer();
