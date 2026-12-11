<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

if ( ! class_exists( 'WP_List_Table' ) ) {
	require_once ABSPATH . 'wp-admin/includes/class-wp-list-table.php';
}

function carefirst_lms_status_badge( $status ) {
	$map = array(
		'active'   => array( __( 'Active', 'carefirst-courses' ), '#1a7f37' ),
		'pending'  => array( __( 'Pending', 'carefirst-courses' ), '#9a6700' ),
		'revoked'  => array( __( 'Revoked', 'carefirst-courses' ), '#6e7781' ),
		'refunded' => array( __( 'Refunded', 'carefirst-courses' ), '#8250df' ),
		'disputed' => array( __( 'Disputed', 'carefirst-courses' ), '#b32d2e' ),
		'expired'  => array( __( 'Abandoned', 'carefirst-courses' ), '#6e7781' ),
		'failed'   => array( __( 'Failed', 'carefirst-courses' ), '#b32d2e' ),
	);
	$s = isset( $map[ $status ] ) ? $map[ $status ] : array( ucfirst( $status ), '#6e7781' );
	return sprintf( '<span style="display:inline-block;padding:2px 9px;border-radius:99px;font-size:11px;font-weight:600;color:#fff;background:%s">%s</span>', esc_attr( $s[1] ), esc_html( $s[0] ) );
}

function carefirst_lms_fmt_time( $seconds ) {
	$seconds = (int) $seconds;
	return sprintf( '%dh %02dm', floor( $seconds / 3600 ), floor( ( $seconds % 3600 ) / 60 ) );
}

function carefirst_lms_local_date( $mysql_gmt ) {
	return $mysql_gmt ? get_date_from_gmt( $mysql_gmt, get_option( 'date_format' ) . ' ' . get_option( 'time_format' ) ) : '—';
}

/* ------------------------------------------------------------- students */
class CareFirst_LMS_Students_Table extends WP_List_Table {

	public function __construct() {
		parent::__construct( array( 'singular' => 'student', 'plural' => 'students', 'ajax' => false ) );
	}

	public function get_columns() {
		return array(
			'student'  => __( 'Student', 'carefirst-courses' ),
			'phone'    => __( 'Phone', 'carefirst-courses' ),
			'courses'  => __( 'Courses', 'carefirst-courses' ),
			'paid'     => __( 'Paid', 'carefirst-courses' ),
			'progress' => __( 'Progress', 'carefirst-courses' ),
			'activity' => __( 'Last activity', 'carefirst-courses' ),
			'joined'   => __( 'Joined', 'carefirst-courses' ),
		);
	}

	protected function get_sortable_columns() {
		return array( 'student' => array( 'display_name', false ), 'joined' => array( 'registered', true ) );
	}

	protected function extra_tablenav( $which ) {
		if ( 'top' !== $which ) { return; }
		$course = isset( $_GET['course'] ) ? (int) $_GET['course'] : 0; // phpcs:ignore WordPress.Security.NonceVerification
		$posts  = get_posts( array( 'post_type' => 'carefirst_course', 'post_status' => array( 'publish', 'draft', 'private' ), 'posts_per_page' => -1 ) );
		echo '<div class="alignleft actions"><select name="course"><option value="0">' . esc_html__( 'All courses', 'carefirst-courses' ) . '</option>';
		foreach ( $posts as $p ) {
			printf( '<option value="%d" %s>%s</option>', (int) $p->ID, selected( $course, $p->ID, false ), esc_html( $p->post_title ) );
		}
		echo '</select>';
		submit_button( __( 'Filter', 'carefirst-courses' ), '', 'filter_action', false );
		printf( ' <a class="button" href="%s">%s</a></div>', esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=carefirst_export&type=students' ), 'carefirst_export' ) ), esc_html__( 'Export CSV', 'carefirst-courses' ) );
	}

	public function prepare_items() {
		global $wpdb;
		$t        = carefirst_lms_table( 'enrollments' );
		$course   = isset( $_GET['course'] ) ? (int) $_GET['course'] : 0; // phpcs:ignore WordPress.Security.NonceVerification
		$search   = isset( $_REQUEST['s'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['s'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		$per_page = 20;
		$paged    = max( 1, $this->get_pagenum() );

		if ( $course ) {
			$ids = $wpdb->get_col( $wpdb->prepare( "SELECT DISTINCT user_id FROM $t WHERE user_id > 0 AND course_id = %d AND status IN ('active','pending')", $course ) ); // phpcs:ignore WordPress.DB.PreparedSQL
		} else {
			$ids = $wpdb->get_col( "SELECT DISTINCT user_id FROM $t WHERE user_id > 0" ); // phpcs:ignore WordPress.DB.PreparedSQL
			$ids = array_unique( array_merge( $ids, get_users( array( 'role' => 'carefirst_student', 'fields' => 'ID' ) ) ) );
		}
		$ids = array_map( 'intval', $ids );

		$args = array(
			'include' => $ids ? $ids : array( 0 ),
			'number'  => $per_page,
			'paged'   => $paged,
			'orderby' => isset( $_GET['orderby'] ) ? sanitize_key( $_GET['orderby'] ) : 'registered', // phpcs:ignore WordPress.Security.NonceVerification
			'order'   => isset( $_GET['order'] ) && 'asc' === strtolower( sanitize_key( $_GET['order'] ) ) ? 'ASC' : 'DESC', // phpcs:ignore WordPress.Security.NonceVerification
		);
		if ( ! in_array( $args['orderby'], array( 'display_name', 'registered', 'email' ), true ) ) {
			$args['orderby'] = 'registered';
		}
		if ( $search ) {
			$args['search']         = '*' . $search . '*';
			$args['search_columns'] = array( 'user_login', 'user_email', 'display_name' );
		}
		$query       = new WP_User_Query( $args );
		$this->items = $query->get_results();
		$this->set_pagination_args( array( 'total_items' => (int) $query->get_total(), 'per_page' => $per_page ) );
		$this->_column_headers = array( $this->get_columns(), array(), $this->get_sortable_columns() );
	}

	public function no_items() {
		esc_html_e( 'No students yet. They appear here automatically after their first purchase.', 'carefirst-courses' );
	}

	protected function enrollments_for( $user_id ) {
		global $wpdb;
		static $cache = array();
		if ( ! isset( $cache[ $user_id ] ) ) {
			$t = carefirst_lms_table( 'enrollments' );
			$cache[ $user_id ] = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $t WHERE user_id = %d AND status NOT IN ('expired','failed') ORDER BY id DESC", $user_id ) ); // phpcs:ignore WordPress.DB.PreparedSQL
		}
		return $cache[ $user_id ];
	}

	public function column_student( $u ) {
		$url     = admin_url( 'edit.php?post_type=carefirst_course&page=carefirst-students&student=' . $u->ID );
		$actions = array( 'manage' => sprintf( '<a href="%s">%s</a>', esc_url( $url ), esc_html__( 'Manage', 'carefirst-courses' ) ) );
		$actions['reset'] = sprintf( '<a href="%s">%s</a>', esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=carefirst_resend_password&user=' . $u->ID ), 'carefirst_resend_' . $u->ID ) ), esc_html__( 'Send password reset', 'carefirst-courses' ) );
		if ( carefirst_lms_can_delete_student( $u->ID ) ) {
			$actions['delete'] = sprintf(
				'<a href="%s" onclick="return confirm(\'%s\')" style="color:#b32d2e">%s</a>',
				esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=carefirst_delete_student&user=' . $u->ID ), 'carefirst_delete_' . $u->ID ) ),
				esc_js( __( 'Delete this student account? Their access ends and their progress is removed. Payment records are kept.', 'carefirst-courses' ) ),
				esc_html__( 'Delete', 'carefirst-courses' )
			);
		}
		return sprintf( '<strong><a href="%s">%s</a></strong><br><a href="mailto:%s">%s</a>%s', esc_url( $url ), esc_html( $u->display_name ), esc_attr( $u->user_email ), esc_html( $u->user_email ), $this->row_actions( $actions ) );
	}

	public function column_phone( $u ) {
		$p = get_user_meta( $u->ID, 'carefirst_phone', true );
		return $p ? esc_html( $p ) : '—';
	}

	public function column_courses( $u ) {
		$out = array();
		foreach ( $this->enrollments_for( $u->ID ) as $e ) {
			$out[] = esc_html( get_the_title( $e->course_id ) ) . ' ' . carefirst_lms_status_badge( $e->status );
		}
		return $out ? implode( '<br>', $out ) : '—';
	}

	public function column_paid( $u ) {
		$by = array();
		foreach ( $this->enrollments_for( $u->ID ) as $e ) {
			if ( 'active' === $e->status && $e->amount > 0 ) {
				$by[ $e->currency ] = ( isset( $by[ $e->currency ] ) ? $by[ $e->currency ] : 0 ) + (int) $e->amount;
			}
		}
		$parts = array();
		foreach ( $by as $cur => $amt ) {
			$parts[] = esc_html( carefirst_lms_money( $amt, $cur ) );
		}
		return $parts ? implode( '<br>', $parts ) : '—';
	}

	public function column_progress( $u ) {
		$out = array();
		foreach ( $this->enrollments_for( $u->ID ) as $e ) {
			if ( 'active' !== $e->status ) { continue; }
			$s     = carefirst_lms_progress_summary( $u->ID, $e->course_id );
			$pct   = $s ? (int) $s->percent : 0;
			$out[] = sprintf( '<div style="margin-bottom:4px"><div style="background:#e5e7eb;border-radius:4px;height:6px;width:110px"><div style="background:#206d77;height:6px;border-radius:4px;width:%d%%"></div></div><small>%d%%</small></div>', $pct, $pct );
		}
		return $out ? implode( '', $out ) : '—';
	}

	public function column_activity( $u ) {
		global $wpdb;
		$t    = carefirst_lms_table( 'progress' );
		$last = $wpdb->get_var( $wpdb->prepare( "SELECT MAX(last_activity) FROM $t WHERE user_id = %d", $u->ID ) ); // phpcs:ignore WordPress.DB.PreparedSQL
		return $last ? esc_html( human_time_diff( strtotime( $last . ' UTC' ) ) . ' ' . __( 'ago', 'carefirst-courses' ) ) : '—';
	}

	public function column_joined( $u ) {
		return esc_html( mysql2date( get_option( 'date_format' ), $u->user_registered ) );
	}
}

/** True for accounts that may be deleted from this screen: students only, never staff or yourself. */
function carefirst_lms_can_delete_student( $user_id ) {
	$user = get_userdata( $user_id );
	return $user && (int) $user_id !== get_current_user_id() && function_exists( 'carefirst_lms_is_student_only' ) && carefirst_lms_is_student_only( $user ) && current_user_can( 'delete_users' );
}

/** Success / error notice from a redirect. */
function carefirst_lms_notice_from_query() {
	if ( empty( $_GET['carefirst_msg'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	$type = ( isset( $_GET['carefirst_type'] ) && 'error' === $_GET['carefirst_type'] ) ? 'error' : 'success'; // phpcs:ignore WordPress.Security.NonceVerification
	printf( '<div class="notice notice-%s is-dismissible"><p>%s</p></div>', esc_attr( $type ), esc_html( sanitize_text_field( wp_unslash( $_GET['carefirst_msg'] ) ) ) ); // phpcs:ignore WordPress.Security.NonceVerification
}

function carefirst_lms_page_students() {
	if ( ! current_user_can( carefirst_lms_cap() ) ) { return; }
	if ( ! empty( $_GET['student'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		carefirst_lms_page_student_detail( (int) $_GET['student'] ); // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	if ( isset( $_GET['action'] ) && 'add' === $_GET['action'] ) { // phpcs:ignore WordPress.Security.NonceVerification
		carefirst_lms_page_student_add();
		return;
	}
	$table = new CareFirst_LMS_Students_Table();
	$table->prepare_items();
	$add = admin_url( 'edit.php?post_type=carefirst_course&page=carefirst-students&action=add' );
	?>
	<div class="wrap">
		<h1 class="wp-heading-inline"><?php esc_html_e( 'Students', 'carefirst-courses' ); ?></h1>
		<a href="<?php echo esc_url( $add ); ?>" class="page-title-action"><?php esc_html_e( 'Add student', 'carefirst-courses' ); ?></a>
		<hr class="wp-header-end">
		<?php carefirst_lms_notice_from_query(); ?>
		<form method="get">
			<input type="hidden" name="post_type" value="carefirst_course">
			<input type="hidden" name="page" value="carefirst-students">
			<?php $table->search_box( __( 'Search students', 'carefirst-courses' ), 'carefirst-student' ); ?>
			<?php $table->display(); ?>
		</form>
	</div>
	<?php
}

/* ------------------------------------------------------------ add student */
function carefirst_lms_page_student_add() {
	$back    = admin_url( 'edit.php?post_type=carefirst_course&page=carefirst-students' );
	$courses = get_posts( array( 'post_type' => 'carefirst_course', 'post_status' => 'publish', 'posts_per_page' => -1, 'orderby' => 'menu_order date', 'order' => 'ASC' ) );
	?>
	<div class="wrap">
		<h1 class="wp-heading-inline"><?php esc_html_e( 'Add student', 'carefirst-courses' ); ?></h1>
		<a href="<?php echo esc_url( $back ); ?>" class="page-title-action"><?php esc_html_e( '← All students', 'carefirst-courses' ); ?></a>
		<hr class="wp-header-end">
		<?php carefirst_lms_notice_from_query(); ?>
		<p class="description" style="max-width:640px"><?php esc_html_e( 'Create a student account and give access to courses without a payment (offline payment, gift, scholarship). If the email already has an account, the courses are added to it.', 'carefirst-courses' ); ?></p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="max-width:640px">
			<input type="hidden" name="action" value="carefirst_add_student">
			<?php wp_nonce_field( 'carefirst_add_student' ); ?>
			<table class="form-table" role="presentation">
				<tr><th><label for="as_name"><?php esc_html_e( 'Full name', 'carefirst-courses' ); ?> *</label></th><td><input type="text" id="as_name" name="name" class="regular-text" required></td></tr>
				<tr><th><label for="as_email"><?php esc_html_e( 'Email', 'carefirst-courses' ); ?> *</label></th><td><input type="email" id="as_email" name="email" class="regular-text" required></td></tr>
				<tr><th><label for="as_phone"><?php esc_html_e( 'Phone', 'carefirst-courses' ); ?></label></th><td><input type="text" id="as_phone" name="phone" class="regular-text"></td></tr>
				<tr>
					<th><?php esc_html_e( 'Courses', 'carefirst-courses' ); ?></th>
					<td>
						<?php if ( ! $courses ) : ?>
							<em><?php esc_html_e( 'No published courses yet. You can add the student now and enroll them later.', 'carefirst-courses' ); ?></em>
						<?php endif; ?>
						<?php foreach ( $courses as $c ) : ?>
							<label style="display:block;margin-bottom:6px"><input type="checkbox" name="courses[]" value="<?php echo (int) $c->ID; ?>"> <?php echo esc_html( $c->post_title ); ?></label>
						<?php endforeach; ?>
					</td>
				</tr>
				<tr>
					<th><label for="as_pw"><?php esc_html_e( 'Password', 'carefirst-courses' ); ?></label></th>
					<td>
						<input type="text" id="as_pw" name="password" class="regular-text" autocomplete="off" placeholder="<?php esc_attr_e( 'Leave empty to let the student choose', 'carefirst-courses' ); ?>">
						<p class="description"><?php esc_html_e( 'Optional (min. 8 characters). Only used when a new account is created. If empty, the student gets an email with a link to set their own password.', 'carefirst-courses' ); ?></p>
					</td>
				</tr>
				<tr>
					<th><?php esc_html_e( 'Emails', 'carefirst-courses' ); ?></th>
					<td>
						<label style="display:block;margin-bottom:6px"><input type="checkbox" name="send_welcome" value="1" checked> <?php esc_html_e( 'Send the "set your password" email (new accounts without a password above)', 'carefirst-courses' ); ?></label>
						<label style="display:block"><input type="checkbox" name="send_enrollment" value="1" checked> <?php esc_html_e( 'Send the course enrollment email', 'carefirst-courses' ); ?></label>
					</td>
				</tr>
			</table>
			<?php submit_button( __( 'Add student', 'carefirst-courses' ) ); ?>
		</form>
	</div>
	<?php
}

/* ---------------------------------------------------------- student detail */
function carefirst_lms_page_student_detail( $user_id ) {
	global $wpdb;
	$user = get_userdata( $user_id );
	echo '<div class="wrap">';
	if ( ! $user ) {
		echo '<h1>' . esc_html__( 'Student not found', 'carefirst-courses' ) . '</h1></div>';
		return;
	}
	$t      = carefirst_lms_table( 'enrollments' );
	$rows   = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $t WHERE user_id = %d AND status NOT IN ('expired','failed') ORDER BY id DESC", $user_id ) ); // phpcs:ignore WordPress.DB.PreparedSQL
	$phone  = get_user_meta( $user_id, 'carefirst_phone', true );
	$back   = admin_url( 'edit.php?post_type=carefirst_course&page=carefirst-students' );
	$link   = get_transient( 'carefirst_link_' . get_current_user_id() . '_' . $user_id );
	if ( $link ) {
		delete_transient( 'carefirst_link_' . get_current_user_id() . '_' . $user_id );
	}
	$active = 0;
	foreach ( $rows as $e ) { if ( 'active' === $e->status ) { $active++; } }
	?>
	<h1 class="wp-heading-inline"><?php echo esc_html( $user->display_name ); ?></h1>
	<a href="<?php echo esc_url( $back ); ?>" class="page-title-action"><?php esc_html_e( '← All students', 'carefirst-courses' ); ?></a>
	<hr class="wp-header-end">
	<?php carefirst_lms_notice_from_query(); ?>

	<?php if ( $link ) : ?>
		<div class="notice notice-info"><p>
			<strong><?php esc_html_e( 'Password setup link (valid for 24 hours). Send it to the student by WhatsApp, SMS or any channel:', 'carefirst-courses' ); ?></strong><br>
			<input type="text" readonly value="<?php echo esc_attr( $link ); ?>" class="large-text code" style="margin:8px 0" onclick="this.select()" id="carefirst-link">
			<button type="button" class="button" onclick="var i=document.getElementById('carefirst-link');i.select();navigator.clipboard&&navigator.clipboard.writeText(i.value);this.textContent='<?php echo esc_js( __( 'Copied!', 'carefirst-courses' ) ); ?>'"><?php esc_html_e( 'Copy link', 'carefirst-courses' ); ?></button>
		</p></div>
	<?php endif; ?>

	<div style="display:grid;grid-template-columns:minmax(280px,360px) 1fr;gap:24px;margin-top:16px;align-items:start">
		<div>
			<div class="postbox"><div class="inside">
				<h2 style="padding:0;margin-bottom:12px"><?php esc_html_e( 'Student details', 'carefirst-courses' ); ?></h2>
				<table class="widefat striped" style="border:0">
					<tr><td><strong><?php esc_html_e( 'Name', 'carefirst-courses' ); ?></strong></td><td><?php echo esc_html( trim( $user->first_name . ' ' . $user->last_name ) ? trim( $user->first_name . ' ' . $user->last_name ) : $user->display_name ); ?></td></tr>
					<tr><td><strong><?php esc_html_e( 'Email', 'carefirst-courses' ); ?></strong></td><td><a href="mailto:<?php echo esc_attr( $user->user_email ); ?>"><?php echo esc_html( $user->user_email ); ?></a></td></tr>
					<tr><td><strong><?php esc_html_e( 'Phone', 'carefirst-courses' ); ?></strong></td><td><?php echo $phone ? esc_html( $phone ) : '—'; ?></td></tr>
					<tr><td><strong><?php esc_html_e( 'Username', 'carefirst-courses' ); ?></strong></td><td><?php echo esc_html( $user->user_login ); ?></td></tr>
					<tr><td><strong><?php esc_html_e( 'Joined', 'carefirst-courses' ); ?></strong></td><td><?php echo esc_html( mysql2date( get_option( 'date_format' ), $user->user_registered ) ); ?></td></tr>
				</table>
				<p style="margin-top:14px"><a class="button" href="<?php echo esc_url( get_edit_user_link( $user_id ) ); ?>"><?php esc_html_e( 'Edit profile', 'carefirst-courses' ); ?></a></p>
			</div></div>

			<div class="postbox"><div class="inside">
				<h2 style="padding:0;margin-bottom:6px"><?php esc_html_e( 'Sign-in help', 'carefirst-courses' ); ?></h2>
				<p class="description"><?php esc_html_e( 'Use these if the student cannot sign in or never received their email.', 'carefirst-courses' ); ?></p>
				<p>
					<a class="button" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=carefirst_resend_password&user=' . $user_id ), 'carefirst_resend_' . $user_id ) ); ?>"><?php esc_html_e( '1. Email a password reset link', 'carefirst-courses' ); ?></a>
				</p>
				<p>
					<a class="button" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=carefirst_gen_link&user=' . $user_id ), 'carefirst_link_' . $user_id ) ); ?>"><?php esc_html_e( '2. Get a link to send myself', 'carefirst-courses' ); ?></a>
					<br><span class="description"><?php esc_html_e( 'Shows a one-time setup link you can paste into WhatsApp or SMS.', 'carefirst-courses' ); ?></span>
				</p>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="carefirst_set_password">
					<input type="hidden" name="user" value="<?php echo (int) $user_id; ?>">
					<?php wp_nonce_field( 'carefirst_setpw_' . $user_id ); ?>
					<p><strong><?php esc_html_e( '3. Set a new password', 'carefirst-courses' ); ?></strong></p>
					<input type="text" name="password" class="regular-text" style="max-width:100%" autocomplete="off" minlength="8" placeholder="<?php esc_attr_e( 'New password (min. 8 characters)', 'carefirst-courses' ); ?>" required>
					<?php submit_button( __( 'Set password', 'carefirst-courses' ), 'secondary', 'submit', false, array( 'style' => 'margin-top:6px' ) ); ?>
				</form>
			</div></div>

			<div class="postbox"><div class="inside">
				<h2 style="padding:0;margin-bottom:6px"><?php esc_html_e( 'Enroll in a course', 'carefirst-courses' ); ?></h2>
				<p class="description"><?php esc_html_e( 'Gives access without a payment.', 'carefirst-courses' ); ?></p>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="carefirst_enroll_manual">
					<input type="hidden" name="user" value="<?php echo (int) $user_id; ?>">
					<?php wp_nonce_field( 'carefirst_enroll_' . $user_id ); ?>
					<select name="course" required>
						<option value=""><?php esc_html_e( 'Choose a course…', 'carefirst-courses' ); ?></option>
						<?php foreach ( get_posts( array( 'post_type' => 'carefirst_course', 'post_status' => 'publish', 'posts_per_page' => -1 ) ) as $c ) : ?>
							<option value="<?php echo (int) $c->ID; ?>"><?php echo esc_html( $c->post_title ); ?></option>
						<?php endforeach; ?>
					</select>
					<?php submit_button( __( 'Enroll', 'carefirst-courses' ), 'primary', 'submit', false ); ?>
				</form>
			</div></div>
		</div>

		<div>
			<h2 style="margin-top:0"><?php esc_html_e( 'Courses & progress', 'carefirst-courses' ); ?></h2>
			<table class="widefat striped">
				<thead><tr>
					<th><?php esc_html_e( 'Course', 'carefirst-courses' ); ?></th>
					<th><?php esc_html_e( 'Status', 'carefirst-courses' ); ?></th>
					<th><?php esc_html_e( 'Paid', 'carefirst-courses' ); ?></th>
					<th><?php esc_html_e( 'Progress', 'carefirst-courses' ); ?></th>
					<th><?php esc_html_e( 'Study time', 'carefirst-courses' ); ?></th>
					<th><?php esc_html_e( 'Date', 'carefirst-courses' ); ?></th>
					<th><?php esc_html_e( 'Actions', 'carefirst-courses' ); ?></th>
				</tr></thead>
				<tbody>
				<?php if ( ! $rows ) : ?>
					<tr><td colspan="7"><?php esc_html_e( 'No courses yet.', 'carefirst-courses' ); ?></td></tr>
				<?php endif; ?>
				<?php foreach ( $rows as $e ) : $s = carefirst_lms_progress_summary( $user_id, $e->course_id ); ?>
					<tr>
						<td><strong><?php echo esc_html( get_the_title( $e->course_id ) ? get_the_title( $e->course_id ) : __( '(deleted course)', 'carefirst-courses' ) ); ?></strong><br><small><?php echo 'manual' === $e->source ? esc_html__( 'Added manually', 'carefirst-courses' ) : ( 'demo' === $e->source ? esc_html__( 'Demo (no payment)', 'carefirst-courses' ) : 'Stripe' ); ?></small></td>
						<td><?php echo wp_kses_post( carefirst_lms_status_badge( $e->status ) ); ?></td>
						<td><?php echo $e->amount ? esc_html( carefirst_lms_money( $e->amount, $e->currency ) ) : '—'; ?></td>
						<td><?php echo $s ? (int) $s->percent : 0; ?>%</td>
						<td><?php echo $s ? esc_html( carefirst_lms_fmt_time( $s->study_seconds ) ) : '—'; ?></td>
						<td><?php echo esc_html( carefirst_lms_local_date( $e->created_at ) ); ?></td>
						<td>
							<?php
							$acts = array();
							if ( 'active' === $e->status ) {
								$acts[] = array( 'revoked', __( 'Remove access', 'carefirst-courses' ), __( 'Remove this student from the course? You can restore access later.', 'carefirst-courses' ) );
							} elseif ( in_array( $e->status, array( 'revoked', 'refunded', 'disputed' ), true ) ) {
								$acts[] = array( 'active', __( 'Restore access', 'carefirst-courses' ), __( 'Give this student access again?', 'carefirst-courses' ) );
							}
							foreach ( $acts as $a ) {
								$l = wp_nonce_url( admin_url( 'admin-post.php?action=carefirst_enrollment_status&id=' . (int) $e->id . '&status=' . $a[0] . '&user=' . $user_id ), 'carefirst_status_' . $e->id );
								printf( '<a href="%s" onclick="return confirm(\'%s\')">%s</a><br>', esc_url( $l ), esc_js( $a[2] ), esc_html( $a[1] ) );
							}
							if ( in_array( $e->source, array( 'manual', 'demo' ), true ) ) {
								$l = wp_nonce_url( admin_url( 'admin-post.php?action=carefirst_enrollment_delete&id=' . (int) $e->id . '&user=' . $user_id ), 'carefirst_edel_' . $e->id );
								printf( '<a href="%s" style="color:#b32d2e" onclick="return confirm(\'%s\')">%s</a>', esc_url( $l ), esc_js( __( 'Delete this manual enrollment record and its progress?', 'carefirst-courses' ) ), esc_html__( 'Delete record', 'carefirst-courses' ) );
							}
							?>
						</td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>

			<div class="postbox" style="margin-top:24px;border-color:#d63638"><div class="inside">
				<h2 style="padding:0;margin-bottom:6px;color:#b32d2e"><?php esc_html_e( 'Remove student', 'carefirst-courses' ); ?></h2>
				<p class="description"><?php esc_html_e( 'Payment records are always kept for your accounting.', 'carefirst-courses' ); ?></p>
				<?php if ( $active > 0 ) : ?>
				<p>
					<a class="button" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=carefirst_revoke_all&user=' . $user_id ), 'carefirst_revokeall_' . $user_id ) ); ?>" onclick="return confirm('<?php echo esc_js( __( 'Remove access to ALL courses for this student? The account is kept.', 'carefirst-courses' ) ); ?>')"><?php esc_html_e( 'Remove access to all courses', 'carefirst-courses' ); ?></a>
					<span class="description"><?php esc_html_e( 'Keeps the account and progress; the student simply cannot open any course.', 'carefirst-courses' ); ?></span>
				</p>
				<?php endif; ?>
				<?php if ( carefirst_lms_can_delete_student( $user_id ) ) : ?>
				<p>
					<a class="button" style="color:#b32d2e;border-color:#b32d2e" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=carefirst_delete_student&user=' . $user_id ), 'carefirst_delete_' . $user_id ) ); ?>" onclick="return confirm('<?php echo esc_js( __( 'Permanently delete this student account and their progress? This cannot be undone.', 'carefirst-courses' ) ); ?>')"><?php esc_html_e( 'Delete student account', 'carefirst-courses' ); ?></a>
					<span class="description"><?php esc_html_e( 'Deletes the login and progress. Access ends immediately.', 'carefirst-courses' ); ?></span>
				</p>
				<?php else : ?>
				<p class="description"><?php esc_html_e( 'This account has staff permissions, so it cannot be deleted here. Use Users if you really need to.', 'carefirst-courses' ); ?></p>
				<?php endif; ?>
			</div></div>
		</div>
	</div>
	</div>
	<?php
}

/* ------------------------------------------------------------- payments */
class CareFirst_LMS_Payments_Table extends WP_List_Table {

	public function __construct() {
		parent::__construct( array( 'singular' => 'payment', 'plural' => 'payments', 'ajax' => false ) );
	}

	public function get_columns() {
		return array(
			'date'   => __( 'Date', 'carefirst-courses' ),
			'name'   => __( 'Student', 'carefirst-courses' ),
			'course' => __( 'Course', 'carefirst-courses' ),
			'amount' => __( 'Amount', 'carefirst-courses' ),
			'status' => __( 'Status', 'carefirst-courses' ),
			'source' => __( 'Source', 'carefirst-courses' ),
		);
	}

	protected function get_views() {
		global $wpdb;
		$t       = carefirst_lms_table( 'enrollments' );
		$current = isset( $_GET['status'] ) ? sanitize_key( $_GET['status'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		$counts  = $wpdb->get_results( "SELECT status, COUNT(*) c FROM $t GROUP BY status", OBJECT_K ); // phpcs:ignore WordPress.DB.PreparedSQL
		$base    = admin_url( 'edit.php?post_type=carefirst_course&page=carefirst-payments' );
		$views   = array();
		$total   = 0;
		foreach ( $counts as $c ) { $total += (int) $c->c; }
		$views['all'] = sprintf( '<a href="%s" class="%s">%s <span class="count">(%d)</span></a>', esc_url( $base ), $current ? '' : 'current', esc_html__( 'All', 'carefirst-courses' ), $total );
		foreach ( array( 'active', 'pending', 'refunded', 'disputed', 'revoked', 'expired' ) as $st ) {
			if ( isset( $counts[ $st ] ) ) {
				$views[ $st ] = sprintf( '<a href="%s" class="%s">%s <span class="count">(%d)</span></a>', esc_url( add_query_arg( 'status', $st, $base ) ), $current === $st ? 'current' : '', esc_html( ucfirst( 'expired' === $st ? 'abandoned' : $st ) ), (int) $counts[ $st ]->c );
			}
		}
		return $views;
	}

	protected function extra_tablenav( $which ) {
		if ( 'top' === $which ) {
			printf( '<div class="alignleft actions"><a class="button" href="%s">%s</a></div>', esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=carefirst_export&type=payments' ), 'carefirst_export' ) ), esc_html__( 'Export CSV', 'carefirst-courses' ) );
		}
	}

	public function prepare_items() {
		global $wpdb;
		$t        = carefirst_lms_table( 'enrollments' );
		$per_page = 25;
		$status   = isset( $_GET['status'] ) ? sanitize_key( $_GET['status'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		$where    = $status ? $wpdb->prepare( 'WHERE status = %s', $status ) : ''; // phpcs:ignore WordPress.DB.PreparedSQL
		$total    = (int) $wpdb->get_var( "SELECT COUNT(*) FROM $t $where" ); // phpcs:ignore WordPress.DB.PreparedSQL
		$offset   = ( max( 1, $this->get_pagenum() ) - 1 ) * $per_page;
		$this->items = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $t $where ORDER BY id DESC LIMIT %d OFFSET %d", $per_page, $offset ) ); // phpcs:ignore WordPress.DB.PreparedSQL
		$this->set_pagination_args( array( 'total_items' => $total, 'per_page' => $per_page ) );
		$this->_column_headers = array( $this->get_columns(), array(), array() );
	}

	public function no_items() {
		esc_html_e( 'No payments yet.', 'carefirst-courses' );
	}

	public function column_date( $e ) { return esc_html( carefirst_lms_local_date( $e->created_at ) ); }

	public function column_name( $e ) {
		$label = $e->name ? $e->name : $e->email;
		$out   = ( $e->user_id && get_userdata( $e->user_id ) ) ? sprintf( '<a href="%s"><strong>%s</strong></a>', esc_url( admin_url( 'edit.php?post_type=carefirst_course&page=carefirst-students&student=' . (int) $e->user_id ) ), esc_html( $label ) ) : '<strong>' . esc_html( $label ) . '</strong>';
		return $out . '<br><small>' . esc_html( $e->email ) . '</small>';
	}

	public function column_course( $e ) { return esc_html( get_the_title( $e->course_id ) ); }

	public function column_amount( $e ) { return $e->amount ? esc_html( carefirst_lms_money( $e->amount, $e->currency ) ) : '—'; }

	public function column_status( $e ) { return carefirst_lms_status_badge( $e->status ); }

	public function column_source( $e ) {
		if ( 'stripe' === $e->source && $e->stripe_pi ) {
			$mode = ( 0 === strpos( (string) carefirst_lms_option( 'stripe_secret' ), 'sk_live' ) ) ? '' : 'test/';
			return sprintf( '<a href="%s" target="_blank" rel="noopener">Stripe ↗</a>', esc_url( 'https://dashboard.stripe.com/' . $mode . 'payments/' . $e->stripe_pi ) );
		}
		if ( 'demo' === $e->source ) {
			return '<span style="color:#9a6700;font-weight:600">' . esc_html__( 'Demo (no payment)', 'carefirst-courses' ) . '</span>';
		}
		return 'manual' === $e->source ? esc_html__( 'Manual', 'carefirst-courses' ) : 'Stripe';
	}
}

function carefirst_lms_page_payments() {
	if ( ! current_user_can( carefirst_lms_cap() ) ) { return; }
	$table = new CareFirst_LMS_Payments_Table();
	$table->prepare_items();
	echo '<div class="wrap"><h1 class="wp-heading-inline">' . esc_html__( 'Payments', 'carefirst-courses' ) . '</h1>';
	$table->views();
	echo '<form method="get">';
	$table->display();
	echo '</form></div>';
}

/* -------------------------------------------------------------- actions */
function carefirst_lms_students_url( $args = array() ) {
	return add_query_arg( $args, admin_url( 'edit.php?post_type=carefirst_course&page=carefirst-students' ) );
}

function carefirst_lms_redirect_to( $url, $msg, $type = 'success' ) {
	wp_safe_redirect( add_query_arg( array( 'carefirst_msg' => rawurlencode( $msg ), 'carefirst_type' => $type ), $url ) );
	exit;
}

/** Back to the student's page (or the list when there is no student). */
function carefirst_lms_redirect_back( $user_id, $msg, $type = 'success' ) {
	carefirst_lms_redirect_to( carefirst_lms_students_url( $user_id ? array( 'student' => (int) $user_id ) : array() ), $msg, $type );
}

/** Capability + nonce check shared by every action. */
function carefirst_lms_guard( $nonce_action ) {
	if ( ! current_user_can( carefirst_lms_cap() ) ) {
		wp_die( esc_html__( 'You are not allowed to do this.', 'carefirst-courses' ), '', array( 'response' => 403 ) );
	}
	check_admin_referer( $nonce_action );
}

/* ---- add a student ---- */
add_action( 'admin_post_carefirst_add_student', function () {
	carefirst_lms_guard( 'carefirst_add_student' );
	$add   = carefirst_lms_students_url( array( 'action' => 'add' ) );
	$name  = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$phone = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$pw    = isset( $_POST['password'] ) ? (string) wp_unslash( $_POST['password'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	$ids   = isset( $_POST['courses'] ) ? array_filter( array_map( 'intval', (array) $_POST['courses'] ) ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput

	if ( strlen( $name ) < 2 ) {
		carefirst_lms_redirect_to( $add, __( 'Please enter the student\'s full name.', 'carefirst-courses' ), 'error' );
	}
	if ( ! is_email( $email ) ) {
		carefirst_lms_redirect_to( $add, __( 'Please enter a valid email address.', 'carefirst-courses' ), 'error' );
	}
	if ( '' !== $pw && strlen( $pw ) < 8 ) {
		carefirst_lms_redirect_to( $add, __( 'The password must be at least 8 characters.', 'carefirst-courses' ), 'error' );
	}

	list( $user_id, $created ) = carefirst_lms_find_or_create_user( $email, $name, $phone );
	if ( is_wp_error( $user_id ) ) {
		carefirst_lms_redirect_to( $add, $user_id->get_error_message(), 'error' );
	}

	$notes = array();
	if ( $created ) {
		if ( '' !== $pw ) {
			wp_set_password( $pw, $user_id );
			$notes[] = __( 'Account created with the password you set.', 'carefirst-courses' );
		} elseif ( ! empty( $_POST['send_welcome'] ) ) {
			delete_user_meta( $user_id, 'carefirst_welcome_pending' );
			wp_new_user_notification( $user_id, null, 'user' );
			$notes[] = __( 'Account created and a password setup email was sent.', 'carefirst-courses' );
		} else {
			$notes[] = __( 'Account created (no email sent). Use "Sign-in help" on this page to give them access.', 'carefirst-courses' );
		}
	} else {
		$notes[] = __( 'This email already had an account, so it was reused.', 'carefirst-courses' );
	}

	$notify  = ! empty( $_POST['send_enrollment'] );
	$granted = 0;
	foreach ( $ids as $course_id ) {
		if ( 'carefirst_course' === get_post_type( $course_id ) ) {
			carefirst_lms_grant_manual_access( $user_id, $course_id, $notify );
			$granted++;
		}
	}
	if ( $granted ) {
		/* translators: %d: number of courses */
		$notes[] = sprintf( _n( 'Enrolled in %d course.', 'Enrolled in %d courses.', $granted, 'carefirst-courses' ), $granted );
	}
	carefirst_lms_redirect_back( $user_id, implode( ' ', $notes ) );
} );

/* ---- enroll an existing student ---- */
add_action( 'admin_post_carefirst_enroll_manual', function () {
	$user_id = isset( $_POST['user'] ) ? (int) $_POST['user'] : 0;
	carefirst_lms_guard( 'carefirst_enroll_' . $user_id );
	$course = isset( $_POST['course'] ) ? (int) $_POST['course'] : 0;
	if ( $user_id && get_userdata( $user_id ) && $course && 'carefirst_course' === get_post_type( $course ) ) {
		carefirst_lms_grant_manual_access( $user_id, $course );
		carefirst_lms_redirect_back( $user_id, __( 'Student enrolled.', 'carefirst-courses' ) );
	}
	carefirst_lms_redirect_back( $user_id, __( 'Choose a course first.', 'carefirst-courses' ), 'error' );
} );

/* ---- revoke / restore one enrollment ---- */
add_action( 'admin_post_carefirst_enrollment_status', function () {
	$id = isset( $_GET['id'] ) ? (int) $_GET['id'] : 0;
	carefirst_lms_guard( 'carefirst_status_' . $id );
	$status = isset( $_GET['status'] ) ? sanitize_key( $_GET['status'] ) : '';
	$user   = isset( $_GET['user'] ) ? (int) $_GET['user'] : 0;
	if ( $id && in_array( $status, array( 'active', 'revoked' ), true ) && carefirst_lms_get_enrollment( $id ) ) {
		carefirst_lms_update_enrollment( $id, array( 'status' => $status ) );
	}
	carefirst_lms_redirect_back( $user, 'active' === $status ? __( 'Access restored.', 'carefirst-courses' ) : __( 'Access removed.', 'carefirst-courses' ) );
} );

/* ---- delete a manual enrollment record (never paid ones) ---- */
add_action( 'admin_post_carefirst_enrollment_delete', function () {
	global $wpdb;
	$id = isset( $_GET['id'] ) ? (int) $_GET['id'] : 0;
	carefirst_lms_guard( 'carefirst_edel_' . $id );
	$user = isset( $_GET['user'] ) ? (int) $_GET['user'] : 0;
	$row  = carefirst_lms_get_enrollment( $id );
	if ( ! $row || ! in_array( $row->source, array( 'manual', 'demo' ), true ) ) {
		carefirst_lms_redirect_back( $user, __( 'Only manual enrollments can be deleted. Remove access instead; payment records are kept.', 'carefirst-courses' ), 'error' );
	}
	$wpdb->delete( carefirst_lms_table( 'enrollments' ), array( 'id' => $id ) );
	$wpdb->delete( carefirst_lms_table( 'progress' ), array( 'user_id' => (int) $row->user_id, 'course_id' => (int) $row->course_id ) );
	carefirst_lms_redirect_back( $user, __( 'Enrollment deleted.', 'carefirst-courses' ) );
} );

/* ---- remove access to all courses ---- */
add_action( 'admin_post_carefirst_revoke_all', function () {
	global $wpdb;
	$user = isset( $_GET['user'] ) ? (int) $_GET['user'] : 0;
	carefirst_lms_guard( 'carefirst_revokeall_' . $user );
	$t = carefirst_lms_table( 'enrollments' );
	$wpdb->query( $wpdb->prepare( "UPDATE $t SET status = 'revoked', updated_at = %s WHERE user_id = %d AND status = 'active'", current_time( 'mysql', true ), $user ) ); // phpcs:ignore WordPress.DB.PreparedSQL
	carefirst_lms_redirect_back( $user, __( 'Access to all courses was removed.', 'carefirst-courses' ) );
} );

/* ---- delete a student account ---- */
add_action( 'admin_post_carefirst_delete_student', function () {
	global $wpdb;
	$user_id = isset( $_GET['user'] ) ? (int) $_GET['user'] : 0;
	carefirst_lms_guard( 'carefirst_delete_' . $user_id );
	if ( ! get_userdata( $user_id ) ) {
		carefirst_lms_redirect_back( 0, __( 'Student not found.', 'carefirst-courses' ), 'error' );
	}
	if ( ! carefirst_lms_can_delete_student( $user_id ) ) {
		carefirst_lms_redirect_back( $user_id, __( 'Only student accounts can be deleted here (never staff accounts or your own).', 'carefirst-courses' ), 'error' );
	}
	require_once ABSPATH . 'wp-admin/includes/user.php';
	// End access first; payment rows stay for accounting (they keep the student's name and email).
	$t = carefirst_lms_table( 'enrollments' );
	$wpdb->query( $wpdb->prepare( "UPDATE $t SET status = 'revoked', updated_at = %s WHERE user_id = %d AND status IN ('active','pending')", current_time( 'mysql', true ), $user_id ) ); // phpcs:ignore WordPress.DB.PreparedSQL
	wp_delete_user( $user_id );
	carefirst_lms_redirect_back( 0, __( 'Student account deleted. Payment records were kept.', 'carefirst-courses' ) );
} );

/* ---- sign-in help: email a reset link ---- */
add_action( 'admin_post_carefirst_resend_password', function () {
	$user_id = isset( $_GET['user'] ) ? (int) $_GET['user'] : 0;
	carefirst_lms_guard( 'carefirst_resend_' . $user_id );
	$user = get_userdata( $user_id );
	if ( ! $user ) {
		carefirst_lms_redirect_back( 0, __( 'Student not found.', 'carefirst-courses' ), 'error' );
	}
	$result = retrieve_password( $user->user_login );
	if ( is_wp_error( $result ) || true !== $result ) {
		carefirst_lms_redirect_back( $user_id, __( 'The email could not be sent. Use "Get a link to send myself" or set a password instead.', 'carefirst-courses' ), 'error' );
	}
	carefirst_lms_redirect_back( $user_id, __( 'Password reset email sent. If it does not arrive, ask them to check spam, or use the other options.', 'carefirst-courses' ) );
} );

/* ---- sign-in help: one-time link the admin can send by hand ---- */
add_action( 'admin_post_carefirst_gen_link', function () {
	$user_id = isset( $_GET['user'] ) ? (int) $_GET['user'] : 0;
	carefirst_lms_guard( 'carefirst_link_' . $user_id );
	$user = get_userdata( $user_id );
	if ( ! $user ) {
		carefirst_lms_redirect_back( 0, __( 'Student not found.', 'carefirst-courses' ), 'error' );
	}
	$key = get_password_reset_key( $user );
	if ( is_wp_error( $key ) ) {
		carefirst_lms_redirect_back( $user_id, $key->get_error_message(), 'error' );
	}
	$link = network_site_url( 'wp-login.php?action=rp&key=' . $key . '&login=' . rawurlencode( $user->user_login ), 'login' );
	set_transient( 'carefirst_link_' . get_current_user_id() . '_' . $user_id, $link, 5 * MINUTE_IN_SECONDS );
	carefirst_lms_redirect_back( $user_id, __( 'Link created. Copy it below.', 'carefirst-courses' ) );
} );

/* ---- sign-in help: set a password directly ---- */
add_action( 'admin_post_carefirst_set_password', function () {
	$user_id = isset( $_POST['user'] ) ? (int) $_POST['user'] : 0;
	carefirst_lms_guard( 'carefirst_setpw_' . $user_id );
	$pw   = isset( $_POST['password'] ) ? (string) wp_unslash( $_POST['password'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	$user = get_userdata( $user_id );
	if ( ! $user ) {
		carefirst_lms_redirect_back( 0, __( 'Student not found.', 'carefirst-courses' ), 'error' );
	}
	if ( strlen( $pw ) < 8 ) {
		carefirst_lms_redirect_back( $user_id, __( 'The password must be at least 8 characters.', 'carefirst-courses' ), 'error' );
	}
	// Staff passwords are changed from the normal Users screen, never from here.
	if ( ! carefirst_lms_is_student_only( $user ) ) {
		carefirst_lms_redirect_back( $user_id, __( 'This account has staff permissions. Change its password from Users.', 'carefirst-courses' ), 'error' );
	}
	wp_set_password( $pw, $user_id );
	WP_Session_Tokens::get_instance( $user_id )->destroy_all(); // sign out any device that still has the old password
	carefirst_lms_redirect_back( $user_id, __( 'Password changed. Share it with the student securely and ask them to change it after signing in.', 'carefirst-courses' ) );
} );

add_action( 'admin_post_carefirst_export', function () {
	if ( ! current_user_can( carefirst_lms_cap() ) || ! check_admin_referer( 'carefirst_export' ) ) { wp_die( 'Not allowed.' ); }
	global $wpdb;
	$type = isset( $_GET['type'] ) && 'payments' === $_GET['type'] ? 'payments' : 'students';
	$t    = carefirst_lms_table( 'enrollments' );
	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=carefirst-' . $type . '-' . gmdate( 'Y-m-d' ) . '.csv' );
	$out = fopen( 'php://output', 'w' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	fwrite( $out, "\xEF\xBB\xBF" ); // phpcs:ignore WordPress.WP.AlternativeFunctions

	// Guard against spreadsheet formula injection.
	$safe = function ( $v ) {
		$v = (string) $v;
		return ( '' !== $v && in_array( $v[0], array( '=', '+', '-', '@' ), true ) ) ? "'" . $v : $v;
	};

	$rows = $wpdb->get_results( "SELECT * FROM $t ORDER BY id DESC" ); // phpcs:ignore WordPress.DB.PreparedSQL
	if ( 'payments' === $type ) {
		fputcsv( $out, array( 'Date', 'Name', 'Email', 'Phone', 'Course', 'Amount', 'Currency', 'Status', 'Source', 'Stripe payment' ) );
		foreach ( $rows as $e ) {
			fputcsv( $out, array( $e->created_at, $safe( $e->name ), $safe( $e->email ), $safe( $e->phone ), $safe( get_the_title( $e->course_id ) ), carefirst_lms_from_minor_units( $e->amount, $e->currency ), strtoupper( $e->currency ), $e->status, $e->source, $e->stripe_pi ) );
		}
	} else {
		fputcsv( $out, array( 'Name', 'Email', 'Phone', 'Course', 'Status', 'Paid', 'Currency', 'Progress %', 'Study time', 'Enrolled' ) );
		foreach ( $rows as $e ) {
			if ( in_array( $e->status, array( 'expired', 'failed' ), true ) ) { continue; }
			$s = $e->user_id ? carefirst_lms_progress_summary( $e->user_id, $e->course_id ) : null;
			fputcsv( $out, array( $safe( $e->name ), $safe( $e->email ), $safe( $e->phone ), $safe( get_the_title( $e->course_id ) ), $e->status, carefirst_lms_from_minor_units( $e->amount, $e->currency ), strtoupper( $e->currency ), $s ? $s->percent : 0, $s ? carefirst_lms_fmt_time( $s->study_seconds ) : '', $e->created_at ) );
		}
	}
	fclose( $out ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	exit;
} );
