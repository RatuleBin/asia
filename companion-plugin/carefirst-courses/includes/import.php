<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

/**
 * Import starter course outlines or only the marked demo layout-preview course.
 * Sample content is added explicitly by an administrator and should be replaced with approved materials before launch.
 *
 * @param bool $demo_only Import only the clearly labeled demo preview course.
 * @return int Number of courses created.
 */
function carefirst_lms_import_sample_courses( $demo_only = false ) {
	$file = CAREFIRST_LMS_DIR . 'data/courses.json';
	if ( ! file_exists( $file ) ) {
		return 0;
	}
	$courses = json_decode( file_get_contents( $file ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( ! is_array( $courses ) ) {
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$created = 0;
	foreach ( $courses as $c ) {
		$is_demo_course = ! empty( $c['demo_course'] );
		if ( (bool) $demo_only !== $is_demo_course ) {
			continue;
		}
		if ( get_page_by_path( $c['slug'], OBJECT, 'carefirst_course' ) ) {
			continue; // Never duplicate.
		}
		// Starter outlines contain unapproved placeholder descriptions/prices; keep them
		// out of the public catalog until an administrator reviews and publishes them.
		$post_id = wp_insert_post( array(
			'post_type'    => 'carefirst_course',
			'post_status'  => $is_demo_course ? 'publish' : 'draft',
			'post_title'   => $c['title'],
			'post_name'    => $c['slug'],
			'post_excerpt' => $c['description'],
		) );
		if ( ! $post_id || is_wp_error( $post_id ) ) {
			continue;
		}
		update_post_meta( $post_id, '_carefirst_price', number_format( (float) $c['price'], 2, '.', '' ) );
		update_post_meta( $post_id, '_carefirst_complimentary', ! empty( $c['complimentary'] ) && 0.0 === (float) $c['price'] ? 'yes' : 'no' );
		update_post_meta( $post_id, '_carefirst_demo_course', ! empty( $c['demo_course'] ) ? 'yes' : 'no' );
		update_post_meta( $post_id, '_carefirst_currency', 'usd' );
		update_post_meta( $post_id, '_carefirst_eyebrow', $c['eyebrow'] );
		update_post_meta( $post_id, '_carefirst_short_title', $c['shortTitle'] );
		update_post_meta( $post_id, '_carefirst_instructor', $c['instructor'] );
		update_post_meta( $post_id, '_carefirst_enrollment_open', 'yes' );

		$modules = array();
		foreach ( $c['modules'] as $m ) {
			$modules[] = array(
				'id'          => $m['id'],
				'title'       => $m['title'],
				'description' => $m['description'],
				'lessons'     => $m['lessons'],
			);
		}
		update_post_meta( $post_id, '_carefirst_curriculum', wp_slash( wp_json_encode( carefirst_lms_sanitize_curriculum( $modules ) ) ) );

		// Cover image from the plugin's assets/img folder, copied into the Media Library.
		$img = CAREFIRST_LMS_DIR . 'assets/img/' . $c['image'];
		if ( file_exists( $img ) ) {
			$tmp = wp_tempnam( $c['image'] );
			copy( $img, $tmp );
			$att = media_handle_sideload( array( 'name' => $c['image'], 'tmp_name' => $tmp ), $post_id, $c['title'] );
			if ( ! is_wp_error( $att ) ) {
				set_post_thumbnail( $post_id, $att );
				update_post_meta( $att, '_wp_attachment_image_alt', $c['title'] );
			} else {
				@unlink( $tmp ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
			}
		}
		$created++;
	}
	return $created;
}
