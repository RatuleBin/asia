<?php
/**
 * Custom Post Types, native meta boxes, admin columns, secure blueprint download, and CSV export.
 *
 * CPTs registered:
 *  - dcs_service  (Public: /services/)
 *  - dcs_project  (Public: /projects/)
 *  - dcs_press    (Admin-managed press & YouTube spotlights)
 *  - dcs_quote    (Private: submitted estimate requests + blueprint attachments)
 *  - dcs_waitlist (Private: coming-soon early-access signups)
 *
 * @package Denson_Construction
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register all theme Custom Post Types.
 */
function dcs_register_post_types() {
	register_post_type(
		'dcs_service',
		array(
			'labels'       => array(
				'name'               => __( 'Services', 'denson-construction' ),
				'singular_name'      => __( 'Service', 'denson-construction' ),
				'add_new'            => __( 'Add Service', 'denson-construction' ),
				'add_new_item'       => __( 'Add New Service', 'denson-construction' ),
				'edit_item'          => __( 'Edit Service', 'denson-construction' ),
				'view_item'          => __( 'View Service', 'denson-construction' ),
				'all_items'          => __( 'All Services', 'denson-construction' ),
				'search_items'       => __( 'Search Services', 'denson-construction' ),
				'not_found'          => __( 'No services found.', 'denson-construction' ),
			),
			'public'       => true,
			'has_archive'  => 'services',
			'rewrite'      => array(
				'slug'       => 'services',
				'with_front' => false,
			),
			'menu_icon'    => 'dashicons-hammer',
			'menu_position'=> 21,
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
		)
	);

	register_post_type(
		'dcs_project',
		array(
			'labels'       => array(
				'name'               => __( 'Projects', 'denson-construction' ),
				'singular_name'      => __( 'Project', 'denson-construction' ),
				'add_new'            => __( 'Add Project', 'denson-construction' ),
				'add_new_item'       => __( 'Add New Project', 'denson-construction' ),
				'edit_item'          => __( 'Edit Project', 'denson-construction' ),
				'view_item'          => __( 'View Project', 'denson-construction' ),
				'all_items'          => __( 'All Projects', 'denson-construction' ),
				'search_items'       => __( 'Search Projects', 'denson-construction' ),
				'not_found'          => __( 'No projects found.', 'denson-construction' ),
			),
			'public'       => true,
			'has_archive'  => 'projects',
			'rewrite'      => array(
				'slug'       => 'projects',
				'with_front' => false,
			),
			'menu_icon'    => 'dashicons-building',
			'menu_position'=> 22,
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
		)
	);

	register_post_type(
		'dcs_press',
		array(
			'labels'       => array(
				'name'          => __( 'Press & Media', 'denson-construction' ),
				'singular_name' => __( 'Press Item', 'denson-construction' ),
				'add_new'       => __( 'Add Item', 'denson-construction' ),
				'add_new_item'  => __( 'Add Press / Video Item', 'denson-construction' ),
				'edit_item'     => __( 'Edit Press Item', 'denson-construction' ),
				'all_items'     => __( 'All Press & Media', 'denson-construction' ),
				'not_found'     => __( 'No press items found.', 'denson-construction' ),
			),
			'public'             => false,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'menu_icon'          => 'dashicons-megaphone',
			'menu_position'      => 23,
			'supports'           => array( 'title', 'thumbnail', 'page-attributes' ),
		)
	);

	register_post_type(
		'dcs_quote',
		array(
			'labels'       => array(
				'name'          => __( 'Quote Requests', 'denson-construction' ),
				'singular_name' => __( 'Quote Request', 'denson-construction' ),
				'edit_item'     => __( 'Quote Request Details', 'denson-construction' ),
				'all_items'     => __( 'Quote Requests', 'denson-construction' ),
				'search_items'  => __( 'Search Quotes', 'denson-construction' ),
				'not_found'     => __( 'No quote requests yet.', 'denson-construction' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'menu_icon'       => 'dashicons-clipboard',
			'menu_position'   => 24,
			'capability_type' => 'post',
			'capabilities'    => array(
				'create_posts' => 'do_not_allow',
			),
			'map_meta_cap'    => true,
			'supports'        => array( 'title' ),
		)
	);

	register_post_type(
		'dcs_waitlist',
		array(
			'labels'       => array(
				'name'          => __( 'Waitlist Signups', 'denson-construction' ),
				'singular_name' => __( 'Waitlist Signup', 'denson-construction' ),
				'edit_item'     => __( 'Waitlist Entry', 'denson-construction' ),
				'all_items'     => __( 'Waitlist Signups', 'denson-construction' ),
				'search_items'  => __( 'Search Waitlist', 'denson-construction' ),
				'not_found'     => __( 'No waitlist signups yet.', 'denson-construction' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'menu_icon'       => 'dashicons-email-alt',
			'menu_position'   => 25,
			'capability_type' => 'post',
			'capabilities'    => array(
				'create_posts' => 'do_not_allow',
			),
			'map_meta_cap'    => true,
			'supports'        => array( 'title' ),
		)
	);
}
add_action( 'init', 'dcs_register_post_types' );

/**
 * Show unread/new badge count next to Quote Requests in WP Admin sidebar.
 */
function dcs_quote_menu_badge() {
	global $menu;
	if ( ! is_array( $menu ) ) {
		return;
	}
	$q = new WP_Query(
		array(
			'post_type'      => 'dcs_quote',
			'post_status'    => 'private',
			'meta_key'       => '_dcs_quote_status',
			'meta_value'     => 'new',
			'fields'         => 'ids',
			'posts_per_page' => 99,
		)
	);
	$count = count( $q->posts );
	if ( $count < 1 ) {
		return;
	}
	foreach ( $menu as &$item ) {
		if ( isset( $item[2] ) && 'edit.php?post_type=dcs_quote' === $item[2] ) {
			$item[0] .= sprintf( ' <span class="awaiting-mod">%d</span>', absint( $count ) );
			break;
		}
	}
}
add_action( 'admin_menu', 'dcs_quote_menu_badge', 99 );

/**
 * Register native meta boxes for all custom post types.
 */
function dcs_register_meta_boxes() {
	add_meta_box(
		'dcs_service_details',
		__( 'Service Card & Modal Settings', 'denson-construction' ),
		'dcs_render_service_meta_box',
		'dcs_service',
		'normal',
		'high'
	);

	add_meta_box(
		'dcs_project_details',
		__( 'Project Settings', 'denson-construction' ),
		'dcs_render_project_details_meta_box',
		'dcs_project',
		'normal',
		'high'
	);

	add_meta_box(
		'dcs_project_gallery',
		__( 'Before / During / After Photo Gallery', 'denson-construction' ),
		'dcs_render_project_gallery_meta_box',
		'dcs_project',
		'normal',
		'default'
	);

	add_meta_box(
		'dcs_press_details',
		__( 'Press / Video Details', 'denson-construction' ),
		'dcs_render_press_meta_box',
		'dcs_press',
		'normal',
		'high'
	);

	add_meta_box(
		'dcs_quote_details',
		__( 'Submitted Estimate Request', 'denson-construction' ),
		'dcs_render_quote_meta_box',
		'dcs_quote',
		'normal',
		'high'
	);

	add_meta_box(
		'dcs_waitlist_details',
		__( 'Waitlist Entry Details', 'denson-construction' ),
		'dcs_render_waitlist_meta_box',
		'dcs_waitlist',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'dcs_register_meta_boxes' );

/**
 * Render Service meta box.
 *
 * @param WP_Post $post Current post.
 */
function dcs_render_service_meta_box( $post ) {
	wp_nonce_field( 'dcs_save_service', 'dcs_service_nonce' );
	$num          = get_post_meta( $post->ID, '_dcs_service_num', true );
	$tier         = get_post_meta( $post->ID, '_dcs_service_tier', true );
	$short_desc   = get_post_meta( $post->ID, '_dcs_service_short_desc', true );
	$form_type    = get_post_meta( $post->ID, '_dcs_service_form_type', true );
	$footer_label = get_post_meta( $post->ID, '_dcs_service_footer_label', true );
	$key          = get_post_meta( $post->ID, '_dcs_service_key', true );
	$types        = dcs_split_lines( dcs_opt( 'form_project_types' ) );
	?>
	<div class="dcs-meta-grid">
		<p>
			<label for="dcs_service_num"><strong><?php esc_html_e( 'Display Number', 'denson-construction' ); ?></strong></label><br>
			<input type="text" id="dcs_service_num" name="dcs_service_num" value="<?php echo esc_attr( $num ); ?>" placeholder="01" class="small-text">
			<span class="description"><?php esc_html_e( 'Shown on compact cards & modal eyebrow (e.g. 01, 04).', 'denson-construction' ); ?></span>
		</p>
		<p>
			<label for="dcs_service_tier"><strong><?php esc_html_e( 'Homepage Card Style', 'denson-construction' ); ?></strong></label><br>
			<select id="dcs_service_tier" name="dcs_service_tier">
				<option value="featured" <?php selected( $tier, 'featured' ); ?>><?php esc_html_e( 'Featured Photo Card (top 3-column row)', 'denson-construction' ); ?></option>
				<option value="compact" <?php selected( $tier, 'compact' ); ?>><?php esc_html_e( 'Compact Numbered Card (bottom 4-column row)', 'denson-construction' ); ?></option>
			</select>
		</p>
		<p class="dcs-meta-full">
			<label for="dcs_service_short_desc"><strong><?php esc_html_e( 'Short Card Description', 'denson-construction' ); ?></strong></label><br>
			<textarea id="dcs_service_short_desc" name="dcs_service_short_desc" rows="2" class="large-text"><?php echo esc_textarea( $short_desc ); ?></textarea>
			<span class="description"><?php esc_html_e( 'One-sentence summary shown on the homepage card. Use the main editor above for full modal/page paragraphs.', 'denson-construction' ); ?></span>
		</p>
		<p>
			<label for="dcs_service_form_type"><strong><?php esc_html_e( 'Quote Form Project Type', 'denson-construction' ); ?></strong></label><br>
			<select id="dcs_service_form_type" name="dcs_service_form_type">
				<?php foreach ( $types as $t ) : ?>
					<option value="<?php echo esc_attr( $t ); ?>" <?php selected( $form_type, $t ); ?>><?php echo esc_html( $t ); ?></option>
				<?php endforeach; ?>
			</select>
		</p>
		<p>
			<label for="dcs_service_footer_label"><strong><?php esc_html_e( 'Footer Link Label (optional)', 'denson-construction' ); ?></strong></label><br>
			<input type="text" id="dcs_service_footer_label" name="dcs_service_footer_label" value="<?php echo esc_attr( $footer_label ); ?>" class="regular-text" placeholder="<?php esc_attr_e( 'Leave blank to omit from default footer', 'denson-construction' ); ?>">
		</p>
		<p>
			<label for="dcs_service_key"><strong><?php esc_html_e( 'Modal Trigger Key', 'denson-construction' ); ?></strong></label><br>
			<input type="text" id="dcs_service_key" name="dcs_service_key" value="<?php echo esc_attr( $key ? $key : $post->post_name ); ?>" class="regular-text" placeholder="renovations">
		</p>
	</div>
	<?php
}

/**
 * Render Project details meta box.
 *
 * @param WP_Post $post Current post.
 */
function dcs_render_project_details_meta_box( $post ) {
	wp_nonce_field( 'dcs_save_project', 'dcs_project_nonce' );
	$type         = get_post_meta( $post->ID, '_dcs_project_type', true );
	$location     = get_post_meta( $post->ID, '_dcs_project_location', true );
	$form_type    = get_post_meta( $post->ID, '_dcs_project_form_type', true );
	$badge_label  = get_post_meta( $post->ID, '_dcs_project_badge_label', true );
	$show_in_grid = get_post_meta( $post->ID, '_dcs_project_show_in_grid', true );
	$show_in_grid = ( '' === $show_in_grid ) ? '1' : (string) $show_in_grid;
	$key          = get_post_meta( $post->ID, '_dcs_project_key', true );
	$types        = dcs_split_lines( dcs_opt( 'form_project_types' ) );
	?>
	<div class="dcs-meta-grid">
		<p>
			<label for="dcs_project_type"><strong><?php esc_html_e( 'Project Category Label', 'denson-construction' ); ?></strong></label><br>
			<input type="text" id="dcs_project_type" name="dcs_project_type" value="<?php echo esc_attr( $type ); ?>" placeholder="Full rehab" class="regular-text">
		</p>
		<p>
			<label for="dcs_project_location"><strong><?php esc_html_e( 'Location', 'denson-construction' ); ?></strong></label><br>
			<input type="text" id="dcs_project_location" name="dcs_project_location" value="<?php echo esc_attr( $location ? $location : 'Detroit, MI' ); ?>" class="regular-text">
		</p>
		<p>
			<label for="dcs_project_badge_label"><strong><?php esc_html_e( 'Hover Badge Suffix', 'denson-construction' ); ?></strong></label><br>
			<input type="text" id="dcs_project_badge_label" name="dcs_project_badge_label" value="<?php echo esc_attr( $badge_label ? $badge_label : 'Before & after' ); ?>" class="regular-text">
			<span class="description"><?php esc_html_e( 'Displayed after photo count, e.g. "16 photos · Before & after".', 'denson-construction' ); ?></span>
		</p>
		<p>
			<label for="dcs_project_form_type"><strong><?php esc_html_e( 'Quote Form Project Type', 'denson-construction' ); ?></strong></label><br>
			<select id="dcs_project_form_type" name="dcs_project_form_type">
				<?php foreach ( $types as $t ) : ?>
					<option value="<?php echo esc_attr( $t ); ?>" <?php selected( $form_type, $t ); ?>><?php echo esc_html( $t ); ?></option>
				<?php endforeach; ?>
			</select>
		</p>
		<p>
			<label for="dcs_project_key"><strong><?php esc_html_e( 'Gallery Slug Key', 'denson-construction' ); ?></strong></label><br>
			<input type="text" id="dcs_project_key" name="dcs_project_key" value="<?php echo esc_attr( $key ? $key : $post->post_name ); ?>" class="regular-text" placeholder="balfour">
			<span class="description"><?php esc_html_e( 'Used by hero/card gallery triggers (e.g. balfour, harrison).', 'denson-construction' ); ?></span>
		</p>
		<p style="display:flex;align-items:center;gap:8px;padding-top:20px;">
			<input type="checkbox" id="dcs_project_show_in_grid" name="dcs_project_show_in_grid" value="1" <?php checked( $show_in_grid, '1' ); ?>>
			<label for="dcs_project_show_in_grid"><strong><?php esc_html_e( 'Show in Homepage "Selected work" grid', 'denson-construction' ); ?></strong></label>
		</p>
	</div>
	<p class="description"><?php esc_html_e( 'Tip: Set the Excerpt for the short description shown inside the lightbox gallery sidebar. Set the Featured Image to override the default cover photo.', 'denson-construction' ); ?></p>
	<?php
}

/**
 * Render interactive Project Gallery meta box (supports Media Library + bundled theme paths).
 *
 * @param WP_Post $post Current post.
 */
function dcs_render_project_gallery_meta_box( $post ) {
	$gallery = get_post_meta( $post->ID, '_dcs_project_gallery', true );
	if ( ! is_array( $gallery ) ) {
		$gallery = array();
	}
	$stages = array( 'Before', 'During', 'After', 'Framing', 'Exterior', 'Finished' );
	?>
	<div class="dcs-gallery-manager" id="dcsGalleryManager">
		<div class="dcs-gallery-toolbar">
			<button type="button" class="button button-primary" id="dcsAddGalleryPhotos">
				<?php esc_html_e( '+ Add Photos from Media Library', 'denson-construction' ); ?>
			</button>
			<span class="description">
				<?php
				printf(
					/* translators: %d: number of photos */
					esc_html__( '%d photo(s) currently attached. Assign a stage to each photo to power the lightbox filter pills.', 'denson-construction' ),
					count( $gallery )
				);
				?>
			</span>
		</div>

		<ul class="dcs-gallery-list" id="dcsGalleryList">
			<?php foreach ( $gallery as $index => $item ) :
				$stage  = ! empty( $item['stage'] ) ? (string) $item['stage'] : 'After';
				$att_id = ! empty( $item['attachment_id'] ) ? absint( $item['attachment_id'] ) : 0;
				$src    = ! empty( $item['src'] ) ? (string) $item['src'] : '';
				$w      = ! empty( $item['w'] ) ? absint( $item['w'] ) : 1600;
				$h      = ! empty( $item['h'] ) ? absint( $item['h'] ) : 1067;
				$thumb  = $att_id ? (string) wp_get_attachment_image_url( $att_id, 'thumbnail' ) : dcs_asset_url( $src );
				?>
				<li class="dcs-gallery-item">
					<img class="dcs-gallery-item__thumb" src="<?php echo esc_url( $thumb ); ?>" alt="">
					<div class="dcs-gallery-item__controls">
						<input type="hidden" name="dcs_gallery[attachment_id][]" value="<?php echo esc_attr( (string) $att_id ); ?>">
						<input type="hidden" name="dcs_gallery[src][]" value="<?php echo esc_attr( $src ); ?>">
						<input type="hidden" name="dcs_gallery[w][]" value="<?php echo esc_attr( (string) $w ); ?>">
						<input type="hidden" name="dcs_gallery[h][]" value="<?php echo esc_attr( (string) $h ); ?>">
						<label class="screen-reader-text"><?php esc_html_e( 'Stage', 'denson-construction' ); ?></label>
						<select name="dcs_gallery[stage][]">
							<?php foreach ( $stages as $st ) : ?>
								<option value="<?php echo esc_attr( $st ); ?>" <?php selected( $stage, $st ); ?>><?php echo esc_html( $st ); ?></option>
							<?php endforeach; ?>
							<?php if ( ! in_array( $stage, $stages, true ) ) : ?>
								<option value="<?php echo esc_attr( $stage ); ?>" selected><?php echo esc_html( $stage ); ?></option>
							<?php endif; ?>
						</select>
						<div class="dcs-gallery-item__btns">
							<button type="button" class="button button-small dcs-move-up" title="<?php esc_attr_e( 'Move earlier', 'denson-construction' ); ?>">&larr;</button>
							<button type="button" class="button button-small dcs-move-down" title="<?php esc_attr_e( 'Move later', 'denson-construction' ); ?>">&rarr;</button>
							<button type="button" class="button button-small button-link-delete dcs-remove-photo"><?php esc_html_e( 'Remove', 'denson-construction' ); ?></button>
						</div>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
	<?php
}

/**
 * Render Press & Media meta box.
 *
 * @param WP_Post $post Current post.
 */
function dcs_render_press_meta_box( $post ) {
	wp_nonce_field( 'dcs_save_press', 'dcs_press_nonce' );
	$kind       = get_post_meta( $post->ID, '_dcs_press_kind', true );
	$url        = get_post_meta( $post->ID, '_dcs_press_url', true );
	$eyebrow    = get_post_meta( $post->ID, '_dcs_press_eyebrow', true );
	$subtitle   = get_post_meta( $post->ID, '_dcs_press_subtitle', true );
	$cta_label  = get_post_meta( $post->ID, '_dcs_press_cta_label', true );
	$logo_style = get_post_meta( $post->ID, '_dcs_press_logo_style', true );
	?>
	<div class="dcs-meta-grid">
		<p>
			<label for="dcs_press_kind"><strong><?php esc_html_e( 'Item Type', 'denson-construction' ); ?></strong></label><br>
			<select id="dcs_press_kind" name="dcs_press_kind">
				<option value="article" <?php selected( $kind, 'article' ); ?>><?php esc_html_e( 'Featured Press Article (Logo Card)', 'denson-construction' ); ?></option>
				<option value="mention" <?php selected( $kind, 'mention' ); ?>><?php esc_html_e( 'Award / Press Mention (Roster Row)', 'denson-construction' ); ?></option>
				<option value="video" <?php selected( $kind, 'video' ); ?>><?php esc_html_e( 'YouTube / Video Playlist Card', 'denson-construction' ); ?></option>
			</select>
		</p>
		<p>
			<label for="dcs_press_logo_style"><strong><?php esc_html_e( 'Logo Height Preset (Articles)', 'denson-construction' ); ?></strong></label><br>
			<select id="dcs_press_logo_style" name="dcs_press_logo_style">
				<option value="default" <?php selected( $logo_style, 'default' ); ?>><?php esc_html_e( 'Standard (34px max)', 'denson-construction' ); ?></option>
				<option value="wdet" <?php selected( $logo_style, 'wdet' ); ?>><?php esc_html_e( 'Tall badge (38px max)', 'denson-construction' ); ?></option>
				<option value="neideas" <?php selected( $logo_style, 'neideas' ); ?>><?php esc_html_e( 'Compact wide (30px max)', 'denson-construction' ); ?></option>
			</select>
		</p>
		<p class="dcs-meta-full">
			<label for="dcs_press_url"><strong><?php esc_html_e( 'External Link URL', 'denson-construction' ); ?></strong></label><br>
			<input type="url" id="dcs_press_url" name="dcs_press_url" value="<?php echo esc_attr( $url ); ?>" class="large-text" placeholder="https://...">
		</p>
		<p>
			<label for="dcs_press_eyebrow"><strong><?php esc_html_e( 'Eyebrow (Video cards)', 'denson-construction' ); ?></strong></label><br>
			<input type="text" id="dcs_press_eyebrow" name="dcs_press_eyebrow" value="<?php echo esc_attr( $eyebrow ); ?>" class="regular-text" placeholder="Watch / YouTube">
		</p>
		<p>
			<label for="dcs_press_cta_label"><strong><?php esc_html_e( 'Link CTA Text', 'denson-construction' ); ?></strong></label><br>
			<input type="text" id="dcs_press_cta_label" name="dcs_press_cta_label" value="<?php echo esc_attr( $cta_label ); ?>" class="regular-text" placeholder="Read the story / Open playlist">
		</p>
		<p class="dcs-meta-full">
			<label for="dcs_press_subtitle"><strong><?php esc_html_e( 'Subtitle (Video cards)', 'denson-construction' ); ?></strong></label><br>
			<input type="text" id="dcs_press_subtitle" name="dcs_press_subtitle" value="<?php echo esc_attr( $subtitle ); ?>" class="large-text">
		</p>
	</div>
	<p class="description"><?php esc_html_e( 'Upload the publication logo or video thumbnail as the Featured Image.', 'denson-construction' ); ?></p>
	<?php
}

/**
 * Render Quote Request details meta box (read-only submission + status dropdown + secure file downloads).
 *
 * @param WP_Post $post Current post.
 */
function dcs_render_quote_meta_box( $post ) {
	wp_nonce_field( 'dcs_save_quote_status', 'dcs_quote_nonce' );
	$name    = get_post_meta( $post->ID, '_dcs_quote_name', true );
	$company = get_post_meta( $post->ID, '_dcs_quote_company', true );
	$email   = get_post_meta( $post->ID, '_dcs_quote_email', true );
	$phone   = get_post_meta( $post->ID, '_dcs_quote_phone', true );
	$type    = get_post_meta( $post->ID, '_dcs_quote_type', true );
	$address = get_post_meta( $post->ID, '_dcs_quote_address', true );
	$message = get_post_meta( $post->ID, '_dcs_quote_message', true );
	$files   = get_post_meta( $post->ID, '_dcs_quote_files', true );
	$status  = get_post_meta( $post->ID, '_dcs_quote_status', true );
	$notes   = get_post_meta( $post->ID, '_dcs_quote_notes', true );
	$status  = $status ? $status : 'new';

	$statuses = array(
		'new'      => __( 'New', 'denson-construction' ),
		'reviewed' => __( 'Reviewed', 'denson-construction' ),
		'quoted'   => __( 'Quoted', 'denson-construction' ),
		'won'      => __( 'Booked / Won', 'denson-construction' ),
		'archived' => __( 'Archived', 'denson-construction' ),
	);
	?>
	<table class="form-table dcs-submission-table">
		<tr>
			<th><?php esc_html_e( 'Status', 'denson-construction' ); ?></th>
			<td>
				<select name="dcs_quote_status">
					<?php foreach ( $statuses as $key => $label ) : ?>
						<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $status, $key ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
			</td>
		</tr>
		<tr>
			<th><?php esc_html_e( 'Client Name', 'denson-construction' ); ?></th>
			<td><strong><?php echo esc_html( $name ); ?></strong></td>
		</tr>
		<?php if ( $company ) : ?>
			<tr>
				<th><?php esc_html_e( 'Company / Agency', 'denson-construction' ); ?></th>
				<td><?php echo esc_html( $company ); ?></td>
			</tr>
		<?php endif; ?>
		<tr>
			<th><?php esc_html_e( 'Email', 'denson-construction' ); ?></th>
			<td><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></td>
		</tr>
		<tr>
			<th><?php esc_html_e( 'Phone', 'denson-construction' ); ?></th>
			<td><a href="<?php echo esc_url( dcs_phone_href( $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></td>
		</tr>
		<tr>
			<th><?php esc_html_e( 'Project Type', 'denson-construction' ); ?></th>
			<td><?php echo esc_html( $type ? $type : '—' ); ?></td>
		</tr>
		<tr>
			<th><?php esc_html_e( 'Property Address / ZIP', 'denson-construction' ); ?></th>
			<td><?php echo esc_html( $address ? $address : '—' ); ?></td>
		</tr>
		<tr>
			<th><?php esc_html_e( 'Scope / Budget / Deadline', 'denson-construction' ); ?></th>
			<td><div class="dcs-quote-message"><?php echo $message ? nl2br( esc_html( $message ) ) : '—'; ?></div></td>
		</tr>
		<tr>
			<th><?php esc_html_e( 'Attached Blueprints', 'denson-construction' ); ?></th>
			<td>
				<?php if ( is_array( $files ) && ! empty( $files ) ) : ?>
					<ul class="dcs-file-downloads">
						<?php foreach ( $files as $idx => $file ) :
							$dl_url = wp_nonce_url(
								add_query_arg(
									array(
										'action'  => 'dcs_download_blueprint',
										'post_id' => $post->ID,
										'idx'     => $idx,
									),
									admin_url( 'admin-post.php' )
								),
								'dcs_download_blueprint_' . $post->ID . '_' . $idx
							);
							$size_label = ! empty( $file['size'] ) ? size_format( (int) $file['size'] ) : '';
							?>
							<li>
								<a class="button button-secondary" href="<?php echo esc_url( $dl_url ); ?>">
									<?php echo esc_html( $file['original_name'] ); ?>
								</a>
								<?php if ( $size_label ) : ?>
									<span class="description"><?php echo esc_html( $size_label ); ?></span>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php else : ?>
					<span class="description"><?php esc_html_e( 'No files attached.', 'denson-construction' ); ?></span>
				<?php endif; ?>
			</td>
		</tr>
		<tr>
			<th><label for="dcs_quote_notes"><?php esc_html_e( 'Internal Team Notes', 'denson-construction' ); ?></label></th>
			<td><textarea id="dcs_quote_notes" name="dcs_quote_notes" rows="4" class="large-text"><?php echo esc_textarea( $notes ); ?></textarea></td>
		</tr>
	</table>
	<?php
}

/**
 * Render Waitlist entry details meta box.
 *
 * @param WP_Post $post Current post.
 */
function dcs_render_waitlist_meta_box( $post ) {
	$name  = get_post_meta( $post->ID, '_dcs_wl_name', true );
	$email = get_post_meta( $post->ID, '_dcs_wl_email', true );
	$topic = get_post_meta( $post->ID, '_dcs_wl_topic', true );
	?>
	<table class="form-table dcs-submission-table">
		<tr>
			<th><?php esc_html_e( 'Topic', 'denson-construction' ); ?></th>
			<td><strong><?php echo esc_html( $topic ); ?></strong></td>
		</tr>
		<tr>
			<th><?php esc_html_e( 'Name', 'denson-construction' ); ?></th>
			<td><?php echo esc_html( $name ); ?></td>
		</tr>
		<tr>
			<th><?php esc_html_e( 'Email', 'denson-construction' ); ?></th>
			<td><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></td>
		</tr>
		<tr>
			<th><?php esc_html_e( 'Submitted', 'denson-construction' ); ?></th>
			<td><?php echo esc_html( get_the_date( 'F j, Y g:i a', $post ) ); ?></td>
		</tr>
	</table>
	<?php
}

/**
 * Save custom post type meta fields securely.
 *
 * @param int $post_id Saved post ID.
 */
function dcs_save_meta_boxes( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	// Service.
	if ( isset( $_POST['dcs_service_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['dcs_service_nonce'] ) ), 'dcs_save_service' ) ) {
		$num          = isset( $_POST['dcs_service_num'] ) ? sanitize_text_field( wp_unslash( $_POST['dcs_service_num'] ) ) : '';
		$tier         = isset( $_POST['dcs_service_tier'] ) ? sanitize_text_field( wp_unslash( $_POST['dcs_service_tier'] ) ) : 'featured';
		$tier         = in_array( $tier, array( 'featured', 'compact' ), true ) ? $tier : 'featured';
		$short_desc   = isset( $_POST['dcs_service_short_desc'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dcs_service_short_desc'] ) ) : '';
		$form_type    = isset( $_POST['dcs_service_form_type'] ) ? sanitize_text_field( wp_unslash( $_POST['dcs_service_form_type'] ) ) : '';
		$footer_label = isset( $_POST['dcs_service_footer_label'] ) ? sanitize_text_field( wp_unslash( $_POST['dcs_service_footer_label'] ) ) : '';
		$key          = isset( $_POST['dcs_service_key'] ) ? sanitize_key( wp_unslash( $_POST['dcs_service_key'] ) ) : '';

		update_post_meta( $post_id, '_dcs_service_num', $num );
		update_post_meta( $post_id, '_dcs_service_tier', $tier );
		update_post_meta( $post_id, '_dcs_service_short_desc', $short_desc );
		update_post_meta( $post_id, '_dcs_service_form_type', $form_type );
		update_post_meta( $post_id, '_dcs_service_footer_label', $footer_label );
		if ( $key ) {
			update_post_meta( $post_id, '_dcs_service_key', $key );
		}
	}

	// Project & Gallery.
	if ( isset( $_POST['dcs_project_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['dcs_project_nonce'] ) ), 'dcs_save_project' ) ) {
		$type         = isset( $_POST['dcs_project_type'] ) ? sanitize_text_field( wp_unslash( $_POST['dcs_project_type'] ) ) : '';
		$location     = isset( $_POST['dcs_project_location'] ) ? sanitize_text_field( wp_unslash( $_POST['dcs_project_location'] ) ) : '';
		$badge_label  = isset( $_POST['dcs_project_badge_label'] ) ? sanitize_text_field( wp_unslash( $_POST['dcs_project_badge_label'] ) ) : '';
		$form_type    = isset( $_POST['dcs_project_form_type'] ) ? sanitize_text_field( wp_unslash( $_POST['dcs_project_form_type'] ) ) : '';
		$key          = isset( $_POST['dcs_project_key'] ) ? sanitize_key( wp_unslash( $_POST['dcs_project_key'] ) ) : '';
		$show_in_grid = isset( $_POST['dcs_project_show_in_grid'] ) ? '1' : '0';

		update_post_meta( $post_id, '_dcs_project_type', $type );
		update_post_meta( $post_id, '_dcs_project_location', $location );
		update_post_meta( $post_id, '_dcs_project_badge_label', $badge_label );
		update_post_meta( $post_id, '_dcs_project_form_type', $form_type );
		update_post_meta( $post_id, '_dcs_project_show_in_grid', $show_in_grid );
		if ( $key ) {
			update_post_meta( $post_id, '_dcs_project_key', $key );
		}

		$gallery_clean = array();
		if ( isset( $_POST['dcs_gallery'] ) && is_array( $_POST['dcs_gallery'] ) ) {
			$raw_att   = isset( $_POST['dcs_gallery']['attachment_id'] ) ? (array) wp_unslash( $_POST['dcs_gallery']['attachment_id'] ) : array();
			$raw_src   = isset( $_POST['dcs_gallery']['src'] ) ? (array) wp_unslash( $_POST['dcs_gallery']['src'] ) : array();
			$raw_stage = isset( $_POST['dcs_gallery']['stage'] ) ? (array) wp_unslash( $_POST['dcs_gallery']['stage'] ) : array();
			$raw_w     = isset( $_POST['dcs_gallery']['w'] ) ? (array) wp_unslash( $_POST['dcs_gallery']['w'] ) : array();
			$raw_h     = isset( $_POST['dcs_gallery']['h'] ) ? (array) wp_unslash( $_POST['dcs_gallery']['h'] ) : array();

			$count = max( count( $raw_att ), count( $raw_src ) );
			for ( $i = 0; $i < $count; $i++ ) {
				$att_id = isset( $raw_att[ $i ] ) ? absint( $raw_att[ $i ] ) : 0;
				$src    = isset( $raw_src[ $i ] ) ? sanitize_text_field( (string) $raw_src[ $i ] ) : '';
				if ( ! $att_id && '' === $src ) {
					continue;
				}
				$stage = isset( $raw_stage[ $i ] ) ? sanitize_text_field( (string) $raw_stage[ $i ] ) : 'After';
				$w     = isset( $raw_w[ $i ] ) ? absint( $raw_w[ $i ] ) : 1600;
				$h     = isset( $raw_h[ $i ] ) ? absint( $raw_h[ $i ] ) : 1067;

				$gallery_clean[] = array(
					'attachment_id' => $att_id,
					'src'           => $src,
					'stage'         => $stage ? $stage : 'After',
					'w'             => $w ? $w : 1600,
					'h'             => $h ? $h : 1067,
				);
			}
		}
		update_post_meta( $post_id, '_dcs_project_gallery', $gallery_clean );
	}

	// Press.
	if ( isset( $_POST['dcs_press_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['dcs_press_nonce'] ) ), 'dcs_save_press' ) ) {
		$kind       = isset( $_POST['dcs_press_kind'] ) ? sanitize_text_field( wp_unslash( $_POST['dcs_press_kind'] ) ) : 'article';
		$kind       = in_array( $kind, array( 'article', 'mention', 'video' ), true ) ? $kind : 'article';
		$url        = isset( $_POST['dcs_press_url'] ) ? esc_url_raw( wp_unslash( $_POST['dcs_press_url'] ) ) : '';
		$eyebrow    = isset( $_POST['dcs_press_eyebrow'] ) ? sanitize_text_field( wp_unslash( $_POST['dcs_press_eyebrow'] ) ) : '';
		$subtitle   = isset( $_POST['dcs_press_subtitle'] ) ? sanitize_text_field( wp_unslash( $_POST['dcs_press_subtitle'] ) ) : '';
		$cta_label  = isset( $_POST['dcs_press_cta_label'] ) ? sanitize_text_field( wp_unslash( $_POST['dcs_press_cta_label'] ) ) : '';
		$logo_style = isset( $_POST['dcs_press_logo_style'] ) ? sanitize_key( wp_unslash( $_POST['dcs_press_logo_style'] ) ) : 'default';

		update_post_meta( $post_id, '_dcs_press_kind', $kind );
		update_post_meta( $post_id, '_dcs_press_url', $url );
		update_post_meta( $post_id, '_dcs_press_eyebrow', $eyebrow );
		update_post_meta( $post_id, '_dcs_press_subtitle', $subtitle );
		update_post_meta( $post_id, '_dcs_press_cta_label', $cta_label );
		update_post_meta( $post_id, '_dcs_press_logo_style', $logo_style );
	}

	// Quote status & internal notes.
	if ( isset( $_POST['dcs_quote_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['dcs_quote_nonce'] ) ), 'dcs_save_quote_status' ) ) {
		$allowed = array( 'new', 'reviewed', 'quoted', 'won', 'archived' );
		$status  = isset( $_POST['dcs_quote_status'] ) ? sanitize_key( wp_unslash( $_POST['dcs_quote_status'] ) ) : 'new';
		$status  = in_array( $status, $allowed, true ) ? $status : 'new';
		$notes   = isset( $_POST['dcs_quote_notes'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dcs_quote_notes'] ) ) : '';

		update_post_meta( $post_id, '_dcs_quote_status', $status );
		update_post_meta( $post_id, '_dcs_quote_notes', $notes );
	}
}
add_action( 'save_post', 'dcs_save_meta_boxes' );

/* ---------- Admin list table columns ---------- */

add_filter(
	'manage_dcs_service_posts_columns',
	static function ( $cols ) {
		return array(
			'cb'       => $cols['cb'],
			'dcs_num'  => __( '#', 'denson-construction' ),
			'title'    => __( 'Service', 'denson-construction' ),
			'dcs_tier' => __( 'Card Style', 'denson-construction' ),
			'dcs_type' => __( 'Quote Form Type', 'denson-construction' ),
			'date'     => $cols['date'],
		);
	}
);
add_action(
	'manage_dcs_service_posts_custom_column',
	static function ( $col, $post_id ) {
		if ( 'dcs_num' === $col ) {
			echo esc_html( get_post_meta( $post_id, '_dcs_service_num', true ) );
		} elseif ( 'dcs_tier' === $col ) {
			$tier = get_post_meta( $post_id, '_dcs_service_tier', true );
			echo esc_html( 'compact' === $tier ? __( 'Compact', 'denson-construction' ) : __( 'Featured', 'denson-construction' ) );
		} elseif ( 'dcs_type' === $col ) {
			echo esc_html( get_post_meta( $post_id, '_dcs_service_form_type', true ) );
		}
	},
	10,
	2
);

add_filter(
	'manage_dcs_project_posts_columns',
	static function ( $cols ) {
		return array(
			'cb'         => $cols['cb'],
			'title'      => __( 'Project', 'denson-construction' ),
			'dcs_ptype'  => __( 'Category', 'denson-construction' ),
			'dcs_photos' => __( 'Photos', 'denson-construction' ),
			'dcs_grid'   => __( 'Homepage Grid', 'denson-construction' ),
			'date'       => $cols['date'],
		);
	}
);
add_action(
	'manage_dcs_project_posts_custom_column',
	static function ( $col, $post_id ) {
		if ( 'dcs_ptype' === $col ) {
			echo esc_html( get_post_meta( $post_id, '_dcs_project_type', true ) );
		} elseif ( 'dcs_photos' === $col ) {
			$g = get_post_meta( $post_id, '_dcs_project_gallery', true );
			echo esc_html( is_array( $g ) ? (string) count( $g ) : '0' );
		} elseif ( 'dcs_grid' === $col ) {
			$show = get_post_meta( $post_id, '_dcs_project_show_in_grid', true );
			echo '0' === (string) $show ? esc_html__( 'Hero / Direct only', 'denson-construction' ) : esc_html__( 'Visible', 'denson-construction' );
		}
	},
	10,
	2
);

add_filter(
	'manage_dcs_press_posts_columns',
	static function ( $cols ) {
		return array(
			'cb'       => $cols['cb'],
			'title'    => __( 'Headline / Title', 'denson-construction' ),
			'dcs_kind' => __( 'Type', 'denson-construction' ),
			'dcs_url'  => __( 'Link', 'denson-construction' ),
			'date'     => $cols['date'],
		);
	}
);
add_action(
	'manage_dcs_press_posts_custom_column',
	static function ( $col, $post_id ) {
		if ( 'dcs_kind' === $col ) {
			$kind   = get_post_meta( $post_id, '_dcs_press_kind', true );
			$labels = array(
				'video'   => __( 'Video Playlist', 'denson-construction' ),
				'mention' => __( 'Award / Mention', 'denson-construction' ),
				'article' => __( 'Featured Press', 'denson-construction' ),
			);
			echo esc_html( isset( $labels[ $kind ] ) ? $labels[ $kind ] : $labels['article'] );
		} elseif ( 'dcs_url' === $col ) {
			$url = get_post_meta( $post_id, '_dcs_press_url', true );
			if ( $url ) {
				printf( '<a href="%s" target="_blank" rel="noopener">%s &nearr;</a>', esc_url( $url ), esc_html( wp_parse_url( $url, PHP_URL_HOST ) ) );
			}
		}
	},
	10,
	2
);

add_filter(
	'manage_dcs_quote_posts_columns',
	static function ( $cols ) {
		return array(
			'cb'         => $cols['cb'],
			'title'      => __( 'Request', 'denson-construction' ),
			'dcs_status' => __( 'Status', 'denson-construction' ),
			'dcs_email'  => __( 'Email', 'denson-construction' ),
			'dcs_phone'  => __( 'Phone', 'denson-construction' ),
			'dcs_qtype'  => __( 'Project Type', 'denson-construction' ),
			'dcs_files'  => __( 'Blueprints', 'denson-construction' ),
			'date'       => __( 'Received', 'denson-construction' ),
		);
	}
);
add_action(
	'manage_dcs_quote_posts_custom_column',
	static function ( $col, $post_id ) {
		switch ( $col ) {
			case 'dcs_status':
				$st = get_post_meta( $post_id, '_dcs_quote_status', true );
				$st = $st ? $st : 'new';
				printf( '<span class="dcs-status-pill dcs-status-pill--%s">%s</span>', esc_attr( $st ), esc_html( ucfirst( $st ) ) );
				break;
			case 'dcs_email':
				$email = get_post_meta( $post_id, '_dcs_quote_email', true );
				printf( '<a href="mailto:%s">%s</a>', esc_attr( $email ), esc_html( $email ) );
				break;
			case 'dcs_phone':
				echo esc_html( get_post_meta( $post_id, '_dcs_quote_phone', true ) );
				break;
			case 'dcs_qtype':
				echo esc_html( get_post_meta( $post_id, '_dcs_quote_type', true ) );
				break;
			case 'dcs_files':
				$files = get_post_meta( $post_id, '_dcs_quote_files', true );
				echo esc_html( is_array( $files ) ? (string) count( $files ) : '0' );
				break;
		}
	},
	10,
	2
);

add_filter(
	'manage_dcs_waitlist_posts_columns',
	static function ( $cols ) {
		return array(
			'cb'           => $cols['cb'],
			'title'        => __( 'Subscriber', 'denson-construction' ),
			'dcs_wl_topic' => __( 'Topic', 'denson-construction' ),
			'dcs_wl_email' => __( 'Email', 'denson-construction' ),
			'date'         => __( 'Joined', 'denson-construction' ),
		);
	}
);
add_action(
	'manage_dcs_waitlist_posts_custom_column',
	static function ( $col, $post_id ) {
		if ( 'dcs_wl_topic' === $col ) {
			echo esc_html( get_post_meta( $post_id, '_dcs_wl_topic', true ) );
		} elseif ( 'dcs_wl_email' === $col ) {
			$email = get_post_meta( $post_id, '_dcs_wl_email', true );
			printf( '<a href="mailto:%s">%s</a>', esc_attr( $email ), esc_html( $email ) );
		}
	},
	10,
	2
);

/**
 * Add "Export CSV" button above Quote Requests and Waitlist admin tables.
 *
 * @param string $which Top or bottom table nav.
 */
function dcs_admin_export_button( $which ) {
	if ( 'top' !== $which ) {
		return;
	}
	$screen = get_current_screen();
	if ( ! $screen || ! in_array( $screen->post_type, array( 'dcs_quote', 'dcs_waitlist' ), true ) ) {
		return;
	}
	$url = wp_nonce_url(
		add_query_arg(
			array(
				'action' => 'dcs_export_csv',
				'type'   => $screen->post_type,
			),
			admin_url( 'admin-post.php' )
		),
		'dcs_export_csv_' . $screen->post_type
	);
	printf(
		'<div class="alignleft actions"><a href="%s" class="button">%s</a></div>',
		esc_url( $url ),
		esc_html__( 'Export CSV', 'denson-construction' )
	);
}
add_action( 'manage_posts_extra_tablenav', 'dcs_admin_export_button' );

/**
 * Escape CSV cell value to defend against spreadsheet formula injection.
 *
 * @param string $value Raw cell text.
 * @return string
 */
function dcs_csv_safe( $value ) {
	$value = (string) $value;
	if ( '' !== $value && in_array( $value[0], array( '=', '+', '-', '@', "\t", "\r" ), true ) ) {
		return "'" . $value;
	}
	return $value;
}

/**
 * Handle CSV export for Quote Requests and Waitlist Signups.
 */
function dcs_handle_export_csv() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Unauthorized.', 'denson-construction' ), 403 );
	}
	$type = isset( $_GET['type'] ) ? sanitize_key( wp_unslash( $_GET['type'] ) ) : '';
	if ( ! in_array( $type, array( 'dcs_quote', 'dcs_waitlist' ), true ) ) {
		wp_die( esc_html__( 'Invalid export type.', 'denson-construction' ), 400 );
	}
	check_admin_referer( 'dcs_export_csv_' . $type );

	$posts = get_posts(
		array(
			'post_type'      => $type,
			'post_status'    => array( 'private', 'publish' ),
			'posts_per_page' => 2000,
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);

	$filename = ( 'dcs_quote' === $type ? 'denson-quotes-' : 'denson-waitlist-' ) . gmdate( 'Y-m-d' ) . '.csv';
	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename="' . $filename . '"' );

	$out = fopen( 'php://output', 'w' );
	if ( ! $out ) {
		exit;
	}

	if ( 'dcs_quote' === $type ) {
		fputcsv( $out, array( 'Date', 'Status', 'Name', 'Company', 'Email', 'Phone', 'Project Type', 'Property Address', 'Files', 'Message' ) );
		foreach ( $posts as $p ) {
			$files = get_post_meta( $p->ID, '_dcs_quote_files', true );
			$names = is_array( $files ) ? implode( '; ', wp_list_pluck( $files, 'original_name' ) ) : '';
			fputcsv(
				$out,
				array_map(
					'dcs_csv_safe',
					array(
						get_the_date( 'Y-m-d H:i', $p ),
						get_post_meta( $p->ID, '_dcs_quote_status', true ),
						get_post_meta( $p->ID, '_dcs_quote_name', true ),
						get_post_meta( $p->ID, '_dcs_quote_company', true ),
						get_post_meta( $p->ID, '_dcs_quote_email', true ),
						get_post_meta( $p->ID, '_dcs_quote_phone', true ),
						get_post_meta( $p->ID, '_dcs_quote_type', true ),
						get_post_meta( $p->ID, '_dcs_quote_address', true ),
						$names,
						get_post_meta( $p->ID, '_dcs_quote_message', true ),
					)
				)
			);
		}
	} else {
		fputcsv( $out, array( 'Date', 'Topic', 'Name', 'Email' ) );
		foreach ( $posts as $p ) {
			fputcsv(
				$out,
				array_map(
					'dcs_csv_safe',
					array(
						get_the_date( 'Y-m-d H:i', $p ),
						get_post_meta( $p->ID, '_dcs_wl_topic', true ),
						get_post_meta( $p->ID, '_dcs_wl_name', true ),
						get_post_meta( $p->ID, '_dcs_wl_email', true ),
					)
				)
			);
		}
	}

	fclose( $out );
	exit;
}
add_action( 'admin_post_dcs_export_csv', 'dcs_handle_export_csv' );

/**
 * Securely stream an attached blueprint file to logged-in administrators.
 */
function dcs_handle_download_blueprint() {
	$post_id = isset( $_GET['post_id'] ) ? absint( $_GET['post_id'] ) : 0;
	$idx     = isset( $_GET['idx'] ) ? absint( $_GET['idx'] ) : 0;

	if ( ! $post_id || ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Unauthorized.', 'denson-construction' ), 403 );
	}
	check_admin_referer( 'dcs_download_blueprint_' . $post_id . '_' . $idx );

	$files = get_post_meta( $post_id, '_dcs_quote_files', true );
	if ( ! is_array( $files ) || ! isset( $files[ $idx ] ) ) {
		wp_die( esc_html__( 'File not found.', 'denson-construction' ), 404 );
	}

	$entry    = $files[ $idx ];
	$uploads  = wp_upload_dir();
	$base_dir = realpath( trailingslashit( $uploads['basedir'] ) . 'dcs-blueprints' );
	$stored   = isset( $entry['stored_name'] ) ? basename( (string) $entry['stored_name'] ) : '';
	$target   = $base_dir && $stored ? realpath( $base_dir . DIRECTORY_SEPARATOR . $stored ) : false;

	if ( ! $base_dir || ! $target || 0 !== strpos( $target, $base_dir . DIRECTORY_SEPARATOR ) || ! is_file( $target ) ) {
		wp_die( esc_html__( 'File no longer exists on disk.', 'denson-construction' ), 404 );
	}

	$download_name = sanitize_file_name( (string) ( $entry['original_name'] ?? $stored ) );
	$mime          = ! empty( $entry['mime'] ) ? (string) $entry['mime'] : 'application/octet-stream';

	nocache_headers();
	header( 'X-Content-Type-Options: nosniff' );
	header( 'Content-Type: ' . $mime );
	header( 'Content-Disposition: attachment; filename="' . $download_name . '"' );
	header( 'Content-Length: ' . (string) filesize( $target ) );
	readfile( $target ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_readfile
	exit;
}
add_action( 'admin_post_dcs_download_blueprint', 'dcs_handle_download_blueprint' );

/**
 * Clean up stored blueprint files when a Quote Request is permanently deleted.
 *
 * @param int $post_id Post ID being deleted.
 */
function dcs_delete_quote_files( $post_id ) {
	if ( 'dcs_quote' !== get_post_type( $post_id ) ) {
		return;
	}
	$files = get_post_meta( $post_id, '_dcs_quote_files', true );
	if ( ! is_array( $files ) ) {
		return;
	}
	$uploads  = wp_upload_dir();
	$base_dir = realpath( trailingslashit( $uploads['basedir'] ) . 'dcs-blueprints' );
	if ( ! $base_dir ) {
		return;
	}
	foreach ( $files as $entry ) {
		$stored = isset( $entry['stored_name'] ) ? basename( (string) $entry['stored_name'] ) : '';
		$target = $stored ? realpath( $base_dir . DIRECTORY_SEPARATOR . $stored ) : false;
		if ( $target && 0 === strpos( $target, $base_dir . DIRECTORY_SEPARATOR ) && is_file( $target ) ) {
			wp_delete_file( $target );
		}
	}
}
add_action( 'before_delete_post', 'dcs_delete_quote_files' );
