<?php
/** LakeCare theme setup and page provisioning. */
if (!defined('ABSPATH')) { exit; }

function lakecare_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'gallery', 'caption', 'style', 'script'));
}
add_action('after_setup_theme', 'lakecare_theme_setup');

function lakecare_enqueue_assets() {
    wp_enqueue_style('lakecare-google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Judson:ital,wght@0,400;0,700;1,400&display=swap', array(), null);
    wp_enqueue_style('lakecare-theme', get_stylesheet_uri(), array('lakecare-google-fonts'), '1.0.0');
    wp_enqueue_script('lakecare-media', get_template_directory_uri() . '/assets/js/care-media.js', array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'lakecare_enqueue_assets');

/** Create the three supplied landing pages on theme activation without replacing user content. */
function lakecare_create_landing_pages() {
    $pages = array(
        array('title' => 'CARE Media', 'slug' => 'care-media', 'template' => 'page-care-media.php'),
        array('title' => 'Partnership', 'slug' => 'partnership', 'template' => 'page-partnership.php'),
        array('title' => 'CARE Advocacy', 'slug' => 'care-advocacy', 'template' => 'page-care-advocacy.php'),
    );
    foreach ($pages as $page) {
        $existing = get_page_by_path($page['slug'], OBJECT, 'page');
        if ($existing) {
            if (!get_post_meta($existing->ID, '_wp_page_template', true)) {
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
            update_post_meta($id, '_wp_page_template', $page['template']);
        }
    }
}
add_action('after_switch_theme', 'lakecare_create_landing_pages');
