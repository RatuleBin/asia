<?php
/**
 * Plugin Name: LakeCare Administrator Capability Recovery
 * Description: Restores WordPress's default Administrator capabilities if manage_options is missing.
 * Version: 1.0.0
 *
 * Keep this recovery safeguard independent of the active theme.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Restore the core Administrator role only when its manage_options capability is absent.
 *
 * @return void
 */
function lakecare_mu_restore_administrator_capabilities() {
	$administrator = get_role( 'administrator' );

	if ( $administrator && $administrator->has_cap( 'manage_options' ) ) {
		return;
	}

	require_once ABSPATH . 'wp-admin/includes/schema.php';
	populate_roles();
}
add_action( 'init', 'lakecare_mu_restore_administrator_capabilities', 0 );
