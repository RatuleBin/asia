<?php
/**
 * Native WordPress REST API endpoints for the Blueprint Quote Form and Coming-Soon Waitlist.
 *
 * Routes:
 *  - GET  /wp-json/dcs/v1/nonce     (Fresh anti-CSRF token for cached pages)
 *  - POST /wp-json/dcs/v1/quote     (Multipart quote request + up to 8 blueprint uploads)
 *  - POST /wp-json/dcs/v1/waitlist  (Early-access waitlist signup)
 *
 * @package Denson_Construction
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register custom REST routes.
 */
function dcs_register_rest_routes() {
	register_rest_route(
		'dcs/v1',
		'/nonce',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'dcs_rest_get_nonce',
			'permission_callback' => '__return_true',
		)
	);

	register_rest_route(
		'dcs/v1',
		'/quote',
		array(
			'methods'             => WP_REST_Server::CREATABLE,
			'callback'            => 'dcs_rest_submit_quote',
			'permission_callback' => '__return_true',
		)
	);

	register_rest_route(
		'dcs/v1',
		'/waitlist',
		array(
			'methods'             => WP_REST_Server::CREATABLE,
			'callback'            => 'dcs_rest_submit_waitlist',
			'permission_callback' => '__return_true',
		)
	);
}
add_action( 'rest_api_init', 'dcs_register_rest_routes' );

/**
 * Return a fresh uncached public form nonce.
 *
 * @return WP_REST_Response
 */
function dcs_rest_get_nonce() {
	$response = new WP_REST_Response(
		array(
			'nonce' => wp_create_nonce( 'dcs_public_form' ),
		),
		200
	);
	$response->header( 'Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0' );
	return $response;
}

/**
 * Verify custom public form nonce header/field.
 *
 * @param WP_REST_Request $request Request instance.
 * @return bool
 */
function dcs_verify_public_nonce( WP_REST_Request $request ) {
	$token = $request->get_header( 'x-dcs-nonce' );
	if ( empty( $token ) ) {
		$token = $request->get_param( '_dcs_nonce' );
	}
	if ( ! is_string( $token ) || '' === $token ) {
		return false;
	}
	return false !== wp_verify_nonce( sanitize_text_field( $token ), 'dcs_public_form' );
}

/**
 * Simple transient-based per-IP rate limiter to prevent spam bursts.
 *
 * @param string $bucket Bucket name (e.g. 'quote', 'waitlist').
 * @param int    $limit  Max submissions per window.
 * @param int    $window Window in seconds.
 * @return bool True if allowed, false if rate-limited.
 */
function dcs_check_rate_limit( $bucket, $limit = 10, $window = 3600 ) {
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$key = 'dcs_rl_' . sanitize_key( $bucket ) . '_' . md5( $ip );
	$hit = (int) get_transient( $key );
	if ( $hit >= $limit ) {
		return false;
	}
	set_transient( $key, $hit + 1, $window );
	return true;
}

/**
 * Ensure the protected blueprint storage directory exists with access guards.
 *
 * @return string|WP_Error Absolute directory path or error.
 */
function dcs_get_blueprint_dir() {
	$uploads = wp_upload_dir();
	if ( ! empty( $uploads['error'] ) ) {
		return new WP_Error( 'dcs_upload_dir', $uploads['error'], array( 'status' => 500 ) );
	}
	$dir = trailingslashit( $uploads['basedir'] ) . 'dcs-blueprints';
	if ( ! is_dir( $dir ) && ! wp_mkdir_p( $dir ) ) {
		return new WP_Error( 'dcs_upload_mkdir', __( 'Could not initialize blueprint storage directory.', 'denson-construction' ), array( 'status' => 500 ) );
	}

	$index_file = $dir . '/index.php';
	if ( ! file_exists( $index_file ) ) {
		file_put_contents( $index_file, "<?php\n// Silence is golden.\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
	}

	$htaccess = $dir . '/.htaccess';
	if ( ! file_exists( $htaccess ) ) {
		$rules = "Options -Indexes\n<IfModule mod_authz_core.c>\nRequire all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\nOrder allow,deny\nDeny from all\n</IfModule>\n";
		file_put_contents( $htaccess, $rules ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
	}

	return $dir;
}

/**
 * Normalize PHP $_FILES multi-upload array into a flat list of file records.
 *
 * @param array<string, mixed> $file_bag Entry from $request->get_file_params().
 * @return array<int, array<string, mixed>>
 */
function dcs_normalize_uploaded_files( $file_bag ) {
	if ( empty( $file_bag ) || ! is_array( $file_bag ) || ! isset( $file_bag['name'] ) ) {
		return array();
	}
	$list = array();
	if ( is_array( $file_bag['name'] ) ) {
		$count = count( $file_bag['name'] );
		for ( $i = 0; $i < $count; $i++ ) {
			if ( ! is_scalar( $file_bag['name'][ $i ] ?? null ) ) {
				continue;
			}
			if ( UPLOAD_ERR_NO_FILE === (int) ( $file_bag['error'][ $i ] ?? UPLOAD_ERR_NO_FILE ) ) {
				continue;
			}
			$list[] = array(
				'name'     => (string) ( $file_bag['name'][ $i ] ?? '' ),
				'type'     => (string) ( $file_bag['type'][ $i ] ?? '' ),
				'tmp_name' => (string) ( $file_bag['tmp_name'][ $i ] ?? '' ),
				'error'    => (int) ( $file_bag['error'][ $i ] ?? 0 ),
				'size'     => (int) ( $file_bag['size'][ $i ] ?? 0 ),
			);
		}
	} elseif ( UPLOAD_ERR_NO_FILE !== (int) ( $file_bag['error'] ?? UPLOAD_ERR_NO_FILE ) ) {
		$list[] = array(
			'name'     => (string) ( $file_bag['name'] ?? '' ),
			'type'     => (string) ( $file_bag['type'] ?? '' ),
			'tmp_name' => (string) ( $file_bag['tmp_name'] ?? '' ),
			'error'    => (int) ( $file_bag['error'] ?? 0 ),
			'size'     => (int) ( $file_bag['size'] ?? 0 ),
		);
	}
	return $list;
}

/** Remove only files created by an unsuccessful quote transaction. */
function dcs_cleanup_blueprint_files( $directory, $files ) {
	foreach ( $files as $file ) {
		$name = basename( $file['stored_name'] );
		wp_delete_file( trailingslashit( $directory ) . $name );
	}
}

/**
 * Process POST /wp-json/dcs/v1/quote.
 *
 * @param WP_REST_Request $request Incoming request.
 * @return WP_REST_Response|WP_Error
 */
function dcs_rest_submit_quote( WP_REST_Request $request ) {
	if ( ! dcs_verify_public_nonce( $request ) ) {
		return new WP_Error(
			'dcs_invalid_nonce',
			__( 'Security token expired. Please try submitting again.', 'denson-construction' ),
			array( 'status' => 403 )
		);
	}

	// Honeypot check: silently acknowledge bots without storing or emailing.
	$honeypot = trim( (string) $request->get_param( 'website' ) );
	if ( '' !== $honeypot ) {
		return new WP_REST_Response( array( 'ok' => true ), 200 );
	}

	if ( ! dcs_check_rate_limit( 'quote', 12, HOUR_IN_SECONDS ) ) {
		return new WP_Error(
			'dcs_rate_limited',
			__( 'Too many requests from your address. Please wait a bit or call (313) 288-8051.', 'denson-construction' ),
			array( 'status' => 429 )
		);
	}

	$name    = sanitize_text_field( (string) $request->get_param( 'name' ) );
	$company = sanitize_text_field( (string) $request->get_param( 'company' ) );
	$email   = sanitize_email( (string) $request->get_param( 'email' ) );
	$phone   = sanitize_text_field( (string) $request->get_param( 'phone' ) );
	$type    = sanitize_text_field( (string) $request->get_param( 'type' ) );
	$address = sanitize_text_field( (string) $request->get_param( 'address' ) );
	$message = sanitize_textarea_field( (string) $request->get_param( 'message' ) );

	if ( '' === $name || '' === $phone || ! is_email( $email ) ) {
		return new WP_Error(
			'dcs_validation_error',
			__( 'Please enter your name, a valid email address, and your phone number.', 'denson-construction' ),
			array( 'status' => 422 )
		);
	}

	$allowed_mimes = array(
		'pdf'  => 'application/pdf',
		'dwg'  => 'application/acad',
		'dxf'  => 'application/dxf',
		'jpg'  => 'image/jpeg',
		'jpeg' => 'image/jpeg',
		'png'  => 'image/png',
		'heic' => 'image/heic',
	);
	$max_files     = 8;
	$max_bytes     = 25 * 1024 * 1024;

	$file_params   = $request->get_file_params();
	$raw_files     = isset( $file_params['blueprints'] ) ? dcs_normalize_uploaded_files( $file_params['blueprints'] ) : array();

	if ( count( $raw_files ) > $max_files ) {
		return new WP_Error(
			'dcs_too_many_files',
			__( 'You can attach up to 8 files per request.', 'denson-construction' ),
			array( 'status' => 422 )
		);
	}

	$saved_files     = array();
	$mail_attach     = array();
	$attach_bytes    = 0;
	$max_mail_attach = 12 * 1024 * 1024; // Avoid blowing past standard SMTP attachment limits.

	if ( ! empty( $raw_files ) ) {
		$storage_dir = dcs_get_blueprint_dir();
		if ( is_wp_error( $storage_dir ) ) {
			return $storage_dir;
		}

		$validated_files = array();
		foreach ( $raw_files as $f ) {
			if ( UPLOAD_ERR_OK !== $f['error'] ) {
				return new WP_Error(
					'dcs_upload_error',
					__( 'One of your files failed to upload. Please check file size and try again.', 'denson-construction' ),
					array( 'status' => 422 )
				);
			}
			if ( $f['size'] <= 0 || $f['size'] > $max_bytes ) {
				return new WP_Error(
					'dcs_file_too_large',
					__( 'Each file must be 25 MB or smaller.', 'denson-construction' ),
					array( 'status' => 422 )
				);
			}

			$orig_name = sanitize_file_name( $f['name'] );
			$ext       = strtolower( pathinfo( $orig_name, PATHINFO_EXTENSION ) );
			if ( ! array_key_exists( $ext, $allowed_mimes ) ) {
				return new WP_Error(
					'dcs_invalid_file_type',
					__( 'Unsupported file type. Allowed formats: PDF, DWG, DXF, JPG, PNG, HEIC.', 'denson-construction' ),
					array( 'status' => 422 )
				);
			}

			// Verify magic bytes for standard image/PDF formats when finfo is available.
			$detected_mime = $allowed_mimes[ $ext ];
			if ( function_exists( 'finfo_open' ) && is_file( $f['tmp_name'] ) ) {
				$finfo = finfo_open( FILEINFO_MIME_TYPE );
				if ( $finfo ) {
					$real_mime = (string) finfo_file( $finfo, $f['tmp_name'] );
					finfo_close( $finfo );
					if ( 'pdf' === $ext && 'application/pdf' !== $real_mime ) {
						return new WP_Error( 'dcs_invalid_mime', __( 'Invalid PDF file detected.', 'denson-construction' ), array( 'status' => 422 ) );
					}
					if ( in_array( $ext, array( 'jpg', 'jpeg', 'png' ), true ) && 0 !== strpos( $real_mime, 'image/' ) ) {
						return new WP_Error( 'dcs_invalid_mime', __( 'Invalid image file detected.', 'denson-construction' ), array( 'status' => 422 ) );
					}
					if ( $real_mime ) {
						$detected_mime = $real_mime;
					}
				}
			}

			$f['detected_mime'] = $detected_mime;
			$validated_files[] = $f;
		}

		foreach ( $validated_files as $f ) {
			$orig_name = sanitize_file_name( $f['name'] );
			$ext = strtolower( pathinfo( $orig_name, PATHINFO_EXTENSION ) );
			$detected_mime = $f['detected_mime'];

			$stored_name = gmdate( 'Ymd-His' ) . '-' . wp_generate_password( 12, false, false ) . '.' . $ext;
			$dest        = trailingslashit( $storage_dir ) . $stored_name;

			$moved = is_uploaded_file( $f['tmp_name'] )
				? move_uploaded_file( $f['tmp_name'], $dest )
				: @rename( $f['tmp_name'], $dest ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged

			if ( ! $moved ) {
				dcs_cleanup_blueprint_files( $storage_dir, $saved_files );
				return new WP_Error(
					'dcs_file_store_failed',
					__( 'Could not save uploaded blueprint file.', 'denson-construction' ),
					array( 'status' => 500 )
				);
			}

			@chmod( $dest, 0640 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged

			$saved_files[] = array(
				'original_name' => $orig_name,
				'stored_name'   => $stored_name,
				'size'          => $f['size'],
				'mime'          => $detected_mime,
			);

			if ( ( $attach_bytes + $f['size'] ) <= $max_mail_attach ) {
				$mail_attach[] = $dest;
				$attach_bytes += $f['size'];
			}
		}
	}

	$post_title = $name . ( $type ? ' — ' . $type : '' );
	$post_id    = wp_insert_post(
		array(
			'post_type'   => 'dcs_quote',
			'post_status' => 'private',
			'post_title'  => $post_title,
		),
		true
	);

	if ( is_wp_error( $post_id ) ) {
		if ( ! empty( $saved_files ) ) {
			dcs_cleanup_blueprint_files( $storage_dir, $saved_files );
		}
		return new WP_Error(
			'dcs_save_failed',
			__( 'Could not record your request. Please try again or email estimates@dcsllc.pro.', 'denson-construction' ),
			array( 'status' => 500 )
		);
	}

	update_post_meta( $post_id, '_dcs_quote_status', 'new' );
	update_post_meta( $post_id, '_dcs_quote_name', $name );
	update_post_meta( $post_id, '_dcs_quote_company', $company );
	update_post_meta( $post_id, '_dcs_quote_email', $email );
	update_post_meta( $post_id, '_dcs_quote_phone', $phone );
	update_post_meta( $post_id, '_dcs_quote_type', $type );
	update_post_meta( $post_id, '_dcs_quote_address', $address );
	update_post_meta( $post_id, '_dcs_quote_message', $message );
	update_post_meta( $post_id, '_dcs_quote_files', $saved_files );

	// Send email notification to estimates recipient.
	$recipient = sanitize_email( (string) dcs_opt( 'form_notify_email' ) );
	if ( ! is_email( $recipient ) ) {
		$recipient = sanitize_email( (string) dcs_opt( 'email_estimates' ) );
	}
	if ( ! is_email( $recipient ) ) {
		$recipient = get_option( 'admin_email' );
	}

	$subject = sprintf(
		'[%s] Estimate request: %s (%s)',
		dcs_opt( 'company_short' ),
		$type ? $type : 'General inquiry',
		$name
	);

	$lines = array(
		'New estimate request submitted on ' . home_url( '/' ),
		'',
		'Name: ' . $name,
		'Company: ' . ( $company ? $company : '—' ),
		'Email: ' . $email,
		'Phone: ' . $phone,
		'Project type: ' . ( $type ? $type : '—' ),
		'Property address / ZIP: ' . ( $address ? $address : '—' ),
		'',
		'Scope / budget / deadline:',
		$message ? $message : '(No additional details provided)',
		'',
		'Attached blueprints: ' . ( empty( $saved_files ) ? 'None' : implode( ', ', wp_list_pluck( $saved_files, 'original_name' ) ) ),
		'',
		'View in WordPress Admin: ' . admin_url( 'post.php?post=' . $post_id . '&action=edit' ),
	);

	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		'Reply-To: ' . str_replace( array( "\r", "\n" ), '', $name ) . ' <' . $email . '>',
	);

	$emailed = wp_mail( $recipient, $subject, implode( "\n", $lines ), $headers, $mail_attach );

	/**
	 * Fires after a quote request is successfully saved.
	 *
	 * @param int                  $post_id     Saved dcs_quote post ID.
	 * @param array<string, mixed> $saved_files Uploaded file descriptors.
	 * @param bool                 $emailed     Whether wp_mail returned true.
	 */
	do_action( 'dcs_quote_submitted', $post_id, $saved_files, $emailed );

	return new WP_REST_Response(
		array(
			'ok'         => true,
			'id'         => $post_id,
			'filesCount' => count( $saved_files ),
			'emailed'    => (bool) $emailed,
		),
		201
	);
}

/**
 * Process POST /wp-json/dcs/v1/waitlist.
 *
 * @param WP_REST_Request $request Incoming request.
 * @return WP_REST_Response|WP_Error
 */
function dcs_rest_submit_waitlist( WP_REST_Request $request ) {
	if ( ! dcs_verify_public_nonce( $request ) ) {
		return new WP_Error(
			'dcs_invalid_nonce',
			__( 'Security token expired. Please try again.', 'denson-construction' ),
			array( 'status' => 403 )
		);
	}

	if ( '' !== trim( (string) $request->get_param( 'website' ) ) ) {
		return new WP_REST_Response( array( 'ok' => true ), 200 );
	}

	if ( ! dcs_check_rate_limit( 'waitlist', 15, HOUR_IN_SECONDS ) ) {
		return new WP_Error(
			'dcs_rate_limited',
			__( 'Too many requests. Please try again shortly.', 'denson-construction' ),
			array( 'status' => 429 )
		);
	}

	$name  = sanitize_text_field( (string) $request->get_param( 'name' ) );
	$email = sanitize_email( (string) $request->get_param( 'email' ) );
	$topic = sanitize_text_field( (string) $request->get_param( 'topic' ) );

	if ( '' === $name || ! is_email( $email ) || '' === $topic ) {
		return new WP_Error(
			'dcs_validation_error',
			__( 'Please provide your name and a valid email address.', 'denson-construction' ),
			array( 'status' => 422 )
		);
	}

	$post_id = wp_insert_post(
		array(
			'post_type'   => 'dcs_waitlist',
			'post_status' => 'private',
			'post_title'  => $name . ' (' . $topic . ')',
		),
		true
	);

	if ( is_wp_error( $post_id ) ) {
		return new WP_Error(
			'dcs_save_failed',
			__( 'Could not save your waitlist request.', 'denson-construction' ),
			array( 'status' => 500 )
		);
	}

	update_post_meta( $post_id, '_dcs_wl_name', $name );
	update_post_meta( $post_id, '_dcs_wl_email', $email );
	update_post_meta( $post_id, '_dcs_wl_topic', $topic );

	$recipient = sanitize_email( (string) dcs_opt( 'waitlist_notify_email' ) );
	if ( ! is_email( $recipient ) ) {
		$recipient = sanitize_email( (string) dcs_opt( 'email_info' ) );
	}
	if ( ! is_email( $recipient ) ) {
		$recipient = get_option( 'admin_email' );
	}

	$subject = sprintf( '[%s] Waitlist signup: %s', dcs_opt( 'company_short' ), $topic );
	$body    = sprintf(
		"New early-access waitlist signup:\n\nTopic: %s\nName: %s\nEmail: %s\n\nManage signups: %s",
		$topic,
		$name,
		$email,
		admin_url( 'edit.php?post_type=dcs_waitlist' )
	);
	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		'Reply-To: ' . str_replace( array( "\r", "\n" ), '', $name ) . ' <' . $email . '>',
	);

	wp_mail( $recipient, $subject, $body, $headers );

	return new WP_REST_Response(
		array(
			'ok' => true,
			'id' => $post_id,
		),
		201
	);
}
