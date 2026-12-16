<?php
/** Template Name: CareFirst Student Login */
if ( ! defined( 'ABSPATH' ) ) { exit; }

// Login nonces and account forms must never be served from a shared page cache.
nocache_headers();
if ( ! defined( 'DONOTCACHEPAGE' ) ) { define( 'DONOTCACHEPAGE', true ); }
add_filter( 'wp_robots', function ( $robots ) {
	$robots['noindex']  = true;
	$robots['nofollow'] = true;
	return $robots;
} );

$dashboard_url = function_exists( 'carefirst_lms_dashboard_url' ) ? carefirst_lms_dashboard_url() : home_url( '/student-dashboard/' );
$redirect_candidate = isset( $_REQUEST['redirect_to'] ) && is_string( $_REQUEST['redirect_to'] ) ? wp_unslash( $_REQUEST['redirect_to'] ) : '';
$redirect_to        = wp_validate_redirect( $redirect_candidate, $dashboard_url );
$error_message = '';
$payment_notice = isset( $_GET['carefirst_notice'] ) && is_string( $_GET['carefirst_notice'] ) && 'paid_login' === sanitize_key( wp_unslash( $_GET['carefirst_notice'] ) );
$username      = '';

if ( is_user_logged_in() ) {
	wp_safe_redirect( $redirect_to );
	exit;
}

if ( 'POST' === $_SERVER['REQUEST_METHOD'] && isset( $_POST['carefirst_student_login_nonce'] ) ) {
	$username = isset( $_POST['log'] ) ? sanitize_text_field( wp_unslash( $_POST['log'] ) ) : '';
	$nonce    = sanitize_text_field( wp_unslash( $_POST['carefirst_student_login_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'carefirst_student_login' ) ) {
		$error_message = __( 'Your sign-in session expired. Please try again.', 'carefirst-academy' );
	} else {
		$credentials = array(
			'user_login'    => $username,
			'user_password' => isset( $_POST['pwd'] ) ? (string) wp_unslash( $_POST['pwd'] ) : '',
			'remember'      => ! empty( $_POST['rememberme'] ),
		);
		$user = wp_signon( $credentials, is_ssl() );
		if ( is_wp_error( $user ) ) {
			$error_message = __( 'We could not sign you in with those details. Check your username or email and password, then try again.', 'carefirst-academy' );
		} else {
			wp_safe_redirect( $redirect_to );
			exit;
		}
	}
}

get_header();
?>
<main id="main-content" class="lakecare-page lc-academy-page lc-student-login">
	<section class="lc-academy-hero"><div class="lc-academy-wrap">
		<span class="lc-academy-eyebrow">CareFirst Academy</span>
		<h1>Student Login</h1>
		<p>Sign in to continue to your learning dashboard.</p>
	</div></section>
	<section class="lc-student-login-section"><div class="lc-student-login-card">
		<h2>Welcome back</h2>
		<?php if ( $payment_notice ) : ?><div class="lc-login-success" role="status">Payment received. Please check your email for a link to set your password, then sign in here to continue.</div><?php endif; ?>
		<?php if ( $error_message ) : ?><div class="lc-login-error" role="alert"><?php echo esc_html( $error_message ); ?></div><?php endif; ?>
		<form method="post" action="<?php echo esc_url( get_permalink() ); ?>" class="lc-student-login-form">
			<input type="hidden" name="redirect_to" value="<?php echo esc_url( $redirect_to ); ?>">
			<?php wp_nonce_field( 'carefirst_student_login', 'carefirst_student_login_nonce' ); ?>
			<label for="student-login-username">Username or email</label>
			<input id="student-login-username" name="log" type="text" value="<?php echo esc_attr( $username ); ?>" autocomplete="username" required>
			<label for="student-login-password">Password</label>
			<input id="student-login-password" name="pwd" type="password" autocomplete="current-password" required>
			<label class="lc-login-remember"><input type="checkbox" name="rememberme" value="1"> Remember me</label>
			<button class="lc-academy-button" type="submit">Sign in</button>
		</form>
		<p class="lc-login-help"><a href="<?php echo esc_url( wp_lostpassword_url( $redirect_to ) ); ?>">Forgot your password?</a></p>
		<p class="lc-login-help">Need help accessing your account? <a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">Contact LakeCare</a>.</p>
	</div></section>
</main>
<?php get_footer(); ?>
