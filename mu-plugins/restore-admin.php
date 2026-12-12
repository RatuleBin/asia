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
	if ( function_exists( 'populate_roles' ) ) {
		populate_roles();
	}

	// Explicit fallback in case a host's role-population routine did not restore this capability.
	$administrator = get_role( 'administrator' );
	if ( $administrator && ! $administrator->has_cap( 'manage_options' ) ) {
		$administrator->add_cap( 'manage_options' );
	}
}
add_action( 'init', 'lakecare_mu_restore_administrator_capabilities', 0 );
