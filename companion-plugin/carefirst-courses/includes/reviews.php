<?php
/**
 * Course reviews.
 *
 * - Everyone (the public) can read the reviews of a course: star rating, text, photos and video.
 * - Only students who PAID for that course can write a review (one review per student per course).
 * - Reviews show under each course in [carefirst_courses], anywhere with [carefirst_reviews course="slug"],
 *   and students get a "Review" button on their dashboard.
 * - Admin: CareFirst Academy > Reviews (approve, feature, delete) and CareFirst Academy > Settings > Reviews.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/* ------------------------------------------------------------ rules */
function carefirst_lms_reviews_enabled() {
	return 'no' !== carefirst_lms_option( 'reviews_enabled', 'yes' );
}

/**
 * Which enrollment sources count as "paid".
 * - Stripe payments always count.
 * - Demo enrollments count only while the site is in demo mode (so the owner can show the feature to a client).
 * - Manual enrollments count only if Settings > Reviews > "Any enrolled student" is chosen.
 */
function carefirst_lms_reviews_sources() {
	$sources = array( 'stripe' );
	if ( carefirst_lms_demo_mode() ) {
		$sources[] = 'demo';
	}
	if ( 'enrolled' === carefirst_lms_option( 'reviews_who', 'paid' ) ) {
		$sources[] = 'manual';
	}
	return $sources;
}

/** Has this user paid for (and still has active access to) this course? */
function carefirst_lms_user_can_review( $user_id, $course_id ) {
	if ( ! $user_id || ! carefirst_lms_reviews_enabled() ) {
		return false;
	}
	global $wpdb;
	$t       = carefirst_lms_table( 'enrollments' );
	$sources = carefirst_lms_reviews_sources();
	$in      = implode( ',', array_fill( 0, count( $sources ), '%s' ) );
	$args    = array_merge( array( (int) $user_id, (int) $course_id ), $sources );
	return (bool) $wpdb->get_var( $wpdb->prepare( "SELECT id FROM $t WHERE user_id = %d AND course_id = %d AND status = 'active' AND source IN ($in) LIMIT 1", $args ) ); // phpcs:ignore WordPress.DB.PreparedSQL
}

/** Courses (id => title) this user may review right now and has not reviewed yet. */
function carefirst_lms_reviewable_courses( $user_id ) {
	$out = array();
	if ( ! $user_id || ! carefirst_lms_reviews_enabled() ) {
		return $out;
	}
	foreach ( carefirst_lms_user_course_ids( $user_id ) as $cid ) {
		$post = get_post( $cid );
		if ( ! $post || 'carefirst_course' !== $post->post_type || 'publish' !== $post->post_status ) {
			continue;
		}
		if ( carefirst_lms_user_can_review( $user_id, $cid ) ) {
			$out[] = array(
				'slug'     => $post->post_name,
				'title'    => $post->post_title,
				'reviewed' => (bool) carefirst_lms_get_user_review( $user_id, $cid ),
			);
		}
	}
	return $out;
}

/** Moderators can approve, feature and delete any review. */
function carefirst_lms_reviews_is_moderator() {
	return current_user_can( carefirst_lms_cap() );
}

function carefirst_lms_reviews_max_mb() {
	$setting = (int) carefirst_lms_option( 'reviews_max_mb', 50 );
	$setting = $setting > 0 ? $setting : 50;
	$server  = (int) floor( wp_max_upload_size() / MB_IN_BYTES );
	return max( 1, $server > 0 ? min( $setting, $server ) : $setting );
}

function carefirst_lms_reviews_max_image_mb() {
	$server = (int) floor( wp_max_upload_size() / MB_IN_BYTES );
	return max( 1, $server > 0 ? min( 5, $server ) : 5 );
}

function carefirst_lms_reviews_video_mimes() {
	return array(
		'mp4|m4v' => 'video/mp4',
		'webm'    => 'video/webm',
		'mov|qt'  => 'video/quicktime',
	);
}

function carefirst_lms_reviews_image_mimes() {
	return array(
		'jpg|jpeg|jpe' => 'image/jpeg',
		'png'          => 'image/png',
		'webp'         => 'image/webp',
		'gif'          => 'image/gif',
	);
}

/* ------------------------------------------------------------ queries */
function carefirst_lms_get_user_review( $user_id, $course_id ) {
	global $wpdb;
	$t = carefirst_lms_table( 'reviews' );
	return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $t WHERE user_id = %d AND course_id = %d", $user_id, $course_id ) ); // phpcs:ignore WordPress.DB.PreparedSQL
}

/** Average, count and 1-5 breakdown of the published reviews of a course. */
function carefirst_lms_review_summary( $course_id, $flush = false ) {
	static $cache = array();
	$course_id = (int) $course_id;
	if ( $flush ) {
		unset( $cache[ $course_id ] );
		return null;
	}
	if ( isset( $cache[ $course_id ] ) ) {
		return $cache[ $course_id ];
	}
	global $wpdb;
	$t    = carefirst_lms_table( 'reviews' );
	$rows = $wpdb->get_results( $wpdb->prepare( "SELECT rating, COUNT(*) AS c FROM $t WHERE course_id = %d AND status = 'published' GROUP BY rating", $course_id ) ); // phpcs:ignore WordPress.DB.PreparedSQL
	$dist = array( 1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0 );
	$sum  = 0;
	$n    = 0;
	foreach ( (array) $rows as $r ) {
		$rating = (int) $r->rating;
		if ( isset( $dist[ $rating ] ) ) {
			$dist[ $rating ] = (int) $r->c;
			$sum            += $rating * (int) $r->c;
			$n              += (int) $r->c;
		}
	}
	$cache[ $course_id ] = array(
		'count' => $n,
		'avg'   => $n ? round( $sum / $n, 1 ) : 0,
		'dist'  => $dist,
	);
	return $cache[ $course_id ];
}

/** Gold stars partly filled to match the average. Safe HTML (used by the course grid). */
function carefirst_lms_stars_html( $avg ) {
	$avg = max( 0, min( 5, (float) $avg ) );
	return sprintf(
		'<span class="cfr-stars" style="--cfr-p:%s%%" role="img" aria-label="%s">★★★★★</span>',
		esc_attr( round( $avg / 5 * 100, 1 ) ),
		esc_attr( sprintf( /* translators: %s: rating like 4.8 */ __( '%s out of 5 stars', 'carefirst-courses' ), number_format_i18n( $avg, 1 ) ) )
	);
}

function carefirst_lms_reviews_count_label( $n ) {
	return sprintf( /* translators: %d: number of reviews */ _n( '%d review', '%d reviews', (int) $n, 'carefirst-courses' ), (int) $n );
}

/** SQL fragment: published reviews, plus the viewer's own pending one. */
function carefirst_lms_reviews_visibility_sql() {
	global $wpdb;
	$me = get_current_user_id();
	if ( ! $me ) {
		return "status = 'published'";
	}
	return $wpdb->prepare( "(status = 'published' OR (status = 'pending' AND user_id = %d))", $me );
}

/* --------------------------------------------------------- formatting */
function carefirst_lms_review_author( $user_id ) {
	$user = get_userdata( $user_id );
	if ( ! $user ) {
		return array( 'name' => __( 'Former student', 'carefirst-courses' ), 'initials' => '?' );
	}
	$first = trim( (string) $user->first_name );
	$last  = trim( (string) $user->last_name );
	if ( $first ) {
		// Privacy: the public sees "First L." rather than a full name.
		$name = $last ? $first . ' ' . ( function_exists( 'mb_substr' ) ? mb_substr( $last, 0, 1 ) : substr( $last, 0, 1 ) ) . '.' : $first;
	} else {
		$name = $user->display_name ? $user->display_name : $user->user_login;
		// Never publish an email address or login as a name.
		if ( false !== strpos( $name, '@' ) ) {
			$name = __( 'Student', 'carefirst-courses' );
		}
	}
	$full  = trim( $first . ' ' . $last );
	$src   = $full ? $full : $name;
	$initials = '';
	foreach ( array_slice( preg_split( '/\s+/', $src ), 0, 2 ) as $part ) {
		$initials .= function_exists( 'mb_strtoupper' ) ? mb_strtoupper( mb_substr( $part, 0, 1 ) ) : strtoupper( substr( $part, 0, 1 ) );
	}
	return array( 'name' => $name, 'initials' => $initials ? $initials : '?' );
}

function carefirst_lms_review_upload_url( $relative ) {
	$up = wp_upload_dir();
	return trailingslashit( $up['baseurl'] ) . ltrim( $relative, '/' );
}

function carefirst_lms_review_video_payload( $row ) {
	if ( ! empty( $row->video_file ) ) {
		return array( 'kind' => 'file', 'src' => carefirst_lms_review_upload_url( $row->video_file ) );
	}
	if ( ! empty( $row->video_url ) ) {
		$embed = carefirst_lms_video_embed( $row->video_url );
		if ( $embed && 'iframe' === $embed['kind'] ) {
			return $embed;
		}
	}
	return null;
}

function carefirst_lms_review_image_paths( $row ) {
	$list = json_decode( (string) $row->images, true );
	return is_array( $list ) ? array_values( array_filter( array_map( 'strval', $list ) ) ) : array();
}

function carefirst_lms_review_format( $row ) {
	$me     = get_current_user_id();
	$images = array();
	foreach ( carefirst_lms_review_image_paths( $row ) as $p ) {
		$images[] = carefirst_lms_review_upload_url( $p );
	}
	return array(
		'id'        => (int) $row->id,
		'author'    => carefirst_lms_review_author( (int) $row->user_id ),
		'rating'    => (int) $row->rating,
		'body'      => (string) $row->body,
		'images'    => $images,
		'video'     => carefirst_lms_review_video_payload( $row ),
		'time'      => gmdate( 'c', strtotime( $row->created_at . ' UTC' ) ),
		'featured'  => (bool) $row->featured,
		'pending'   => 'pending' === $row->status,
		'mine'      => $me && (int) $row->user_id === $me,
		'canDelete' => $me && ( (int) $row->user_id === $me || carefirst_lms_reviews_is_moderator() ),
	);
}

/* ---------------------------------------------------------- file cleanup */
function carefirst_lms_review_delete_file( $relative ) {
	if ( ! $relative ) {
		return;
	}
	$up   = wp_upload_dir();
	$base = realpath( trailingslashit( $up['basedir'] ) . 'carefirst-reviews' );
	$file = realpath( trailingslashit( $up['basedir'] ) . ltrim( $relative, '/' ) );
	// Only ever delete files that live inside the reviews folder.
	if ( $base && $file && 0 === strpos( $file, $base . DIRECTORY_SEPARATOR ) && is_file( $file ) ) {
		wp_delete_file( $file );
	}
}

/** Delete one review and its uploaded photos / video. */
function carefirst_lms_review_delete( $id ) {
	global $wpdb;
	$t   = carefirst_lms_table( 'reviews' );
	$row = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $t WHERE id = %d", $id ) ); // phpcs:ignore WordPress.DB.PreparedSQL
	if ( ! $row ) {
		return;
	}
	carefirst_lms_review_delete_file( $row->video_file );
	foreach ( carefirst_lms_review_image_paths( $row ) as $p ) {
		carefirst_lms_review_delete_file( $p );
	}
	$wpdb->delete( $t, array( 'id' => (int) $id ) );
	carefirst_lms_review_summary( $row->course_id, true );
}

/** A deleted student takes their reviews with them. */
add_action( 'delete_user', function ( $user_id ) {
	global $wpdb;
	$t   = carefirst_lms_table( 'reviews' );
	$ids = $wpdb->get_col( $wpdb->prepare( "SELECT id FROM $t WHERE user_id = %d", (int) $user_id ) ); // phpcs:ignore WordPress.DB.PreparedSQL
	foreach ( (array) $ids as $id ) {
		carefirst_lms_review_delete( (int) $id );
	}
} );

/** A deleted course takes its reviews with it. */
add_action( 'before_delete_post', function ( $post_id ) {
	if ( 'carefirst_course' !== get_post_type( $post_id ) ) {
		return;
	}
	global $wpdb;
	$t   = carefirst_lms_table( 'reviews' );
	$ids = $wpdb->get_col( $wpdb->prepare( "SELECT id FROM $t WHERE course_id = %d", (int) $post_id ) ); // phpcs:ignore WordPress.DB.PreparedSQL
	foreach ( (array) $ids as $id ) {
		carefirst_lms_review_delete( (int) $id );
	}
} );

/* ------------------------------------------------------------ REST API */
add_action( 'rest_api_init', function () {
	$ns = 'carefirst/v1';
	register_rest_route( $ns, '/reviews', array(
		array(
			'methods'             => 'GET',
			'callback'            => 'carefirst_lms_rest_reviews_list',
			'permission_callback' => '__return_true', // Reviews are public.
		),
		array(
			'methods'             => 'POST',
			'callback'            => 'carefirst_lms_rest_reviews_create',
			'permission_callback' => function () { return is_user_logged_in(); },
		),
	) );
	register_rest_route( $ns, '/reviews/(?P<id>\d+)', array(
		'methods'             => 'DELETE',
		'callback'            => 'carefirst_lms_rest_reviews_delete',
		'permission_callback' => function () { return is_user_logged_in(); },
	) );
} );

function carefirst_lms_rest_reviews_error( $message, $status = 400 ) {
	return new WP_REST_Response( array( 'message' => $message ), $status );
}

function carefirst_lms_rest_reviews_list( WP_REST_Request $req ) {
	if ( ! carefirst_lms_reviews_enabled() ) {
		return carefirst_lms_rest_reviews_error( __( 'Reviews are turned off.', 'carefirst-courses' ), 404 );
	}
	$course = carefirst_lms_get_course( (string) $req->get_param( 'course' ) );
	if ( ! $course || 'publish' !== $course->post_status ) {
		return carefirst_lms_rest_reviews_error( __( 'Course not found.', 'carefirst-courses' ), 404 );
	}
	global $wpdb;
	$t        = carefirst_lms_table( 'reviews' );
	$vis      = carefirst_lms_reviews_visibility_sql();
	$per_page = 6;
	$page     = max( 1, (int) $req->get_param( 'page' ) );
	$offset   = ( $page - 1 ) * $per_page;

	$total = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM $t WHERE course_id = %d AND $vis", $course->ID ) ); // phpcs:ignore WordPress.DB.PreparedSQL
	$rows  = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $t WHERE course_id = %d AND $vis ORDER BY featured DESC, id DESC LIMIT %d OFFSET %d", $course->ID, $per_page, $offset ) ); // phpcs:ignore WordPress.DB.PreparedSQL

	$user_ids = array_unique( array_map( 'intval', wp_list_pluck( (array) $rows, 'user_id' ) ) );
	if ( $user_ids ) {
		cache_users( $user_ids );
	}
	$items = array();
	foreach ( (array) $rows as $r ) {
		$items[] = carefirst_lms_review_format( $r );
	}

	$uid      = get_current_user_id();
	$can      = $uid ? carefirst_lms_user_can_review( $uid, $course->ID ) : false;
	$reviewed = $uid ? (bool) carefirst_lms_get_user_review( $uid, $course->ID ) : false;

	$response = new WP_REST_Response( array(
		'items'   => $items,
		'page'    => $page,
		'hasMore' => ( $offset + $per_page ) < $total,
		'summary' => carefirst_lms_review_summary( $course->ID ),
		'viewer'  => array(
			'loggedIn'    => (bool) $uid,
			'canReview'   => $can && ! $reviewed,
			'hasReviewed' => $reviewed,
		),
	), 200 );
	$response->header( 'Cache-Control', 'no-store, private' );
	return $response;
}

function carefirst_lms_rest_reviews_create( WP_REST_Request $req ) {
	if ( ! carefirst_lms_reviews_enabled() ) {
		return carefirst_lms_rest_reviews_error( __( 'Reviews are turned off.', 'carefirst-courses' ), 403 );
	}
	$course = carefirst_lms_get_course( (string) $req->get_param( 'course' ) );
	if ( ! $course || 'publish' !== $course->post_status ) {
		return carefirst_lms_rest_reviews_error( __( 'Course not found.', 'carefirst-courses' ), 404 );
	}
	global $wpdb;
	$t   = carefirst_lms_table( 'reviews' );
	$uid = get_current_user_id();

	// The rule: only a student who paid for THIS course can review it.
	if ( ! carefirst_lms_user_can_review( $uid, $course->ID ) ) {
		return carefirst_lms_rest_reviews_error( __( 'Only students who have purchased this course can review it.', 'carefirst-courses' ), 403 );
	}
	if ( carefirst_lms_get_user_review( $uid, $course->ID ) ) {
		return carefirst_lms_rest_reviews_error( __( 'You have already reviewed this course. Delete your review first if you want to write a new one.', 'carefirst-courses' ), 409 );
	}

	// Light rate limit: 6 attempts per hour per person.
	$key = 'carefirst_rv_' . $uid;
	$n   = (int) get_transient( $key );
	if ( $n >= 6 ) {
		return carefirst_lms_rest_reviews_error( __( 'Too many attempts. Please wait a little and try again.', 'carefirst-courses' ), 429 );
	}
	set_transient( $key, $n + 1, HOUR_IN_SECONDS );

	$rating = (int) $req->get_param( 'rating' );
	if ( $rating < 1 || $rating > 5 ) {
		return carefirst_lms_rest_reviews_error( __( 'Please choose a star rating from 1 to 5.', 'carefirst-courses' ) );
	}

	$body = trim( sanitize_textarea_field( (string) $req->get_param( 'body' ) ) );
	$body = function_exists( 'mb_substr' ) ? mb_substr( $body, 0, 2000 ) : substr( $body, 0, 2000 );

	$files    = $req->get_file_params();
	$link     = trim( (string) $req->get_param( 'video_url' ) );
	$vfile    = isset( $files['video'] ) ? $files['video'] : null;
	$has_vid  = $vfile && isset( $vfile['error'] ) && UPLOAD_ERR_NO_FILE !== (int) $vfile['error'];
	$saved    = array(); // relative paths, removed again if anything fails.
	$cleanup  = function () use ( &$saved ) {
		foreach ( $saved as $p ) {
			carefirst_lms_review_delete_file( $p );
		}
	};

	if ( $link && $has_vid ) {
		return carefirst_lms_rest_reviews_error( __( 'Please add either a video link or a video file, not both.', 'carefirst-courses' ) );
	}
	$video_url  = '';
	$video_file = '';
	if ( $link ) {
		$link  = esc_url_raw( $link );
		$embed = $link ? carefirst_lms_video_embed( $link ) : null;
		if ( ! $embed || 'iframe' !== $embed['kind'] ) {
			return carefirst_lms_rest_reviews_error( __( 'Please paste a YouTube or Vimeo link.', 'carefirst-courses' ) );
		}
		$video_url = substr( $link, 0, 500 );
	}

	$images = array();
	for ( $i = 0; $i < 4; $i++ ) {
		$f = isset( $files[ 'image' . $i ] ) ? $files[ 'image' . $i ] : null;
		if ( ! $f || ! isset( $f['error'] ) || UPLOAD_ERR_NO_FILE === (int) $f['error'] ) {
			continue;
		}
		$up = carefirst_lms_reviews_handle_upload( $f, 'image' );
		if ( is_wp_error( $up ) ) {
			$cleanup();
			return carefirst_lms_rest_reviews_error( $up->get_error_message() );
		}
		$saved[]  = $up;
		$images[] = $up;
	}
	if ( $has_vid ) {
		$up = carefirst_lms_reviews_handle_upload( $vfile, 'video' );
		if ( is_wp_error( $up ) ) {
			$cleanup();
			return carefirst_lms_rest_reviews_error( $up->get_error_message() );
		}
		$saved[]    = $up;
		$video_file = $up;
	}

	if ( '' === $body && ! $images && '' === $video_url && '' === $video_file ) {
		return carefirst_lms_rest_reviews_error( __( 'Please write a few words, or add a photo or video, to go with your stars.', 'carefirst-courses' ) );
	}

	$status = 'yes' === carefirst_lms_option( 'reviews_moderation', 'no' ) ? 'pending' : 'published';
	$ok     = $wpdb->insert( $t, array(
		'course_id'  => $course->ID,
		'user_id'    => $uid,
		'rating'     => $rating,
		'body'       => $body,
		'images'     => $images ? wp_json_encode( $images ) : '',
		'video_url'  => $video_url,
		'video_file' => $video_file,
		'status'     => $status,
		'featured'   => 0,
		'created_at' => current_time( 'mysql', true ),
	) );
	$id = (int) $wpdb->insert_id;
	if ( ! $ok || ! $id ) {
		// Most likely a double click: the one-review-per-course rule stopped the second insert.
		$cleanup();
		return carefirst_lms_rest_reviews_error( __( 'Could not save your review. You may have already reviewed this course.', 'carefirst-courses' ), 409 );
	}
	carefirst_lms_review_summary( $course->ID, true );

	// Tell the site owner.
	$admin = carefirst_lms_option( 'notify_email', get_option( 'admin_email' ) );
	if ( $admin && 'yes' === carefirst_lms_option( 'notify_admin', 'yes' ) ) {
		$author = carefirst_lms_review_author( $uid );
		wp_mail(
			$admin,
			sprintf( /* translators: 1: site name, 2: course title, 3: rating */ __( '[%1$s] New %3$d-star review: %2$s', 'carefirst-courses' ), get_bloginfo( 'name' ), $course->post_title, $rating ),
			sprintf(
				"%s left a %d-star review on %s.%s\n\n%s",
				$author['name'],
				$rating,
				$course->post_title,
				'pending' === $status ? "\n\n" . __( 'It is waiting for your approval.', 'carefirst-courses' ) : '',
				admin_url( 'edit.php?post_type=carefirst_course&page=carefirst-reviews' . ( 'pending' === $status ? '&view=pending' : '' ) )
			)
		);
	}

	$row = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $t WHERE id = %d", $id ) ); // phpcs:ignore WordPress.DB.PreparedSQL
	return new WP_REST_Response( array(
		'item'    => carefirst_lms_review_format( $row ),
		'summary' => carefirst_lms_review_summary( $course->ID ),
	), 201 );
}

/**
 * Save an uploaded photo or video into wp-content/uploads/carefirst-reviews/ with a random file name.
 *
 * @param array  $file Entry from $_FILES.
 * @param string $kind 'image' or 'video'.
 * @return string|WP_Error Relative path inside the uploads folder.
 */
function carefirst_lms_reviews_handle_upload( $file, $kind ) {
	$is_image = 'image' === $kind;
	$max      = $is_image ? carefirst_lms_reviews_max_image_mb() : carefirst_lms_reviews_max_mb();
	$too_big  = $is_image
		? sprintf( /* translators: %d: megabytes */ __( 'A photo is too large. The limit is %d MB per photo.', 'carefirst-courses' ), $max )
		: sprintf( __( 'That video is too large. The limit is %d MB. A YouTube link works for bigger videos.', 'carefirst-courses' ), $max );

	$err = (int) $file['error'];
	if ( UPLOAD_ERR_INI_SIZE === $err || UPLOAD_ERR_FORM_SIZE === $err ) {
		return new WP_Error( 'too_big', $too_big );
	}
	if ( UPLOAD_ERR_OK !== $err ) {
		return new WP_Error( 'upload', __( 'A file could not be uploaded. Please try again.', 'carefirst-courses' ) );
	}
	if ( (int) $file['size'] > $max * MB_IN_BYTES ) {
		return new WP_Error( 'too_big', $too_big );
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';

	$to_reviews = function ( $dirs ) {
		$dirs['subdir'] = '/carefirst-reviews' . $dirs['subdir'];
		$dirs['path']   = $dirs['basedir'] . $dirs['subdir'];
		$dirs['url']    = $dirs['baseurl'] . $dirs['subdir'];
		return $dirs;
	};
	add_filter( 'upload_dir', $to_reviews );
	$result = wp_handle_upload( $file, array(
		'test_form'                => false,
		'mimes'                    => $is_image ? carefirst_lms_reviews_image_mimes() : carefirst_lms_reviews_video_mimes(),
		'unique_filename_callback' => function ( $dir, $name, $ext ) {
			return strtolower( wp_generate_password( 24, false, false ) ) . $ext;
		},
	) );
	remove_filter( 'upload_dir', $to_reviews );

	if ( ! is_array( $result ) || isset( $result['error'] ) || empty( $result['file'] ) ) {
		return new WP_Error( 'upload', $is_image
			? __( 'Please upload JPG, PNG, WebP or GIF photos.', 'carefirst-courses' )
			: __( 'Please upload an MP4, WebM or MOV video.', 'carefirst-courses' ) );
	}

	// A "photo" must really be an image, whatever its file name says.
	if ( $is_image && ! @getimagesize( $result['file'] ) ) { // phpcs:ignore WordPress.PHP.NoSilencedErrors
		wp_delete_file( $result['file'] );
		return new WP_Error( 'upload', __( 'One of the photos could not be read. Please use JPG, PNG, WebP or GIF.', 'carefirst-courses' ) );
	}

	$up    = wp_upload_dir();
	$index = trailingslashit( $up['basedir'] ) . 'carefirst-reviews/index.html';
	if ( ! file_exists( $index ) ) {
		// Keeps the folder from being browsable.
		@file_put_contents( $index, '' ); // phpcs:ignore WordPress.PHP.NoSilencedErrors, WordPress.WP.AlternativeFunctions
	}
	$basedir = wp_normalize_path( trailingslashit( $up['basedir'] ) );
	return ltrim( str_replace( $basedir, '', wp_normalize_path( $result['file'] ) ), '/' );
}

function carefirst_lms_rest_reviews_delete( WP_REST_Request $req ) {
	global $wpdb;
	$t   = carefirst_lms_table( 'reviews' );
	$id  = (int) $req['id'];
	$row = $wpdb->get_row( $wpdb->prepare( "SELECT id, user_id FROM $t WHERE id = %d", $id ) ); // phpcs:ignore WordPress.DB.PreparedSQL
	if ( ! $row ) {
		return carefirst_lms_rest_reviews_error( __( 'Already deleted.', 'carefirst-courses' ), 404 );
	}
	if ( (int) $row->user_id !== get_current_user_id() && ! carefirst_lms_reviews_is_moderator() ) {
		return carefirst_lms_rest_reviews_error( __( 'You cannot delete this.', 'carefirst-courses' ), 403 );
	}
	carefirst_lms_review_delete( $id );
	return new WP_REST_Response( array( 'deleted' => true ), 200 );
}

/* --------------------------------------------------------------- assets */
function carefirst_lms_reviews_register_assets() {
	if ( ! wp_style_is( 'carefirst-lms-fonts', 'registered' ) ) {
		wp_register_style( 'carefirst-lms-fonts', carefirst_lms_fonts_url(), array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters
	}
	if ( ! wp_style_is( 'carefirst-reviews', 'registered' ) ) {
		wp_register_style( 'carefirst-reviews', CAREFIRST_LMS_URL . 'assets/reviews.css', array( 'carefirst-lms-fonts' ), CAREFIRST_LMS_VERSION );
	}
	if ( ! wp_script_is( 'carefirst-reviews', 'registered' ) ) {
		wp_register_script( 'carefirst-reviews', CAREFIRST_LMS_URL . 'assets/reviews.js', array(), CAREFIRST_LMS_VERSION, true );
	}
}

add_action( 'wp_enqueue_scripts', function () {
	carefirst_lms_reviews_register_assets();

	if ( function_exists( 'carefirst_is_dashboard_page' ) && carefirst_is_dashboard_page() ) {
		// The student dashboard gets the floating "Review" button automatically.
		carefirst_lms_reviews_enqueue( true );
	} elseif ( is_front_page() || is_home() || is_page( array( 'carefirst-academy', 'academy-courses' ) ) ) {
		// Review assets must be queued before the document head on course platform pages.
		carefirst_lms_reviews_enqueue( false );
	}
} );

/**
 * The "Check reviews" button for one course card (stars, count and a call to action).
 * Clicking it opens the reviews popup. Used by the [carefirst_courses] grid and by themes that draw their own cards:
 *   <?php if ( function_exists( 'carefirst_lms_reviews_button_html' ) ) { echo carefirst_lms_reviews_button_html( $card ); } ?>
 *
 * @param array $card A card from carefirst_lms_cards() (needs 'slug', 'title', 'rating', 'reviews').
 * @return string Safe HTML ('' when reviews are off or the card has no course behind it).
 */
function carefirst_lms_reviews_button_html( $card ) {
	if ( ! carefirst_lms_reviews_enabled() || empty( $card['slug'] ) || ! isset( $card['reviews'] ) ) {
		return '';
	}
	carefirst_lms_reviews_enqueue( false ); // makes sure the popup script + styles are on the page.
	$n    = (int) $card['reviews'];
	if ( $n < 1 ) {
		return '';
	}
	$html = '<button type="button" class="cfr-cardreviews" data-cfr-reviews="' . esc_attr( $card['slug'] ) . '" data-cfr-title="' . esc_attr( isset( $card['title'] ) ? $card['title'] : '' ) . '" aria-haspopup="dialog">';
	if ( $n ) {
		$html .= carefirst_lms_stars_html( $card['rating'] );
		$html .= '<strong>' . esc_html( number_format_i18n( (float) $card['rating'], 1 ) ) . '</strong>';
		$html .= '<span class="cfr-cardreviews-n">(' . esc_html( carefirst_lms_reviews_count_label( $n ) ) . ')</span>';
	} else {
		$html .= '<span class="cfr-cardreviews-n">' . esc_html__( 'No reviews yet', 'carefirst-courses' ) . '</span>';
	}
	$html .= '<span class="cfr-cardreviews-cta">' . esc_html__( 'Check reviews', 'carefirst-courses' ) . ' <span aria-hidden="true">→</span></span></button>';
	return $html;
}

function carefirst_lms_reviews_enqueue( $floating = false ) {
	static $done = false;
	if ( $done || ! carefirst_lms_reviews_enabled() ) {
		return;
	}
	// Dashboard floating button only matters for students who can review something.
	$courses = $floating ? carefirst_lms_reviewable_courses( get_current_user_id() ) : array();
	if ( $floating && ! $courses ) {
		return;
	}
	$done = true;
	carefirst_lms_reviews_register_assets(); // safe even if a shortcode renders before wp_enqueue_scripts.
	wp_enqueue_style( 'carefirst-reviews' );
	wp_enqueue_script( 'carefirst-reviews' );
	wp_localize_script( 'carefirst-reviews', 'CareFirstReviews', array(
		'rest'     => esc_url_raw( rest_url( 'carefirst/v1/' ) ),
		'nonce'    => wp_create_nonce( 'wp_rest' ),
		'loggedIn' => is_user_logged_in(),
		'floating' => (bool) $floating,
		'courses'  => $courses,
		'maxMb'    => carefirst_lms_reviews_max_mb(),
		'maxImgMb' => carefirst_lms_reviews_max_image_mb(),
		'loginUrl' => carefirst_lms_student_login_url( function_exists( 'get_permalink' ) && get_permalink() ? get_permalink() : home_url( '/' ) ),
		'i18n'     => array(
			'reviews'       => __( 'Reviews', 'carefirst-courses' ),
			'studentReviews'=> __( 'Student reviews', 'carefirst-courses' ),
			'reviewsFor'    => __( 'Reviews for this course', 'carefirst-courses' ),
			'reviewCourse'  => __( 'Review this course', 'carefirst-courses' ),
			'writeReview'   => __( 'Write a review', 'carefirst-courses' ),
			'yourRating'    => __( 'Your rating', 'carefirst-courses' ),
			'starLabel'     => __( '%d out of 5 stars', 'carefirst-courses' ),
			'placeholder'   => __( 'Tell others what you learned and how the course helped you…', 'carefirst-courses' ),
			'addPhotos'     => __( 'Add photos', 'carefirst-courses' ),
			'videoLink'     => __( 'Video link', 'carefirst-courses' ),
			'videoUpload'   => __( 'Upload video', 'carefirst-courses' ),
			'linkPlaceholder' => __( 'Paste a YouTube or Vimeo link', 'carefirst-courses' ),
			'chooseFile'    => __( 'Choose a video file', 'carefirst-courses' ),
			'fileLimit'     => __( 'MP4, WebM or MOV, up to %d MB', 'carefirst-courses' ),
			'photoLimit'    => __( 'Up to 4 photos (JPG, PNG, WebP or GIF), %d MB each', 'carefirst-courses' ),
			'tooBig'        => __( 'That file is larger than %d MB. Try a smaller one.', 'carefirst-courses' ),
			'tooMany'       => __( 'You can add up to 4 photos.', 'carefirst-courses' ),
			'notImage'      => __( 'Please choose JPG, PNG, WebP or GIF photos.', 'carefirst-courses' ),
			'remove'        => __( 'Remove', 'carefirst-courses' ),
			'submit'        => __( 'Post review', 'carefirst-courses' ),
			'posting'       => __( 'Posting…', 'carefirst-courses' ),
			'needRating'    => __( 'Please choose a star rating.', 'carefirst-courses' ),
			'needContent'   => __( 'Please write a few words, or add a photo or video.', 'carefirst-courses' ),
			'delete'        => __( 'Delete', 'carefirst-courses' ),
			'confirmDelete' => __( 'Delete this review? This cannot be undone.', 'carefirst-courses' ),
			'loadMore'      => __( 'Show more reviews', 'carefirst-courses' ),
			'loading'       => __( 'Loading reviews…', 'carefirst-courses' ),
			'empty'         => __( 'No reviews yet. Reviews from verified students will appear here.', 'carefirst-courses' ),
			'noRatings'     => __( 'No ratings yet', 'carefirst-courses' ),
			'emptyCta'      => __( 'Be the first student to share your experience.', 'carefirst-courses' ),
			'verified'      => __( 'Verified student', 'carefirst-courses' ),
			'featured'      => __( 'Featured', 'carefirst-courses' ),
			'pending'       => __( 'Waiting for approval. Only you can see this for now.', 'carefirst-courses' ),
			'close'         => __( 'Close', 'carefirst-courses' ),
			'signIn'        => __( 'Sign in', 'carefirst-courses' ),
			'guestNote'     => __( 'Only students who bought this course can leave a review.', 'carefirst-courses' ),
			'notBought'     => __( 'Only students who bought this course can leave a review.', 'carefirst-courses' ),
			'thanks'        => __( 'Thank you for your review!', 'carefirst-courses' ),
			'thanksPending' => __( 'Thank you! Your review will appear once it is approved.', 'carefirst-courses' ),
			'alreadyDone'   => __( 'You have reviewed this course. Thank you!', 'carefirst-courses' ),
			'error'         => __( 'Something went wrong. Please try again.', 'carefirst-courses' ),
			'justNow'       => __( 'just now', 'carefirst-courses' ),
			'basedOn'       => __( 'based on %d reviews', 'carefirst-courses' ),
			'basedOnOne'    => __( 'based on 1 review', 'carefirst-courses' ),
			'photoOf'       => __( 'Photo from a student review', 'carefirst-courses' ),
			'chooseCourse'  => __( 'Course', 'carefirst-courses' ),
			'allReviewed'   => __( 'You have reviewed this course. Thank you!', 'carefirst-courses' ),
		),
	) );
}

/* ------------------------------------------------------------ shortcode */
/** [carefirst_reviews course="slug-or-id"]: the reviews section for one course, for any page. */
add_shortcode( 'carefirst_reviews', function ( $atts ) {
	$atts   = shortcode_atts( array( 'course' => '' ), $atts, 'carefirst_reviews' );
	$course = carefirst_lms_get_course( $atts['course'] );
	if ( ! $course || 'publish' !== $course->post_status || ! carefirst_lms_reviews_enabled() ) {
		return '';
	}
	$summary = carefirst_lms_review_summary( $course->ID );
	if ( empty( $summary['count'] ) ) {
		return '';
	}
	carefirst_lms_reviews_enqueue( false );
	return '<div class="cfr-mount" data-cfr-course="' . esc_attr( $course->post_name ) . '"></div>';
} );
