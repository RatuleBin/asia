<?php
/**
 * Legacy CARE Project page is intentionally no longer a public LakeCare offering.
 * The former page copy is preserved privately in archive-care-project-private.php
 * until LakeCare confirms what, if anything, should be retained.
 */
if (!defined('ABSPATH')) { exit; }
wp_safe_redirect(home_url('/care-next/'), 301);
exit;
