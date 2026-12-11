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
        <li class="menu-item <?php echo is_front_page() ? 'is-current' : ''; ?>"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
        <li class="menu-item menu-item-has-children <?php echo is_page(array('about-us', 'about-lakecare', 'our-team', 'kewa-lake', 'keziah-kazi', 'nason-buchanan')) ? 'is-current' : ''; ?>"><a href="<?php echo esc_url(home_url('/about-us/')); ?>" aria-haspopup="true">About Us</a>
          <ul class="sub-menu">
            <li class="lc-submenu-heading"><span>Get to know LakeCare</span></li>
            <li class="menu-item <?php echo is_page('about-us') ? 'is-current' : ''; ?>"><a href="<?php echo esc_url(home_url('/about-us/')); ?>">About Us</a></li>
            <li class="menu-item <?php echo is_page('about-lakecare') ? 'is-current' : ''; ?>"><a href="<?php echo esc_url(home_url('/about-lakecare/')); ?>">About LakeCare</a></li>
            <li class="menu-item <?php echo is_page(array('our-team', 'kewa-lake', 'keziah-kazi', 'nason-buchanan')) ? 'is-current' : ''; ?>"><a href="<?php echo esc_url(home_url('/our-team/')); ?>">Our Team</a></li>
          </ul>
        </li>
        <li class="menu-item <?php echo is_page('carefirst-academy') ? 'is-current' : ''; ?>"><a href="<?php echo esc_url(home_url('/carefirst-academy/')); ?>">CAREFirst Academy</a></li>
        <li class="menu-item <?php echo is_page('care-advocacy') ? 'is-current' : ''; ?>"><a href="<?php echo esc_url(home_url('/care-advocacy/')); ?>">CARE Advocacy</a></li>
        <li class="menu-item menu-item-has-children <?php echo is_page(array('care-next', 'care-faith', 'care-community', 'sustainability-in-life', 'the-care-project')) ? 'is-current' : ''; ?>"><a href="<?php echo esc_url(home_url('/care-next/')); ?>" aria-haspopup="true">CARE Next</a>
          <ul class="sub-menu">
            <li class="lc-submenu-heading"><span>CARE Next pathways</span></li>
            <li class="menu-item <?php echo is_page('care-faith') ? 'is-current' : ''; ?>"><a href="<?php echo esc_url(home_url('/care-next/care-faith/')); ?>">CARE Faith</a></li>
            <li class="menu-item <?php echo is_page('care-community') ? 'is-current' : ''; ?>"><a href="<?php echo esc_url(home_url('/care-next/care-community/')); ?>">CARE Community</a></li>
            <li class="menu-item <?php echo is_page('sustainability-in-life') ? 'is-current' : ''; ?>"><a href="<?php echo esc_url(home_url('/care-next/sustainability-in-life/')); ?>">Sustainability in Life</a></li>
            <li class="menu-item <?php echo is_page('the-care-project') ? 'is-current' : ''; ?>"><a href="<?php echo esc_url(home_url('/care-next/the-care-project/')); ?>">The CARE Project</a></li>
          </ul>
        </li>
        <li class="menu-item <?php echo is_page('care-media') ? 'is-current' : ''; ?>"><a href="<?php echo esc_url(home_url('/care-media/')); ?>">CARE Media</a></li>
        <li class="menu-item <?php echo is_page('booking-now') ? 'is-current' : ''; ?>"><a href="<?php echo esc_url(home_url('/booking-now/')); ?>">Booking Now</a></li>
      </ul>
    </nav>
  </div>
</header>
