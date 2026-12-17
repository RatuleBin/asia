<?php
/**
 * Care Advocacy intake form (with signature upload).
 * Shortcode [care_intake_form]  |  AJAX action care_submit_intake_form
 * Saved under LakeCare Forms → Intake Forms.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class LCF_Intake_Form extends LCF_Form {

	const ACTION    = 'care_submit_intake_form';
	const CPT       = 'care_intake';
	const OPTION    = 'care_if_settings';
	const MAX_BYTES = 5242880; // 5 MB signature upload.

	public function boot() {
		parent::boot();
		add_action( 'admin_post_lcf_download_intake_signature', array( $this, 'download_signature' ) );
		add_action( 'before_delete_post', array( $this, 'delete_signature' ) );
	}

	protected function config() {
		return array(
			'id'             => 'intake',
			'label'          => 'Intake Form',
			'file'           => __FILE__,
			'shortcode'      => 'care_intake_form',
			'action'         => self::ACTION,
			'cpt'            => self::CPT,
			'option'         => self::OPTION,
			'settings_slug'  => 'care-if-settings',
			'settings_group' => 'care_if_group',
			'rate_prefix'    => 'care_if_rl_',
			'js_object'      => 'CareIntakeForm',
			'asset_handle'   => 'care-if',
			'search_meta_keys' => array( '_care_if_org', '_care_if_contact', '_care_if_email' ),
			'cpt_labels'     => array(
				'name'      => 'Intake Forms',
				'singular'  => 'Intake Form',
				'not_found' => 'No intake forms yet.',
			),
		);
	}


	protected function default_settings() {
		return array(
			'recipients'     => get_option( 'admin_email' ),
			'subject_prefix' => '[CARE Advocacy Intake]',
			'save_entries'   => 1,
			'rate_limit'     => 5, // Max submissions per IP per hour. 0 disables.
		);
	}

	protected function localize_data() {
		return array(
			'ajaxUrl'  => admin_url( 'admin-ajax.php' ),
			'action'   => self::ACTION,
			'maxBytes' => self::MAX_BYTES,
		);
	}

	protected function render_template() {
		$opt = $this->options();
		$form_nonce = wp_create_nonce( self::ACTION );
		include $this->path( 'templates/form.php' );
	}

	public function options() {
		return array(
			'organization_type' => array( 'Church', 'Faith Based Organization', 'Faith Based Non Profit' ),
			'ministry_type'     => array( 'Youth Ministry', 'Young Adult Ministry', 'Women’s Ministry', 'Leadership Team', 'Full Congregation', 'Other' ),
			'audience_focus'    => array( 'Youth (12 to 18)', 'Young Adults (18 to 25)', 'Adults', 'Mixed Group' ),
			'matters_format'    => array(
				'Online Course Only'         => 'Participants complete the course independently through our online platform.',
				'In Person Experience'       => 'CARE Advocacy facilitates sessions at your organization.',
				'Hybrid (Online + In Person)' => 'A combination of online course access with in person facilitation.',
				'Workshops + Online Course'  => 'Includes interactive workshops along with online course access for continued growth and reinforcement.',
			),
			'care_next_focus'   => array( 'Identity', 'Godly Relationships', 'Social Media', 'Purpose', 'Next' ),
			'speaking_audience' => array( 'Youth', 'Young Adults', 'Adults', 'Leaders' ),
			'addons'            => array( 'Sozo Inner Healing Group Session', 'Forgiveness Group Session', 'Inner Healing Group Session' ),
			'law_courses'       => array( 'CARE Law 101: The Law of Legalism', 'CARE Law 102: Living Free in Christ' ),
			'group_size'        => array( '5 to 10', '10 to 50', '50 to 100', '100+' ),
			'preferred_format'  => array( 'In Person', 'Online', 'Hybrid' ),
			'start_timing'      => array( 'One Day Workshop', 'Multi Week Program', 'Ongoing Partnership' ),
			'needs'             => array( 'Inner Healing', 'Spiritual Growth', 'Leadership Development', 'Youth Development', 'Discipleship', 'Emotional Healing', 'Other' ),
		);
	}

	private function post_text( $key, $max ) {
		$v = isset( $_POST[ $key ] ) && is_scalar( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( (string) $_POST[ $key ] ) ) : '';
		return $this->truncate( $v, $max );
	}

	/** Single value that must be one of $allowed (or '' ). */
	private function post_choice( $key, array $allowed ) {
		$v = $this->post_text( $key, 200 );
		return in_array( $v, $allowed, true ) ? $v : '';
	}

	/** Accept only the explicit checked value sent by the form. */
	private function post_checkbox( $key ) {
		return isset( $_POST[ $key ] ) && is_scalar( $_POST[ $key ] ) && '1' === (string) wp_unslash( (string) $_POST[ $key ] );
	}

	/** Multi value; unknown values are dropped. */
	private function post_multi( $key, array $allowed ) {
		$raw  = isset( $_POST[ $key ] ) && is_array( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : array();
		$raw  = array_filter( $raw, 'is_scalar' );
		$raw  = array_map( 'strval', $raw );
		$out = array();
		foreach ( $raw as $v ) {
			if ( is_scalar( $v ) ) {
				$v = sanitize_text_field( (string) $v );
				if ( in_array( $v, $allowed, true ) && ! in_array( $v, $out, true ) ) {
					$out[] = $v;
				}
			}
		}
		return $out;
	}

	private function valid_date( $v ) {
		if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $v ) ) {
			return false;
		}
		list( $y, $m, $d ) = array_map( 'intval', explode( '-', $v ) );
		return checkdate( $m, $d, $y );
	}

	private function fail( $message, $code = 422 ) {
		wp_send_json_error( array( 'message' => $message ), $code );
	}

	public function handle_submission() {
		$settings = $this->get_settings();
		$nonce = isset( $_POST['lcf_nonce'] ) && is_scalar( $_POST['lcf_nonce'] ) ? sanitize_text_field( wp_unslash( (string) $_POST['lcf_nonce'] ) ) : '';
		if ( ! wp_verify_nonce( $nonce, self::ACTION ) ) {
			$this->fail( 'This form has expired. Please reload the page and try again.', 403 );
		}

		// Honeypot: pretend success so bots learn nothing.
		if ( isset( $_POST['website_hp'] ) && is_scalar( $_POST['website_hp'] ) && '' !== (string) wp_unslash( $_POST['website_hp'] ) ) {
			wp_send_json_success( array( 'message' => $this->success_message() ) );
		}

		if ( $this->is_rate_limited( (int) $settings['rate_limit'] ) ) {
			$this->fail( 'You have sent several forms recently. Please try again later.', 429 );
		}

		$o = $this->options();

		$data = array(
			'organization_name' => $this->post_text( 'organization_name', 200 ),
			'organization_type' => $this->post_choice( 'organization_type', $o['organization_type'] ),
			'ministry_type'     => $this->post_choice( 'ministry_type', $o['ministry_type'] ),
			'ministry_other'    => $this->post_text( 'ministry_other', 150 ),
			'audience_focus'    => $this->post_choice( 'audience_focus', $o['audience_focus'] ),
			'contact_name'      => $this->post_text( 'contact_name', 150 ),
			'contact_title'     => $this->post_text( 'contact_title', 150 ),
			'email'             => isset( $_POST['email_address'] ) && is_scalar( $_POST['email_address'] ) ? sanitize_email( wp_unslash( (string) $_POST['email_address'] ) ) : '',
			'phone'             => $this->post_text( 'phone_number', 40 ),
			'core_program'      => $this->post_checkbox( 'core_program' ),
			'matters_format'    => $this->post_choice( 'matters_format', array_keys( $o['matters_format'] ) ),
			'care_next'         => $this->post_checkbox( 'care_next' ),
			'care_next_focus'   => $this->post_multi( 'care_next_focus', $o['care_next_focus'] ),
			'speaking_audience' => $this->post_multi( 'speaking_audience', $o['speaking_audience'] ),
			'addons'            => $this->post_multi( 'addons', $o['addons'] ),
			'law_courses'       => $this->post_multi( 'law_courses', $o['law_courses'] ),
			'group_size'        => $this->post_choice( 'group_size', $o['group_size'] ),
			'preferred_format'  => $this->post_choice( 'preferred_format', $o['preferred_format'] ),
			'start_timing'      => $this->post_choice( 'start_timing', $o['start_timing'] ),
			'start_date'        => $this->post_text( 'start_date', 10 ),
			'needs'             => $this->post_multi( 'needs', $o['needs'] ),
			'needs_other'       => $this->post_text( 'needs_other', 200 ),
			'notes'             => isset( $_POST['notes'] ) && is_scalar( $_POST['notes'] ) ? $this->truncate( sanitize_textarea_field( wp_unslash( (string) $_POST['notes'] ) ), 5000 ) : '',
			'signature_date'    => $this->post_text( 'signature_date', 10 ),
		);

		// Sub-options only count when their parent program is selected.
		if ( ! $data['core_program'] ) {
			$data['matters_format'] = '';
		}
		if ( ! $data['care_next'] ) {
			$data['care_next_focus'] = array();
		}
		if ( 'Other' !== $data['ministry_type'] ) {
			$data['ministry_other'] = '';
		}
		if ( ! in_array( 'Other', $data['needs'], true ) ) {
			$data['needs_other'] = '';
		}

		// Required fields.
		if (
			'' === $data['organization_name'] || '' === $data['organization_type'] || '' === $data['ministry_type'] ||
			'' === $data['contact_name'] || ! is_email( $data['email'] ) ||
			'' === $data['group_size'] || '' === $data['preferred_format'] || '' === $data['start_timing']
		) {
			$this->fail( 'Please complete all required fields and enter a valid email address.' );
		}
		if ( $data['core_program'] && '' === $data['matters_format'] ) {
			$this->fail( 'Please choose how you would like to experience The Matters of the Heart.' );
		}
		if ( '' !== $data['start_date'] && ! $this->valid_date( $data['start_date'] ) ) {
			$this->fail( 'Please enter a valid preferred start date.' );
		}
		if ( ! $this->valid_date( $data['signature_date'] ) ) {
			$this->fail( 'Please enter the date of your signature.' );
		}

		// Signature upload (validated before anything is written).
		$sig = isset( $_FILES['signature'] ) && is_array( $_FILES['signature'] ) ? $_FILES['signature'] : null;
		if ( ! $sig || ! isset( $sig['error'] ) || ! is_scalar( $sig['error'] ) ) {
			$this->fail( 'Please upload your signature.' );
		}
		if ( UPLOAD_ERR_NO_FILE === (int) $sig['error'] ) {
			$this->fail( 'Please upload your signature.' );
		}
		if ( UPLOAD_ERR_OK !== (int) $sig['error'] || ! isset( $sig['size'] ) || ! is_numeric( $sig['size'] ) || (int) $sig['size'] > self::MAX_BYTES ) {
			$this->fail( 'Your signature file could not be uploaded. Please use a JPG, PNG or PDF under 5 MB.' );
		}
		foreach ( array( 'name', 'tmp_name', 'type' ) as $file_key ) {
			if ( ! isset( $sig[ $file_key ] ) || ! is_scalar( $sig[ $file_key ] ) ) {
				$this->fail( 'Your signature file could not be uploaded. Please try again.' );
			}
		}

		$this->bump_rate_limit();

		$upload = $this->store_signature( $sig );
		if ( is_wp_error( $upload ) ) {
			$this->fail( $upload->get_error_message() );
		}
		$data['signature_file'] = $upload['file'];

		$saved = false;

		// 1. Save to the database.
		if ( ! empty( $settings['save_entries'] ) ) {
			$post_id = wp_insert_post(
				wp_slash(
					array(
						'post_type'   => self::CPT,
						'post_status' => 'publish',
						'post_title'  => sprintf( '%s — %s', $data['organization_name'], $data['contact_name'] ),
						'meta_input'  => array(
							'_care_if_org'     => $data['organization_name'],
							'_care_if_contact' => $data['contact_name'],
							'_care_if_email'   => $data['email'],
							'_care_if_data'    => $data,
						),
					)
				),
				true
			);
			$saved = ! is_wp_error( $post_id ) && $post_id > 0;
		}

		// 2. Email the team (signature attached).
		$recipients = $this->recipients( $settings['recipients'] );

		$subject = trim( sprintf( '%s %s – %s', $settings['subject_prefix'], $data['organization_name'], $data['contact_name'] ) );
		$lines   = array( 'New Care Advocacy Intake Form submitted on the website', '' );
		foreach ( $this->summary_rows( $data ) as $label => $value ) {
			$lines[] = $label . ': ' . ( '' === $value ? '—' : $value );
		}
		$headers = array(
			'Content-Type: text/plain; charset=UTF-8',
			'Reply-To: ' . $data['contact_name'] . ' <' . $data['email'] . '>',
		);
		$mailed  = wp_mail( $recipients, $subject, implode( "\n", $lines ), $headers, array( $upload['file'] ) );

		if ( ! $saved ) {
			wp_delete_file( $upload['file'] );
			if ( ! $mailed ) {
				$this->fail( 'We couldn’t send your form. Please try again.', 500 );
			}
		}

		wp_send_json_success( array( 'message' => $this->success_message() ) );
	}

	private function success_message() {
		return 'Thank you! Your Care Advocacy intake form has been submitted successfully. Our team will be in touch soon.';
	}

	/**
	 * Move the uploaded signature into uploads/lakecare-intake/ under a random name.
	 * Only JPG, PNG and PDF are accepted (type is verified against the file contents).
	 */
	private function store_signature( array $file ) {
		require_once ABSPATH . 'wp-admin/includes/file.php';

		$dir_filter = function ( $dirs ) {
			$dirs['subdir'] = '/lakecare-intake';
			$dirs['path']   = $dirs['basedir'] . $dirs['subdir'];
			$dirs['url']    = $dirs['baseurl'] . $dirs['subdir'];
			return $dirs;
		};
		add_filter( 'upload_dir', $dir_filter );

		$result = wp_handle_upload(
			$file,
			array(
				'test_form'                => false,
				'mimes'                    => array(
					'jpg|jpeg|jpe' => 'image/jpeg',
					'png'          => 'image/png',
					'pdf'          => 'application/pdf',
				),
				'unique_filename_callback' => function ( $dir, $name, $ext ) {
					return 'signature-' . wp_generate_password( 20, false, false ) . strtolower( $ext );
				},
			)
		);

		remove_filter( 'upload_dir', $dir_filter );

		if ( ! is_array( $result ) || isset( $result['error'] ) ) {
			return new WP_Error( 'care_upload', 'Your signature must be a JPG, PNG or PDF file under 5 MB.' );
		}

		// Block direct file access on Apache/IIS. The admin-only download action streams files after authorization.
		$upload_dir = dirname( $result['file'] );
		$index      = $upload_dir . '/index.php';
		if ( ! file_exists( $index ) ) {
			file_put_contents( $index, "<?php\n// Silence is golden.\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_read_file_put_contents
		}
		$htaccess = $upload_dir . '/.htaccess';
		if ( ! file_exists( $htaccess ) ) {
			file_put_contents( $htaccess, "<IfModule mod_authz_core.c>\nRequire all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\nDeny from all\n</IfModule>\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_read_file_put_contents
		}
		$web_config = $upload_dir . '/web.config';
		if ( ! file_exists( $web_config ) ) {
			file_put_contents( $web_config, "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<configuration><system.webServer><authorization><deny users=\"*\" /></authorization></system.webServer></configuration>\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_read_file_put_contents
		}

		return array( 'file' => $result['file'] );
	}

	/**
	 * Label => text rows. Used for the email and the admin view.
	 */
	public function summary_rows( array $d ) {
		$list = function ( $v ) {
			return is_array( $v ) ? implode( ', ', $v ) : (string) $v;
		};
		$ministry = $d['ministry_type'] . ( ! empty( $d['ministry_other'] ) ? ' (' . $d['ministry_other'] . ')' : '' );
		$needs    = $list( $d['needs'] ) . ( ! empty( $d['needs_other'] ) ? ' (Other: ' . $d['needs_other'] . ')' : '' );

		return array(
			'Organization Name'             => $d['organization_name'],
			'Organization Type'             => $d['organization_type'],
			'Ministry / Group Type'         => $ministry,
			'Audience Focus'                => $d['audience_focus'],
			'Primary Contact'               => $d['contact_name'],
			'Title / Role'                  => $d['contact_title'],
			'Email'                         => $d['email'],
			'Phone'                         => $d['phone'],
			'The Matters of the Heart'      => ! empty( $d['core_program'] ) ? 'Yes — ' . $d['matters_format'] : '',
			'CARE Next Youth'               => ! empty( $d['care_next'] ) ? 'Yes' . ( $d['care_next_focus'] ? ' — ' . $list( $d['care_next_focus'] ) : '' ) : '',
			'Speaking Engagement Audience'  => $list( $d['speaking_audience'] ),
			'Add-On Services'               => $list( $d['addons'] ),
			'CARE Law School'               => $list( $d['law_courses'] ),
			'Group Size'                    => $d['group_size'],
			'Preferred Format'              => $d['preferred_format'],
			'Preferred Start'               => $d['start_timing'] . ( ! empty( $d['start_date'] ) ? ' (target date: ' . $d['start_date'] . ')' : '' ),
			'Needs & Goals'                 => $needs,
			'Additional Notes'              => $d['notes'],
			'Signature Date'                => $d['signature_date'],
			'Signature File'                => ! empty( $d['signature_file'] ) || ! empty( $d['signature_url'] ) ? 'Signature attached' : '',
		);
	}

	public function admin_columns( $columns ) {
		return array(
			'cb'             => $columns['cb'],
			'title'          => 'Organization',
			'care_if_contact' => 'Contact',
			'care_if_email'  => 'Email',
			'date'           => $columns['date'],
		);
	}

	public function admin_column_content( $column, $post_id ) {
		if ( 'care_if_contact' === $column ) {
			echo esc_html( get_post_meta( $post_id, '_care_if_contact', true ) );
		} elseif ( 'care_if_email' === $column ) {
			$email = get_post_meta( $post_id, '_care_if_email', true );
			if ( $email ) {
				printf( '<a href="mailto:%1$s">%1$s</a>', esc_attr( $email ) );
			}
		}
	}

	public function render_meta_box( $post ) {
		$d = get_post_meta( $post->ID, '_care_if_data', true );
		if ( ! is_array( $d ) ) {
			echo '<p>No data found.</p>';
			return;
		}
		echo '<table class="form-table" role="presentation"><tbody>';
		foreach ( $this->summary_rows( $d ) as $label => $value ) {
			if ( 'Signature File' === $label ) {
				$url  = wp_nonce_url( add_query_arg( array( 'action' => 'lcf_download_intake_signature', 'post_id' => (int) $post->ID ), admin_url( 'admin-post.php' ) ), 'lcf_intake_signature_' . (int) $post->ID );
				$cell = $value ? '<a href="' . esc_url( $url ) . '">Download signature (admin only)</a>' : '—';
			} elseif ( 'Email' === $label && $value ) {
				$cell = '<a href="mailto:' . esc_attr( $value ) . '">' . esc_html( $value ) . '</a>';
			} else {
				$cell = wp_kses_post( wpautop( esc_html( '' === $value ? '—' : $value ) ) );
			}
			printf( '<tr><th scope="row">%s</th><td>%s</td></tr>', esc_html( $label ), $cell ); // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</tbody></table>';
	}

	/** Remove an intake signature when its saved record is permanently deleted. */
	public function delete_signature( $post_id ) {
		if ( self::CPT !== get_post_type( $post_id ) ) {
			return;
		}
		$data = get_post_meta( $post_id, '_care_if_data', true );
		$path = is_array( $data ) && ! empty( $data['signature_file'] ) && is_string( $data['signature_file'] ) ? realpath( $data['signature_file'] ) : false;
		$uploads = wp_upload_dir();
		$base    = realpath( trailingslashit( $uploads['basedir'] ) . 'lakecare-intake' );
		if ( $path && $base && 0 === strpos( wp_normalize_path( $path ), trailingslashit( wp_normalize_path( $base ) ) ) && is_file( $path ) ) {
			wp_delete_file( $path );
		}
	}

	/** Stream a signature only to an authorized administrator; never expose the uploads URL. */
	public function download_signature() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to access this file.', 'lakecare-forms' ), '', array( 'response' => 403 ) );
		}
		$post_id = isset( $_GET['post_id'] ) && is_scalar( $_GET['post_id'] ) ? absint( wp_unslash( (string) $_GET['post_id'] ) ) : 0;
		check_admin_referer( 'lcf_intake_signature_' . $post_id );
		if ( ! $post_id || self::CPT !== get_post_type( $post_id ) ) {
			wp_die( esc_html__( 'The requested file is unavailable.', 'lakecare-forms' ), '', array( 'response' => 404 ) );
		}
		$data = get_post_meta( $post_id, '_care_if_data', true );
		$path = is_array( $data ) && ! empty( $data['signature_file'] ) && is_string( $data['signature_file'] ) ? $data['signature_file'] : '';
		$uploads = wp_upload_dir();
		$base    = realpath( trailingslashit( $uploads['basedir'] ) . 'lakecare-intake' );
		$file    = $path ? realpath( $path ) : false;
		$base    = $base ? trailingslashit( wp_normalize_path( $base ) ) : '';
		$file    = $file ? wp_normalize_path( $file ) : '';
		if ( ! $base || ! $file || 0 !== strpos( $file, $base ) || ! is_file( $file ) || ! is_readable( $file ) ) {
			wp_die( esc_html__( 'The requested file is unavailable.', 'lakecare-forms' ), '', array( 'response' => 404 ) );
		}
		$filetype = wp_check_filetype( $file );
		$types    = array( 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'jpe' => 'image/jpeg', 'png' => 'image/png', 'pdf' => 'application/pdf' );
		$ext      = strtolower( (string) $filetype['ext'] );
		if ( ! isset( $types[ $ext ] ) ) {
			wp_die( esc_html__( 'The requested file type is not allowed.', 'lakecare-forms' ), '', array( 'response' => 415 ) );
		}
		nocache_headers();
		header( 'Content-Type: ' . $types[ $ext ] );
		header( 'Content-Disposition: attachment; filename="lakecare-signature-' . $post_id . '.' . $ext . '"' );
		header( 'X-Content-Type-Options: nosniff' );
		readfile( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_read_readfile
		exit;
	}

	public function sanitize_settings( $input ) {
		$input      = is_array( $input ) ? $input : array();
		$recipients = isset( $input['recipients'] ) && is_scalar( $input['recipients'] ) ? sanitize_text_field( (string) $input['recipients'] ) : '';
		$prefix     = isset( $input['subject_prefix'] ) && is_scalar( $input['subject_prefix'] ) ? sanitize_text_field( (string) $input['subject_prefix'] ) : '';
		$rate_limit = isset( $input['rate_limit'] ) && is_scalar( $input['rate_limit'] ) ? max( 0, (int) $input['rate_limit'] ) : 5;
		return array(
			'recipients'     => $recipients,
			'subject_prefix' => $prefix,
			'save_entries'   => isset( $input['save_entries'] ) && is_scalar( $input['save_entries'] ) && '1' === (string) $input['save_entries'] ? 1 : 0,
			'rate_limit'     => $rate_limit,
		);
	}

	public function render_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$s = $this->get_settings();
		?>
		<div class="wrap">
			<h1>Intake Form Settings</h1>
			<p>Place the form on any page with the shortcode <code>[care_intake_form]</code> (use an Elementor <em>Shortcode</em> widget).</p>
			<form method="post" action="options.php">
				<?php settings_fields( 'care_if_group' ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="care_if_recipients">Send intake forms to</label></th>
						<td>
							<input type="text" id="care_if_recipients" class="regular-text" name="<?php echo esc_attr( self::OPTION ); ?>[recipients]" value="<?php echo esc_attr( $s['recipients'] ); ?>">
							<p class="description">One or more email addresses, separated by commas.</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="care_if_prefix">Email subject prefix</label></th>
						<td><input type="text" id="care_if_prefix" class="regular-text" name="<?php echo esc_attr( self::OPTION ); ?>[subject_prefix]" value="<?php echo esc_attr( $s['subject_prefix'] ); ?>"></td>
					</tr>
					<tr>
						<th scope="row">Save submissions</th>
						<td>
							<label>
								<input type="checkbox" name="<?php echo esc_attr( self::OPTION ); ?>[save_entries]" value="1" <?php checked( 1, (int) $s['save_entries'] ); ?>>
								Keep a copy of each intake form in the WordPress admin (Intake Forms)
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="care_if_rate">Rate limit</label></th>
						<td>
							<input type="number" min="0" id="care_if_rate" class="small-text" name="<?php echo esc_attr( self::OPTION ); ?>[rate_limit]" value="<?php echo esc_attr( (int) $s['rate_limit'] ); ?>">
							<p class="description">Max submissions per visitor IP per hour. Use 0 to disable.</p>
						</td>
					</tr>
				</table>
				<?php submit_button(); ?>
			</form>
		</div>
		<?php
	}

}

return 'LCF_Intake_Form';
