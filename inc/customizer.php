<?php
/**
 * WordPress Customizer settings panel ("Denson Theme Settings").
 * Lets site owners edit every homepage text block, image, PDF, link, and SEO option live.
 *
 * @package Denson_Construction
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sanitize checkbox value.
 *
 * @param mixed $checked Raw input.
 * @return bool
 */
function dcs_sanitize_checkbox( $checked ) {
	return ( isset( $checked ) && ( true === $checked || '1' === (string) $checked || 1 === $checked ) );
}

/**
 * Register the Customizer panel, sections, settings, and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager instance.
 */
function dcs_customize_register( WP_Customize_Manager $wp_customize ) {
	$defaults = dcs_get_default_options();

	$wp_customize->add_panel(
		'dcs_theme_panel',
		array(
			'title'       => __( 'Denson Theme Settings', 'denson-construction' ),
			'description' => __( 'Customize Denson Construction Services copy, contact details, hero media, founder bio, links, and SEO. Manage Services, Projects, and Press items directly from the main WordPress sidebar.', 'denson-construction' ),
			'priority'    => 30,
		)
	);

	// Small helper to register text/textarea/url/email/checkbox controls concisely.
	$add_field = static function ( $section, $key, $label, $type = 'text', $description = '' ) use ( $wp_customize, $defaults ) {
		$setting_id = 'dcs_' . $key;
		$default    = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';

		switch ( $type ) {
			case 'url':
				$sanitize = 'esc_url_raw';
				break;
			case 'email':
				$sanitize = 'sanitize_email';
				break;
			case 'textarea':
				$sanitize = 'sanitize_textarea_field';
				break;
			case 'checkbox':
				$sanitize = 'dcs_sanitize_checkbox';
				break;
			default:
				$sanitize = 'sanitize_text_field';
				break;
		}

		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => $default,
				'sanitize_callback' => $sanitize,
			)
		);

		$wp_customize->add_control(
			$setting_id,
			array(
				'label'       => $label,
				'description' => $description,
				'section'     => $section,
				'type'        => $type,
			)
		);
	};

	$add_image = static function ( $section, $key, $label, $description = '' ) use ( $wp_customize ) {
		$setting_id = 'dcs_' . $key;
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => 0,
				'sanitize_callback' => 'absint',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Media_Control(
				$wp_customize,
				$setting_id,
				array(
					'label'       => $label,
					'description' => $description,
					'section'     => $section,
					'mime_type'   => 'image',
				)
			)
		);
	};

	/* ---- 1. Business & Contact Info ---- */
	$wp_customize->add_section(
		'dcs_sec_business',
		array(
			'title' => __( 'Business & Contact Info', 'denson-construction' ),
			'panel' => 'dcs_theme_panel',
		)
	);
	$add_field( 'dcs_sec_business', 'brand_name', __( 'Header Brand Wordmark', 'denson-construction' ) );
	$add_field( 'dcs_sec_business', 'brand_sub', __( 'Header Brand Subtitle', 'denson-construction' ) );
	$add_field( 'dcs_sec_business', 'company_short', __( 'Company Name (Display)', 'denson-construction' ) );
	$add_field( 'dcs_sec_business', 'company_legal', __( 'Company Legal Name', 'denson-construction' ) );
	$add_field( 'dcs_sec_business', 'tagline', __( 'Brand Tagline', 'denson-construction' ) );
	$add_field( 'dcs_sec_business', 'header_cta_label', __( 'Header CTA Button Label', 'denson-construction' ) );
	$add_field( 'dcs_sec_business', 'booking_url', __( 'Estimate Booking URL (Square)', 'denson-construction' ), 'url' );
	$add_field( 'dcs_sec_business', 'phone_display', __( 'Phone Number (Display)', 'denson-construction' ) );
	$add_field( 'dcs_sec_business', 'phone_schema', __( 'Phone Number (E.164 Schema)', 'denson-construction' ) );
	$add_field( 'dcs_sec_business', 'email_info', __( 'General Email', 'denson-construction' ), 'email' );
	$add_field( 'dcs_sec_business', 'email_estimates', __( 'Estimates Email', 'denson-construction' ), 'email' );
	$add_field( 'dcs_sec_business', 'address_line1', __( 'Street Address Line 1', 'denson-construction' ) );
	$add_field( 'dcs_sec_business', 'address_line2', __( 'Street Address Line 2', 'denson-construction' ) );
	$add_field( 'dcs_sec_business', 'address_city', __( 'City', 'denson-construction' ) );
	$add_field( 'dcs_sec_business', 'address_state', __( 'State', 'denson-construction' ) );
	$add_field( 'dcs_sec_business', 'address_zip', __( 'ZIP Code', 'denson-construction' ) );
	$add_field( 'dcs_sec_business', 'address_note', __( 'Office Hours / Appointment Note', 'denson-construction' ) );
	$add_field( 'dcs_sec_business', 'area_served', __( 'Service Area Label', 'denson-construction' ) );
	$add_field( 'dcs_sec_business', 'license_short', __( 'License Label (Hero)', 'denson-construction' ) );
	$add_field( 'dcs_sec_business', 'license_full', __( 'License Label (Footer)', 'denson-construction' ) );
	$add_field(
		'dcs_sec_business',
		'capability_pdf_url',
		__( 'Capability Statement PDF URL (optional override)', 'denson-construction' ),
		'url',
		__( 'Leave blank to use the bundled PDF in assets/files/denson-capability-statement.pdf.', 'denson-construction' )
	);

	/* ---- 2. Social Profiles ---- */
	$wp_customize->add_section(
		'dcs_sec_social',
		array(
			'title' => __( 'Social Profiles', 'denson-construction' ),
			'panel' => 'dcs_theme_panel',
		)
	);
	$add_field( 'dcs_sec_social', 'social_instagram', __( 'Instagram URL', 'denson-construction' ), 'url' );
	$add_field( 'dcs_sec_social', 'social_facebook', __( 'Facebook URL', 'denson-construction' ), 'url' );
	$add_field( 'dcs_sec_social', 'social_youtube', __( 'YouTube URL', 'denson-construction' ), 'url' );
	$add_field( 'dcs_sec_social', 'social_linkedin', __( 'LinkedIn URL', 'denson-construction' ), 'url' );
	$add_field( 'dcs_sec_social', 'social_tiktok', __( 'TikTok URL', 'denson-construction' ), 'url' );
	$add_field( 'dcs_sec_social', 'social_twitter', __( 'X / Twitter URL', 'denson-construction' ), 'url' );

	/* ---- 3. Hero Section ---- */
	$wp_customize->add_section(
		'dcs_sec_hero',
		array(
			'title' => __( 'Hero Section', 'denson-construction' ),
			'panel' => 'dcs_theme_panel',
		)
	);
	$add_field( 'dcs_sec_hero', 'hero_eyebrow', __( 'Eyebrow Text', 'denson-construction' ) );
	$add_field( 'dcs_sec_hero', 'hero_title_line1', __( 'Headline Line 1', 'denson-construction' ) );
	$add_field( 'dcs_sec_hero', 'hero_title_line2', __( 'Headline Line 2', 'denson-construction' ) );
	$add_field( 'dcs_sec_hero', 'hero_lede', __( 'Lead Paragraph', 'denson-construction' ), 'textarea' );
	$add_field( 'dcs_sec_hero', 'hero_primary_label', __( 'Primary Button Label', 'denson-construction' ) );
	$add_field( 'dcs_sec_hero', 'hero_secondary_label', __( 'Secondary Button Label', 'denson-construction' ) );
	$add_field( 'dcs_sec_hero', 'hero_secondary_url', __( 'Secondary Button Link', 'denson-construction' ) );
	$add_field( 'dcs_sec_hero', 'hero_reel_enable', __( 'Enable animated Detroit Build Reel (Ken Burns crossfade)', 'denson-construction' ), 'checkbox', __( 'Cycles smoothly through 4 Detroit project highlights with pause/play controls. Respects reduced-motion settings.', 'denson-construction' ) );
	$add_field( 'dcs_sec_hero', 'hero_badge_num', __( 'Hero Metric Badge Number', 'denson-construction' ) );
	$add_field( 'dcs_sec_hero', 'hero_badge_label', __( 'Hero Metric Badge Label', 'denson-construction' ) );
	$add_image( 'dcs_sec_hero', 'hero_image_id', __( 'Hero Photo (optional override)', 'denson-construction' ), __( 'Defaults to the bundled Harrison St. photo (also used as Slide 1 of the Build Reel).', 'denson-construction' ) );
	$add_field( 'dcs_sec_hero', 'hero_image_alt', __( 'Hero Photo Alt Text', 'denson-construction' ) );
	$add_field( 'dcs_sec_hero', 'hero_caption', __( 'Bottom Left Caption', 'denson-construction' ) );
	$add_field( 'dcs_sec_hero', 'hero_project_label', __( 'Featured Gallery Title', 'denson-construction' ) );
	$add_field( 'dcs_sec_hero', 'hero_project_type', __( 'Featured Gallery Type', 'denson-construction' ) );
	$add_field( 'dcs_sec_hero', 'hero_project_slug', __( 'Featured Gallery Slug Key', 'denson-construction' ), 'text', __( 'Matches a Project’s Gallery Slug Key (default: harrison).', 'denson-construction' ) );

	/* ---- 4. Credentials Strip ---- */
	$wp_customize->add_section(
		'dcs_sec_credentials',
		array(
			'title' => __( 'Credentials Bar', 'denson-construction' ),
			'panel' => 'dcs_theme_panel',
		)
	);
	for ( $i = 1; $i <= 4; $i++ ) {
		/* translators: %d: credential column number */
		$add_field( 'dcs_sec_credentials', "cred_{$i}_title", sprintf( __( 'Item %d — Title', 'denson-construction' ), $i ) );
		/* translators: %d: credential column number */
		$add_field( 'dcs_sec_credentials', "cred_{$i}_sub", sprintf( __( 'Item %d — Subtitle', 'denson-construction' ), $i ) );
	}
	$add_field( 'dcs_sec_credentials', 'marquee_enable', __( 'Show scrolling credentials marquee strip', 'denson-construction' ), 'checkbox' );
	$add_field( 'dcs_sec_credentials', 'marquee_items', __( 'Marquee Credentials (one per line)', 'denson-construction' ), 'textarea' );

	/* ---- 5. Services & Work Headings ---- */
	$wp_customize->add_section(
		'dcs_sec_headings',
		array(
			'title'       => __( 'Services, Work & Media Headings', 'denson-construction' ),
			'description' => __( 'Edit individual cards under Services, Projects, and Press & Media in the WordPress Dashboard sidebar.', 'denson-construction' ),
			'panel'       => 'dcs_theme_panel',
		)
	);
	$add_field( 'dcs_sec_headings', 'services_eyebrow', __( 'Services Eyebrow', 'denson-construction' ) );
	$add_field( 'dcs_sec_headings', 'services_title', __( 'Services Heading', 'denson-construction' ) );
	$add_field( 'dcs_sec_headings', 'services_lede', __( 'Services Lead', 'denson-construction' ), 'textarea' );
	$add_field( 'dcs_sec_headings', 'services_cta_text', __( 'Services Bottom Text', 'denson-construction' ) );
	$add_field( 'dcs_sec_headings', 'services_cta_label', __( 'Services Bottom Link Label', 'denson-construction' ) );
	$add_field( 'dcs_sec_headings', 'work_eyebrow', __( 'Selected Work Eyebrow', 'denson-construction' ) );
	$add_field( 'dcs_sec_headings', 'work_title', __( 'Selected Work Heading', 'denson-construction' ) );
	$add_field( 'dcs_sec_headings', 'work_lede', __( 'Selected Work Lead', 'denson-construction' ), 'textarea' );
	$add_field( 'dcs_sec_headings', 'work_slider_enable', __( 'Show interactive Before & After comparison slider', 'denson-construction' ), 'checkbox' );
	$add_field( 'dcs_sec_headings', 'work_spotlight_enable', __( 'Show Harrison St. / SIP New Construction showcase strip', 'denson-construction' ), 'checkbox' );
	$add_field( 'dcs_sec_headings', 'work_spotlight_title', __( 'New Construction Spotlight Title', 'denson-construction' ) );
	$add_field( 'dcs_sec_headings', 'work_spotlight_desc', __( 'New Construction Spotlight Description', 'denson-construction' ), 'textarea' );
	$add_field( 'dcs_sec_headings', 'work_cta_text', __( 'Selected Work Bottom Text', 'denson-construction' ) );
	$add_field( 'dcs_sec_headings', 'work_cta_label', __( 'Selected Work Bottom Link Label', 'denson-construction' ) );
	$add_field( 'dcs_sec_headings', 'work_cta_type', __( 'Selected Work CTA Pre-selected Form Type', 'denson-construction' ) );
	$add_field( 'dcs_sec_headings', 'media_eyebrow', __( 'Media Spotlight Eyebrow', 'denson-construction' ) );
	$add_field( 'dcs_sec_headings', 'media_title', __( 'Media Spotlight Heading', 'denson-construction' ) );
	$add_field( 'dcs_sec_headings', 'media_mentions_title', __( 'Awards & Additional Coverage Heading', 'denson-construction' ) );
	$add_field( 'dcs_sec_headings', 'media_channel_label', __( 'YouTube Channel Link Label', 'denson-construction' ) );

	/* ---- 6. Process (03) ---- */
	$wp_customize->add_section(
		'dcs_sec_process',
		array(
			'title' => __( '03 / Process Steps', 'denson-construction' ),
			'panel' => 'dcs_theme_panel',
		)
	);
	$add_field( 'dcs_sec_process', 'process_eyebrow', __( 'Section Eyebrow', 'denson-construction' ) );
	$add_field( 'dcs_sec_process', 'process_title', __( 'Section Heading', 'denson-construction' ) );
	for ( $i = 1; $i <= 4; $i++ ) {
		/* translators: %d: step number */
		$add_field( 'dcs_sec_process', "process_{$i}_title", sprintf( __( 'Step 0%d — Title', 'denson-construction' ), $i ) );
		/* translators: %d: step number */
		$add_field( 'dcs_sec_process', "process_{$i}_desc", sprintf( __( 'Step 0%d — Description', 'denson-construction' ), $i ), 'textarea' );
		/* translators: %d: step number */
		$add_field( 'dcs_sec_process', "process_{$i}_deliverable", sprintf( __( 'Step 0%d — Key Deliverable Chip', 'denson-construction' ), $i ) );
	}

	/* ---- 7. Who We Build For (04) ---- */
	$wp_customize->add_section(
		'dcs_sec_audience',
		array(
			'title' => __( '04 / Who We Build For', 'denson-construction' ),
			'panel' => 'dcs_theme_panel',
		)
	);
	$add_field( 'dcs_sec_audience', 'audience_eyebrow', __( 'Section Eyebrow', 'denson-construction' ) );
	$add_field( 'dcs_sec_audience', 'audience_title_line1', __( 'Heading Line 1', 'denson-construction' ) );
	$add_field( 'dcs_sec_audience', 'audience_title_line2', __( 'Heading Line 2', 'denson-construction' ) );
	$add_field( 'dcs_sec_audience', 'audience_lede', __( 'Intro Paragraph', 'denson-construction' ), 'textarea' );
	$add_field( 'dcs_sec_audience', 'audience_cta_label', __( 'Intro Link Label', 'denson-construction' ) );
	for ( $i = 1; $i <= 4; $i++ ) {
		/* translators: %d: row number */
		$add_field( 'dcs_sec_audience', "audience_{$i}_title", sprintf( __( 'Row %d — Title', 'denson-construction' ), $i ) );
		/* translators: %d: row number */
		$add_field( 'dcs_sec_audience', "audience_{$i}_desc", sprintf( __( 'Row %d — Description', 'denson-construction' ), $i ), 'textarea' );
		/* translators: %d: row number */
		$add_field( 'dcs_sec_audience', "audience_{$i}_type", sprintf( __( 'Row %d — Pre-selected Quote Type', 'denson-construction' ), $i ) );
	}

	/* ---- 8. Founder & Certifications (05) ---- */
	$wp_customize->add_section(
		'dcs_sec_founder',
		array(
			'title' => __( '05 / Founder & Certifications', 'denson-construction' ),
			'panel' => 'dcs_theme_panel',
		)
	);
	$add_image( 'dcs_sec_founder', 'founder_photo_id', __( 'Founder Photo (optional override)', 'denson-construction' ) );
	$add_field( 'dcs_sec_founder', 'founder_photo_alt', __( 'Founder Photo Alt Text', 'denson-construction' ) );
	$add_field( 'dcs_sec_founder', 'founder_eyebrow', __( 'Section Eyebrow', 'denson-construction' ) );
	$add_field( 'dcs_sec_founder', 'founder_title_line1', __( 'Heading Line 1', 'denson-construction' ) );
	$add_field( 'dcs_sec_founder', 'founder_title_line2', __( 'Heading Line 2', 'denson-construction' ) );
	$add_field( 'dcs_sec_founder', 'founder_name', __( 'Founder Name', 'denson-construction' ) );
	$add_field( 'dcs_sec_founder', 'founder_role', __( 'Founder Role Eyebrow', 'denson-construction' ) );
	$add_field( 'dcs_sec_founder', 'founder_bio_p1', __( 'Summary Bio — Paragraph 1', 'denson-construction' ), 'textarea' );
	$add_field( 'dcs_sec_founder', 'founder_bio_p2', __( 'Summary Bio — Paragraph 2', 'denson-construction' ), 'textarea' );
	$add_field( 'dcs_sec_founder', 'founder_quote', __( 'Founder Motto / Pull Quote', 'denson-construction' ), 'textarea' );
	$add_field( 'dcs_sec_founder', 'founder_deg1_abbr', __( 'Degree 1 — Abbreviation', 'denson-construction' ) );
	$add_field( 'dcs_sec_founder', 'founder_deg1_field', __( 'Degree 1 — Field', 'denson-construction' ) );
	$add_field( 'dcs_sec_founder', 'founder_deg1_school', __( 'Degree 1 — School & Year', 'denson-construction' ) );
	$add_field( 'dcs_sec_founder', 'founder_deg2_abbr', __( 'Degree 2 — Abbreviation', 'denson-construction' ) );
	$add_field( 'dcs_sec_founder', 'founder_deg2_field', __( 'Degree 2 — Field', 'denson-construction' ) );
	$add_field( 'dcs_sec_founder', 'founder_deg2_school', __( 'Degree 2 — School & Year', 'denson-construction' ) );
	$add_field( 'dcs_sec_founder', 'founder_more_label', __( '"More about Asia" Button Label', 'denson-construction' ) );
	$add_field( 'dcs_sec_founder', 'founder_modal_intro', __( 'Bio Modal — Intro Paragraph', 'denson-construction' ), 'textarea' );
	$add_field( 'dcs_sec_founder', 'founder_modal_ed_title', __( 'Bio Modal — Education Subheading', 'denson-construction' ) );
	$add_field( 'dcs_sec_founder', 'founder_modal_ed_body', __( 'Bio Modal — Education Paragraph', 'denson-construction' ), 'textarea' );
	$add_field( 'dcs_sec_founder', 'founder_modal_beyond_title', __( 'Bio Modal — Beyond Subheading', 'denson-construction' ) );
	$add_field( 'dcs_sec_founder', 'founder_modal_beyond_p1', __( 'Bio Modal — Beyond Paragraph 1', 'denson-construction' ), 'textarea' );
	$add_field( 'dcs_sec_founder', 'founder_modal_beyond_p2', __( 'Bio Modal — Beyond Paragraph 2', 'denson-construction' ), 'textarea' );
	$add_field( 'dcs_sec_founder', 'certs_title', __( 'Certifications Heading', 'denson-construction' ) );
	$add_field( 'dcs_sec_founder', 'certs_cta_label', __( 'Capability Statement Button Label', 'denson-construction' ) );
	$add_field( 'dcs_sec_founder', 'certs_list', __( 'Certification Pills (one per line)', 'denson-construction' ), 'textarea' );
	$add_field( 'dcs_sec_founder', 'naics_title', __( 'NAICS Block Heading', 'denson-construction' ) );
	$add_field( 'dcs_sec_founder', 'naics_subtitle', __( 'NAICS Block Subtitle', 'denson-construction' ) );
	$add_field( 'dcs_sec_founder', 'naics_list', __( 'NAICS Codes (CODE | Description, one per line)', 'denson-construction' ), 'textarea' );

	/* ---- 9. Invest & Learn (06) ---- */
	$wp_customize->add_section(
		'dcs_sec_invest',
		array(
			'title' => __( '06 / Invest & Learn', 'denson-construction' ),
			'panel' => 'dcs_theme_panel',
		)
	);
	$add_field( 'dcs_sec_invest', 'invest_eyebrow', __( 'Section Eyebrow', 'denson-construction' ) );
	$add_field( 'dcs_sec_invest', 'invest_title', __( 'Section Heading', 'denson-construction' ) );
	$add_field( 'dcs_sec_invest', 'invest_sub', __( 'Section Subheading', 'denson-construction' ) );
	$add_field( 'dcs_sec_invest', 'invest_card_title', __( 'Left Card — Title', 'denson-construction' ) );
	$add_field( 'dcs_sec_invest', 'invest_card_lede', __( 'Left Card — Description', 'denson-construction' ), 'textarea' );
	$add_field( 'dcs_sec_invest', 'invest_row1_label', __( 'Left Row 1 — Label', 'denson-construction' ) );
	$add_field( 'dcs_sec_invest', 'invest_row1_desc', __( 'Left Row 1 — Description', 'denson-construction' ) );
	$add_field( 'dcs_sec_invest', 'invest_row1_action', __( 'Left Row 1 — Action Text', 'denson-construction' ) );
	$add_field( 'dcs_sec_invest', 'invest_row1_url', __( 'Left Row 1 — URL (blank = waitlist modal)', 'denson-construction' ), 'url' );
	$add_field( 'dcs_sec_invest', 'invest_row2_label', __( 'Left Row 2 — Label', 'denson-construction' ) );
	$add_field( 'dcs_sec_invest', 'invest_row2_desc', __( 'Left Row 2 — Description', 'denson-construction' ) );
	$add_field( 'dcs_sec_invest', 'invest_row2_action', __( 'Left Row 2 — Action Text', 'denson-construction' ) );
	$add_field( 'dcs_sec_invest', 'invest_row2_url', __( 'Left Row 2 — URL (blank = waitlist modal)', 'denson-construction' ), 'url' );
	$add_field( 'dcs_sec_invest', 'learn_card_title', __( 'Right Card — Title', 'denson-construction' ) );
	$add_field( 'dcs_sec_invest', 'learn_card_lede', __( 'Right Card — Description', 'denson-construction' ), 'textarea' );
	$add_field( 'dcs_sec_invest', 'learn_row1_label', __( 'Coaching Row — Label', 'denson-construction' ) );
	$add_field( 'dcs_sec_invest', 'learn_row1_desc', __( 'Coaching Row — Description', 'denson-construction' ) );
	$add_field( 'dcs_sec_invest', 'learn_row1_action', __( 'Coaching Row — Action Text', 'denson-construction' ) );
	$add_field( 'dcs_sec_invest', 'coaching_url', __( 'Coaching Booking URL', 'denson-construction' ), 'url' );
	$add_field( 'dcs_sec_invest', 'learn_row2_label', __( 'Courses Row — Label', 'denson-construction' ) );
	$add_field( 'dcs_sec_invest', 'learn_row2_desc', __( 'Courses Row — Description', 'denson-construction' ) );
	$add_field( 'dcs_sec_invest', 'learn_row2_action', __( 'Courses Row — Action Text', 'denson-construction' ) );
	$add_field( 'dcs_sec_invest', 'courses_url', __( 'Courses URL', 'denson-construction' ), 'url' );
	$add_field( 'dcs_sec_invest', 'learn_row3_label', __( 'Ebooks Row — Label', 'denson-construction' ) );
	$add_field( 'dcs_sec_invest', 'learn_row3_desc', __( 'Ebooks Row — Description', 'denson-construction' ) );
	$add_field( 'dcs_sec_invest', 'learn_row3_action', __( 'Ebooks Row — Action Text', 'denson-construction' ) );
	$add_field( 'dcs_sec_invest', 'ebooks_url', __( 'Ebooks URL', 'denson-construction' ), 'url' );
	$add_field( 'dcs_sec_invest', 'learn_row4_label', __( 'Academy Row — Label', 'denson-construction' ) );
	$add_field( 'dcs_sec_invest', 'learn_row4_desc', __( 'Academy Row — Description', 'denson-construction' ) );
	$add_field( 'dcs_sec_invest', 'learn_row4_action', __( 'Academy Row — Action Text', 'denson-construction' ) );
	$add_field( 'dcs_sec_invest', 'learn_row4_url', __( 'Academy Row — URL (blank = waitlist modal)', 'denson-construction' ), 'url' );

	/* ---- 10. Common Questions / FAQ (08) ---- */
	$wp_customize->add_section(
		'dcs_sec_faq',
		array(
			'title' => __( '08 / Common Questions (FAQ)', 'denson-construction' ),
			'panel' => 'dcs_theme_panel',
		)
	);
	$add_field( 'dcs_sec_faq', 'faq_enable', __( 'Show FAQ section & FAQPage JSON-LD schema', 'denson-construction' ), 'checkbox' );
	$add_field( 'dcs_sec_faq', 'faq_eyebrow', __( 'Section Eyebrow', 'denson-construction' ) );
	$add_field( 'dcs_sec_faq', 'faq_title_line1', __( 'Heading Line 1', 'denson-construction' ) );
	$add_field( 'dcs_sec_faq', 'faq_title_line2', __( 'Heading Line 2', 'denson-construction' ) );
	$add_field( 'dcs_sec_faq', 'faq_lede', __( 'Intro Paragraph', 'denson-construction' ), 'textarea' );
	$add_field( 'dcs_sec_faq', 'faq_cta_label', __( 'Intro CTA Link Label', 'denson-construction' ) );
	$add_field(
		'dcs_sec_faq',
		'faq_items_custom',
		__( 'Custom FAQ Override (optional)', 'denson-construction' ),
		'textarea',
		__( 'Leave blank to display the 8 built-in verified Denson FAQs. To override, enter one item per line as: Question? | Answer text.', 'denson-construction' )
	);

	/* ---- 11. Contact & Quote Form (09) ---- */
	$wp_customize->add_section(
		'dcs_sec_contact',
		array(
			'title' => __( '09 / Contact & Quote Form', 'denson-construction' ),
			'panel' => 'dcs_theme_panel',
		)
	);
	$add_field( 'dcs_sec_contact', 'contact_eyebrow', __( 'Section Eyebrow', 'denson-construction' ) );
	$add_field( 'dcs_sec_contact', 'contact_title_line1', __( 'Heading Line 1', 'denson-construction' ) );
	$add_field( 'dcs_sec_contact', 'contact_title_line2', __( 'Heading Line 2', 'denson-construction' ) );
	$add_field( 'dcs_sec_contact', 'contact_lede', __( 'Intro Paragraph', 'denson-construction' ), 'textarea' );
	$add_field( 'dcs_sec_contact', 'contact_promise', __( 'Response Promise Line', 'denson-construction' ) );
	$add_field( 'dcs_sec_contact', 'contact_point_1', __( 'Highlight 01', 'denson-construction' ) );
	$add_field( 'dcs_sec_contact', 'contact_point_2', __( 'Highlight 02', 'denson-construction' ) );
	$add_field( 'dcs_sec_contact', 'contact_point_3', __( 'Highlight 03', 'denson-construction' ) );
	$add_field( 'dcs_sec_contact', 'contact_direct_label', __( 'Direct Contact Heading', 'denson-construction' ) );
	$add_field( 'dcs_sec_contact', 'contact_text_label', __( 'SMS Text Link Label', 'denson-construction' ) );
	$add_field( 'dcs_sec_contact', 'contact_book_label', __( 'Online Booking Link Label', 'denson-construction' ) );
	$add_field( 'dcs_sec_contact', 'form_title', __( 'Quote Card Title', 'denson-construction' ) );
	$add_field( 'dcs_sec_contact', 'form_submit_label', __( 'Submit Button Label', 'denson-construction' ) );
	$add_field( 'dcs_sec_contact', 'form_note', __( 'Privacy Note Under Button', 'denson-construction' ) );
	$add_field( 'dcs_sec_contact', 'form_project_types', __( 'Project Type Dropdown Options (one per line)', 'denson-construction' ), 'textarea' );
	$add_field(
		'dcs_sec_contact',
		'form_notify_email',
		__( 'Quote Notification Email Override', 'denson-construction' ),
		'email',
		__( 'Defaults to the Estimates Email in Business Info.', 'denson-construction' )
	);
	$add_field(
		'dcs_sec_contact',
		'waitlist_notify_email',
		__( 'Waitlist Notification Email Override', 'denson-construction' ),
		'email',
		__( 'Defaults to the General Email in Business Info.', 'denson-construction' )
	);
	$add_field(
		'dcs_sec_contact',
		'form_external_endpoint',
		__( 'External Form Endpoint Override (optional)', 'denson-construction' ),
		'url',
		__( 'Leave blank to use WordPress built-in storage + email (/wp-json/dcs/v1/quote).', 'denson-construction' )
	);

	/* ---- 11. Footer & SEO ---- */
	$wp_customize->add_section(
		'dcs_sec_footer_seo',
		array(
			'title' => __( 'Footer & SEO', 'denson-construction' ),
			'panel' => 'dcs_theme_panel',
		)
	);
	$add_field( 'dcs_sec_footer_seo', 'footer_about', __( 'Footer About Blurb', 'denson-construction' ), 'textarea' );
	$add_field( 'dcs_sec_footer_seo', 'footer_start_year', __( 'Copyright Start Year', 'denson-construction' ) );
	$add_field( 'dcs_sec_footer_seo', 'footer_credit', __( 'Footer Right Credit Line', 'denson-construction' ) );
	$add_field( 'dcs_sec_footer_seo', 'seo_enable_meta', __( 'Output built-in meta description & Open Graph tags', 'denson-construction' ), 'checkbox', __( 'Automatically disabled when Yoast, Rank Math, AIOSEO, or SEOPress is active.', 'denson-construction' ) );
	$add_field( 'dcs_sec_footer_seo', 'seo_enable_schema', __( 'Output GeneralContractor Schema.org JSON-LD', 'denson-construction' ), 'checkbox' );
	$add_field( 'dcs_sec_footer_seo', 'seo_meta_description', __( 'Homepage Meta Description', 'denson-construction' ), 'textarea' );
	$add_field( 'dcs_sec_footer_seo', 'seo_og_title', __( 'Homepage Open Graph Title', 'denson-construction' ) );
	$add_field( 'dcs_sec_footer_seo', 'seo_og_description', __( 'Homepage Open Graph Description', 'denson-construction' ), 'textarea' );
	$add_image( 'dcs_sec_footer_seo', 'seo_og_image_id', __( 'Open Graph Share Image (optional override)', 'denson-construction' ) );
	$add_field( 'dcs_sec_footer_seo', 'front_show_page_content', __( 'Append Static Front Page block editor content above Contact', 'denson-construction' ), 'checkbox' );
	$add_field( 'dcs_sec_footer_seo', 'a11y_widget_enable', __( 'Show floating Accessibility tools toggle', 'denson-construction' ), 'checkbox' );
	$add_field( 'dcs_sec_footer_seo', 'mobile_bar_enable', __( 'Show sticky quick-action bar on mobile devices', 'denson-construction' ), 'checkbox' );
}
add_action( 'customize_register', 'dcs_customize_register' );
