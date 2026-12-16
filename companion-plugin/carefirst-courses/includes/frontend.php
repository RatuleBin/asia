<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

/* ------------------------------------------------------------ card data */
/**
 * Checklist items for a course card, max 12: array of array( 'title' => '', 'desc' => '' ).
 * Stored as JSON; older plain "one per line" text is still understood.
 */
function carefirst_lms_course_features( $course_id ) {
	$raw = (string) get_post_meta( $course_id, '_carefirst_features', true );
	$out = array();
	$dec = json_decode( $raw, true );
	if ( is_array( $dec ) ) {
		foreach ( $dec as $f ) {
			$title = is_array( $f ) && isset( $f['title'] ) ? trim( (string) $f['title'] ) : '';
			$desc  = is_array( $f ) && isset( $f['desc'] ) ? trim( (string) $f['desc'] ) : '';
			if ( '' !== $title ) {
				$out[] = array( 'title' => $title, 'desc' => $desc );
			}
		}
	} else {
		foreach ( (array) preg_split( '/\r\n|\r|\n/', $raw ) as $line ) {
			$line = trim( $line );
			if ( '' !== $line ) {
				$out[] = array( 'title' => $line, 'desc' => '' );
			}
		}
	}
	return array_slice( $out, 0, 12 );
}

/**
 * Course cards for the homepage / shortcode. The CareFirst theme calls this.
 */
function carefirst_lms_cards() {
	$posts = get_posts( array(
		'post_type'      => 'carefirst_course',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'orderby'        => 'menu_order date',
		'order'          => 'ASC',
	) );
	$user_id = get_current_user_id();
	$cards   = array();
	global $wpdb;
	$t = carefirst_lms_table( 'enrollments' );

	foreach ( $posts as $post ) {
		$price    = carefirst_lms_course_price_minor( $post->ID );
		$is_free  = 0 === $price && 'yes' === get_post_meta( $post->ID, '_carefirst_complimentary', true );
		$paid_open = ( $price >= 50 && carefirst_lms_stripe_secret_is_valid() ) || ( $price > 0 && carefirst_lms_demo_mode() );
		$currency = carefirst_lms_course_currency( $post->ID );
		$count    = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(DISTINCT user_id) FROM $t WHERE course_id = %d AND status = 'active'", $post->ID ) ); // phpcs:ignore WordPress.DB.PreparedSQL
		$lessons  = get_post_meta( $post->ID, '_carefirst_lessons_label', true );
		$learners = get_post_meta( $post->ID, '_carefirst_learners_label', true );
		$n        = carefirst_lms_lesson_count( $post->ID );
		$rev      = carefirst_lms_review_summary( $post->ID );

		$cards[] = array(
			'id'          => $post->ID,
			'slug'        => $post->post_name,
			'is_demo'     => 'yes' === get_post_meta( $post->ID, '_carefirst_demo_course', true ),
			'title'       => $post->post_title,
			'description' => wp_strip_all_tags( get_the_excerpt( $post ) ),
			'eyebrow'     => get_post_meta( $post->ID, '_carefirst_eyebrow', true ),
			'image_url'   => carefirst_lms_course_image_url( $post->ID ),
			'features'    => carefirst_lms_course_features( $post->ID ),
			'lessons'     => $lessons ? $lessons : sprintf( _n( '%d lesson', '%d lessons', $n, 'carefirst-courses' ), $n ),
			'students'    => $learners ? $learners : ( $count >= 5 ? sprintf( _n( '%d learner', '%d learners', $count, 'carefirst-courses' ), $count ) : '' ),
			'price'       => $price ? carefirst_lms_money( $price, $currency ) : '',
			'is_free'     => $is_free,
			'rating'      => $rev['avg'],
			'reviews'     => $rev['count'],
			'owned'       => $user_id ? carefirst_lms_user_has_access( $user_id, $post->ID ) : false,
			'open'        => 'no' !== get_post_meta( $post->ID, '_carefirst_enrollment_open', true ) && ( $is_free || $paid_open ),
			'dashboard'   => carefirst_lms_dashboard_url( $post->post_name ),
		);
	}
	return $cards;
}

/* --------------------------------------------------------------- assets */
/** Brand fonts: Judson (headings) and Inter (text), loaded from Google Fonts. */
function carefirst_lms_fonts_url() {
	return 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Judson:ital,wght@0,400;0,700;1,400&display=swap';
}
function carefirst_lms_enqueue_fonts() {
	wp_enqueue_style( 'carefirst-lms-fonts', carefirst_lms_fonts_url(), array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters
}


add_action( 'wp_enqueue_scripts', function () {
	if ( function_exists( 'carefirst_is_dashboard_page' ) && carefirst_is_dashboard_page() ) {
		return;
	}
	carefirst_lms_enqueue_fonts();
	wp_enqueue_style( 'carefirst-lms', CAREFIRST_LMS_URL . 'assets/frontend.css', array(), CAREFIRST_LMS_VERSION );
	wp_enqueue_script( 'carefirst-lms', CAREFIRST_LMS_URL . 'assets/frontend.js', array(), CAREFIRST_LMS_VERSION, true );

	$user = wp_get_current_user();
	wp_localize_script( 'carefirst-lms', 'CareFirstLMS', array(
		'rest'      => esc_url_raw( rest_url( 'carefirst/v1/' ) ),
		'nonce'     => wp_create_nonce( 'wp_rest' ),
		'loggedIn'  => is_user_logged_in(),
		'email'     => is_user_logged_in() ? $user->user_email : '',
		'demo'      => carefirst_lms_demo_mode(),
		'i18n'      => array(
			'title'      => __( 'Enroll in', 'carefirst-courses' ),
			'name'       => __( 'Full name', 'carefirst-courses' ),
			'email'      => __( 'Email address', 'carefirst-courses' ),
			'phone'      => __( 'Phone (optional)', 'carefirst-courses' ),
			'continue'   => __( 'Continue to secure payment', 'carefirst-courses' ),
			'freeContinue' => __( 'Get complimentary access', 'carefirst-courses' ),
			'freeNote' => __( 'Create your student account to receive course access. No payment is required.', 'carefirst-courses' ),
			'demoContinue' => __( 'Enroll now (demo)', 'carefirst-courses' ),
			'demoNote'   => __( 'Demo mode: no payment is taken. You will be enrolled instantly and your account is created automatically.', 'carefirst-courses' ),
			'demo'       => __( 'You are enrolled (demo mode, no payment taken).', 'carefirst-courses' ),
			'working'    => __( 'Please wait…', 'carefirst-courses' ),
			'note'       => __( 'You will be redirected to Stripe to pay securely. Your account is created automatically after payment.', 'carefirst-courses' ),
			'close'      => __( 'Close', 'carefirst-courses' ),
			'signin'     => __( 'Sign in', 'carefirst-courses' ),
			'error'      => __( 'Something went wrong. Please try again.', 'carefirst-courses' ),
			'cancelled'  => __( 'Checkout was cancelled. You have not been charged.', 'carefirst-courses' ),
			'processing' => __( 'Your payment is being confirmed. You will get an email as soon as your access is ready.', 'carefirst-courses' ),
			'paid'       => __( 'Payment received. Welcome aboard!', 'carefirst-courses' ),
			'signedout'  => __( 'You have been signed out.', 'carefirst-courses' ),
		),
	) );
} );

/* ----------------------------------------------------------- shortcodes */
/** [carefirst_enroll course="slug-or-id" label="Enroll now" class=""] */
add_shortcode( 'carefirst_enroll', function ( $atts ) {
	$atts   = shortcode_atts( array( 'course' => '', 'label' => '', 'class' => '' ), $atts, 'carefirst_enroll' );
	$course = carefirst_lms_get_course( $atts['course'] );
	if ( ! $course || 'publish' !== $course->post_status ) {
		return '';
	}
	if ( is_user_logged_in() && carefirst_lms_user_has_access( get_current_user_id(), $course->ID ) ) {
		return sprintf( '<a class="cfl-btn %s" href="%s">%s</a>', esc_attr( $atts['class'] ), esc_url( carefirst_lms_dashboard_url( $course->post_name ) ), esc_html__( 'Open course', 'carefirst-courses' ) );
	}
	if ( 'no' === get_post_meta( $course->ID, '_carefirst_enrollment_open', true ) ) {
		return '';
	}
	$price   = carefirst_lms_course_price_minor( $course->ID );
	$is_free = 0 === $price && 'yes' === get_post_meta( $course->ID, '_carefirst_complimentary', true );
	if ( 0 === $price && ! $is_free ) {
		return '';
	}
	if ( ! $is_free && ! carefirst_lms_demo_mode() && ( $price < 50 || ! carefirst_lms_stripe_secret_is_valid() ) ) {
		return '';
	}
	$label   = $atts['label'] ? $atts['label'] : ( $is_free ? __( 'Get complimentary access', 'carefirst-courses' ) : sprintf( __( 'Enroll now · %s', 'carefirst-courses' ), carefirst_lms_money( $price, carefirst_lms_course_currency( $course->ID ) ) ) );
	return sprintf(
		'<button type="button" class="cfl-btn %s" data-carefirst-enroll="%d" data-carefirst-title="%s" data-carefirst-free="%d">%s</button>',
		esc_attr( $atts['class'] ),
		(int) $course->ID,
		esc_attr( $course->post_title ),
		$is_free ? 1 : 0,
		esc_html( $label )
	);
} );

/** Standalone student account registration; registration does not grant course access. */
add_shortcode( 'carefirst_student_register', function () {
	if ( is_user_logged_in() ) {
		return '<p class="cfl-register-status" role="status">' . esc_html__( 'You are signed in. Open your student dashboard to continue.', 'carefirst-courses' ) . ' <a href="' . esc_url( carefirst_lms_dashboard_url() ) . '">' . esc_html__( 'Student Dashboard', 'carefirst-courses' ) . '</a></p>';
	}
	return '<form class="cfl-register-form" data-carefirst-register><h3>' . esc_html__( 'Create your student account', 'carefirst-courses' ) . '</h3><p>' . esc_html__( 'An account lets you sign in to the Academy. You will still need to enroll in a course to access its lessons.', 'carefirst-courses' ) . '</p><label class="cfl-field"><span>' . esc_html__( 'Full name', 'carefirst-courses' ) . '</span><input name="name" type="text" autocomplete="name" required maxlength="190"></label><label class="cfl-field"><span>' . esc_html__( 'Email address', 'carefirst-courses' ) . '</span><input name="email" type="email" autocomplete="email" required maxlength="190"></label><p class="cfl-register-message" role="status" aria-live="polite" hidden></p><button class="cfl-btn" type="submit">' . esc_html__( 'Create account', 'carefirst-courses' ) . '</button><p>' . esc_html__( 'Already registered?', 'carefirst-courses' ) . ' <a href="' . esc_url( carefirst_lms_student_login_url( carefirst_lms_dashboard_url() ) ) . '">' . esc_html__( 'Sign in', 'carefirst-courses' ) . '</a></p></form>';
} );

/** One course card (used by the grid). */
function carefirst_lms_render_card( $c ) {
	$is_demo = ! empty( $c['is_demo'] );
	$class   = $is_demo ? 'cfl-card cfl-card-preview' : 'cfl-card';
	$title   = $is_demo ? __( 'Demo Course: Card Preview', 'carefirst-courses' ) : $c['title'];
	$summary = $is_demo
		? __( 'Sample artwork and layout only. This is not an available course; enrollment is turned off.', 'carefirst-courses' )
		: $c['description'];
	$out    = '<article class="' . esc_attr( $class ) . '">';
	if ( $c['image_url'] ) {
		$out .= '<img class="cfl-card-img" src="' . esc_url( $c['image_url'] ) . '" alt="" loading="lazy">';
	}
	$out .= '<div class="cfl-card-body">';
	$out .= '<div class="cfl-badges">';
	if ( $is_demo ) {
		$out .= '<span class="cfl-badge cfl-badge-preview">' . esc_html__( 'Demo · Layout preview', 'carefirst-courses' ) . '</span>';
	} elseif ( $c['eyebrow'] ) {
		$out .= '<span class="cfl-badge">' . esc_html( $c['eyebrow'] ) . '</span>';
	}
	$out .= '</div>';
	$out .= '<h3>' . esc_html( $title ) . '</h3>';
	$out .= '<p>' . esc_html( $summary ) . '</p>';
	if ( $is_demo ) {
		$out .= '<p class="cfl-preview-note" role="note">' . esc_html__( 'Preview only · no price or enrollment', 'carefirst-courses' ) . '</p>';
	} else {
		if ( ! empty( $c['features'] ) ) {
			$out .= '<ul class="cfl-features">';
			foreach ( $c['features'] as $f ) {
				$out .= '<li><span>' . esc_html( $f['title'] ) . '</span>' . ( $f['desc'] ? '<small>' . esc_html( $f['desc'] ) . '</small>' : '' ) . '</li>';
			}
			$out .= '</ul>';
		} else {
			$out .= '<p class="cfl-meta"><span>' . esc_html( $c['lessons'] ) . '</span>' . ( $c['students'] ? '<span>' . esc_html( $c['students'] ) . '</span>' : '' ) . '<span>' . esc_html__( 'Self paced', 'carefirst-courses' ) . '</span></p>';
		}
		$out .= '<div class="cfl-card-foot">';
		if ( ! empty( $c['is_free'] ) ) {
			$out .= '<strong>' . esc_html__( 'Complimentary', 'carefirst-courses' ) . '</strong>';
		} elseif ( $c['price'] ) {
			$out .= '<strong>' . esc_html( $c['price'] ) . '</strong>';
		}
		if ( $c['owned'] ) {
			$out .= '<a class="cfl-btn" href="' . esc_url( $c['dashboard'] ) . '">' . esc_html__( 'Open course', 'carefirst-courses' ) . '</a>';
		} elseif ( $c['open'] ) {
			$out .= '<button type="button" class="cfl-btn" data-carefirst-enroll="' . (int) $c['id'] . '" data-carefirst-title="' . esc_attr( $c['title'] ) . '" data-carefirst-free="' . ( ! empty( $c['is_free'] ) ? '1' : '0' ) . '">' . esc_html( ! empty( $c['is_free'] ) ? __( 'Get complimentary access', 'carefirst-courses' ) : __( 'Enroll now', 'carefirst-courses' ) ) . '</button>';
		}
		$out .= '</div>';
		// Public reviews under each genuine course: "Check reviews" opens a popup.
		$out .= carefirst_lms_reviews_button_html( $c );
	}
	$out .= '</div></article>';
	return $out;
}

/** [carefirst_courses] grid of all published courses with Enroll buttons. */
add_shortcode( 'carefirst_courses', function ( $atts ) {
	$atts  = shortcode_atts( array( 'width' => 'wide' ), $atts, 'carefirst_courses' );
	$cards = carefirst_lms_cards();
	if ( ! $cards ) {
		return '';
	}
	carefirst_lms_reviews_enqueue( false );
	// width="wide" (default) lets the grid break out of a narrow theme column; width="inherit" keeps the theme's width.
	$out = '<div class="cfl-wrap' . ( 'inherit' === $atts['width'] ? ' cfl-wrap--inherit' : '' ) . '"><div class="cfl-grid">';
	foreach ( $cards as $c ) {
		$out .= carefirst_lms_render_card( $c );
	}
	return $out . '</div></div>';
} );

/* ------------------------------------------------------ modal container */
add_action( 'wp_footer', function () {
	if ( function_exists( 'carefirst_is_dashboard_page' ) && carefirst_is_dashboard_page() ) {
		return;
	}
	echo '<div id="cfl-root" aria-live="polite"></div>';
} );
