<?php
/**
 * Reusable template & data helper functions.
 *
 * @package Denson_Construction
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Fetch a theme option (theme_mod) with fallback to dcs_get_default_options().
 *
 * @param string $key Option key.
 * @return mixed
 */
function dcs_opt( $key ) {
	static $defaults = null;
	if ( null === $defaults ) {
		$defaults = dcs_get_default_options();
	}
	$default = array_key_exists( $key, $defaults ) ? $defaults[ $key ] : '';
	return get_theme_mod( 'dcs_' . $key, $default );
}

/**
 * Resolve a bundled asset path or full URL into a safe URL.
 *
 * @param string $path Relative path inside theme (e.g. "assets/img/logo.webp") or absolute URL.
 * @return string
 */
function dcs_asset_url( $path ) {
	if ( empty( $path ) ) {
		return '';
	}
	if ( preg_match( '#^https?://#i', $path ) ) {
		return $path;
	}
	return trailingslashit( DCS_THEME_URI ) . ltrim( $path, '/' );
}

/**
 * Resolve an anchor link so it scrolls smoothly on the front page and navigates cleanly from inner pages.
 *
 * @param string $hash Anchor fragment without or with leading "#".
 * @return string
 */
function dcs_anchor_url( $hash ) {
	$hash = '#' . ltrim( $hash, '#' );
	if ( is_front_page() ) {
		return $hash;
	}
	return home_url( '/' ) . $hash;
}

/**
 * Build a tel: href from a display phone string.
 *
 * @param string $phone Display phone number.
 * @return string
 */
function dcs_phone_href( $phone ) {
	$digits = preg_replace( '/[^0-9+]/', '', (string) $phone );
	if ( '' === $digits ) {
		return '#';
	}
	if ( '+' !== substr( $digits, 0, 1 ) && 10 === strlen( $digits ) ) {
		$digits = '+1' . $digits;
	}
	return 'tel:' . $digits;
}

/**
 * Split a newline-delimited setting into clean non-empty trimmed items.
 *
 * @param string $raw Raw multiline string.
 * @return array<int, string>
 */
function dcs_split_lines( $raw ) {
	$lines = preg_split( '/\r\n|\r|\n/', (string) $raw );
	if ( ! is_array( $lines ) ) {
		return array();
	}
	return array_values(
		array_filter(
			array_map( 'trim', $lines ),
			static function ( $line ) {
				return '' !== $line;
			}
		)
	);
}

/**
 * Resolve the capability statement PDF URL.
 *
 * @return string
 */
function dcs_capability_pdf_url() {
	$custom = trim( (string) dcs_opt( 'capability_pdf_url' ) );
	if ( '' !== $custom ) {
		return $custom;
	}
	return dcs_asset_url( 'assets/files/denson-capability-statement.pdf' );
}

/**
 * Resolve the site logo URL (WordPress custom_logo or bundled WebP).
 *
 * @return string
 */
function dcs_logo_url() {
	$logo_id = absint( get_theme_mod( 'custom_logo' ) );
	if ( $logo_id ) {
		$src = wp_get_attachment_image_url( $logo_id, 'full' );
		if ( $src ) {
			return $src;
		}
	}
	return dcs_asset_url( 'assets/img/logo.webp' );
}

/**
 * Resolve the Hero image metadata (url, alt, width, height).
 *
 * @return array<string, mixed>
 */
function dcs_hero_image() {
	$id = absint( dcs_opt( 'hero_image_id' ) );
	if ( $id ) {
		$data = wp_get_attachment_image_src( $id, 'full' );
		if ( $data ) {
			$alt = get_post_meta( $id, '_wp_attachment_image_alt', true );
			return array(
				'url'    => $data[0],
				'width'  => (int) $data[1],
				'height' => (int) $data[2],
				'alt'    => $alt ? $alt : dcs_opt( 'hero_image_alt' ),
			);
		}
	}
	return array(
		'url'    => dcs_asset_url( 'assets/img/hero-harrison.webp' ),
		'width'  => 1200,
		'height' => 630,
		'alt'    => dcs_opt( 'hero_image_alt' ),
	);
}

/**
 * Resolve the Founder photo metadata.
 *
 * @return array<string, mixed>
 */
function dcs_founder_photo() {
	$id = absint( dcs_opt( 'founder_photo_id' ) );
	if ( $id ) {
		$data = wp_get_attachment_image_src( $id, 'full' );
		if ( $data ) {
			$alt = get_post_meta( $id, '_wp_attachment_image_alt', true );
			return array(
				'url'    => $data[0],
				'width'  => (int) $data[1],
				'height' => (int) $data[2],
				'alt'    => $alt ? $alt : dcs_opt( 'founder_photo_alt' ),
			);
		}
	}
	return array(
		'url'    => dcs_asset_url( 'assets/img/asia-denson.webp' ),
		'width'  => 1000,
		'height' => 667,
		'alt'    => dcs_opt( 'founder_photo_alt' ),
	);
}

/**
 * Retrieve normalized Services from dcs_service CPT (or fallback defaults if none exist).
 *
 * @return array<int, array<string, mixed>>
 */
function dcs_get_services() {
	static $cache = null;
	if ( null !== $cache ) {
		return $cache;
	}

	$query = new WP_Query(
		array(
			'post_type'      => 'dcs_service',
			'post_status'    => 'publish',
			'posts_per_page' => 50,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'ID'         => 'ASC',
			),
			'no_found_rows'  => true,
		)
	);

	$items = array();

	if ( $query->have_posts() ) {
		$index = 1;
		while ( $query->have_posts() ) {
			$query->the_post();
			$post_id = get_the_ID();
			$slug    = get_post_meta( $post_id, '_dcs_service_key', true );
			if ( ! $slug ) {
				$slug = get_post_field( 'post_name', $post_id );
			}
			$num        = get_post_meta( $post_id, '_dcs_service_num', true );
			$num        = $num ? $num : str_pad( (string) $index, 2, '0', STR_PAD_LEFT );
			$tier       = get_post_meta( $post_id, '_dcs_service_tier', true );
			$tier       = in_array( $tier, array( 'featured', 'compact' ), true ) ? $tier : ( $index <= 3 ? 'featured' : 'compact' );
			$short_desc = get_post_meta( $post_id, '_dcs_service_short_desc', true );
			if ( '' === $short_desc ) {
				$short_desc = get_the_excerpt();
			}
			$form_type    = get_post_meta( $post_id, '_dcs_service_form_type', true );
			$fallback_img = get_post_meta( $post_id, '_dcs_fallback_img', true );
			$fallback_alt = get_post_meta( $post_id, '_dcs_fallback_alt', true );
			$footer_label = get_post_meta( $post_id, '_dcs_service_footer_label', true );

			$img_url = '';
			$img_alt = $fallback_alt ? $fallback_alt : get_the_title();
			if ( has_post_thumbnail( $post_id ) ) {
				$thumb_id = get_post_thumbnail_id( $post_id );
				$img_url  = (string) wp_get_attachment_image_url( $thumb_id, 'dcs-card' );
				$meta_alt = get_post_meta( $thumb_id, '_wp_attachment_image_alt', true );
				if ( $meta_alt ) {
					$img_alt = $meta_alt;
				}
			} elseif ( $fallback_img ) {
				$img_url = dcs_asset_url( $fallback_img );
			}

			$raw_content = trim( (string) get_post_field( 'post_content', $post_id ) );
			$paragraphs  = array();
			if ( '' !== $raw_content ) {
				$parts = preg_split( '/\r?\n\r?\n+/', wp_strip_all_tags( $raw_content ) );
				foreach ( (array) $parts as $p ) {
					$p = trim( $p );
					if ( '' !== $p ) {
						$paragraphs[] = $p;
					}
				}
			}
			if ( empty( $paragraphs ) && '' !== $short_desc ) {
				$paragraphs[] = $short_desc;
			}

			$items[] = array(
				'id'           => $post_id,
				'slug'         => $slug,
				'num'          => $num,
				'tier'         => $tier,
				'title'        => html_entity_decode( get_the_title(), ENT_QUOTES, 'UTF-8' ),
				'short_desc'   => $short_desc,
				'desc'         => $paragraphs,
				'img'          => $img_url,
				'alt'          => $img_alt,
				'form_type'    => $form_type ? $form_type : 'General contracting',
				'footer_label' => $footer_label,
				'permalink'    => get_permalink( $post_id ),
			);
			++$index;
		}
		wp_reset_postdata();
	} else {
		foreach ( dcs_get_default_services() as $svc ) {
			$items[] = array(
				'id'           => 0,
				'slug'         => $svc['slug'],
				'num'          => $svc['num'],
				'tier'         => $svc['tier'],
				'title'        => $svc['title'],
				'short_desc'   => $svc['short_desc'],
				'desc'         => $svc['desc'],
				'img'          => dcs_asset_url( $svc['img'] ),
				'alt'          => $svc['alt'],
				'form_type'    => $svc['form_type'],
				'footer_label' => $svc['footer'],
				'permalink'    => dcs_anchor_url( 'services' ),
			);
		}
	}

	$cache = $items;
	return $items;
}

/**
 * Retrieve normalized Projects (with full photo gallery arrays) from dcs_project CPT or defaults.
 *
 * @return array<string, array<string, mixed>> Keyed by project slug key.
 */
function dcs_get_projects() {
	static $cache = null;
	if ( null !== $cache ) {
		return $cache;
	}

	$query = new WP_Query(
		array(
			'post_type'      => 'dcs_project',
			'post_status'    => 'publish',
			'posts_per_page' => 50,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'ID'         => 'ASC',
			),
			'no_found_rows'  => true,
		)
	);

	$projects = array();

	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			$post_id = get_the_ID();
			$slug    = get_post_meta( $post_id, '_dcs_project_key', true );
			if ( ! $slug ) {
				$slug = get_post_field( 'post_name', $post_id );
			}
			$type         = get_post_meta( $post_id, '_dcs_project_type', true );
			$location     = get_post_meta( $post_id, '_dcs_project_location', true );
			$form_type    = get_post_meta( $post_id, '_dcs_project_form_type', true );
			$badge_label  = get_post_meta( $post_id, '_dcs_project_badge_label', true );
			$show_in_grid = get_post_meta( $post_id, '_dcs_project_show_in_grid', true );
			$show_in_grid = ( '' === $show_in_grid ) ? true : ( '1' === (string) $show_in_grid );
			$fallback_img = get_post_meta( $post_id, '_dcs_fallback_img', true );
			$fallback_alt = get_post_meta( $post_id, '_dcs_fallback_alt', true );
			$raw_gallery  = get_post_meta( $post_id, '_dcs_project_gallery', true );

			$images = array();
			if ( is_array( $raw_gallery ) ) {
				foreach ( $raw_gallery as $row ) {
					if ( ! is_array( $row ) ) {
						continue;
					}
					$stage  = ! empty( $row['stage'] ) ? (string) $row['stage'] : 'After';
					$att_id = ! empty( $row['attachment_id'] ) ? absint( $row['attachment_id'] ) : 0;
					$src    = '';
					$w      = ! empty( $row['w'] ) ? absint( $row['w'] ) : 1600;
					$h      = ! empty( $row['h'] ) ? absint( $row['h'] ) : 1067;

					if ( $att_id ) {
						$att_src = wp_get_attachment_image_src( $att_id, 'dcs-gallery' );
						if ( ! $att_src ) {
							$att_src = wp_get_attachment_image_src( $att_id, 'full' );
						}
						if ( $att_src ) {
							$src = $att_src[0];
							$w   = (int) $att_src[1];
							$h   = (int) $att_src[2];
						}
					} elseif ( ! empty( $row['src'] ) ) {
						$src = dcs_asset_url( (string) $row['src'] );
					}

					if ( $src ) {
						$images[] = array(
							'stage' => $stage,
							'src'   => $src,
							'w'     => $w,
							'h'     => $h,
						);
					}
				}
			}

			$cover_url = '';
			$cover_alt = $fallback_alt ? $fallback_alt : get_the_title();
			if ( has_post_thumbnail( $post_id ) ) {
				$thumb_id  = get_post_thumbnail_id( $post_id );
				$cover_url = (string) wp_get_attachment_image_url( $thumb_id, 'dcs-card' );
				$meta_alt  = get_post_meta( $thumb_id, '_wp_attachment_image_alt', true );
				if ( $meta_alt ) {
					$cover_alt = $meta_alt;
				}
			} elseif ( $fallback_img ) {
				$cover_url = dcs_asset_url( $fallback_img );
			} elseif ( ! empty( $images[0]['src'] ) ) {
				$cover_url = $images[0]['src'];
			}

			if ( empty( $images ) && $cover_url ) {
				$images[] = array(
					'stage' => 'After',
					'src'   => $cover_url,
					'w'     => 1600,
					'h'     => 1067,
				);
			}

			$desc = trim( wp_strip_all_tags( (string) get_post_field( 'post_excerpt', $post_id ) ) );
			if ( '' === $desc ) {
				$desc = trim( wp_strip_all_tags( (string) get_post_field( 'post_content', $post_id ) ) );
			}

			$projects[ $slug ] = array(
				'id'           => $post_id,
				'slug'         => $slug,
				'title'        => html_entity_decode( get_the_title(), ENT_QUOTES, 'UTF-8' ),
				'type'         => $type ? $type : 'Full rehab',
				'location'     => $location ? $location : 'Detroit, MI',
				'form_type'    => $form_type ? $form_type : 'Renovation or rehab',
				'badge_label'  => $badge_label ? $badge_label : 'Before & after',
				'show_in_grid' => $show_in_grid,
				'desc'         => $desc,
				'cover'        => $cover_url,
				'cover_alt'    => $cover_alt,
				'images'       => $images,
				'permalink'    => get_permalink( $post_id ),
			);
		}
		wp_reset_postdata();
	} else {
		foreach ( dcs_get_default_projects() as $proj ) {
			$resolved_imgs = array();
			foreach ( $proj['images'] as $im ) {
				$resolved_imgs[] = array(
					'stage' => $im['stage'],
					'src'   => dcs_asset_url( $im['src'] ),
					'w'     => (int) $im['w'],
					'h'     => (int) $im['h'],
				);
			}
			$projects[ $proj['slug'] ] = array(
				'id'           => 0,
				'slug'         => $proj['slug'],
				'title'        => $proj['title'],
				'type'         => $proj['type'],
				'location'     => $proj['location'],
				'form_type'    => $proj['form_type'],
				'badge_label'  => $proj['badge_label'],
				'show_in_grid' => $proj['show_in_grid'],
				'desc'         => $proj['desc'],
				'cover'        => dcs_asset_url( $proj['cover'] ),
				'cover_alt'    => $proj['cover_alt'],
				'images'       => $resolved_imgs,
				'permalink'    => dcs_anchor_url( 'work' ),
			);
		}
	}

	$cache = $projects;
	return $projects;
}

/**
 * Retrieve normalized Press Articles and YouTube Playlists from dcs_press CPT or defaults.
 *
 * @return array{articles: array<int, array<string, mixed>>, videos: array<int, array<string, mixed>>}
 */
function dcs_get_press_items() {
	static $cache = null;
	if ( null !== $cache ) {
		return $cache;
	}

	$query = new WP_Query(
		array(
			'post_type'      => 'dcs_press',
			'post_status'    => 'publish',
			'posts_per_page' => 50,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'ID'         => 'ASC',
			),
			'no_found_rows'  => true,
		)
	);

	$articles = array();
	$videos   = array();

	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			$post_id      = get_the_ID();
			$kind         = get_post_meta( $post_id, '_dcs_press_kind', true );
			$kind         = ( 'video' === $kind ) ? 'video' : 'article';
			$url          = get_post_meta( $post_id, '_dcs_press_url', true );
			$subtitle     = get_post_meta( $post_id, '_dcs_press_subtitle', true );
			$eyebrow      = get_post_meta( $post_id, '_dcs_press_eyebrow', true );
			$cta_label    = get_post_meta( $post_id, '_dcs_press_cta_label', true );
			$logo_style   = get_post_meta( $post_id, '_dcs_press_logo_style', true );
			$fallback_img = get_post_meta( $post_id, '_dcs_fallback_img', true );
			$fallback_alt = get_post_meta( $post_id, '_dcs_fallback_alt', true );
			$img_w        = absint( get_post_meta( $post_id, '_dcs_fallback_w', true ) );
			$img_h        = absint( get_post_meta( $post_id, '_dcs_fallback_h', true ) );

			$img_url = '';
			$img_alt = $fallback_alt ? $fallback_alt : get_the_title();
			if ( has_post_thumbnail( $post_id ) ) {
				$thumb_id = get_post_thumbnail_id( $post_id );
				$src_data = wp_get_attachment_image_src( $thumb_id, 'large' );
				if ( $src_data ) {
					$img_url = $src_data[0];
					$img_w   = (int) $src_data[1];
					$img_h   = (int) $src_data[2];
				}
				$meta_alt = get_post_meta( $thumb_id, '_wp_attachment_image_alt', true );
				if ( $meta_alt ) {
					$img_alt = $meta_alt;
				}
			} elseif ( $fallback_img ) {
				$img_url = dcs_asset_url( $fallback_img );
			}

			$item = array(
				'id'         => $post_id,
				'kind'       => $kind,
				'title'      => html_entity_decode( get_the_title(), ENT_QUOTES, 'UTF-8' ),
				'subtitle'   => $subtitle,
				'eyebrow'    => $eyebrow ? $eyebrow : ( 'video' === $kind ? 'Watch / YouTube' : '' ),
				'url'        => $url ? $url : '#',
				'cta_label'  => $cta_label ? $cta_label : ( 'video' === $kind ? 'Open playlist' : 'Read the story' ),
				'img'        => $img_url,
				'img_alt'    => $img_alt,
				'img_w'      => $img_w ? $img_w : ( 'video' === $kind ? 960 : 360 ),
				'img_h'      => $img_h ? $img_h : ( 'video' === $kind ? 540 : 80 ),
				'logo_style' => $logo_style ? $logo_style : 'default',
			);

			if ( 'video' === $kind ) {
				$videos[] = $item;
			} else {
				$articles[] = $item;
			}
		}
		wp_reset_postdata();
	} else {
		foreach ( dcs_get_default_press() as $p ) {
			$p['img'] = dcs_asset_url( $p['img'] );
			if ( 'video' === $p['kind'] ) {
				$videos[] = $p;
			} else {
				$articles[] = $p;
			}
		}
	}

	$cache = array(
		'articles' => $articles,
		'videos'   => $videos,
	);
	return $cache;
}

/**
 * Fallback menu for primary header navigation.
 */
function dcs_primary_menu_fallback() {
	$links = array(
		array( 'label' => __( 'Services', 'denson-construction' ), 'href' => dcs_anchor_url( 'services' ) ),
		array( 'label' => __( 'Our work', 'denson-construction' ), 'href' => dcs_anchor_url( 'work' ) ),
		array( 'label' => __( 'Invest & learn', 'denson-construction' ), 'href' => dcs_anchor_url( 'invest-learn' ) ),
		array( 'label' => __( 'About', 'denson-construction' ), 'href' => dcs_anchor_url( 'about' ) ),
	);
	echo '<nav class="nav__links" aria-label="' . esc_attr__( 'Primary navigation', 'denson-construction' ) . '">';
	foreach ( $links as $link ) {
		printf(
			'<a href="%s">%s</a>',
			esc_url( $link['href'] ),
			esc_html( $link['label'] )
		);
	}
	echo '</nav>';
}

/**
 * Fallback menu for mobile drawer navigation.
 */
function dcs_mobile_menu_fallback() {
	$links = array(
		array( 'label' => __( 'Services', 'denson-construction' ), 'num' => '01', 'href' => dcs_anchor_url( 'services' ) ),
		array( 'label' => __( 'Our work', 'denson-construction' ), 'num' => '02', 'href' => dcs_anchor_url( 'work' ) ),
		array( 'label' => __( 'How it works', 'denson-construction' ), 'num' => '03', 'href' => dcs_anchor_url( 'process' ) ),
		array( 'label' => __( 'About Asia', 'denson-construction' ), 'num' => '05', 'href' => dcs_anchor_url( 'about' ) ),
		array( 'label' => __( 'Invest & learn', 'denson-construction' ), 'num' => '06', 'href' => dcs_anchor_url( 'invest-learn' ) ),
		array( 'label' => __( 'Start a project', 'denson-construction' ), 'num' => '08', 'href' => dcs_anchor_url( 'contact' ) ),
	);
	echo '<nav class="mobile-menu__links" aria-label="' . esc_attr__( 'Mobile navigation', 'denson-construction' ) . '">';
	foreach ( $links as $link ) {
		printf(
			'<a href="%s">%s <span>%s</span></a>',
			esc_url( $link['href'] ),
			esc_html( $link['label'] ),
			esc_html( $link['num'] )
		);
	}
	echo '</nav>';
}

/**
 * Fallback menu for Footer "Explore" column.
 */
function dcs_footer_explore_fallback() {
	$links = array(
		array( 'label' => __( 'Services', 'denson-construction' ), 'href' => dcs_anchor_url( 'services' ) ),
		array( 'label' => __( 'Our work', 'denson-construction' ), 'href' => dcs_anchor_url( 'work' ) ),
		array( 'label' => __( 'Invest & learn', 'denson-construction' ), 'href' => dcs_anchor_url( 'invest-learn' ) ),
		array( 'label' => __( 'About Asia', 'denson-construction' ), 'href' => dcs_anchor_url( 'about' ) ),
		array( 'label' => __( 'Media & certifications', 'denson-construction' ), 'href' => dcs_anchor_url( 'media' ) ),
	);
	echo '<ul>';
	foreach ( $links as $link ) {
		printf(
			'<li><a href="%s">%s</a></li>',
			esc_url( $link['href'] ),
			esc_html( $link['label'] )
		);
	}
	echo '</ul>';
}

/**
 * Fallback menu for Footer "Services" column (opens service detail modals cleanly).
 */
function dcs_footer_services_fallback() {
	$services = dcs_get_services();
	echo '<ul>';
	foreach ( $services as $svc ) {
		$label = isset( $svc['footer_label'] ) ? trim( (string) $svc['footer_label'] ) : '';
		if ( '' === $label ) {
			continue;
		}
		printf(
			'<li><a href="%s" data-open-service="%s">%s</a></li>',
			esc_url( dcs_anchor_url( 'services' ) ),
			esc_attr( $svc['slug'] ),
			esc_html( $label )
		);
	}
	echo '</ul>';
}

/**
 * Format social profile links configured in Customizer.
 *
 * @param bool $include_tiktok Whether to include TikTok (used in Schema.org sameAs).
 * @return array<int, array{label: string, url: string}>
 */
function dcs_get_social_links( $include_tiktok = false ) {
	$map = array(
		'social_instagram' => 'Instagram',
		'social_facebook'  => 'Facebook',
		'social_youtube'   => 'YouTube',
		'social_linkedin'  => 'LinkedIn',
	);
	if ( $include_tiktok ) {
		$map['social_tiktok'] = 'TikTok';
	}
	$out = array();
	foreach ( $map as $key => $label ) {
		$url = trim( (string) dcs_opt( $key ) );
		if ( '' !== $url ) {
			$out[] = array(
				'label' => $label,
				'url'   => $url,
			);
		}
	}
	return $out;
}
