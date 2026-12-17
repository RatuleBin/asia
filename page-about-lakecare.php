<?php
/** Legacy URL retained as a redirect to the single central About Us page. */
if (!defined('ABSPATH')) { exit; }
wp_safe_redirect(home_url('/about-us/'), 301);
exit;
