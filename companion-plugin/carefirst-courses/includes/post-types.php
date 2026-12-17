<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

/* ------------------------------------------------------------ post type */
function carefirst_lms_register_course_post_type() {
	register_post_type( 'carefirst_course', array(
		'labels'              => array(
			'name'               => __( 'Courses', 'carefirst-courses' ),
			'singular_name'      => __( 'Course', 'carefirst-courses' ),
			'add_new'            => __( 'Add course', 'carefirst-courses' ),
			'add_new_item'       => __( 'Add new course', 'carefirst-courses' ),
			'edit_item'          => __( 'Edit course', 'carefirst-courses' ),
			'all_items'          => __( 'All courses', 'carefirst-courses' ),
			'menu_name'          => __( 'CareFirst Academy', 'carefirst-courses' ),
			'not_found'          => __( 'No courses yet.', 'carefirst-courses' ),
			'featured_image'     => __( 'Course image', 'carefirst-courses' ),
			'set_featured_image' => __( 'Set course image', 'carefirst-courses' ),
		),
		'public'              => false,
		'publicly_queryable'  => false,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'show_in_rest'        => false,
		'menu_position'       => 26,
		'menu_icon'           => 'dashicons-welcome-learn-more',
		'supports'            => array( 'title', 'excerpt', 'thumbnail' ),
		'capability_type'     => 'post',
		'rewrite'             => false,
		'has_archive'         => false,
		'exclude_from_search' => true,
	) );

}
add_action( 'init', 'carefirst_lms_register_course_post_type' );

/* ------------------------------------------------------------ metaboxes */
function carefirst_lms_add_metaboxes() {
	add_meta_box( 'carefirst_details', __( 'Course details & pricing', 'carefirst-courses' ), 'carefirst_lms_render_details_box', 'carefirst_course', 'normal', 'high' );
	add_meta_box( 'carefirst_curriculum', __( 'Curriculum: modules, lessons & exams', 'carefirst-courses' ), 'carefirst_lms_render_curriculum_box', 'carefirst_course', 'normal', 'default' );
	add_meta_box( 'carefirst_students_box', __( 'Enrolled students', 'carefirst-courses' ), 'carefirst_lms_render_students_box', 'carefirst_course', 'side', 'default' );
}
add_action( 'add_meta_boxes', 'carefirst_lms_add_metaboxes' );

function carefirst_lms_currency_list() {
	return array( 'usd' => 'USD ($)', 'eur' => 'EUR (€)', 'gbp' => 'GBP (£)', 'cad' => 'CAD', 'aud' => 'AUD', 'htg' => 'HTG', 'bdt' => 'BDT' );
}

function carefirst_lms_render_details_box( $post ) {
	wp_nonce_field( 'carefirst_save_course', 'carefirst_course_nonce' );
	$price    = get_post_meta( $post->ID, '_carefirst_price', true );
	$currency = carefirst_lms_course_currency( $post->ID );
	$eyebrow  = get_post_meta( $post->ID, '_carefirst_eyebrow', true );
	$short    = get_post_meta( $post->ID, '_carefirst_short_title', true );
	$inst     = get_post_meta( $post->ID, '_carefirst_instructor', true );
	$learners = get_post_meta( $post->ID, '_carefirst_learners_label', true );
	$lessons  = get_post_meta( $post->ID, '_carefirst_lessons_label', true );
	$features = wp_json_encode( carefirst_lms_course_features( $post->ID ) );
	$open          = get_post_meta( $post->ID, '_carefirst_enrollment_open', true );
	$open          = ( '' === $open ) ? 'yes' : $open;
	$complimentary = 0 === carefirst_lms_course_price_minor( $post->ID ) && 'yes' === get_post_meta( $post->ID, '_carefirst_complimentary', true ) ? 'yes' : 'no';
	$demo_course   = 'yes' === get_post_meta( $post->ID, '_carefirst_demo_course', true ) ? 'yes' : 'no';
	?>
	<table class="form-table carefirst-form" role="presentation">
		<tr>
			<th><label for="carefirst_price"><?php esc_html_e( 'Price', 'carefirst-courses' ); ?></label></th>
			<td>
				<input type="number" step="0.01" min="0" id="carefirst_price" name="carefirst_price" value="<?php echo esc_attr( $price ); ?>" class="small-text" placeholder="500">
				<select name="carefirst_currency">
					<?php foreach ( carefirst_lms_currency_list() as $code => $label ) : ?>
						<option value="<?php echo esc_attr( $code ); ?>" <?php selected( $currency, $code ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
				<p class="description"><?php esc_html_e( 'Paid courses use Stripe Checkout. Set the price to zero and mark the course complimentary only when approved for free access.', 'carefirst-courses' ); ?></p>
			</td>
		</tr>
		<tr>
			<th><?php esc_html_e( 'Course access', 'carefirst-courses' ); ?></th>
			<td><label><input type="checkbox" name="carefirst_complimentary" value="yes" <?php checked( $complimentary, 'yes' ); ?>> <?php esc_html_e( 'This is an approved complimentary course with no payment required', 'carefirst-courses' ); ?></label><p class="description"><?php esc_html_e( 'Only check this for a course LakeCare has approved as complimentary. Unpriced courses stay unavailable.', 'carefirst-courses' ); ?></p></td>
		</tr>
		<tr>
			<th><?php esc_html_e( 'Enrollment', 'carefirst-courses' ); ?></th>
			<td><label><input type="checkbox" name="carefirst_enrollment_open" value="yes" <?php checked( $open, 'yes' ); ?>> <?php esc_html_e( 'Open for new purchases', 'carefirst-courses' ); ?></label></td>
		</tr>
		<tr>
			<th><?php esc_html_e( 'Demo course', 'carefirst-courses' ); ?></th>
			<td><label><input type="checkbox" name="carefirst_demo_course" value="yes" <?php checked( $demo_course, 'yes' ); ?>> <?php esc_html_e( 'Mark as a temporary demo preview', 'carefirst-courses' ); ?></label><p class="description"><?php esc_html_e( 'Demo-marked courses are shown as layout previews only, with prices, reviews, and enrollment disabled. Uncheck this only after replacing all sample content with approved public course information.', 'carefirst-courses' ); ?></p></td>
		</tr>
		<tr>
			<th><label for="carefirst_eyebrow"><?php esc_html_e( 'Badge text', 'carefirst-courses' ); ?></label></th>
			<td><input type="text" id="carefirst_eyebrow" name="carefirst_eyebrow" value="<?php echo esc_attr( $eyebrow ); ?>" class="regular-text" placeholder="New"></td>
		</tr>
		<tr>
			<th><label for="carefirst_short_title"><?php esc_html_e( 'Short title', 'carefirst-courses' ); ?></label></th>
			<td><input type="text" id="carefirst_short_title" name="carefirst_short_title" value="<?php echo esc_attr( $short ); ?>" class="regular-text" placeholder="The Hidden Heart"><p class="description"><?php esc_html_e( 'Used in the dashboard sidebar. Defaults to the title.', 'carefirst-courses' ); ?></p></td>
		</tr>
		<tr>
			<th><label for="carefirst_instructor"><?php esc_html_e( 'Instructor', 'carefirst-courses' ); ?></label></th>
			<td><input type="text" id="carefirst_instructor" name="carefirst_instructor" value="<?php echo esc_attr( $inst ); ?>" class="regular-text" placeholder="CareFirst Academy Team"></td>
		</tr>
		<tr>
			<th><label for="carefirst_learners_label"><?php esc_html_e( 'Learners label', 'carefirst-courses' ); ?></label></th>
			<td><input type="text" id="carefirst_learners_label" name="carefirst_learners_label" value="<?php echo esc_attr( $learners ); ?>" class="regular-text" placeholder="120 learners"><p class="description"><?php esc_html_e( 'Optional. Leave empty to show the real number of enrolled students.', 'carefirst-courses' ); ?></p></td>
		</tr>
		<tr>
			<th><label for="carefirst_lessons_label"><?php esc_html_e( 'Lessons label', 'carefirst-courses' ); ?></label></th>
			<td><input type="text" id="carefirst_lessons_label" name="carefirst_lessons_label" value="<?php echo esc_attr( $lessons ); ?>" class="regular-text" placeholder="25 lessons"><p class="description"><?php esc_html_e( 'Optional. Leave empty to count lessons from the curriculum automatically.', 'carefirst-courses' ); ?></p></td>
		</tr>
		<tr>
			<th><?php esc_html_e( 'Course features', 'carefirst-courses' ); ?></th>
			<td>
				<div id="carefirst-features" class="cfl-feat">
					<ul class="cfl-feat__list"></ul>
					<button type="button" class="button cfl-feat__add">+ <?php esc_html_e( 'Add feature', 'carefirst-courses' ); ?></button>
					<textarea id="carefirst_features" name="carefirst_features" hidden><?php echo esc_textarea( $features ); ?></textarea>
				</div>
				<p class="description"><?php esc_html_e( 'Type a feature, add an optional short description under it, and press Enter for the next one. Drag the handle to reorder. Each item appears with a checkmark (and its description) on the course card. Leave empty to show the lessons and learners labels instead.', 'carefirst-courses' ); ?></p>
			</td>
		</tr>
	</table>
	<p class="description"><?php esc_html_e( 'Use the Title above as the course name, the Excerpt box for the short description and the Course image box (right) for the card image.', 'carefirst-courses' ); ?></p>
	<?php
}

function carefirst_lms_render_curriculum_box( $post ) {
	$curriculum = carefirst_lms_curriculum( $post->ID );
	?>
	<p class="description"><?php esc_html_e( 'Build the course: add modules, then lessons inside each module. Each lesson can have text sections, a video, a file and a quiz. Lessons marked "Final exam" unlock after every other lesson is complete.', 'carefirst-courses' ); ?></p>
	<div id="carefirst-builder" class="carefirst-builder"></div>
	<textarea id="carefirst_curriculum_json" name="carefirst_curriculum" hidden><?php echo esc_textarea( wp_json_encode( $curriculum ) ); ?></textarea>
	<?php
}

function carefirst_lms_render_students_box( $post ) {
	global $wpdb;
	$t     = carefirst_lms_table( 'enrollments' );
	$count = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(DISTINCT user_id) FROM $t WHERE course_id = %d AND status = 'active'", $post->ID ) ); // phpcs:ignore WordPress.DB.PreparedSQL
	$rev   = (float) $wpdb->get_var( $wpdb->prepare( "SELECT SUM(amount) FROM $t WHERE course_id = %d AND status = 'active' AND source = 'stripe'", $post->ID ) ); // phpcs:ignore WordPress.DB.PreparedSQL
	printf( '<p><strong>%d</strong> %s</p>', (int) $count, esc_html__( 'active students', 'carefirst-courses' ) );
	printf( '<p><strong>%s</strong> %s</p>', esc_html( carefirst_lms_money( $rev, carefirst_lms_course_currency( $post->ID ) ) ), esc_html__( 'collected', 'carefirst-courses' ) );
	printf( '<p><a href="%s">%s</a></p>', esc_url( admin_url( 'edit.php?post_type=carefirst_course&page=carefirst-students&course=' . $post->ID ) ), esc_html__( 'View students →', 'carefirst-courses' ) );
}

/* ------------------------------------------------------------ sanitize */
function carefirst_lms_clean_lines( $value ) {
	$out = array();
	foreach ( (array) $value as $line ) {
		$line = trim( sanitize_textarea_field( (string) $line ) );
		if ( '' !== $line ) {
			$out[] = $line;
		}
	}
	return $out;
}

function carefirst_lms_new_id( $prefix = 'x' ) {
	return $prefix . strtolower( wp_generate_password( 8, false, false ) );
}

/**
 * Validate and sanitize the curriculum JSON coming from the builder.
 *
 * @param mixed $raw JSON string or array.
 * @return array
 */
function carefirst_lms_sanitize_curriculum( $raw ) {
	$data = is_string( $raw ) ? json_decode( $raw, true ) : $raw;
	if ( ! is_array( $data ) ) {
		return array();
	}
	$types = array( 'video', 'pdf', 'document', 'download' );
	$kinds = array( 'lesson', 'check', 'final' );
	$seen  = array();
	$out   = array();

	foreach ( $data as $module ) {
		if ( ! is_array( $module ) ) { continue; }
		$mid = isset( $module['id'] ) ? sanitize_key( $module['id'] ) : '';
		if ( ! $mid || isset( $seen[ $mid ] ) ) { $mid = carefirst_lms_new_id( 'm' ); }
		$seen[ $mid ] = true;

		$lessons = array();
		foreach ( ( isset( $module['lessons'] ) && is_array( $module['lessons'] ) ? $module['lessons'] : array() ) as $lesson ) {
			if ( ! is_array( $lesson ) ) { continue; }
			$lid = isset( $lesson['id'] ) ? sanitize_key( $lesson['id'] ) : '';
			if ( ! $lid || isset( $seen[ $lid ] ) ) { $lid = carefirst_lms_new_id( 'l' ); }
			$seen[ $lid ] = true;

			$sections = array();
			foreach ( ( isset( $lesson['sections'] ) && is_array( $lesson['sections'] ) ? $lesson['sections'] : array() ) as $s ) {
				if ( ! is_array( $s ) ) { continue; }
				$title = isset( $s['title'] ) ? sanitize_text_field( $s['title'] ) : '';
				$paras = carefirst_lms_clean_lines( isset( $s['paragraphs'] ) ? $s['paragraphs'] : array() );
				$pts   = carefirst_lms_clean_lines( isset( $s['points'] ) ? $s['points'] : array() );
				if ( '' === $title && ! $paras && ! $pts ) { continue; }
				$sections[] = array( 'title' => $title ? $title : __( 'Section', 'carefirst-courses' ), 'paragraphs' => $paras, 'points' => $pts );
			}

			$quiz = array();
			foreach ( ( isset( $lesson['quiz'] ) && is_array( $lesson['quiz'] ) ? $lesson['quiz'] : array() ) as $q ) {
				if ( ! is_array( $q ) ) { continue; }
				$question = isset( $q['question'] ) ? sanitize_text_field( $q['question'] ) : '';
				$answers  = carefirst_lms_clean_lines( isset( $q['answers'] ) ? $q['answers'] : array() );
				if ( '' === $question || count( $answers ) < 2 ) { continue; }
				$correct = isset( $q['correct'] ) ? (int) $q['correct'] : 0;
				$quiz[]  = array( 'question' => $question, 'answers' => $answers, 'correct' => ( $correct >= 0 && $correct < count( $answers ) ) ? $correct : 0 );
			}

			$type = isset( $lesson['type'] ) && in_array( $lesson['type'], $types, true ) ? $lesson['type'] : 'document';
			$kind = isset( $lesson['kind'] ) && in_array( $lesson['kind'], $kinds, true ) ? $lesson['kind'] : 'lesson';

			$lessons[] = array(
				'id'            => $lid,
				'title'         => isset( $lesson['title'] ) ? sanitize_text_field( $lesson['title'] ) : '',
				'type'          => $type,
				'kind'          => $kind,
				'meta'          => isset( $lesson['meta'] ) ? sanitize_text_field( $lesson['meta'] ) : '',
				'minutes'       => isset( $lesson['minutes'] ) ? max( 0, min( 600, (int) $lesson['minutes'] ) ) : 20,
				'videoUrl'      => isset( $lesson['videoUrl'] ) ? esc_url_raw( $lesson['videoUrl'] ) : '',
				'fileUrl'       => isset( $lesson['fileUrl'] ) ? esc_url_raw( $lesson['fileUrl'] ) : '',
				'allowDownload' => ! empty( $lesson['allowDownload'] ),
				'sections'      => $sections,
				'quiz'          => $quiz,
			);
		}

		$out[] = array(
			'id'          => $mid,
			'title'       => isset( $module['title'] ) ? sanitize_text_field( $module['title'] ) : '',
			'description' => isset( $module['description'] ) ? sanitize_text_field( $module['description'] ) : '',
			'lessons'     => $lessons,
		);
	}
	return $out;
}

/* ----------------------------------------------------------------- save */
function carefirst_lms_save_course( $post_id ) {
	if ( ! isset( $_POST['carefirst_course_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['carefirst_course_nonce'] ) ), 'carefirst_save_course' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$text = array(
		'_carefirst_eyebrow'        => 'carefirst_eyebrow',
		'_carefirst_short_title'    => 'carefirst_short_title',
		'_carefirst_instructor'     => 'carefirst_instructor',
		'_carefirst_learners_label' => 'carefirst_learners_label',
		'_carefirst_lessons_label'  => 'carefirst_lessons_label',
	);
	foreach ( $text as $meta => $field ) {
		update_post_meta( $post_id, $meta, isset( $_POST[ $field ] ) ? sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) : '' );
	}

	$features = array();
	if ( isset( $_POST['carefirst_features'] ) ) {
		$dec = json_decode( wp_unslash( $_POST['carefirst_features'] ), true ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		foreach ( is_array( $dec ) ? $dec : array() as $f ) {
			$title = is_array( $f ) && isset( $f['title'] ) ? sanitize_text_field( $f['title'] ) : '';
			if ( '' !== $title && count( $features ) < 12 ) {
				$features[] = array( 'title' => $title, 'desc' => isset( $f['desc'] ) ? sanitize_text_field( $f['desc'] ) : '' );
			}
		}
	}
	update_post_meta( $post_id, '_carefirst_features', wp_slash( wp_json_encode( $features ) ) );

	$price = isset( $_POST['carefirst_price'] ) ? (float) wp_unslash( $_POST['carefirst_price'] ) : 0; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	update_post_meta( $post_id, '_carefirst_price', $price > 0 ? number_format( $price, 2, '.', '' ) : '' );
	$complimentary = $price <= 0 && isset( $_POST['carefirst_complimentary'] ) && is_scalar( $_POST['carefirst_complimentary'] ) && 'yes' === wp_unslash( (string) $_POST['carefirst_complimentary'] );
	update_post_meta( $post_id, '_carefirst_complimentary', $complimentary ? 'yes' : 'no' );
	$demo_course = isset( $_POST['carefirst_demo_course'] ) && is_scalar( $_POST['carefirst_demo_course'] ) && 'yes' === wp_unslash( (string) $_POST['carefirst_demo_course'] );
	update_post_meta( $post_id, '_carefirst_demo_course', $demo_course ? 'yes' : 'no' );

	$cur = isset( $_POST['carefirst_currency'] ) ? strtolower( sanitize_text_field( wp_unslash( $_POST['carefirst_currency'] ) ) ) : 'usd';
	update_post_meta( $post_id, '_carefirst_currency', isset( carefirst_lms_currency_list()[ $cur ] ) ? $cur : 'usd' );
	update_post_meta( $post_id, '_carefirst_enrollment_open', isset( $_POST['carefirst_enrollment_open'] ) ? 'yes' : 'no' );

	if ( isset( $_POST['carefirst_curriculum'] ) ) {
		$clean = carefirst_lms_sanitize_curriculum( wp_unslash( $_POST['carefirst_curriculum'] ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		update_post_meta( $post_id, '_carefirst_curriculum', wp_slash( wp_json_encode( $clean ) ) );
	}
}
add_action( 'save_post_carefirst_course', 'carefirst_lms_save_course' );

/* ------------------------------------------------------- admin list view */
add_filter( 'manage_carefirst_course_posts_columns', function ( $cols ) {
	$new = array();
	foreach ( $cols as $k => $v ) {
		$new[ $k ] = $v;
		if ( 'title' === $k ) {
			$new['carefirst_price']    = __( 'Price', 'carefirst-courses' );
			$new['carefirst_lessons']  = __( 'Lessons', 'carefirst-courses' );
			$new['carefirst_students'] = __( 'Students', 'carefirst-courses' );
		}
	}
	return $new;
} );
add_action( 'manage_carefirst_course_posts_custom_column', function ( $col, $post_id ) {
	global $wpdb;
	if ( 'carefirst_price' === $col ) {
		$p = carefirst_lms_course_price_minor( $post_id );
		echo $p ? esc_html( carefirst_lms_money( $p, carefirst_lms_course_currency( $post_id ) ) ) : '—';
	} elseif ( 'carefirst_lessons' === $col ) {
		echo (int) carefirst_lms_lesson_count( $post_id );
	} elseif ( 'carefirst_students' === $col ) {
		$t = carefirst_lms_table( 'enrollments' );
		echo (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(DISTINCT user_id) FROM $t WHERE course_id = %d AND status = 'active'", $post_id ) ); // phpcs:ignore WordPress.DB.PreparedSQL
	}
}, 10, 2 );

/* ------------------------------------------------------- admin assets */
add_action( 'admin_enqueue_scripts', function ( $hook ) {
	$screen = get_current_screen();
	if ( ! $screen || 'carefirst_course' !== $screen->post_type || ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_style( 'carefirst-lms-admin', CAREFIRST_LMS_URL . 'assets/admin.css', array(), CAREFIRST_LMS_VERSION );
	wp_enqueue_script( 'carefirst-lms-features', CAREFIRST_LMS_URL . 'assets/features.js', array(), CAREFIRST_LMS_VERSION, true );
	wp_enqueue_script( 'carefirst-lms-admin', CAREFIRST_LMS_URL . 'assets/admin.js', array(), CAREFIRST_LMS_VERSION, true );
} );

/* Never leave courses with sales and no price silently: warn in the editor. */
add_action( 'admin_notices', function () {
	$screen = get_current_screen();
	if ( ! $screen || 'carefirst_course' !== $screen->post_type || 'post' !== $screen->base ) {
		return;
	}
	if ( ! carefirst_lms_option( 'stripe_secret' ) ) {
		printf(
			'<div class="notice notice-warning"><p>%s <a href="%s">%s</a></p></div>',
			esc_html__( 'Stripe is not connected yet, so students cannot pay.', 'carefirst-courses' ),
			esc_url( admin_url( 'edit.php?post_type=carefirst_course&page=carefirst-settings' ) ),
			esc_html__( 'Add your Stripe keys', 'carefirst-courses' )
		);
	}
} );
