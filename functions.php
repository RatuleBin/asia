<?php
/**
 * Denson Construction Services theme bootstrap.
 *
 * @package Denson_Construction
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DCS_THEME_VERSION', '1.4.0' );
define( 'DCS_THEME_DIR', get_template_directory() );
define( 'DCS_THEME_URI', get_template_directory_uri() );

$dcs_includes = array(
	'inc/defaults.php',
	'inc/helpers.php',
	'inc/setup.php',
	'inc/enqueue.php',
	'inc/seo.php',
	'inc/cpt.php',
	'inc/seeder.php',
	'inc/customizer.php',
	'inc/rest-api.php',
);

foreach ( $dcs_includes as $dcs_file ) {
	$dcs_path = DCS_THEME_DIR . '/' . $dcs_file;
	if ( file_exists( $dcs_path ) ) {
		require_once $dcs_path;
	}
}
