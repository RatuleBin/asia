<?php
/**
 * Contact / inquiry form.
 * Shortcode [care_contact_form]  |  AJAX action care_submit_custom_inquiry
 * Saved under LakeCare Forms → Inquiries.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class LCF_Contact_Form extends LCF_Form {

	const ACTION = 'care_submit_custom_inquiry';
	const CPT    = 'care_inquiry';
	const OPTION = 'care_cf_settings';

	protected function config() {
		return array(
			'id'             => 'contact',
			'label'          => 'Contact Form',
			'file'           => __FILE__,
			'shortcode'      => 'care_contact_form',
			'page_slug'      => 'contact-us',
			'action'         => self::ACTION,
			'cpt'            => self::CPT,
			'option'         => self::OPTION,
			'settings_slug'  => 'care-cf-settings',
			'settings_group' => 'care_cf_group',
			'rate_prefix'    => 'care_cf_rl_',
			'js_object'      => 'CareContactForm',
			'asset_handle'   => 'care-cf',
			'cpt_labels'     => array(
				'name'      => 'Inquiries',
				'singular'  => 'Inquiry',
				'not_found' => 'No inquiries yet.',
			),
		);
	}


	protected function default_settings() {
		return array(
			'recipients'     => get_option( 'admin_email' ),
			'subject_prefix' => '[LakeCare Inquiry]',
			'save_entries'   => 1,
			'send_confirmation' => 1,
			'rate_limit'     => 5, // Max submissions per IP per hour. 0 disables.
			'types'          => $this->default_types(),
			'default_type'   => 'General Inquiry',
			'contact_url'    => '',
		);
	}

	protected function localize_data() {
		return array(
			'ajaxUrl'     => admin_url( 'admin-ajax.php' ),
			'action'      => self::ACTION,
			'defaultType' => $this->default_inquiry_type(),
		);
	}

	protected function render_template() {
		$types      = $this->inquiry_types();
		$selected   = $this->default_inquiry_type();
		$form_nonce = wp_create_nonce( self::ACTION );
		include $this->path( 'templates/form.php' );
	}

	/** Read scalar request values only, so malformed array payloads fail validation cleanly. */
	private function posted_text( $key, $multiline = false ) {
		if ( ! isset( $_POST[ $key ] ) || ! is_scalar( $_POST[ $key ] ) ) {
			return '';
		}
		$value = wp_unslash( (string) $_POST[ $key ] );
		return $multiline ? sanitize_textarea_field( $value ) : sanitize_text_field( $value );
	}

	/**
	 * Built-in topics, used until the admin saves their own list.
	 */
	public function default_types() {
		return array(
			array( 'value' => 'General Inquiry', 'label' => 'General inquiry' ),
			array( 'value' => 'Program Partnership', 'label' => 'Program partnership' ),
			array( 'value' => 'Existing Partner Access', 'label' => 'Existing partner access' ),
			array( 'value' => 'Request a Workshop', 'label' => 'Workshop request' ),
			array( 'value' => 'Matters of the Heart - Individual', 'label' => 'Matters of the Heart: individual' ),
			array( 'value' => 'Matters of the Heart', 'label' => 'Matters of the Heart' ),
			array( 'value' => 'Free Course Access - The Matter at Hand', 'label' => 'Free course access: The Matter at Hand' ),
			array( 'value' => 'Booking Request', 'label' => 'Booking request' ),
			array( 'value' => 'Media and Press Inquiry', 'label' => 'Media and press inquiry' ),
			array( 'value' => 'Media General Inquiry', 'label' => 'General media inquiry' ),
			array( 'value' => 'Creative Collaboration', 'label' => 'Creative collaboration' ),
			array( 'value' => 'Production Partnership', 'label' => 'Production partnership' ),
			array( 'value' => 'Story Submission', 'label' => 'Story submission' ),
			array( 'value' => 'Individual Service Inquiry', 'label' => 'Individual service inquiry' ),
			array( 'value' => 'Personal Development', 'label' => 'Personal development' ),
			array( 'value' => 'Professional Development', 'label' => 'Professional development' ),
			array( 'value' => 'Workshop Request', 'label' => 'Workshop request' ),
			array( 'value' => 'CareFirst Academy', 'label' => 'CareFirst Academy support' ),
		);
	}

	/**
	 * Allowed inquiry types: saved value => dropdown label.
	 * Managed under Inquiries → Settings. Still filterable via 'care_cf_inquiry_types'.
	 */
	public function inquiry_types() {
		$settings = $this->get_settings();
		$rows     = ( ! empty( $settings['types'] ) && is_array( $settings['types'] ) ) ? $settings['types'] : array();
		$types    = array();
		$retired_terms = array( 'the care project', 'sustainability in life', 'personal development', 'professional development' );
		foreach ( $rows as $row ) {
			if ( is_array( $row ) && isset( $row['value'], $row['label'] ) && is_scalar( $row['value'] ) && is_scalar( $row['label'] ) ) {
				$value = $this->truncate( sanitize_text_field( (string) $row['value'] ), 120 );
				$label = $this->truncate( sanitize_text_field( (string) $row['label'] ), 120 );
				$legacy = strtolower( $value . ' ' . $label );
				foreach ( $retired_terms as $term ) {
					if ( false !== strpos( $legacy, $term ) ) {
						continue 2;
					}
				}
				if ( '' !== $value && '' !== $label ) {
					$types[ $value ] = $label;
				}
			}
		}
		foreach ( $this->default_types() as $row ) {
			if ( ! isset( $types[ $row['value'] ] ) ) {
				$types[ $row['value'] ] = $row['label'];
			}
		}
		return apply_filters( 'care_cf_inquiry_types', $types );
	}

	public function default_inquiry_type() {
		$settings = $this->get_settings();
		$types    = $this->inquiry_types();
		if ( ! empty( $settings['default_type'] ) && isset( $types[ $settings['default_type'] ] ) ) {
			return $settings['default_type'];
		}
		$keys = array_keys( $types );
		return $keys ? (string) $keys[0] : '';
	}

	public function handle_submission() {
		$settings = $this->get_settings();
		$nonce = isset( $_POST['lcf_nonce'] ) && is_scalar( $_POST['lcf_nonce'] ) ? sanitize_text_field( wp_unslash( (string) $_POST['lcf_nonce'] ) ) : '';
		if ( ! wp_verify_nonce( $nonce, self::ACTION ) ) {
			wp_send_json_error( array( 'message' => 'This form has expired. Please reload the page and try again.' ), 403 );
		}

		// Honeypot: pretend success so bots learn nothing.
		if ( isset( $_POST['website_hp'] ) && is_scalar( $_POST['website_hp'] ) && '' !== (string) wp_unslash( $_POST['website_hp'] ) ) {
			wp_send_json_success( array( 'message' => $this->success_message() ) );
		}

		if ( $this->is_rate_limited( (int) $settings['rate_limit'] ) ) {
			wp_send_json_error(
				array( 'message' => 'You have sent several messages recently. Please try again later.' ),
				429
			);
		}

		$name    = $this->posted_text( 'full_name' );
		$org     = $this->posted_text( 'organization_name' );
		$email   = sanitize_email( $this->posted_text( 'email_address' ) );
		$phone   = $this->posted_text( 'phone_number' );
		$type         = $this->posted_text( 'inquiry_type' );
		$program      = $this->truncate( $this->posted_text( 'program_interest' ), 200 );
		$workshop     = $this->truncate( $this->posted_text( 'workshop_topic' ), 200 );
		$participants = $this->truncate( $this->posted_text( 'estimated_participants' ), 80 );
		$timeline     = $this->truncate( $this->posted_text( 'preferred_timeline' ), 200 );
		$goals        = $this->truncate( $this->posted_text( 'partnership_goals', true ), 3000 );
		$message      = $this->posted_text( 'message', true );

		// Length caps.
		$name    = $this->truncate( $name, 150 );
		$org     = $this->truncate( $org, 200 );
		$phone   = $this->truncate( $phone, 40 );
		$message = $this->truncate( $message, 5000 );

		$types = $this->inquiry_types();

		if ( '' === $name || '' === $message || ! is_email( $email ) ) {
			wp_send_json_error( array( 'message' => 'Please complete all required fields and enter a valid email address.' ), 422 );
		}
		if ( ! isset( $types[ $type ] ) ) {
			wp_send_json_error( array( 'message' => 'Please choose a valid topic.' ), 422 );
		}

		$this->bump_rate_limit();

		$saved  = false;
		$mailed = false;

		// 1. Save to the database.
		if ( ! empty( $settings['save_entries'] ) ) {
			$post_id = wp_insert_post(
				wp_slash(
					array(
						'post_type'   => self::CPT,
						'post_status' => 'publish',
						'post_title'  => sprintf( '%s — %s', $name, $types[ $type ] ),
						'meta_input'  => array(
							'_care_name'    => $name,
							'_care_org'     => $org,
							'_care_email'   => $email,
							'_care_phone'   => $phone,
							'_care_type'          => $type,
							'_care_program'       => $program,
							'_care_workshop'      => $workshop,
							'_care_participants'  => $participants,
							'_care_timeline'      => $timeline,
							'_care_goals'         => $goals,
							'_care_message'       => $message,
						),
					)
				),
				true
			);
			$saved = ! is_wp_error( $post_id ) && $post_id > 0;
		}

		// 2. Email the team.
		$recipients = $this->recipients( $settings['recipients'] );

		$subject = trim( sprintf( '%s %s – %s', $settings['subject_prefix'], $types[ $type ], $name ) );
		$body    = implode(
			"\n",
			array(
				'New inquiry from the website contact form',
				'',
				'Topic:        ' . $types[ $type ],
				'Name:         ' . $name,
				'Organization: ' . ( $org ? $org : '—' ),
				'Email:        ' . $email,
				'Phone:        ' . ( $phone ? $phone : '—' ),
				'Program interest: ' . ( $program ? $program : '—' ),
				'Workshop topic: ' . ( $workshop ? $workshop : '—' ),
				'Estimated participants: ' . ( $participants ? $participants : '—' ),
				'Preferred timeline: ' . ( $timeline ? $timeline : '—' ),
				'Partnership goals: ' . ( $goals ? $goals : '—' ),
				'',
				'Message:',
				$message,
			)
		);
		$headers = array(
			'Content-Type: text/plain; charset=UTF-8',
			'Reply-To: ' . $name . ' <' . $email . '>',
		);

		$mailed = wp_mail( $recipients, $subject, $body, $headers );

		if ( ! $saved && ! $mailed ) {
			wp_send_json_error( array( 'message' => 'We couldn’t send your message. Please try again.' ), 500 );
		}

		if ( ! empty( $settings['send_confirmation'] ) ) {
			$confirmation_subject = __( 'We received your LakeCare inquiry', 'lakecare-forms' );
			$confirmation_body    = sprintf(
				__( "Hello %1$s,\n\nLakeCare has received your inquiry about %2$s. This message confirms receipt only; it does not confirm an appointment, enrollment, licensing, or service availability. Our team will review your message and follow up using the contact information you provided.\n\nPlease do not reply with sensitive personal information.\n\nLakeCare", 'lakecare-forms' ),
				$name,
				$types[ $type ]
			);
			wp_mail( $email, $confirmation_subject, $confirmation_body, array( 'Content-Type: text/plain; charset=UTF-8' ) );
		}

		wp_send_json_success( array( 'message' => $this->success_message() ) );
	}

	private function success_message() {
		return 'Thank you! Your inquiry has been sent successfully.';
	}

	public function admin_columns( $columns ) {
		return array(
			'cb'            => $columns['cb'],
			'title'         => 'Inquiry',
			'care_type'     => 'Topic',
			'care_email'    => 'Email',
			'care_org'      => 'Organization',
			'date'          => $columns['date'],
		);
	}

	public function admin_column_content( $column, $post_id ) {
		switch ( $column ) {
			case 'care_type':
				$type  = get_post_meta( $post_id, '_care_type', true );
				$types = $this->inquiry_types();
				echo esc_html( isset( $types[ $type ] ) ? $types[ $type ] : $type );
				break;
			case 'care_email':
				$email = get_post_meta( $post_id, '_care_email', true );
				if ( $email ) {
					printf( '<a href="mailto:%1$s">%1$s</a>', esc_attr( $email ) );
				}
				break;
			case 'care_org':
				echo esc_html( get_post_meta( $post_id, '_care_org', true ) );
				break;
		}
	}

	public function render_meta_box( $post ) {
		$types = $this->inquiry_types();
		$type  = get_post_meta( $post->ID, '_care_type', true );
		$email = get_post_meta( $post->ID, '_care_email', true );
		$rows  = array(
			'Topic'        => isset( $types[ $type ] ) ? $types[ $type ] : $type,
			'Name'         => get_post_meta( $post->ID, '_care_name', true ),
			'Organization' => get_post_meta( $post->ID, '_care_org', true ),
			'Phone'        => get_post_meta( $post->ID, '_care_phone', true ),
			'Program Interest' => get_post_meta( $post->ID, '_care_program', true ),
			'Workshop Topic' => get_post_meta( $post->ID, '_care_workshop', true ),
			'Estimated Participants' => get_post_meta( $post->ID, '_care_participants', true ),
			'Preferred Timeline' => get_post_meta( $post->ID, '_care_timeline', true ),
			'Partnership Goals' => get_post_meta( $post->ID, '_care_goals', true ),
		);
		echo '<table class="form-table" role="presentation"><tbody>';
		foreach ( $rows as $label => $value ) {
			printf( '<tr><th scope="row">%s</th><td>%s</td></tr>', esc_html( $label ), esc_html( $value ? $value : '—' ) );
		}
		printf(
			'<tr><th scope="row">Email</th><td>%s</td></tr>',
			$email ? '<a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>' : '—'
		);
		printf(
			'<tr><th scope="row">Message</th><td>%s</td></tr>',
			wp_kses_post( wpautop( esc_html( get_post_meta( $post->ID, '_care_message', true ) ) ) )
		);
		echo '</tbody></table>';
	}

	public function sanitize_settings( $input ) {
		$input = is_array( $input ) ? $input : array();

		// Topics.
		$rows          = ( isset( $input['types'] ) && is_array( $input['types'] ) ) ? $input['types'] : array();
		$default_index = isset( $input['default_index'] ) && is_scalar( $input['default_index'] ) ? (int) $input['default_index'] : 0;
		$types         = array();
		$seen          = array();
		$default       = '';

		foreach ( $rows as $i => $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			if ( count( $types ) >= 30 ) {
				break;
			}
			$label = isset( $row['label'] ) && is_scalar( $row['label'] ) ? trim( sanitize_text_field( (string) $row['label'] ) ) : '';
			if ( '' === $label ) {
				continue;
			}
			$value = isset( $row['value'] ) && is_scalar( $row['value'] ) ? trim( sanitize_text_field( (string) $row['value'] ) ) : '';
			if ( '' === $value ) {
				$value = $label;
			}
			$label = $this->truncate( $label, 120 );
			$value = $this->truncate( $value, 120 );
			if ( isset( $seen[ $value ] ) ) {
				continue;
			}
			$seen[ $value ] = true;
			$types[]        = array( 'label' => $label, 'value' => $value );
			if ( (int) $i === $default_index ) {
				$default = $value;
			}
		}

		if ( empty( $types ) ) {
			$types   = $this->default_types();
			$default = 'General Inquiry';
		}
		if ( '' === $default ) {
			$default = $types[0]['value'];
		}

		$recipients = isset( $input['recipients'] ) && is_scalar( $input['recipients'] ) ? sanitize_text_field( (string) $input['recipients'] ) : '';
		$prefix     = isset( $input['subject_prefix'] ) && is_scalar( $input['subject_prefix'] ) ? sanitize_text_field( (string) $input['subject_prefix'] ) : '';
		$contact    = isset( $input['contact_url'] ) && is_scalar( $input['contact_url'] ) ? esc_url_raw( trim( (string) $input['contact_url'] ) ) : '';
		return array(
			'recipients'     => $recipients,
			'subject_prefix' => $prefix,
			'save_entries'   => isset( $input['save_entries'] ) && is_scalar( $input['save_entries'] ) && '1' === (string) $input['save_entries'] ? 1 : 0,
			'send_confirmation' => isset( $input['send_confirmation'] ) && is_scalar( $input['send_confirmation'] ) && '1' === (string) $input['send_confirmation'] ? 1 : 0,
			'rate_limit'     => isset( $input['rate_limit'] ) && is_scalar( $input['rate_limit'] ) ? max( 0, (int) $input['rate_limit'] ) : 5,
			'types'          => $types,
			'default_type'   => $default,
			'contact_url'    => $contact,
		);
	}

	/**
	 * One editable topic row (also used for the "add topic" template).
	 */
	private function type_row_html( $i, $label, $value, $checked ) {
		$name = self::OPTION;
		?>
		<div class="care-type-row">
			<label class="care-type-default" title="Preselected in the dropdown">
				<input type="radio" class="ct-default" name="<?php echo esc_attr( $name ); ?>[default_index]" value="<?php echo (int) $i; ?>" <?php checked( (bool) $checked ); ?>> Default
			</label>
			<input type="text" class="ct-label" name="<?php echo esc_attr( $name ); ?>[types][<?php echo (int) $i; ?>][label]" value="<?php echo esc_attr( $label ); ?>" placeholder="Dropdown label, e.g. Workshop request">
			<input type="text" class="ct-value" name="<?php echo esc_attr( $name ); ?>[types][<?php echo (int) $i; ?>][value]" value="<?php echo esc_attr( $value ); ?>" placeholder="Saved value (optional)">
			<button type="button" class="button ct-up" aria-label="Move up">↑</button>
			<button type="button" class="button ct-down" aria-label="Move down">↓</button>
			<button type="button" class="button ct-remove" aria-label="Remove topic">Remove</button>
			<div class="ct-url-wrap">
				<input type="text" class="ct-url" readonly aria-label="Direct link to this topic" onfocus="this.select()">
				<button type="button" class="button ct-copy">Copy link</button>
			</div>
		</div>
		<?php
	}

	public function render_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$s = $this->get_settings();
		?>
		<div class="wrap">
			<h1>Contact Form Settings</h1>
			<p>Place the form on any page with the shortcode <code>[care_contact_form]</code> (use an Elementor <em>Shortcode</em> widget).</p>
			<form method="post" action="options.php">
				<?php settings_fields( 'care_cf_group' ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="care_recipients">Send inquiries to</label></th>
						<td>
							<input type="text" id="care_recipients" class="regular-text" name="<?php echo esc_attr( self::OPTION ); ?>[recipients]" value="<?php echo esc_attr( $s['recipients'] ); ?>">
							<p class="description">One or more email addresses, separated by commas.</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="care_prefix">Email subject prefix</label></th>
						<td><input type="text" id="care_prefix" class="regular-text" name="<?php echo esc_attr( self::OPTION ); ?>[subject_prefix]" value="<?php echo esc_attr( $s['subject_prefix'] ); ?>"></td>
					</tr>
					<tr>
						<th scope="row">Save submissions</th>
						<td>
							<label>
								<input type="checkbox" name="<?php echo esc_attr( self::OPTION ); ?>[save_entries]" value="1" <?php checked( 1, (int) $s['save_entries'] ); ?>>
								Keep a copy of each inquiry in the WordPress admin (Inquiries)
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row">Visitor confirmation</th>
						<td><label><input type="checkbox" name="<?php echo esc_attr( self::OPTION ); ?>[send_confirmation]" value="1" <?php checked( 1, (int) $s['send_confirmation'] ); ?>> Email a receipt to the visitor after a successful inquiry</label></td>
					</tr>
					<tr>
						<th scope="row"><label for="care_rate">Rate limit</label></th>
						<td>
							<input type="number" min="0" id="care_rate" class="small-text" name="<?php echo esc_attr( self::OPTION ); ?>[rate_limit]" value="<?php echo esc_attr( (int) $s['rate_limit'] ); ?>">
							<p class="description">Max submissions per visitor IP per hour. Use 0 to disable.</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="care_contact_url">Contact page URL</label></th>
						<td>
							<input type="url" id="care_contact_url" class="regular-text" name="<?php echo esc_attr( self::OPTION ); ?>[contact_url]" value="<?php echo esc_attr( $s['contact_url'] ); ?>" placeholder="<?php echo esc_attr( home_url( '/contact-us/' ) ); ?>">
							<p class="description">The page where you placed <code>[care_contact_form]</code>. Used to build the direct topic links below.</p>
						</td>
					</tr>
					<tr>
						<th scope="row">Form topics<br><span class="description" style="font-weight:400">“What can we help with?”</span></th>
						<td>
							<?php $default_type = $this->default_inquiry_type(); ?>
							<div id="care-types-list">
								<?php
								foreach ( array_values( $s['types'] ) as $i => $row ) {
									$this->type_row_html( $i, $row['label'], $row['value'], $row['value'] === $default_type );
								}
								?>
							</div>
							<p><button type="button" class="button" id="care-type-add">+ Add topic</button></p>
							<p class="description">
								<strong>Dropdown label</strong> is what visitors see. <strong>Saved value</strong> is what is written into emails and saved inquiries (leave blank to use the label).
								It is also what the <code>?inquiry_type=</code> URL parameter matches. Choose <strong>Default</strong> for the option preselected on load.
							</p>
							<template id="care-type-template"><?php $this->type_row_html( 0, '', '', false ); ?></template>
							<style>
								.care-type-row{display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin-bottom:8px}
								.care-type-row .ct-label{width:260px}
								.care-type-row .ct-value{width:220px}
								.care-type-default{min-width:70px}
								.ct-url-wrap{flex:1 1 100%;display:flex;gap:8px;align-items:center;padding-left:78px}
								.ct-url{flex:1;max-width:560px;color:#50575e;background:#f6f7f7}
							</style>
							<script>
							(function () {
								var OPT  = <?php echo wp_json_encode( self::OPTION ); ?>;
								var FALLBACK_BASE = <?php echo wp_json_encode( home_url( '/contact-us/' ) ); ?>;
								var list = document.getElementById('care-types-list');
								var tpl  = document.getElementById('care-type-template');
								var baseInput = document.getElementById('care_contact_url');
								var form = list.closest('form');

								function buildUrl(row) {
									var v = row.querySelector('.ct-value').value.trim() || row.querySelector('.ct-label').value.trim();
									if (!v) return '';
									var base = (baseInput.value.trim() || FALLBACK_BASE).split('#')[0];
									return base + (base.indexOf('?') === -1 ? '?' : '&') + 'inquiry_type=' + encodeURIComponent(v) + '#care-contact-form';
								}

								function refreshUrls() {
									list.querySelectorAll('.care-type-row').forEach(function (row) {
										row.querySelector('.ct-url').value = buildUrl(row);
									});
								}

								function reindex() {
									var rows = list.querySelectorAll('.care-type-row');
									rows.forEach(function (row, i) {
										row.querySelector('.ct-label').name = OPT + '[types][' + i + '][label]';
										row.querySelector('.ct-value').name = OPT + '[types][' + i + '][value]';
										row.querySelector('.ct-default').value = i;
									});
									if (rows.length && !list.querySelector('.ct-default:checked')) {
										rows[0].querySelector('.ct-default').checked = true;
									}
									refreshUrls();
								}

								function copyText(btn, input) {
									function done() {
										var old = btn.textContent;
										btn.textContent = 'Copied!';
										setTimeout(function () { btn.textContent = old; }, 1500);
									}
									if (navigator.clipboard && navigator.clipboard.writeText) {
										navigator.clipboard.writeText(input.value).then(done);
									} else {
										input.select();
										document.execCommand('copy');
										done();
									}
								}

								document.getElementById('care-type-add').addEventListener('click', function () {
									list.appendChild(tpl.content.cloneNode(true));
									reindex();
									var rows = list.querySelectorAll('.care-type-row');
									rows[rows.length - 1].querySelector('.ct-label').focus();
								});

								list.addEventListener('click', function (e) {
									var row = e.target.closest('.care-type-row');
									if (!row) return;
									if (e.target.classList.contains('ct-copy')) {
										copyText(e.target, row.querySelector('.ct-url'));
										return;
									}
									if (e.target.classList.contains('ct-remove')) {
										if (list.querySelectorAll('.care-type-row').length > 1) { row.remove(); }
									} else if (e.target.classList.contains('ct-up') && row.previousElementSibling) {
										list.insertBefore(row, row.previousElementSibling);
									} else if (e.target.classList.contains('ct-down') && row.nextElementSibling) {
										list.insertBefore(row.nextElementSibling, row);
									} else {
										return;
									}
									reindex();
								});

								list.addEventListener('input', refreshUrls);
								baseInput.addEventListener('input', refreshUrls);
								form.addEventListener('submit', reindex);
								reindex();
							})();
							</script>
						</td>
					</tr>
				</table>
				<?php submit_button(); ?>
			</form>
		</div>
		<?php
	}

}

return 'LCF_Contact_Form';
