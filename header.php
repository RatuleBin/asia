<?php
/** Site masthead shared by all page templates. */
if (!defined('ABSPATH')) { exit; }
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class('lakecare-site'); ?>>
<?php wp_body_open(); ?>
<a class="lc-skip-link" href="#main-content"><?php esc_html_e('Skip to content', 'lakecare'); ?></a>
<header class="lc-site-header">
  <div class="lc-header-inner">
    <div class="lc-brand">
      <?php if (has_custom_logo()) : ?>
        <?php the_custom_logo(); ?>
      <?php else : ?>
        <a href="<?php echo esc_url(home_url('/')); ?>" aria-label="LakeCare home"><img src="<?php echo esc_url(get_theme_file_uri('/assets/images/lakecare-logo.png')); ?>" width="350" height="392" alt="LakeCare logo"></a>
      <?php endif; ?>
    </div>
    <button class="lc-menu-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation">
      <span class="lc-menu-toggle-label"><?php esc_html_e('Menu', 'lakecare'); ?></span>
      <span class="lc-menu-toggle-icon" aria-hidden="true"><i></i><i></i><i></i></span>
    </button>
    <nav id="primary-navigation" class="lc-primary-nav" aria-label="<?php esc_attr_e('Main navigation', 'lakecare'); ?>">
      <ul class="lc-menu-list">
        <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
        <li><a href="<?php echo esc_url(home_url('/about-lakecare/')); ?>">About LakeCare</a></li>
        <li><a href="<?php echo esc_url(home_url('/carefirst-academy/')); ?>">CAREFirst Academy</a></li>
        <li><a href="<?php echo esc_url(home_url('/care-advocacy/')); ?>">CARE Advocacy</a></li>
        <li class="menu-item-has-children"><a href="<?php echo esc_url(home_url('/care-next/')); ?>" aria-haspopup="true">CARE Next</a>
          <ul class="sub-menu">
            <li><a href="<?php echo esc_url(home_url('/care-next/care-faith/')); ?>">CARE Faith</a></li>
            <li><a href="<?php echo esc_url(home_url('/care-next/care-community/')); ?>">CARE Community</a></li>
            <li><a href="<?php echo esc_url(home_url('/care-next/sustainability-in-life/')); ?>">Sustainability in Life</a></li>
            <li><a href="<?php echo esc_url(home_url('/care-next/the-care-project/')); ?>">The CARE Project</a></li>
          </ul>
        </li>
        <li><a href="<?php echo esc_url(home_url('/care-media/')); ?>">CARE Media</a></li>
        <li><a href="<?php echo esc_url(home_url('/booking-now/')); ?>">Booking Now</a></li>
      </ul>
    </nav>
  </div>
</header>
