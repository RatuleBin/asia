<?php
/**
 * Theme header: HTML head, SVG sprite, sticky header, and mobile drawer menu.
 *
 * @package Denson_Construction
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$logo_url   = dcs_logo_url();
$brand_href = is_front_page() ? '#top' : home_url( '/' );
$phone      = dcs_opt( 'phone_display' );
$estimates  = dcs_opt( 'email_estimates' );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
	<noscript><style>.reveal{opacity:1!important;transform:none!important}.hero-enter{animation:none!important;opacity:1!important}.nav__toggle{display:none!important}</style></noscript>
</head>
<body <?php body_class(); ?> id="top">
<?php wp_body_open(); ?>

	<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to main content', 'denson-construction' ); ?></a>

	<?php get_template_part( 'template-parts/svg-sprite' ); ?>

	<!-- ================= HEADER ================= -->
	<header class="site-header" id="siteHeader">
		<div class="container nav">
			<a class="brand" href="<?php echo esc_url( $brand_href ); ?>" aria-label="<?php echo esc_attr( dcs_opt( 'company_short' ) . ' — ' . __( 'Home', 'denson-construction' ) ); ?>">
				<img class="brand__mark" src="<?php echo esc_url( $logo_url ); ?>" alt="" width="52" height="49">
				<span>
					<span class="brand__name"><?php echo esc_html( dcs_opt( 'brand_name' ) ); ?></span>
					<span class="brand__sub"><?php echo esc_html( dcs_opt( 'brand_sub' ) ); ?></span>
				</span>
			</a>

			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => 'nav',
						'container_class'=> 'nav__links',
						'container_aria_label' => __( 'Primary navigation', 'denson-construction' ),
						'items_wrap'     => '%3$s',
						'depth'          => 1,
						'walker'         => new DCS_Flat_Nav_Walker(),
					)
				);
			} else {
				dcs_primary_menu_fallback();
			}
			?>

			<div class="nav__actions">
				<a class="nav__phone" href="<?php echo esc_url( dcs_phone_href( $phone ) ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Call %s', 'denson-construction' ), $phone ) ); ?>">
					<svg width="14" height="14" aria-hidden="true"><use href="#i-phone"/></svg>
					<span><?php echo esc_html( $phone ); ?></span>
				</a>
				<a class="btn btn--primary btn--header" href="<?php echo esc_url( dcs_opt( 'booking_url' ) ); ?>" target="_blank" rel="noopener">
					<?php echo esc_html( dcs_opt( 'header_cta_label' ) ); ?> <span class="arrow" aria-hidden="true">&#8599;</span>
				</a>
			</div>

			<button class="nav__toggle" id="menuOpen" type="button" aria-label="<?php esc_attr_e( 'Open menu', 'denson-construction' ); ?>" aria-controls="mobileMenu" aria-expanded="false">
				<svg aria-hidden="true"><use href="#i-menu"/></svg>
			</button>
		</div>
		<div class="scroll-progress" id="scrollProgress" aria-hidden="true"></div>
	</header>

	<noscript>
		<nav class="fallback-nav container" aria-label="<?php esc_attr_e( 'Quick navigation', 'denson-construction' ); ?>">
			<a href="<?php echo esc_url( dcs_anchor_url( 'work' ) ); ?>"><?php esc_html_e( 'Our work', 'denson-construction' ); ?></a>
			<a href="<?php echo esc_url( dcs_anchor_url( 'services' ) ); ?>"><?php esc_html_e( 'Services', 'denson-construction' ); ?></a>
			<a href="<?php echo esc_url( dcs_anchor_url( 'contact' ) ); ?>"><?php esc_html_e( 'Start a project', 'denson-construction' ); ?></a>
		</nav>
	</noscript>
	<!-- Mobile menu drawer -->
	<div class="mobile-menu" id="mobileMenu" aria-hidden="true">
		<div class="mobile-menu__backdrop" data-close-menu></div>
		<div class="mobile-menu__panel" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Site menu', 'denson-construction' ); ?>">
			<div class="mobile-menu__top">
				<span class="eyebrow"><?php esc_html_e( 'Menu', 'denson-construction' ); ?></span>
				<button class="mobile-menu__close" id="menuClose" type="button" aria-label="<?php esc_attr_e( 'Close menu', 'denson-construction' ); ?>">
					<svg width="20" height="20" aria-hidden="true"><use href="#i-close"/></svg>
				</button>
			</div>

			<?php
			if ( has_nav_menu( 'mobile' ) ) {
				wp_nav_menu(
					array(
						'theme_location'       => 'mobile',
						'container'            => 'nav',
						'container_class'      => 'mobile-menu__links',
						'container_aria_label' => __( 'Mobile navigation', 'denson-construction' ),
						'items_wrap'           => '%3$s',
						'depth'                => 1,
						'walker'               => new DCS_Flat_Nav_Walker(),
					)
				);
			} else {
				dcs_mobile_menu_fallback();
			}
			?>

			<a class="btn btn--primary" href="<?php echo esc_url( dcs_opt( 'booking_url' ) ); ?>" target="_blank" rel="noopener">
				<?php echo esc_html( dcs_opt( 'header_cta_label' ) ); ?> <span class="arrow" aria-hidden="true">&#8599;</span>
			</a>

			<div class="mobile-menu__meta">
				<span><?php esc_html_e( 'Direct line', 'denson-construction' ); ?></span>
				<div class="mobile-menu__phone-row">
					<a href="<?php echo esc_url( dcs_phone_href( $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a>
					<span aria-hidden="true">&middot;</span>
					<a class="mobile-menu__sms" href="<?php echo esc_url( dcs_sms_href( $phone ) ); ?>"><?php esc_html_e( 'Text us', 'denson-construction' ); ?></a>
				</div>
				<a href="mailto:<?php echo esc_attr( $estimates ); ?>"><?php echo esc_html( $estimates ); ?></a>
			</div>
		</div>
	</div>

	<main id="main">
