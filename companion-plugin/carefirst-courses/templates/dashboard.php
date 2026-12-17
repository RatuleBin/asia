<?php
/**
 * Full-screen shell for the student dashboard. Loaded instead of the theme template.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo esc_html( sprintf( /* translators: %s: site name */ __( 'My learning · %s', 'carefirst-courses' ), get_bloginfo( 'name' ) ) ); ?></title>
<?php wp_head(); ?>
</head>
<body <?php body_class( 'cfd-body-page' ); ?>>
<?php wp_body_open(); ?>
<div id="cfd-app" class="cfd-app" aria-live="polite"></div>
<noscript><p style="padding:2rem;font-family:sans-serif"><?php esc_html_e( 'Please turn on JavaScript to use your dashboard.', 'carefirst-courses' ); ?></p></noscript>
<?php wp_footer(); ?>
</body>
</html>
