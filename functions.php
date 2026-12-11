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
    register_nav_menus(array('primary' => __('Main Menu', 'lakecare')));
}
add_action('after_setup_theme', 'lakecare_theme_setup');

function lakecare_enqueue_assets() {
    wp_enqueue_style('lakecare-google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Judson:ital,wght@0,400;0,700;1,400&display=swap', array(), null);
    wp_enqueue_style('lakecare-theme', get_stylesheet_uri(), array('lakecare-google-fonts'), '1.2.0');
    if (is_page('privacy-policy')) {
        wp_enqueue_style('lakecare-privacy', get_template_directory_uri() . '/assets/css/privacy-policy.css', array('lakecare-theme'), '1.0.0');
    }
    wp_enqueue_script('lakecare-media', get_template_directory_uri() . '/assets/js/care-media.js', array(), '1.0.0', true);
    wp_enqueue_script('lakecare-navigation', get_template_directory_uri() . '/assets/js/site-navigation.js', array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'lakecare_enqueue_assets');

function lakecare_page_definitions() {
    return array(
        array('title' => 'Home', 'slug' => 'home'),
        array('title' => 'About LakeCare', 'slug' => 'about-lakecare'),
        array('title' => 'CareFirst Academy', 'slug' => 'carefirst-academy'),
        array('title' => 'CARE Advocacy', 'slug' => 'care-advocacy', 'template' => 'page-care-advocacy.php'),
        array('title' => 'CARE Next', 'slug' => 'care-next'),
        array('title' => 'CARE Media', 'slug' => 'care-media', 'template' => 'page-care-media.php'),
        array('title' => 'Booking Now', 'slug' => 'booking-now'),
        array('title' => 'Partnerships', 'slug' => 'partnership', 'template' => 'page-partnership.php'),
        array('title' => 'Contact Us', 'slug' => 'contact-us'),
        array('title' => 'Privacy Policy', 'slug' => 'privacy-policy', 'template' => 'page-privacy-policy.php'),
    );
}

function lakecare_ensure_pages() {
    $page_ids = array();
    foreach (lakecare_page_definitions() as $page) {
        $existing = get_page_by_path($page['slug'], OBJECT, 'page');
        if ($existing) {
            $page_ids[$page['slug']] = (int) $existing->ID;
            if (!empty($page['template']) && !get_post_meta($existing->ID, '_wp_page_template', true)) {
                update_post_meta($existing->ID, '_wp_page_template', $page['template']);
            }
            continue;
        }
        $id = wp_insert_post(array(
            'post_type' => 'page',
            'post_status' => 'publish',
            'post_title' => $page['title'],
            'post_name' => $page['slug'],
            'post_content' => '',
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

function lakecare_sync_primary_menu($page_ids) {
    $locations = get_nav_menu_locations();
    $menu = !empty($locations['primary']) ? wp_get_nav_menu_object($locations['primary']) : wp_get_nav_menu_object('LakeCare Main Menu');
    if (!$menu) {
        $menu_id = wp_create_nav_menu('LakeCare Main Menu');
        if (is_wp_error($menu_id)) { return; }
    } else {
        $menu_id = (int) $menu->term_id;
        $old_items = wp_get_nav_menu_items($menu_id);
        if ($old_items) {
            foreach ($old_items as $old_item) {
                wp_delete_post($old_item->ID, true);
            }
        }
    }

    $labels = array(
        'home' => 'Home',
        'about-lakecare' => 'About LakeCare',
        'carefirst-academy' => 'CareFirst Academy',
        'care-advocacy' => 'Care Advocacy',
        'care-next' => 'Care Next',
        'care-media' => 'Care Media',
        'booking-now' => 'Booking Now',
    );
    foreach ($labels as $slug => $label) {
        if (empty($page_ids[$slug])) { continue; }
        wp_update_nav_menu_item($menu_id, 0, array(
            'menu-item-title' => $label,
            'menu-item-object' => 'page',
            'menu-item-object-id' => $page_ids[$slug],
            'menu-item-type' => 'post_type',
            'menu-item-status' => 'publish',
        ));
    }
    $locations['primary'] = $menu_id;
    set_theme_mod('nav_menu_locations', $locations);
}

/** Provision the requested pages/menu once per theme structure version. */
function lakecare_provision_site() {
    if (get_option('lakecare_site_structure_version') === '3') { return; }
    $page_ids = lakecare_ensure_pages();
    lakecare_sync_primary_menu($page_ids);

    // Make Home the front page only if the site has not already selected one.
    if (!empty($page_ids['home']) && !get_option('page_on_front')) {
        update_option('show_on_front', 'page');
        update_option('page_on_front', $page_ids['home']);
    }
    if (!empty($page_ids['privacy-policy']) && !get_option('wp_page_for_privacy_policy')) {
        update_option('wp_page_for_privacy_policy', $page_ids['privacy-policy']);
    }
    update_option('lakecare_site_structure_version', '3');
}
add_action('init', 'lakecare_provision_site', 20);
add_action('after_switch_theme', 'lakecare_provision_site');
