<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'admin_menu', function () {
	// Keep the primary Academy Settings screen easy to find even if a custom
	// dashboard layout hides the Courses custom-post-type submenu.
	add_menu_page( __( 'CareFirst Academy Settings', 'carefirst-courses' ), __( 'Academy Settings', 'carefirst-courses' ), carefirst_lms_cap(), 'carefirst-settings', 'carefirst_lms_page_settings', 'dashicons-admin-generic', 27 );
	// Also expose settings under WordPress Settings, where administrators commonly look.
	add_submenu_page( 'options-general.php', __( 'CareFirst Academy', 'carefirst-courses' ), __( 'CareFirst Academy', 'carefirst-courses' ), carefirst_lms_cap(), 'carefirst-settings', 'carefirst_lms_page_settings' );
	$parent = 'edit.php?post_type=carefirst_course';
	add_submenu_page( $parent, __( 'Students', 'carefirst-courses' ), __( 'Students', 'carefirst-courses' ), carefirst_lms_cap(), 'carefirst-students', 'carefirst_lms_page_students' );
	add_submenu_page( $parent, __( 'Payments', 'carefirst-courses' ), __( 'Payments', 'carefirst-courses' ), carefirst_lms_cap(), 'carefirst-payments', 'carefirst_lms_page_payments' );
	add_submenu_page( $parent, __( 'Settings', 'carefirst-courses' ), __( 'Settings', 'carefirst-courses' ), carefirst_lms_cap(), 'carefirst-settings', 'carefirst_lms_page_settings' );
} );

add_action( 'admin_init', function () {
	register_setting( 'carefirst_lms', 'carefirst_lms_settings', array( 'sanitize_callback' => 'carefirst_lms_sanitize_settings' ) );
} );

function carefirst_lms_sanitize_settings( $in ) {
	$old = get_option( 'carefirst_lms_settings', array() );
	$out = array();
	$out['stripe_secret']         = isset( $old['stripe_secret'] ) ? $old['stripe_secret'] : '';
	$out['stripe_webhook_secret'] = isset( $old['stripe_webhook_secret'] ) ? $old['stripe_webhook_secret'] : '';

	// Accept only correctly shaped keys, and say clearly what is wrong otherwise.
	$new_secret = isset( $in['stripe_secret'] ) ? trim( sanitize_text_field( $in['stripe_secret'] ) ) : '';
	if ( '' !== $new_secret ) {
		if ( 0 === strpos( $new_secret, 'pk_' ) ) {
			add_settings_error( 'carefirst_lms_settings', 'carefirst_pk', __( 'That is a PUBLISHABLE key (pk_...). Stripe Checkout needs a SECRET key (sk_... or a restricted rk_... key with the required permissions). The key was not saved.', 'carefirst-courses' ), 'error' );
		} elseif ( ! preg_match( '/^(sk|rk)_(test|live)_[A-Za-z0-9]+$/', $new_secret ) ) {
			add_settings_error( 'carefirst_lms_settings', 'carefirst_sk', __( 'That does not look like a Stripe secret key. Use a key beginning with sk_test_, sk_live_, rk_test_, or rk_live_. The key was not saved.', 'carefirst-courses' ), 'error' );
		} else {
			$out['stripe_secret'] = $new_secret;
		}
	}
	$new_hook = isset( $in['stripe_webhook_secret'] ) ? trim( sanitize_text_field( $in['stripe_webhook_secret'] ) ) : '';
	if ( '' !== $new_hook ) {
		if ( 0 === strpos( $new_hook, 'whsec_' ) ) {
			$out['stripe_webhook_secret'] = $new_hook;
		} else {
			add_settings_error( 'carefirst_lms_settings', 'carefirst_whsec', __( 'The webhook signing secret should start with whsec_. It was not saved.', 'carefirst-courses' ), 'error' );
		}
	}
	$out['payment_mode'] = ( isset( $in['payment_mode'] ) && 'auto' === $in['payment_mode'] ) ? 'auto' : 'stripe';
	$allowed_methods = array( 'card', 'cashapp', 'klarna', 'afterpay_clearpay', 'us_bank_account', 'ideal', 'bancontact', 'sepa_debit', 'paypal' );
	$selected_methods = isset( $in['stripe_payment_methods'] ) ? (array) $in['stripe_payment_methods'] : array();
	$selected_methods = array_filter( $selected_methods, 'is_scalar' );
	$selected_methods = array_map( 'sanitize_key', array_map( 'strval', $selected_methods ) );
	$out['stripe_payment_methods'] = array_values( array_intersect( $allowed_methods, $selected_methods ) );
	if ( ! empty( $in['clear_stripe'] ) ) {
		$out['stripe_secret']         = '';
		$out['stripe_webhook_secret'] = '';
	}
	$cur                 = isset( $in['currency'] ) ? strtolower( sanitize_text_field( $in['currency'] ) ) : 'usd';
	$out['currency']     = isset( carefirst_lms_currency_list()[ $cur ] ) ? $cur : 'usd';
	$out['send_emails']  = ( isset( $in['send_emails'] ) && 'no' === $in['send_emails'] ) ? 'no' : 'yes';
	$out['notify_admin'] = ( isset( $in['notify_admin'] ) && 'no' === $in['notify_admin'] ) ? 'no' : 'yes';
	$out['notify_email'] = isset( $in['notify_email'] ) ? sanitize_email( $in['notify_email'] ) : '';
	$out['reviews_enabled']    = ( isset( $in['reviews_enabled'] ) && 'no' === $in['reviews_enabled'] ) ? 'no' : 'yes';
	$out['reviews_who']        = ( isset( $in['reviews_who'] ) && 'enrolled' === $in['reviews_who'] ) ? 'enrolled' : 'paid';
	$out['reviews_moderation'] = ( isset( $in['reviews_moderation'] ) && 'yes' === $in['reviews_moderation'] ) ? 'yes' : 'no';
	$out['reviews_max_mb']     = isset( $in['reviews_max_mb'] ) ? max( 1, min( 1000, (int) $in['reviews_max_mb'] ) ) : 50;
	return $out;
}

function carefirst_lms_page_settings() {
	if ( ! current_user_can( carefirst_lms_cap() ) ) { return; }

	if ( isset( $_POST['carefirst_import'] ) && check_admin_referer( 'carefirst_import_sample' ) ) {
		$n = carefirst_lms_import_sample_courses();
		printf( '<div class="notice notice-success"><p>%s</p></div>', esc_html( sprintf( _n( '%d course outline imported as a draft. Review its content and pricing before publishing.', '%d course outlines imported as drafts. Review their content and pricing before publishing.', $n, 'carefirst-courses' ), $n ) ) );
	}
	if ( isset( $_POST['carefirst_import_complimentary_demo'] ) && check_admin_referer( 'carefirst_import_complimentary_demo' ) ) {
		$n = carefirst_lms_import_sample_courses( true );
		if ( $n ) {
			printf( '<div class="notice notice-success"><p>%s</p></div>', esc_html__( 'The clearly labeled demo layout preview was published. It has no price or enrollment option.', 'carefirst-courses' ) );
		} else {
			printf( '<div class="notice notice-info"><p>%s</p></div>', esc_html__( 'No demo course was added. It may already exist, or the sample course data may be unavailable.', 'carefirst-courses' ) );
		}
	}

	if ( isset( $_GET['demo_cleared'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$n = (int) $_GET['demo_cleared']; // phpcs:ignore WordPress.Security.NonceVerification
		printf( '<div class="notice notice-success is-dismissible"><p>%s</p></div>', esc_html( sprintf( _n( '%d demo enrollment removed.', '%d demo enrollments removed.', $n, 'carefirst-courses' ), $n ) ) );
	}

	$secret  = carefirst_lms_option( 'stripe_secret' );
	$webhook = carefirst_lms_option( 'stripe_webhook_secret' );
	$secret_ok = (bool) preg_match( '/^(sk|rk)_(test|live)_[A-Za-z0-9]+$/', (string) $secret );
	$mode    = '';
	if ( $secret ) {
		$mode = ( 0 === strpos( $secret, 'sk_live' ) || 0 === strpos( $secret, 'rk_live' ) ) ? 'live' : 'test';
	}
	$hook_url = rest_url( 'carefirst/v1/stripe-webhook' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'CareFirst Academy settings', 'carefirst-courses' ); ?></h1>
		<p><?php esc_html_e( 'Student accounts use the restricted Student role and the front-end Student Dashboard. They are not website administrators or designers and cannot manage WordPress, courses, plugins, or site settings. Staff continue to use their separate WordPress staff accounts.', 'carefirst-courses' ); ?></p>
		<form method="post" action="options.php">
			<?php settings_fields( 'carefirst_lms' ); ?>
			<h2><?php esc_html_e( 'Stripe', 'carefirst-courses' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th><?php esc_html_e( 'Status', 'carefirst-courses' ); ?></th>
					<td>
						<?php if ( $secret && ! $secret_ok ) : ?>
							<span style="color:#b32d2e;font-weight:600"><?php esc_html_e( 'The saved key is not a valid Stripe secret key (it must start with sk_test_, sk_live_, rk_test_, or rk_live_; pk_ keys do not work). Paste the correct one below.', 'carefirst-courses' ); ?></span>
							<?php if ( carefirst_lms_demo_mode() ) : ?><br><span style="color:#9a6700"><?php esc_html_e( 'Automatic demo mode is selected, so paid courses enroll without payment until a valid Stripe secret is configured.', 'carefirst-courses' ); ?></span><?php endif; ?>
						<?php elseif ( ! $secret && carefirst_lms_demo_mode() ) : ?>
							<span style="color:#9a6700;font-weight:600"><?php esc_html_e( 'Automatic demo mode is active: paid courses enroll without payment until a valid Stripe secret is configured. Use this mode only for testing.', 'carefirst-courses' ); ?></span>
						<?php elseif ( ! $secret ) : ?>
							<span style="color:#b32d2e;font-weight:600"><?php esc_html_e( 'Not connected: checkout will not work until a Stripe secret key is saved.', 'carefirst-courses' ); ?></span>
						<?php else : ?>
							<span style="color:#1a7f37;font-weight:600"><?php echo esc_html( 'live' === $mode ? __( 'Connected (LIVE mode: real payments)', 'carefirst-courses' ) : __( 'Connected (TEST mode: no real money)', 'carefirst-courses' ) ); ?></span>
						<?php endif; ?>
					</td>
				</tr>
				<?php if ( defined( 'CAREFIRST_LMS_STRIPE_SECRET' ) ) : ?>
				<tr><th></th><td><em><?php esc_html_e( 'The secret key is set in wp-config.php and overrides the field below.', 'carefirst-courses' ); ?></em></td></tr>
				<?php endif; ?>
				<tr>
					<th><label for="stripe_secret"><?php esc_html_e( 'Secret key', 'carefirst-courses' ); ?></label></th>
					<td>
						<input type="password" id="stripe_secret" name="carefirst_lms_settings[stripe_secret]" class="regular-text" autocomplete="new-password" placeholder="<?php echo $secret ? esc_attr( '••••••••' . substr( $secret, -4 ) ) : 'sk_test_… or sk_live_…'; ?>">
						<p class="description"><?php esc_html_e( 'Stripe Dashboard → Developers → API keys → Secret key. Leave blank to keep the saved key.', 'carefirst-courses' ); ?></p>
					</td>
				</tr>
				<tr>
					<th><label for="stripe_webhook_secret"><?php esc_html_e( 'Webhook signing secret', 'carefirst-courses' ); ?></label></th>
					<td>
						<input type="password" id="stripe_webhook_secret" name="carefirst_lms_settings[stripe_webhook_secret]" class="regular-text" autocomplete="new-password" placeholder="<?php echo $webhook ? esc_attr( '••••••••' . substr( $webhook, -4 ) ) : 'whsec_…'; ?>">
						<p class="description"><?php esc_html_e( 'Created when you add the webhook endpoint below. Leave blank to keep the saved value.', 'carefirst-courses' ); ?></p>
					</td>
				</tr>
				<tr>
					<th><?php esc_html_e( 'Webhook URL', 'carefirst-courses' ); ?></th>
					<td>
						<input type="text" readonly class="large-text code" value="<?php echo esc_attr( $hook_url ); ?>" onclick="this.select()">
						<p class="description">
							<?php esc_html_e( 'In Stripe → Developers → Webhooks → Add endpoint, paste this URL and select these events:', 'carefirst-courses' ); ?>
							<code>checkout.session.completed</code>, <code>checkout.session.async_payment_succeeded</code>, <code>checkout.session.async_payment_failed</code>, <code>checkout.session.expired</code>, <code>charge.refunded</code>, <code>charge.dispute.created</code>
						</p>
					</td>
				</tr>
				<tr>
					<th><?php esc_html_e( 'Payment methods', 'carefirst-courses' ); ?></th>
					<td>
						<p><?php esc_html_e( 'Choose which Stripe payment methods to request at checkout. Leave all unchecked to use your Stripe Dashboard payment-method settings (recommended). Methods still depend on your Stripe account, currency, and customer location.', 'carefirst-courses' ); ?></p>
						<?php
						$method_labels = array(
							'card' => __( 'Cards', 'carefirst-courses' ), 'cashapp' => __( 'Cash App Pay (US)', 'carefirst-courses' ),
							'klarna' => __( 'Klarna (eligible markets)', 'carefirst-courses' ), 'afterpay_clearpay' => __( 'Afterpay / Clearpay (eligible markets)', 'carefirst-courses' ),
							'us_bank_account' => __( 'US bank account', 'carefirst-courses' ), 'ideal' => __( 'iDEAL (Netherlands)', 'carefirst-courses' ),
							'bancontact' => __( 'Bancontact (Belgium)', 'carefirst-courses' ), 'sepa_debit' => __( 'SEPA Direct Debit (eligible Europe)', 'carefirst-courses' ),
							'paypal' => __( 'PayPal (if enabled for the Stripe account)', 'carefirst-courses' ),
						);
						$selected_methods = (array) carefirst_lms_option( 'stripe_payment_methods', array() );
						foreach ( $method_labels as $method => $method_label ) : ?>
							<label style="display:inline-block;margin:0 .8em .5em 0"><input type="checkbox" name="carefirst_lms_settings[stripe_payment_methods][]" value="<?php echo esc_attr( $method ); ?>" <?php checked( in_array( $method, $selected_methods, true ) ); ?>> <?php echo esc_html( $method_label ); ?></label>
						<?php endforeach; ?>
						<p class="description"><?php esc_html_e( 'Stripe can reject a method that is unavailable for your account or course currency. Test each selection in Stripe test mode before enabling live sales.', 'carefirst-courses' ); ?></p>
					</td>
				</tr>
				<?php if ( $secret ) : ?>
				<tr>
					<th><?php esc_html_e( 'Disconnect', 'carefirst-courses' ); ?></th>
					<td><label><input type="checkbox" name="carefirst_lms_settings[clear_stripe]" value="1"> <?php esc_html_e( 'Remove the saved Stripe keys when I save', 'carefirst-courses' ); ?></label></td>
				</tr>
				<?php endif; ?>
			</table>

			<h2><?php esc_html_e( 'General', 'carefirst-courses' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th><?php esc_html_e( 'Payment mode', 'carefirst-courses' ); ?></th>
					<td>
						<label><input type="radio" name="carefirst_lms_settings[payment_mode]" value="auto" <?php checked( carefirst_lms_option( 'payment_mode', 'stripe' ), 'auto' ); ?>> <?php esc_html_e( 'Automatic demo: paid courses enroll without payment until a valid Stripe secret is configured. Use only for testing.', 'carefirst-courses' ); ?></label><br>
						<label><input type="radio" name="carefirst_lms_settings[payment_mode]" value="stripe" <?php checked( carefirst_lms_option( 'payment_mode', 'stripe' ), 'stripe' ); ?>> <?php esc_html_e( 'Stripe only: the safe default. Paid courses require a valid Stripe secret; approved complimentary courses remain free.', 'carefirst-courses' ); ?></label>
					</td>
				</tr>
				<tr>
					<th><label for="currency"><?php esc_html_e( 'Default currency', 'carefirst-courses' ); ?></label></th>
					<td>
						<select id="currency" name="carefirst_lms_settings[currency]">
							<?php foreach ( carefirst_lms_currency_list() as $code => $label ) : ?>
								<option value="<?php echo esc_attr( $code ); ?>" <?php selected( carefirst_lms_default_currency(), $code ); ?>><?php echo esc_html( $label ); ?></option>
							<?php endforeach; ?>
						</select>
					</td>
				</tr>
				<tr>
					<th><?php esc_html_e( 'Student emails', 'carefirst-courses' ); ?></th>
					<td>
						<label><input type="radio" name="carefirst_lms_settings[send_emails]" value="yes" <?php checked( carefirst_lms_option( 'send_emails', 'yes' ), 'yes' ); ?>> <?php esc_html_e( 'Send enrollment and password emails', 'carefirst-courses' ); ?></label><br>
						<label><input type="radio" name="carefirst_lms_settings[send_emails]" value="no" <?php checked( carefirst_lms_option( 'send_emails', 'yes' ), 'no' ); ?>> <?php esc_html_e( 'Do not send', 'carefirst-courses' ); ?></label>
						<p class="description"><?php esc_html_e( 'Controls student password-setup emails and enrollment/access confirmation emails. WordPress mail delivery must be working on your site.', 'carefirst-courses' ); ?></p>
					</td>
				</tr>
				<tr>
					<th><?php esc_html_e( 'Notify me of new sales', 'carefirst-courses' ); ?></th>
					<td>
						<label><input type="radio" name="carefirst_lms_settings[notify_admin]" value="yes" <?php checked( carefirst_lms_option( 'notify_admin', 'yes' ), 'yes' ); ?>> <?php esc_html_e( 'Yes', 'carefirst-courses' ); ?></label>
						<label style="margin-left:1em"><input type="radio" name="carefirst_lms_settings[notify_admin]" value="no" <?php checked( carefirst_lms_option( 'notify_admin', 'yes' ), 'no' ); ?>> <?php esc_html_e( 'No', 'carefirst-courses' ); ?></label>
						<p><input type="email" name="carefirst_lms_settings[notify_email]" class="regular-text" value="<?php echo esc_attr( carefirst_lms_option( 'notify_email', '' ) ); ?>" placeholder="<?php echo esc_attr( get_option( 'admin_email' ) ); ?>"></p>
						<p class="description"><?php esc_html_e( 'Sends a site-owner notice after a real paid enrollment. Leave blank to use the WordPress Administration Email Address. Manual and demo enrollments do not trigger sales notices.', 'carefirst-courses' ); ?></p>
					</td>
				</tr>
			</table>
			<h2><?php esc_html_e( 'Reviews', 'carefirst-courses' ); ?></h2>
			<p class="description"><?php esc_html_e( 'Students who bought a course can rate it and add text, photos or a video. The public sees the reviews under each course. Manage them under CareFirst Academy > Reviews.', 'carefirst-courses' ); ?></p>
			<table class="form-table" role="presentation">
				<tr>
					<th><?php esc_html_e( 'Reviews', 'carefirst-courses' ); ?></th>
					<td>
						<label><input type="radio" name="carefirst_lms_settings[reviews_enabled]" value="yes" <?php checked( carefirst_lms_option( 'reviews_enabled', 'yes' ), 'yes' ); ?>> <?php esc_html_e( 'On', 'carefirst-courses' ); ?></label>
						<label style="margin-left:1em"><input type="radio" name="carefirst_lms_settings[reviews_enabled]" value="no" <?php checked( carefirst_lms_option( 'reviews_enabled', 'yes' ), 'no' ); ?>> <?php esc_html_e( 'Off', 'carefirst-courses' ); ?></label>
					</td>
				</tr>
				<tr>
					<th><?php esc_html_e( 'Who can write a review', 'carefirst-courses' ); ?></th>
					<td>
						<label><input type="radio" name="carefirst_lms_settings[reviews_who]" value="paid" <?php checked( carefirst_lms_option( 'reviews_who', 'paid' ), 'paid' ); ?>> <?php esc_html_e( 'Only students who paid for the course (recommended)', 'carefirst-courses' ); ?></label><br>
						<label><input type="radio" name="carefirst_lms_settings[reviews_who]" value="enrolled" <?php checked( carefirst_lms_option( 'reviews_who', 'paid' ), 'enrolled' ); ?>> <?php esc_html_e( 'Any enrolled student, including students you added manually', 'carefirst-courses' ); ?></label>
						<p class="description"><?php esc_html_e( 'A student can only review a course they own, and only once per course. While the site is in demo mode, demo enrollments can review so you can show the feature to your client. Everyone can read reviews.', 'carefirst-courses' ); ?></p>
					</td>
				</tr>
				<tr>
					<th><?php esc_html_e( 'Approve reviews first', 'carefirst-courses' ); ?></th>
					<td>
						<label><input type="radio" name="carefirst_lms_settings[reviews_moderation]" value="no" <?php checked( carefirst_lms_option( 'reviews_moderation', 'no' ), 'no' ); ?>> <?php esc_html_e( 'No, reviews appear straight away', 'carefirst-courses' ); ?></label><br>
						<label><input type="radio" name="carefirst_lms_settings[reviews_moderation]" value="yes" <?php checked( carefirst_lms_option( 'reviews_moderation', 'no' ), 'yes' ); ?>> <?php esc_html_e( 'Yes, I approve each review before the public sees it', 'carefirst-courses' ); ?></label>
					</td>
				</tr>
				<tr>
					<th><label for="reviews_max_mb"><?php esc_html_e( 'Largest video upload (MB)', 'carefirst-courses' ); ?></label></th>
					<td>
						<input type="number" min="1" max="1000" id="reviews_max_mb" name="carefirst_lms_settings[reviews_max_mb]" value="<?php echo esc_attr( (int) carefirst_lms_option( 'reviews_max_mb', 50 ) ); ?>" class="small-text">
						<p class="description"><?php echo esc_html( sprintf( /* translators: %d: megabytes */ __( 'Your server currently allows uploads up to %d MB, so students can never upload more than that. Students can always paste a YouTube or Vimeo link for longer videos. Photos: up to 4 per review, 5 MB each.', 'carefirst-courses' ), (int) floor( wp_max_upload_size() / MB_IN_BYTES ) ) ); ?></p>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>

		<?php
		global $wpdb;
		$demo_rows = (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . carefirst_lms_table( 'enrollments' ) . " WHERE source = 'demo'" ); // phpcs:ignore WordPress.DB.PreparedSQL
		if ( $demo_rows ) :
			?>
		<hr>
		<h2><?php esc_html_e( 'Demo enrollments', 'carefirst-courses' ); ?></h2>
		<p><?php echo esc_html( sprintf( /* translators: %d: number of enrollments */ _n( '%d free demo enrollment exists.', '%d free demo enrollments exist.', $demo_rows, 'carefirst-courses' ), $demo_rows ) ); ?> <?php esc_html_e( 'Before handing the site to your client, remove them so only real students remain. Student accounts are kept (delete them under Students if you want).', 'carefirst-courses' ); ?></p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('<?php echo esc_js( __( 'Remove all demo enrollments and their lesson progress?', 'carefirst-courses' ) ); ?>')">
			<?php wp_nonce_field( 'carefirst_clear_demo' ); ?>
			<input type="hidden" name="action" value="carefirst_clear_demo">
			<?php submit_button( __( 'Remove all demo enrollments', 'carefirst-courses' ), 'secondary', 'submit', false ); ?>
		</form>
		<?php endif; ?>

		<hr>
		<h2><?php esc_html_e( 'Starter content', 'carefirst-courses' ); ?></h2>
		<p><?php esc_html_e( 'Import the 3 starter course outlines (Faith & Spiritual Growth, Personal Development and Professional Development) with their lesson outlines, cover images and placeholder prices. They are imported as drafts and will not appear in the public catalog until an administrator reviews and publishes them. Existing courses are never duplicated. Replace placeholder content and prices with approved information before publishing.', 'carefirst-courses' ); ?></p>
		<form method="post">
			<?php wp_nonce_field( 'carefirst_import_sample' ); ?>
			<input type="hidden" name="carefirst_import" value="1">
			<?php submit_button( __( 'Import starter courses', 'carefirst-courses' ), 'secondary', 'submit', false ); ?>
		</form>

		<hr>
		<h2><?php esc_html_e( 'Demo course layout preview', 'carefirst-courses' ); ?></h2>
		<p><?php esc_html_e( 'Add a temporary sample card to preview the public course catalog. Visitors will see a clear demo label but cannot view it as an offering, see a price, or enroll. Use a separate staging course to test enrollment; replace or remove the sample before launch.', 'carefirst-courses' ); ?></p>
		<form method="post">
			<?php wp_nonce_field( 'carefirst_import_complimentary_demo' ); ?>
			<input type="hidden" name="carefirst_import_complimentary_demo" value="1">
			<?php submit_button( __( 'Add demo layout preview', 'carefirst-courses' ), 'secondary', 'submit', false ); ?>
		</form>

		<hr>
		<h2><?php esc_html_e( 'Shortcodes', 'carefirst-courses' ); ?></h2>
		<p><code>[carefirst_courses]</code> — <?php esc_html_e( 'a grid of all published courses with Enroll buttons.', 'carefirst-courses' ); ?></p>
		<p><code>[carefirst_dashboard]</code> — <?php esc_html_e( 'the student dashboard. The plugin creates the "Student Dashboard" page for you.', 'carefirst-courses' ); ?></p>
		<p><code>[carefirst_reviews course="faith-spiritual-growth"]</code> — <?php esc_html_e( 'the reviews of one course on any page (reviews already show under each course in the grid above, and students get a Review button on their dashboard).', 'carefirst-courses' ); ?></p>
		<p><code>[carefirst_enroll course="faith-spiritual-growth" label="Enroll now"]</code> — <?php esc_html_e( 'a single Enroll button for any page, including Elementor (use the Shortcode widget).', 'carefirst-courses' ); ?></p>
	</div>
	<?php
}

/* ---- remove all demo enrollments (before going live) ---- */
add_action( 'admin_post_carefirst_clear_demo', function () {
	if ( ! current_user_can( carefirst_lms_cap() ) ) { wp_die( 'Not allowed.' ); }
	check_admin_referer( 'carefirst_clear_demo' );
	global $wpdb;
	$t    = carefirst_lms_table( 'enrollments' );
	$rows = $wpdb->get_results( "SELECT id, user_id, course_id FROM $t WHERE source = 'demo'" ); // phpcs:ignore WordPress.DB.PreparedSQL
	foreach ( (array) $rows as $r ) {
		// Keep progress when the same student also has a real (paid or manual) enrollment in that course.
		$other = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM $t WHERE user_id = %d AND course_id = %d AND source <> 'demo' AND status = 'active' LIMIT 1", $r->user_id, $r->course_id ) ); // phpcs:ignore WordPress.DB.PreparedSQL
		if ( ! $other ) {
			$wpdb->delete( carefirst_lms_table( 'progress' ), array( 'user_id' => (int) $r->user_id, 'course_id' => (int) $r->course_id ) );
		}
		$wpdb->delete( $t, array( 'id' => (int) $r->id ) );
	}
	wp_safe_redirect( admin_url( 'edit.php?post_type=carefirst_course&page=carefirst-settings&demo_cleared=' . count( (array) $rows ) ) );
	exit;
} );

/* ---- reminder while the site is in demo mode ---- */
add_action( 'admin_notices', function () {
	if ( ! current_user_can( carefirst_lms_cap() ) || ! carefirst_lms_demo_mode() ) {
		return;
	}
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen ) {
		return;
	}
	$show = in_array( $screen->id, array( 'dashboard', 'plugins' ), true ) || 'carefirst_course' === $screen->post_type || false !== strpos( $screen->id, 'carefirst' );
	if ( ! $show ) {
		return;
	}
	printf(
		'<div class="notice notice-warning"><p><strong>%s</strong> %s <a href="%s">%s</a></p></div>',
		esc_html__( 'CareFirst Academy is in DEMO mode.', 'carefirst-courses' ),
		esc_html__( 'Students are enrolled for free and no money is collected. To receive real payments, add your Stripe secret key.', 'carefirst-courses' ),
		esc_url( admin_url( 'edit.php?post_type=carefirst_course&page=carefirst-settings' ) ),
		esc_html__( 'Open payment settings', 'carefirst-courses' )
	);
} );
