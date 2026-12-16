<?php
/** LakeCare theme setup and site structure. */
if (!defined('ABSPATH')) { exit; }

function lakecare_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', array(
        'height' => 392,
        'width' => 350,
        'flex-height' => true,
        'flex-width' => true,
    ));
    add_theme_support('html5', array('search-form', 'gallery', 'caption', 'style', 'script'));
}
add_action('after_setup_theme', 'lakecare_theme_setup');

/** Return a semantic current-page marker for links in the shared site navigation. */
if (!function_exists('lakecare_current_page_attribute')) {
    function lakecare_current_page_attribute($is_current) {
        return $is_current ? ' aria-current="page"' : '';
    }
}

/**
 * Repair a damaged built-in Administrator role at the start of a request only
 * when manage_options is missing. Core role defaults are restored additively;
 * an already-correct role causes no writes.
 */
function lakecare_restore_default_administrator_caps() {
    $administrator = get_role('administrator');
    if ($administrator && $administrator->has_cap('manage_options')) {
        return;
    }

    // Also recover if the built-in Administrator role itself is missing.
    require_once ABSPATH . 'wp-admin/includes/schema.php';
    if (function_exists('populate_roles')) {
        populate_roles();
    }

    // Guarantee the key settings capability even if a host has trimmed core's
    // role population helpers. This only adds a missing capability.
    $administrator = get_role('administrator');
    if ($administrator && !$administrator->has_cap('manage_options')) {
        $administrator->add_cap('manage_options');
    }
}
add_action('init', 'lakecare_restore_default_administrator_caps', 1);

/** True only on an authorized admin request that is preparing standalone bundled plugins. */
function lakecare_is_companion_setup_request() {
    return is_admin() && current_user_can('install_plugins') && current_user_can('activate_plugins') && '1' === (string) get_option('lakecare_bundled_plugins_pending', '0');
}

/**
 * Load LakeCare Forms from the theme so contact and intake forms do not require
 * a separately installed plugin. If the standalone plugin is active, let it
 * own the bootstrap for this request to avoid duplicate classes and hooks.
 */
function lakecare_boot_embedded_forms() {
    if (lakecare_is_companion_setup_request()) { return; }
    // Forms load by default so the Contact page has its shortcode; hosts may disable
    // the embedded module explicitly, or define ENABLE_EMBEDDED_FORMS as false.
    if (defined('LAKECARE_ENABLE_EMBEDDED_FORMS') && true !== LAKECARE_ENABLE_EMBEDDED_FORMS) {
        $GLOBALS['lakecare_forms_boot_issue'] = 'Embedded forms are explicitly disabled by LAKECARE_ENABLE_EMBEDDED_FORMS.';
        return;
    }
    if (defined('LAKECARE_DISABLE_EMBEDDED_FORMS') && true === LAKECARE_DISABLE_EMBEDDED_FORMS) {
        $GLOBALS['lakecare_forms_boot_issue'] = 'Embedded forms are explicitly disabled by LAKECARE_DISABLE_EMBEDDED_FORMS.';
        return;
    }
    if (class_exists('LCF_Registry', false)) {
        return;
    }

    // Avoid duplicate shortcodes if either legacy standalone form is active.
    if (class_exists('LakeCare_Contact_Form', false) || class_exists('LakeCare_Intake_Form', false)) {
        $GLOBALS['lakecare_forms_boot_issue'] = 'A legacy standalone LakeCare contact or intake plugin is active and is blocking the consolidated forms module.';
        return;
    }

    $forms_dir = trailingslashit(get_template_directory()) . 'companion-plugin/lakecare-forms/';
    if (!is_readable($forms_dir . 'includes/class-lcf-form.php') || !is_readable($forms_dir . 'includes/class-lcf-registry.php')) {
        $GLOBALS['lakecare_forms_boot_issue'] = 'LakeCare Forms files are missing from the active theme.';
        return;
    }

    if (!defined('LCF_VERSION')) { define('LCF_VERSION', '1.3.2'); }
    if (!defined('LCF_FILE')) { define('LCF_FILE', $forms_dir . 'lakecare-forms.php'); }
    if (!defined('LCF_DIR')) { define('LCF_DIR', $forms_dir); }
    if (!defined('LCF_MENU_SLUG')) { define('LCF_MENU_SLUG', 'lakecare-forms'); }
    if (!defined('LCF_THEME_MODE')) { define('LCF_THEME_MODE', true); }

    require_once $forms_dir . 'includes/class-lcf-form.php';
    require_once $forms_dir . 'includes/class-lcf-registry.php';
    LCF_Registry::instance()->boot();
}
add_action('after_setup_theme', 'lakecare_boot_embedded_forms', 20);

/** Keep a visible Forms admin entry even when the embedded module is disabled or blocked. */
function lakecare_forms_fallback_admin_menu() {
    if (!current_user_can('manage_options') || class_exists('LCF_Registry', false)) { return; }
    add_menu_page('LakeCare Forms Status', 'LakeCare Forms', 'manage_options', 'lakecare-forms', 'lakecare_forms_fallback_admin_page', 'dashicons-feedback', 26);
}
add_action('admin_menu', 'lakecare_forms_fallback_admin_menu', 99);

function lakecare_forms_fallback_admin_page() {
    if (!current_user_can('manage_options')) { return; }
    $issue = isset($GLOBALS['lakecare_forms_boot_issue']) ? $GLOBALS['lakecare_forms_boot_issue'] : 'The consolidated LakeCare Forms module did not register on this request.';
    $zip_path = trailingslashit(get_template_directory()) . 'companion-plugin/lakecare-forms.zip';
    ?>
    <div class="wrap">
      <h1>LakeCare Forms</h1>
      <div class="notice notice-warning inline"><p><strong>The forms manager is not active.</strong> <?php echo esc_html($issue); ?></p></div>
      <p>To avoid duplicate form handlers, deactivate any old standalone LakeCare Contact Form or Care Advocacy Intake plugins, then reload this page. Your saved submissions and settings are retained.</p>
      <?php if (is_readable($zip_path) && current_user_can('install_plugins')) : ?>
        <p><a class="button button-primary" href="<?php echo esc_url(get_template_directory_uri() . '/companion-plugin/lakecare-forms.zip'); ?>">Download the current LakeCare Forms plugin</a></p>
      <?php endif; ?>
      <p><a href="<?php echo esc_url(admin_url('plugins.php')); ?>">Open Plugins</a></p>
    </div>
    <?php
}

/** Load Session Booking from the theme when its standalone plugin is inactive. */
function lakecare_boot_embedded_session_booking() {
    if (lakecare_is_companion_setup_request()) { return; }
    // Online booking is disabled by default; explicitly opt in from wp-config.php to load it.
    if (!defined('LAKECARE_ENABLE_EMBEDDED_SESSION_BOOKING') || true !== LAKECARE_ENABLE_EMBEDDED_SESSION_BOOKING) {
        return;
    }
    if (defined('LAKECARE_DISABLE_EMBEDDED_SESSION_BOOKING') && true === LAKECARE_DISABLE_EMBEDDED_SESSION_BOOKING) {
        return;
    }
    if (class_exists('SSB', false)) {
        return;
    }
    $plugin_file = trailingslashit(get_template_directory()) . 'companion-plugin/lakecare-session-booking/session-booking.php';
    if (!is_readable($plugin_file)) {
        return;
    }
    if (!defined('SSB_THEME_MODE')) { define('SSB_THEME_MODE', true); }
    require_once $plugin_file;
}
add_action('after_setup_theme', 'lakecare_boot_embedded_session_booking', 21);

/** Load CareFirst Courses by default; an explicit disable flag remains available. */
function lakecare_boot_embedded_carefirst_courses() {
    if (lakecare_is_companion_setup_request()) { return; }
    if (defined('LAKECARE_DISABLE_EMBEDDED_CAREFIRST_COURSES') && true === LAKECARE_DISABLE_EMBEDDED_CAREFIRST_COURSES) {
        return;
    }
    if (function_exists('carefirst_lms_activate')) {
        return;
    }
    $plugin_file = trailingslashit(get_template_directory()) . 'companion-plugin/carefirst-courses/carefirst-courses.php';
    if (!is_readable($plugin_file)) {
        return;
    }
    if (!defined('CAREFIRST_LMS_THEME_MODE')) { define('CAREFIRST_LMS_THEME_MODE', true); }
    require_once $plugin_file;
}
add_action('after_setup_theme', 'lakecare_boot_embedded_carefirst_courses', 22);

/** Explain where theme-integrated tools live and offer their current standalone packages. */
function lakecare_embedded_modules_admin_notice() {
    if (!is_admin() || !current_user_can('manage_options') || !function_exists('get_current_screen')) {
        return;
    }
    $screen = get_current_screen();
    if (!$screen || !in_array($screen->id, array('plugins', 'plugins-network'), true)) {
        return;
    }
    $forms_zip = trailingslashit(get_template_directory()) . 'companion-plugin/lakecare-forms.zip';
    $courses_zip = trailingslashit(get_template_directory()) . 'companion-plugin/carefirst-courses.zip';
    echo '<div class="notice notice-info"><p><strong>LakeCare tools are loaded from the active theme.</strong> Manage form submissions under <a href="' . esc_url(admin_url('admin.php?page=lakecare-forms')) . '">LakeCare Forms</a>, Academy courses/students/payments under <a href="' . esc_url(admin_url('edit.php?post_type=carefirst_course')) . '">CareFirst Academy</a>, and configuration under <a href="' . esc_url(admin_url('admin.php?page=carefirst-settings')) . '">Academy Settings</a>. Theme-loaded modules do not appear as separate rows in this Plugins list.';
    if (current_user_can('install_plugins') && is_readable($forms_zip) && is_readable($courses_zip)) {
        echo ' If you specifically need standalone plugin entries, download the current packages: <a href="' . esc_url(get_template_directory_uri() . '/companion-plugin/lakecare-forms.zip') . '">LakeCare Forms</a> · <a href="' . esc_url(get_template_directory_uri() . '/companion-plugin/carefirst-courses.zip') . '">CareFirst Courses</a>.';
    }
    echo '</p></div>';
}
add_action('admin_notices', 'lakecare_embedded_modules_admin_notice');

/** Warn administrators when an older separately installed module hides newer theme-bundled settings. */
function lakecare_bundled_module_update_notices() {
    if (!is_admin() || !current_user_can('manage_options') || !function_exists('get_file_data')) { return; }
    $modules = array(
        array('name' => 'CareFirst Courses', 'running' => defined('CAREFIRST_LMS_VERSION') ? CAREFIRST_LMS_VERSION : '', 'file' => '/companion-plugin/carefirst-courses/carefirst-courses.php', 'zip' => '/companion-plugin/carefirst-courses.zip'),
        array('name' => 'LakeCare Forms', 'running' => defined('LCF_VERSION') ? LCF_VERSION : '', 'file' => '/companion-plugin/lakecare-forms/lakecare-forms.php', 'zip' => '/companion-plugin/lakecare-forms.zip'),
    );
    foreach ($modules as $module) {
        $source = trailingslashit(get_template_directory()) . ltrim($module['file'], '/');
        if (!$module['running'] || !is_readable($source)) { continue; }
        $header = get_file_data($source, array('Version' => 'Version'));
        $bundled_version = isset($header['Version']) ? $header['Version'] : '';
        if (!$bundled_version || !version_compare($module['running'], $bundled_version, '<')) { continue; }
        echo '<div class="notice notice-warning"><p><strong>' . esc_html($module['name']) . ' needs an update.</strong> The active standalone plugin is version ' . esc_html($module['running']) . ', while this theme includes version ' . esc_html($bundled_version) . '. New settings or fixes may not appear until you update the plugin. <a href="' . esc_url(get_template_directory_uri() . $module['zip']) . '">Download the current package</a> and replace the installed plugin from Plugins → Add Plugin → Upload Plugin. Existing plugin settings are stored in WordPress and are retained.</p></div>';
    }
}
add_action('admin_notices', 'lakecare_bundled_module_update_notices', 5);

/** Put the integrated forms and Academy screens one click away on the admin dashboard. */
function lakecare_modules_dashboard_widget() {
    if (!current_user_can('manage_options')) { return; }
    wp_add_dashboard_widget('lakecare_modules_widget', 'LakeCare Website Tools', function () {
        echo '<p>Manage contact form submissions and Academy courses from the WordPress dashboard:</p><p><a class="button button-primary" href="' . esc_url(admin_url('admin.php?page=lakecare-forms')) . '">Open LakeCare Forms</a> <a class="button" href="' . esc_url(admin_url('edit.php?post_type=carefirst_course')) . '">Open CareFirst Academy</a> <a class="button" href="' . esc_url(admin_url('admin.php?page=carefirst-settings')) . '">Academy Settings</a></p><p class="description">These tools are loaded from the LakeCare theme, so they may not appear as separate plugins in the Plugins list.</p>';
    });
}
add_action('wp_dashboard_setup', 'lakecare_modules_dashboard_widget');

/** Flag bundled plugin setup after an explicit theme activation; setup runs on the next capable admin request. */
function lakecare_schedule_bundled_plugin_activation() {
    update_option('lakecare_bundled_plugins_pending', '1', false);
}
add_action('after_switch_theme', 'lakecare_schedule_bundled_plugin_activation', 30);

function lakecare_bundled_plugin_packages() {
    $root = trailingslashit(get_template_directory());
    return array(
        'LakeCare Forms' => array('plugin' => 'lakecare-forms/lakecare-forms.php', 'package' => $root . 'companion-plugin/lakecare-forms.zip'),
        'CareFirst Courses' => array('plugin' => 'carefirst-courses/carefirst-courses.php', 'package' => $root . 'companion-plugin/carefirst-courses.zip'),
        'Session Booking' => array('plugin' => 'lakecare-session-booking/session-booking.php', 'package' => $root . 'companion-plugin/lakecare-session-booking.zip'),
    );
}

/** Save a one-request setup summary for the administrator. */
function lakecare_store_bundled_setup_result($messages, $ok) {
    set_transient('lakecare_bundled_setup_result', array('messages' => (array) $messages, 'ok' => (bool) $ok), 10 * MINUTE_IN_SECONDS);
}

/** Install/upgrade to the theme-bundled package and activate each companion plugin. */
function lakecare_install_and_activate_bundled_plugins() {
    if (!lakecare_is_companion_setup_request()) { return; }
    $lock_key = 'lakecare_bundled_plugin_install_lock';
    $lock_time = (int) get_option($lock_key, 0);
    if ($lock_time && (time() - $lock_time) < 600) { return; }
    if ($lock_time) { delete_option($lock_key); }
    if (!add_option($lock_key, time(), '', 'no')) { return; }
    if (!function_exists('get_plugins')) {
        require_once ABSPATH . 'wp-admin/includes/plugin.php';
    }
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';

    // The consolidated Forms module intentionally refuses to run beside the old standalone forms.
    $all_plugins = get_plugins();
    $legacy_forms = array();
    foreach ($all_plugins as $file => $data) {
        $name = isset($data['Name']) ? trim($data['Name']) : '';
        if (in_array($name, array('LakeCare Contact Form', 'LakeCare Care Advocacy Intake Form'), true) && is_plugin_active($file)) {
            $legacy_forms[] = $file;
        }
    }
    if ($legacy_forms) {
        deactivate_plugins($legacy_forms, false);
        delete_option($lock_key);
        lakecare_store_bundled_setup_result(array('Deactivated legacy LakeCare form plugins to prevent duplicate form handlers. Existing submissions and settings are retained; setup will continue on the next request.'), true);
        wp_safe_redirect(admin_url('plugins.php?lakecare_companion_setup=retry'));
        exit;
    }

    $messages = array();
    $failed = false;
    foreach (lakecare_bundled_plugin_packages() as $name => $module) {
        $plugin_file = $module['plugin'];
        $package = $module['package'];
        if (!is_readable($package)) {
            $messages[] = $name . ': bundled ZIP is missing or unreadable.';
            $failed = true;
            continue;
        }

        $all_plugins = get_plugins();
        $installed_version = isset($all_plugins[$plugin_file]['Version']) ? $all_plugins[$plugin_file]['Version'] : '';
        $plugin_path = trailingslashit(WP_PLUGIN_DIR) . $plugin_file;
        $bundle_header = get_file_data(trailingslashit(get_template_directory()) . 'companion-plugin/' . dirname($plugin_file) . '/' . basename($plugin_file), array('Version' => 'Version'));
        $bundle_version = isset($bundle_header['Version']) ? $bundle_header['Version'] : '';
        $needs_install = ! $installed_version;
        $needs_update = $installed_version && $bundle_version && version_compare($installed_version, $bundle_version, '<');

        if ($needs_install || $needs_update) {
            $temporary_zip = wp_tempnam(basename($package));
            if (!$temporary_zip || !copy($package, $temporary_zip)) {
                $messages[] = $name . ': could not prepare the bundled package.';
                $failed = true;
                continue;
            }
            $skin = new Automatic_Upgrader_Skin();
            $upgrader = new Plugin_Upgrader($skin);
            $local_package = static function ($reply, $requested_package) use ($temporary_zip) {
                return $requested_package === $temporary_zip ? $temporary_zip : $reply;
            };
            add_filter('upgrader_pre_download', $local_package, 10, 2);
            $installed = $upgrader->install($temporary_zip, array('overwrite_package' => true));
            remove_filter('upgrader_pre_download', $local_package, 10);
            if (file_exists($temporary_zip)) { wp_delete_file($temporary_zip); }
            if (is_wp_error($installed) || !$installed || !file_exists($plugin_path)) {
                $error = is_wp_error($installed) ? $installed->get_error_message() : 'WordPress could not install the package.';
                $messages[] = $name . ': ' . $error;
                $failed = true;
                continue;
            }
            $all_plugins = get_plugins();
            $messages[] = $name . ' updated to ' . (isset($all_plugins[$plugin_file]['Version']) ? $all_plugins[$plugin_file]['Version'] : $bundle_version) . '.';
        }

        if (!is_plugin_active($plugin_file)) {
            $activated = activate_plugin($plugin_file, '', false, false);
            if (is_wp_error($activated)) {
                $messages[] = $name . ': activation failed — ' . $activated->get_error_message();
                $failed = true;
                continue;
            }
        } else {
            $messages[] = $name . ' is already active.';
        }
    }

    delete_option('lakecare_bundled_plugins_pending');
    delete_option($lock_key);
    lakecare_store_bundled_setup_result($messages, !$failed);
    wp_safe_redirect(admin_url('plugins.php?lakecare_companion_setup=complete'));
    exit;
}
add_action('admin_init', 'lakecare_install_and_activate_bundled_plugins', 1);

/** Show the outcome of automatic plugin setup after theme activation. */
function lakecare_bundled_setup_admin_notice() {
    if (!is_admin() || !current_user_can('manage_options')) { return; }
    $result = get_transient('lakecare_bundled_setup_result');
    if (!is_array($result) || empty($_GET['lakecare_companion_setup'])) { return; }
    delete_transient('lakecare_bundled_setup_result');
    $class = !empty($result['ok']) ? 'notice-success' : 'notice-warning';
    echo '<div class="notice ' . esc_attr($class) . ' is-dismissible"><p><strong>LakeCare plugin setup:</strong><br>' . esc_html(implode(' ', $result['messages'])) . '</p></div>';
}
add_action('admin_notices', 'lakecare_bundled_setup_admin_notice');

/**
 * Keep the CareFirst student-only wp-admin redirect from blocking users who
 * have legitimate WordPress site/plugin management capabilities. This is a
 * redirect exception only; WordPress still enforces access on each admin page.
 */
function lakecare_allow_staff_wp_admin_access($block_admin) {
    $staff_capabilities = array(
        'manage_options',
        'edit_theme_options',
        'edit_css',
        'customize',
        'edit_posts',
        'edit_pages',
        'upload_files',
        'manage_woocommerce',
        'activate_plugins',
        'install_plugins',
        'update_plugins',
        'edit_plugins',
        'switch_themes',
    );

    foreach ($staff_capabilities as $capability) {
        if (current_user_can($capability)) {
            return false;
        }
    }

    return $block_admin;
}
add_filter('carefirst_lms_block_admin', 'lakecare_allow_staff_wp_admin_access', 10, 1);

/** Use the LakeCare logo as the public site icon when the theme renders the page head. */
function lakecare_theme_favicon() {
    remove_action('wp_head', 'wp_site_icon', 99);
    $favicon_url = get_theme_file_uri('/assets/images/lakecare-favicon.png');
    $favicon_ico_url = get_theme_file_uri('/assets/images/lakecare-favicon.ico');
    $touch_icon_url = get_theme_file_uri('/assets/images/apple-touch-icon.png');
    printf('<link rel="icon" type="image/png" sizes="64x64" href="%s">' . "\n", esc_url($favicon_url));
    printf('<link rel="shortcut icon" href="%s">' . "\n", esc_url($favicon_ico_url));
    printf('<link rel="apple-touch-icon" sizes="180x180" href="%s">' . "\n", esc_url($touch_icon_url));
}
add_action('wp_head', 'lakecare_theme_favicon', 1);

function lakecare_enqueue_assets() {
    $theme_dir = get_template_directory();
    $theme_uri = get_template_directory_uri();
    $theme_css_path = get_stylesheet_directory() . '/style.css';
    $theme_css_version = file_exists($theme_css_path) ? (string) filemtime($theme_css_path) : '1.0.0';

    wp_enqueue_style('lakecare-google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Judson:ital,wght@0,400;0,700;1,400&display=swap', array(), null);
    wp_enqueue_style('lakecare-theme', get_stylesheet_uri(), array('lakecare-google-fonts'), $theme_css_version);

    if (is_front_page()) {
        $home_path = $theme_dir . '/assets/css/home-page.css';
        $home_version = file_exists($home_path) ? (string) filemtime($home_path) : '1.0.0';
        wp_enqueue_style('lakecare-home-page', $theme_uri . '/assets/css/home-page.css', array('lakecare-theme'), $home_version);
    }

    if (is_page('about-lakecare')) {
        $about_path = $theme_dir . '/assets/css/about-lakecare.css';
        $about_version = file_exists($about_path) ? (string) filemtime($about_path) : '1.0.0';
        wp_enqueue_style('lakecare-about-lakecare', $theme_uri . '/assets/css/about-lakecare.css', array('lakecare-theme'), $about_version);
    }
    if (is_page('about-us')) {
        $about_us_path = $theme_dir . '/assets/css/about-us.css';
        $about_us_version = file_exists($about_us_path) ? (string) filemtime($about_us_path) : '1.0.0';
        wp_enqueue_style('lakecare-about-us', $theme_uri . '/assets/css/about-us.css', array('lakecare-theme'), $about_us_version);
    }
    if (is_page('our-team')) {
        $team_path = $theme_dir . '/assets/css/our-team.css';
        $team_version = file_exists($team_path) ? (string) filemtime($team_path) : '1.0.0';
        wp_enqueue_style('lakecare-our-team', $theme_uri . '/assets/css/our-team.css', array('lakecare-theme'), $team_version);
    }
    if (is_page(array('kewa-lake', 'keziah-kazi', 'nason-buchanan'))) {
        $team_profile_path = $theme_dir . '/assets/css/team-profiles.css';
        $team_profile_version = file_exists($team_profile_path) ? (string) filemtime($team_profile_path) : '1.0.0';
        wp_enqueue_style('lakecare-team-profiles', $theme_uri . '/assets/css/team-profiles.css', array('lakecare-theme'), $team_profile_version);
    }
    if (is_page('privacy-policy')) {
        $privacy_path = $theme_dir . '/assets/css/privacy-policy.css';
        $privacy_version = file_exists($privacy_path) ? (string) filemtime($privacy_path) : '1.0.0';
        wp_enqueue_style('lakecare-privacy', $theme_uri . '/assets/css/privacy-policy.css', array('lakecare-theme'), $privacy_version);
    }
    if (is_page('care-next')) {
        $care_next_path = $theme_dir . '/assets/css/care-next.css';
        $care_next_version = file_exists($care_next_path) ? (string) filemtime($care_next_path) : '1.0.0';
        wp_enqueue_style('lakecare-care-next', $theme_uri . '/assets/css/care-next.css', array('lakecare-theme'), $care_next_version);
    }
    if (is_page('care-faith')) {
        $care_faith_path = $theme_dir . '/assets/css/care-faith.css';
        $care_faith_version = file_exists($care_faith_path) ? (string) filemtime($care_faith_path) : '1.0.0';
        wp_enqueue_style('lakecare-care-faith', $theme_uri . '/assets/css/care-faith.css', array('lakecare-theme'), $care_faith_version);
    }
    if (is_page('care-advocacy')) {
        $care_advocacy_path = $theme_dir . '/assets/css/care-advocacy.css';
        $care_advocacy_version = file_exists($care_advocacy_path) ? (string) filemtime($care_advocacy_path) : '1.0.0';
        wp_enqueue_style('lakecare-care-advocacy', $theme_uri . '/assets/css/care-advocacy.css', array('lakecare-theme'), $care_advocacy_version);
    }
    if (is_page('partnership')) {
        $partnership_path = $theme_dir . '/assets/css/partnership.css';
        $partnership_version = file_exists($partnership_path) ? (string) filemtime($partnership_path) : '1.0.0';
        wp_enqueue_style('lakecare-partnership', $theme_uri . '/assets/css/partnership.css', array('lakecare-theme'), $partnership_version);
    }
    if (is_page('care-community')) {
        $care_community_path = $theme_dir . '/assets/css/care-community.css';
        $care_community_version = file_exists($care_community_path) ? (string) filemtime($care_community_path) : '1.0.0';
        wp_enqueue_style('lakecare-care-community', $theme_uri . '/assets/css/care-community.css', array('lakecare-theme'), $care_community_version);
    }
    if (is_page('matters-of-the-heart')) {
        $moth_path = $theme_dir . '/assets/css/matters-of-the-heart.css';
        $moth_version = file_exists($moth_path) ? (string) filemtime($moth_path) : '1.0.0';
        wp_enqueue_style('lakecare-matters-of-the-heart', $theme_uri . '/assets/css/matters-of-the-heart.css', array('lakecare-theme'), $moth_version);
    }
    if (is_page(array('carefirst-academy', 'academy-courses', 'student-login'))) {
        $academy_path = $theme_dir . '/assets/css/carefirst-academy.css';
        $academy_version = file_exists($academy_path) ? (string) filemtime($academy_path) : '1.0.0';
        wp_enqueue_style('lakecare-carefirst-academy', $theme_uri . '/assets/css/carefirst-academy.css', array('lakecare-theme'), $academy_version);
    }
    if (is_page('academy-courses')) {
        $academy_courses_path = $theme_dir . '/assets/css/carefirst-academy-courses.css';
        $academy_courses_version = file_exists($academy_courses_path) ? (string) filemtime($academy_courses_path) : '1.0.0';
        wp_enqueue_style('lakecare-carefirst-academy-courses', $theme_uri . '/assets/css/carefirst-academy-courses.css', array('lakecare-carefirst-academy'), $academy_courses_version);
    }

    if (is_page('contact-us')) {
        $contact_path = $theme_dir . '/assets/css/contact-us.css';
        $contact_version = file_exists($contact_path) ? (string) filemtime($contact_path) : '1.0.0';
        wp_enqueue_style('lakecare-contact-us', $theme_uri . '/assets/css/contact-us.css', array('lakecare-theme'), $contact_version);
    }

    $nav_script = $theme_dir . '/assets/js/site-navigation.js';
    wp_enqueue_script('lakecare-navigation', $theme_uri . '/assets/js/site-navigation.js', array(), file_exists($nav_script) ? (string) filemtime($nav_script) : '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'lakecare_enqueue_assets');

/** Load the shared typography and brand system after page-specific styles. */
function lakecare_enqueue_design_system() {
    $design_path = get_template_directory() . '/assets/css/design-system.css';
    $design_uri = get_template_directory_uri() . '/assets/css/design-system.css';
    wp_enqueue_style(
        'lakecare-design-system',
        $design_uri,
        array('lakecare-theme'),
        file_exists($design_path) ? (string) filemtime($design_path) : '1.0.0'
    );
}
add_action('wp_enqueue_scripts', 'lakecare_enqueue_design_system', 100);

// The theme already loads the LakeCare Inter/Judson font pair used by the companion booking plugin.
add_filter('ssb_load_google_fonts', '__return_false');

/** Keep retired or placement-pending initiatives from rendering as public offerings. */
function lakecare_redirect_unapproved_initiative_pages() {
    if (is_page(array('the-care-project', 'care-project'))) {
        wp_safe_redirect(home_url('/care-next/'), 301);
        exit;
    }
    if (is_page('sustainability-in-life')) {
        wp_safe_redirect(home_url('/about-us/'), 301);
        exit;
    }
}
add_action('template_redirect', 'lakecare_redirect_unapproved_initiative_pages', 0);

function lakecare_page_definitions() {
    return array(
        array('title' => 'Home', 'slug' => 'home'),
        array('title' => 'About Us', 'slug' => 'about-us', 'template' => 'page-about-us.php'),
        array('title' => 'Our Team', 'slug' => 'our-team', 'template' => 'page-our-team.php'),
        array('title' => 'Kewa Lake', 'slug' => 'kewa-lake', 'parent' => 'our-team', 'template' => 'page-kewa-lake.php'),
        array('title' => 'Keziah Kazi', 'slug' => 'keziah-kazi', 'parent' => 'our-team', 'template' => 'page-keziah-kazi.php'),
        array('title' => 'Nason Buchanan', 'slug' => 'nason-buchanan', 'parent' => 'our-team', 'template' => 'page-nason-buchanan.php'),
        array('title' => 'About LakeCare', 'slug' => 'about-lakecare', 'template' => 'page-about-lakecare.php'),
        array('title' => 'CareFirst Academy', 'slug' => 'carefirst-academy', 'template' => 'page-carefirst-academy.php'),
        array('title' => 'Academy Courses', 'slug' => 'academy-courses', 'template' => 'page-academy-courses.php', 'content' => '[carefirst_courses]'),
        array('title' => 'Student Login', 'slug' => 'student-login', 'template' => 'page-student-login.php'),
        array('title' => 'CARE Advocacy', 'slug' => 'care-advocacy', 'template' => 'page-care-advocacy.php'),
        array('title' => 'Matters of the Heart', 'slug' => 'matters-of-the-heart', 'template' => 'page-matters-of-the-heart.php'),
        array('title' => 'CARE Next', 'slug' => 'care-next', 'template' => 'page-care-next.php'),
        array('title' => 'CARE Faith Youth', 'slug' => 'care-faith', 'parent' => 'care-next', 'template' => 'page-care-faith.php'),
        array('title' => 'CARE Community Youth', 'slug' => 'care-community', 'parent' => 'care-next', 'template' => 'page-care-community.php'),
        array('title' => 'CARE Media', 'slug' => 'care-media', 'template' => 'page-care-media.php'),
        array('title' => 'Schedule a Session', 'slug' => 'booking-now', 'template' => 'page-booking-now.php', 'content' => '[session_booking]'),
        array('title' => 'Partnerships', 'slug' => 'partnership', 'template' => 'page-partnership.php'),
        array('title' => 'Contact Us', 'slug' => 'contact-us', 'template' => 'page-contact-us.php'),
        array('title' => 'Privacy Policy', 'slug' => 'privacy-policy', 'template' => 'page-privacy-policy.php'),
    );
}

function lakecare_ensure_pages() {
    $page_ids = array();
    foreach (lakecare_page_definitions() as $page) {
        $lookup_path = !empty($page['parent']) ? $page['parent'] . '/' . $page['slug'] : $page['slug'];
        $existing = get_page_by_path($lookup_path, OBJECT, 'page');
        if (!$existing && !empty($page['parent'])) {
            $existing = get_page_by_path($page['slug'], OBJECT, 'page');
        }
        $parent_id = !empty($page['parent']) && !empty($page_ids[$page['parent']]) ? $page_ids[$page['parent']] : 0;
        if ($existing) {
            // Existing pages may contain user-authored content and settings; never rewrite them.
            // Student Login is a required system route: attach its branded template if this page
            // was created earlier without the expected template, without changing its content.
            if ('student-login' === $page['slug']) {
                if ('page-student-login.php' !== get_page_template_slug($existing->ID)) {
                    update_post_meta($existing->ID, '_wp_page_template', 'page-student-login.php');
                }
                if ('publish' !== $existing->post_status) {
                    wp_update_post(array('ID' => (int) $existing->ID, 'post_status' => 'publish'));
                }
            }
            $page_ids[$page['slug']] = (int) $existing->ID;
            continue;
        }
        $id = wp_insert_post(array(
            'post_type' => 'page',
            'post_status' => 'publish',
            'post_title' => $page['title'],
            'post_name' => $page['slug'],
            'post_parent' => $parent_id,
            'post_content' => !empty($page['content']) ? $page['content'] : '',
        ));
        if (!is_wp_error($id) && $id) {
            $page_ids[$page['slug']] = (int) $id;
            if (!empty($page['template'])) {
                update_post_meta($id, '_wp_page_template', $page['template']);
            }
        }
    }
    return $page_ids;
}

/** Provision the requested pages once per theme structure version. */
function lakecare_provision_site() {
    if (get_option('lakecare_site_structure_version') === '21') { return; }

    // Prevent simultaneous first page loads from creating duplicate pages.
    $lock_option = 'lakecare_site_structure_lock';
    $lock_time = (int) get_option($lock_option, 0);
    if ($lock_time && (time() - $lock_time) > 300) {
        delete_option($lock_option);
    }
    if (!add_option($lock_option, time(), '', 'no')) { return; }

    try {
        if (get_option('lakecare_site_structure_version') === '21') { return; }
        $page_ids = lakecare_ensure_pages();

        foreach (lakecare_page_definitions() as $page) {
            if (empty($page_ids[$page['slug']])) { return; }
        }

        // Set the supplied Home page only on explicit theme activation, and never
        // replace a front page that the site owner has already selected.
        if (
            'after_switch_theme' === current_filter()
            && !empty($page_ids['home'])
            && !(int) get_option('page_on_front', 0)
        ) {
            update_option('show_on_front', 'page');
            update_option('page_on_front', $page_ids['home']);
        }
        if (!empty($page_ids['privacy-policy']) && !get_option('wp_page_for_privacy_policy')) {
            update_option('wp_page_for_privacy_policy', $page_ids['privacy-policy']);
        }
        update_option('lakecare_site_structure_version', '21');
    } finally {
        delete_option($lock_option);
    }
}
add_action('init', 'lakecare_provision_site', 20);
add_action('after_switch_theme', 'lakecare_provision_site');

/** Return the cache integrations that the theme can safely request to purge. */
function lakecare_cache_integrations() {
    $integrations = array();
    if (defined('LSCWP_V')) { $integrations[] = 'LiteSpeed Cache'; }
    if (function_exists('rocket_clean_domain')) { $integrations[] = 'WP Rocket'; }
    if (function_exists('w3tc_flush_all')) { $integrations[] = 'W3 Total Cache'; }
    if (function_exists('wp_cache_clear_cache')) { $integrations[] = 'WP Super Cache'; }
    if (function_exists('sg_cachepress_purge_cache')) { $integrations[] = 'SiteGround Optimizer'; }
    if (class_exists('autoptimizeCache')) { $integrations[] = 'Autoptimize'; }
    return $integrations;
}

/** Purge supported page/asset caches without deleting transients or flushing shared object caches. */
function lakecare_purge_supported_caches() {
    static $purged_this_request = null;
    if (is_array($purged_this_request)) { return $purged_this_request; }
    $purged = array();
    $run = static function ($name, $callback) use (&$purged) {
        try {
            $callback();
            $purged[] = $name;
        } catch (Throwable $error) {
            // Cache plugins must not break page publishing or theme updates.
            error_log('LakeCare cache purge failed for ' . $name . '.');
        }
    };

    if (defined('LSCWP_V')) {
        $run('LiteSpeed Cache', static function () { do_action('litespeed_purge_all'); });
    }
    if (function_exists('rocket_clean_domain')) {
        $run('WP Rocket', static function () { rocket_clean_domain(); });
    }
    if (function_exists('w3tc_flush_all')) {
        $run('W3 Total Cache', static function () { w3tc_flush_all(); });
    }
    if (function_exists('wp_cache_clear_cache')) {
        $run('WP Super Cache', static function () { wp_cache_clear_cache(); });
    }
    if (function_exists('sg_cachepress_purge_cache')) {
        $run('SiteGround Optimizer', static function () { sg_cachepress_purge_cache(); });
    }
    if (class_exists('autoptimizeCache') && is_callable(array('autoptimizeCache', 'clearall'))) {
        $run('Autoptimize', static function () { autoptimizeCache::clearall(); });
    }
    $purged_this_request = $purged;
    return $purged_this_request;
}

/** Automatically refresh supported page caches when public content changes. */
function lakecare_purge_cache_after_public_save($post_id, $post, $update) {
    if (wp_is_post_revision($post_id) || wp_is_post_autosave($post_id) || ! ($post instanceof WP_Post)) { return; }
    if ('publish' === $post->post_status) { lakecare_purge_supported_caches(); }
}
add_action('save_post', 'lakecare_purge_cache_after_public_save', 20, 3);
function lakecare_purge_cache_after_status_change($new_status, $old_status, $post) {
    if (($new_status === $old_status) || ! ($post instanceof WP_Post)) { return; }
    if ('publish' === $new_status || 'publish' === $old_status) { lakecare_purge_supported_caches(); }
}
add_action('transition_post_status', 'lakecare_purge_cache_after_status_change', 10, 3);
function lakecare_purge_cache_after_public_delete($post_id, $post) {
    if ($post instanceof WP_Post && 'publish' === $post->post_status) { lakecare_purge_supported_caches(); }
}
add_action('deleted_post', 'lakecare_purge_cache_after_public_delete', 10, 2);
add_action('customize_save_after', 'lakecare_purge_supported_caches');
add_action('after_switch_theme', 'lakecare_purge_supported_caches', 20);

/** Purge caches after WordPress updates the active LakeCare theme. */
function lakecare_purge_cache_after_theme_update($upgrader, $options) {
    if (!is_array($options) || empty($options['type']) || 'theme' !== $options['type'] || empty($options['themes']) || ! is_array($options['themes'])) { return; }
    if (in_array(get_stylesheet(), $options['themes'], true) || in_array(get_template(), $options['themes'], true)) {
        lakecare_purge_supported_caches();
    }
}
add_action('upgrader_process_complete', 'lakecare_purge_cache_after_theme_update', 10, 2);

/** Add a tools screen for administrator-requested cache purges. */
function lakecare_cache_tools_menu() {
    add_management_page('LakeCare Cache', 'LakeCare Cache', 'manage_options', 'lakecare-cache-tools', 'lakecare_cache_tools_page');
}
add_action('admin_menu', 'lakecare_cache_tools_menu');

function lakecare_cache_tools_page() {
    if (!current_user_can('manage_options')) { return; }
    $result_key = 'lakecare_cache_purge_result_' . get_current_user_id();
    $result = get_transient($result_key);
    if (is_array($result)) { delete_transient($result_key); }
    ?>
    <div class="wrap">
      <h1><?php esc_html_e('LakeCare Cache', 'lakecare'); ?></h1>
      <p><?php esc_html_e('Supported page and asset caches are requested to clear automatically when public content is updated, the theme is switched, or the active theme is upgraded.', 'lakecare'); ?></p>
      <?php if (is_array($result)) : ?>
        <?php if (!empty($result['providers'])) : ?>
          <div class="notice notice-success is-dismissible"><p><?php echo esc_html(sprintf(__('Cache purge requested from: %s.', 'lakecare'), implode(', ', $result['providers']))); ?></p></div>
        <?php else : ?>
          <div class="notice notice-warning is-dismissible"><p><?php esc_html_e('No supported cache plugin was detected. The theme cannot clear a host, CDN, or browser cache unless its provider exposes a WordPress integration.', 'lakecare'); ?></p></div>
        <?php endif; ?>
      <?php endif; ?>
      <h2><?php esc_html_e('Detected integrations', 'lakecare'); ?></h2>
      <?php $integrations = lakecare_cache_integrations(); ?>
      <?php if ($integrations) : ?>
        <p><?php echo esc_html(implode(', ', $integrations)); ?></p>
      <?php else : ?>
        <p><?php esc_html_e('No supported cache integration detected.', 'lakecare'); ?></p>
      <?php endif; ?>
      <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <input type="hidden" name="action" value="lakecare_clear_cache">
        <?php wp_nonce_field('lakecare_clear_cache'); ?>
        <?php submit_button(__('Clear supported caches now', 'lakecare'), 'primary'); ?>
      </form>
      <p class="description"><?php esc_html_e('This does not delete WordPress content, settings, transients, or shared object-cache data.', 'lakecare'); ?></p>
    </div>
    <?php
}

function lakecare_handle_cache_clear_request() {
    if (!current_user_can('manage_options')) { wp_die(esc_html__('You are not allowed to clear site caches.', 'lakecare'), '', array('response' => 403)); }
    check_admin_referer('lakecare_clear_cache');
    $providers = lakecare_purge_supported_caches();
    set_transient('lakecare_cache_purge_result_' . get_current_user_id(), array('providers' => $providers), MINUTE_IN_SECONDS);
    wp_safe_redirect(admin_url('tools.php?page=lakecare-cache-tools'));
    exit;
}
add_action('admin_post_lakecare_clear_cache', 'lakecare_handle_cache_clear_request');
