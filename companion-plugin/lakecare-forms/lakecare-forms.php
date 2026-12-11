<?php
/**
 * Plugin Name:       LakeCare Forms
 * Description:       All LakeCare website forms in one plugin: Contact form [care_contact_form] and Care Advocacy Intake form [care_intake_form]. New forms can be added by dropping a folder into /forms/.
 * Version:           1.2.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            LakeCare
 * License:           GPL-2.0-or-later
 * Text Domain:       lakecare-forms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LCF_VERSION', '1.2.0' );
define( 'LCF_FILE', __FILE__ );
define( 'LCF_DIR', plugin_dir_path( __FILE__ ) );
define( 'LCF_MENU_SLUG', 'lakecare-forms' );

/**
 * The old stand-alone plugins use the same shortcodes, AJAX actions and
 * settings. Running both would double-register everything, so stop here and
 * ask the admin to deactivate them. Saved settings and submissions are kept
 * (same option names and post types), so nothing is lost.
 */
if ( class_exists( 'LakeCare_Contact_Form' ) || class_exists( 'LakeCare_Intake_Form' ) ) {
	add_action(
		'admin_notices',
		function () {
			echo '<div class="notice notice-error"><p><strong>LakeCare Forms</strong> is not running yet. Please deactivate the old <em>LakeCare Contact Form</em> and <em>LakeCare Care Advocacy Intake Form</em> plugins first, then reload this page. Your settings and saved submissions will carry over.</p></div>';
		}
	);
	return;
}

require_once LCF_DIR . 'includes/class-lcf-form.php';
require_once LCF_DIR . 'includes/class-lcf-registry.php';

LCF_Registry::instance()->boot();
