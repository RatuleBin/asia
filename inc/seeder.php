<?php
/**
 * Automatic one-time default content seeder + Theme Setup screen under Appearance.
 *
 * Seeds all 7 Services, 4 Detroit Projects (with 59 gallery photos), and 5 Press/Video items
 * automatically upon theme activation without duplicating existing entries.
 *
 * @package Denson_Construction
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Idempotently seed missing Services, Projects, and Press/Media posts.
 *
 * @param bool $force Whether to check & seed even if initial seed flag is already set.
 * @return array{services: int, projects: int, press: int} Count of newly created posts.
 */
function dcs_seed_default_content( $force = false ) {
	$created = array(
		'services' => 0,
		'projects' => 0,
		'press'    => 0,
	);

	if ( ! $force && get_option( 'dcs_content_seeded_v2' ) ) {
		return $created;
	}

	// Ensure CPTs are registered before inserting posts.
	if ( ! post_type_exists( 'dcs_service' ) ) {
		dcs_register_post_types();
	}

	// 1. Seed Services.
	foreach ( dcs_get_default_services() as $index => $svc ) {
		$existing = get_posts(
			array(
				'post_type'      => 'dcs_service',
				'post_status'    => 'any',
				'meta_key'       => '_dcs_service_key',
				'meta_value'     => $svc['slug'],
				'fields'         => 'ids',
				'posts_per_page' => 1,
			)
		);
		if ( ! empty( $existing ) ) {
			continue;
		}
		$post_id = wp_insert_post(
			array(
				'post_type'    => 'dcs_service',
				'post_status'  => 'publish',
				'post_title'   => $svc['title'],
				'post_name'    => $svc['slug'],
				'post_excerpt' => $svc['short_desc'],
				'post_content' => implode( "\n\n", $svc['desc'] ),
				'menu_order'   => $index + 1,
			)
		);
		if ( $post_id && ! is_wp_error( $post_id ) ) {
			update_post_meta( $post_id, '_dcs_service_key', $svc['slug'] );
			update_post_meta( $post_id, '_dcs_service_num', $svc['num'] );
			update_post_meta( $post_id, '_dcs_service_tier', $svc['tier'] );
			update_post_meta( $post_id, '_dcs_service_short_desc', $svc['short_desc'] );
			update_post_meta( $post_id, '_dcs_service_form_type', $svc['form_type'] );
			update_post_meta( $post_id, '_dcs_service_footer_label', $svc['footer'] );
			update_post_meta( $post_id, '_dcs_fallback_img', $svc['img'] );
			update_post_meta( $post_id, '_dcs_fallback_alt', $svc['alt'] );
			++$created['services'];
		}
	}

	// 2. Seed Projects (with all 59 photo entries mapped to bundled theme WebP assets).
	foreach ( dcs_get_default_projects() as $proj ) {
		$existing = get_posts(
			array(
				'post_type'      => 'dcs_project',
				'post_status'    => 'any',
				'meta_key'       => '_dcs_project_key',
				'meta_value'     => $proj['slug'],
				'fields'         => 'ids',
				'posts_per_page' => 1,
			)
		);
		if ( ! empty( $existing ) ) {
			continue;
		}
		$post_id = wp_insert_post(
			array(
				'post_type'    => 'dcs_project',
				'post_status'  => 'publish',
				'post_title'   => $proj['title'],
				'post_name'    => $proj['slug'],
				'post_excerpt' => $proj['desc'],
				'post_content' => $proj['desc'],
				'menu_order'   => (int) $proj['order'],
			)
		);
		if ( $post_id && ! is_wp_error( $post_id ) ) {
			$gallery_rows = array();
			foreach ( $proj['images'] as $im ) {
				$gallery_rows[] = array(
					'attachment_id' => 0,
					'src'           => $im['src'],
					'stage'         => $im['stage'],
					'w'             => (int) $im['w'],
					'h'             => (int) $im['h'],
				);
			}
			update_post_meta( $post_id, '_dcs_project_key', $proj['slug'] );
			update_post_meta( $post_id, '_dcs_project_type', $proj['type'] );
			update_post_meta( $post_id, '_dcs_project_location', $proj['location'] );
			update_post_meta( $post_id, '_dcs_project_form_type', $proj['form_type'] );
			update_post_meta( $post_id, '_dcs_project_badge_label', $proj['badge_label'] );
			update_post_meta( $post_id, '_dcs_project_show_in_grid', $proj['show_in_grid'] ? '1' : '0' );
			update_post_meta( $post_id, '_dcs_fallback_img', $proj['cover'] );
			update_post_meta( $post_id, '_dcs_fallback_alt', $proj['cover_alt'] );
			update_post_meta( $post_id, '_dcs_project_gallery', $gallery_rows );
			++$created['projects'];
		}
	}

	// 3. Seed Press & Video items.
	foreach ( dcs_get_default_press() as $item ) {
		$existing = get_posts(
			array(
				'post_type'      => 'dcs_press',
				'post_status'    => 'any',
				'meta_key'       => '_dcs_press_key',
				'meta_value'     => $item['slug'],
				'fields'         => 'ids',
				'posts_per_page' => 1,
			)
		);
		if ( ! empty( $existing ) ) {
			continue;
		}
		$post_id = wp_insert_post(
			array(
				'post_type'   => 'dcs_press',
				'post_status' => 'publish',
				'post_title'  => $item['title'],
				'post_name'   => $item['slug'],
				'menu_order'  => (int) $item['order'],
			)
		);
		if ( $post_id && ! is_wp_error( $post_id ) ) {
			update_post_meta( $post_id, '_dcs_press_key', $item['slug'] );
			update_post_meta( $post_id, '_dcs_press_kind', $item['kind'] );
			update_post_meta( $post_id, '_dcs_press_url', $item['url'] );
			update_post_meta( $post_id, '_dcs_press_eyebrow', $item['eyebrow'] );
			update_post_meta( $post_id, '_dcs_press_subtitle', $item['subtitle'] );
			update_post_meta( $post_id, '_dcs_press_cta_label', $item['cta_label'] );
			update_post_meta( $post_id, '_dcs_press_logo_style', $item['logo_style'] );
			update_post_meta( $post_id, '_dcs_fallback_img', $item['img'] );
			update_post_meta( $post_id, '_dcs_fallback_alt', $item['img_alt'] );
			update_post_meta( $post_id, '_dcs_fallback_w', (int) $item['img_w'] );
			update_post_meta( $post_id, '_dcs_fallback_h', (int) $item['img_h'] );
			++$created['press'];
		}
	}

	update_option( 'dcs_content_seeded_v1', 1, false );
	update_option( 'dcs_content_seeded_v2', 1, false );
	return $created;
}

/**
 * Trigger seeding on theme activation and set sensible site title/tagline if still default.
 */
function dcs_on_activate_theme() {
	dcs_seed_default_content( false );

	$current_name = get_option( 'blogname' );
	if ( empty( $current_name ) || 'My Blog' === $current_name || 'WordPress' === $current_name ) {
		update_option( 'blogname', 'Denson Construction Services' );
	}
	$current_desc = get_option( 'blogdescription' );
	if ( empty( $current_desc ) || 'Just another WordPress site' === $current_desc ) {
		update_option( 'blogdescription', 'Detroit General Contractor' );
	}
}
add_action( 'after_switch_theme', 'dcs_on_activate_theme', 10 );

/**
 * Register Appearance → Denson Setup tools screen.
 */
function dcs_register_setup_page() {
	add_theme_page(
		__( 'Denson Theme Setup', 'denson-construction' ),
		__( 'Denson Setup', 'denson-construction' ),
		'manage_options',
		'dcs-setup',
		'dcs_render_setup_page'
	);
}
add_action( 'admin_menu', 'dcs_register_setup_page' );

/**
 * Render the Denson Setup admin screen.
 */
function dcs_render_setup_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$notice = '';
	if ( isset( $_POST['dcs_reseed_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['dcs_reseed_nonce'] ) ), 'dcs_reseed_action' ) ) {
		$created = dcs_seed_default_content( true );
		flush_rewrite_rules();
		$notice = sprintf(
			/* translators: 1: services created, 2: projects created, 3: press items created */
			__( 'Setup check complete: added %1$d service(s), %2$d project(s), and %3$d press/video item(s). Permalinks flushed.', 'denson-construction' ),
			$created['services'],
			$created['projects'],
			$created['press']
		);
	}

	$svc_count   = (int) wp_count_posts( 'dcs_service' )->publish;
	$proj_count  = (int) wp_count_posts( 'dcs_project' )->publish;
	$press_count = (int) wp_count_posts( 'dcs_press' )->publish;
	$quote_count = (int) wp_count_posts( 'dcs_quote' )->private + (int) wp_count_posts( 'dcs_quote' )->publish;
	$wl_count    = (int) wp_count_posts( 'dcs_waitlist' )->private + (int) wp_count_posts( 'dcs_waitlist' )->publish;
	?>
	<div class="wrap dcs-setup-wrap">
		<h1><?php esc_html_e( 'Denson Construction Services — Theme Setup', 'denson-construction' ); ?></h1>
		<?php if ( $notice ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php echo esc_html( $notice ); ?></p></div>
		<?php endif; ?>

		<div class="dcs-setup-cards">
			<div class="dcs-setup-card">
				<span class="dcs-setup-card__num"><?php echo esc_html( (string) $svc_count ); ?></span>
				<span class="dcs-setup-card__label"><?php esc_html_e( 'Published Services', 'denson-construction' ); ?></span>
				<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=dcs_service' ) ); ?>"><?php esc_html_e( 'Manage Services →', 'denson-construction' ); ?></a>
			</div>
			<div class="dcs-setup-card">
				<span class="dcs-setup-card__num"><?php echo esc_html( (string) $proj_count ); ?></span>
				<span class="dcs-setup-card__label"><?php esc_html_e( 'Published Projects', 'denson-construction' ); ?></span>
				<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=dcs_project' ) ); ?>"><?php esc_html_e( 'Manage Projects →', 'denson-construction' ); ?></a>
			</div>
			<div class="dcs-setup-card">
				<span class="dcs-setup-card__num"><?php echo esc_html( (string) $press_count ); ?></span>
				<span class="dcs-setup-card__label"><?php esc_html_e( 'Press & Media Items', 'denson-construction' ); ?></span>
				<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=dcs_press' ) ); ?>"><?php esc_html_e( 'Manage Press →', 'denson-construction' ); ?></a>
			</div>
			<div class="dcs-setup-card">
				<span class="dcs-setup-card__num"><?php echo esc_html( (string) $quote_count ); ?></span>
				<span class="dcs-setup-card__label"><?php esc_html_e( 'Quote Requests', 'denson-construction' ); ?></span>
				<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=dcs_quote' ) ); ?>"><?php esc_html_e( 'View Quotes →', 'denson-construction' ); ?></a>
			</div>
			<div class="dcs-setup-card">
				<span class="dcs-setup-card__num"><?php echo esc_html( (string) $wl_count ); ?></span>
				<span class="dcs-setup-card__label"><?php esc_html_e( 'Waitlist Signups', 'denson-construction' ); ?></span>
				<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=dcs_waitlist' ) ); ?>"><?php esc_html_e( 'View Waitlist →', 'denson-construction' ); ?></a>
			</div>
		</div>

		<div class="card" style="max-width:760px;padding:20px 24px;">
			<h2><?php esc_html_e( 'Quick Links', 'denson-construction' ); ?></h2>
			<p><?php esc_html_e( 'Edit homepage copy, phone/email, booking URLs, hero photo, Asia’s bio, certifications, and SEO settings in the WordPress Customizer.', 'denson-construction' ); ?></p>
			<p>
				<a class="button button-primary" href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>">
					<?php esc_html_e( 'Open Theme Customizer', 'denson-construction' ); ?>
				</a>
				<a class="button" href="<?php echo esc_url( admin_url( 'nav-menus.php' ) ); ?>">
					<?php esc_html_e( 'Edit Navigation Menus', 'denson-construction' ); ?>
				</a>
				<a class="button" href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener">
					<?php esc_html_e( 'View Live Homepage ↗', 'denson-construction' ); ?>
				</a>
			</p>
			<hr>
			<h3><?php esc_html_e( 'Seed Missing Default Content & Flush Permalinks', 'denson-construction' ); ?></h3>
			<p class="description"><?php esc_html_e( 'Safely adds any missing default Services, Detroit Projects (with all 59 photos), or Press items without overwriting your edits.', 'denson-construction' ); ?></p>
			<form method="post">
				<?php wp_nonce_field( 'dcs_reseed_action', 'dcs_reseed_nonce' ); ?>
				<button type="submit" class="button button-secondary">
					<?php esc_html_e( 'Restore Missing Defaults & Flush Permalinks', 'denson-construction' ); ?>
				</button>
			</form>
		</div>

		<div class="card" style="max-width:760px;padding:20px 24px;margin-top:16px;">
			<h2><?php esc_html_e( 'Quote & Waitlist REST Endpoints', 'denson-construction' ); ?></h2>
			<p><strong><?php esc_html_e( 'Quote submission endpoint:', 'denson-construction' ); ?></strong> <code><?php echo esc_html( rest_url( 'dcs/v1/quote' ) ); ?></code></p>
			<p><strong><?php esc_html_e( 'Waitlist signup endpoint:', 'denson-construction' ); ?></strong> <code><?php echo esc_html( rest_url( 'dcs/v1/waitlist' ) ); ?></code></p>
			<p class="description">
				<?php esc_html_e( 'All submissions are stored privately in WordPress and emailed via wp_mail(). For reliable email delivery on shared hosting, pair with any SMTP plugin (e.g. WP Mail SMTP or FluentSMTP). Uploaded blueprints are saved inside a protected wp-content/uploads/dcs-blueprints/ directory.', 'denson-construction' ); ?>
			</p>
		</div>
	</div>
	<?php
}

/**
 * Add a lightweight WP Dashboard widget summarizing recent leads.
 */
function dcs_register_dashboard_widget() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	wp_add_dashboard_widget(
		'dcs_leads_widget',
		__( 'Denson Construction — Recent Quote Requests', 'denson-construction' ),
		static function () {
			$quotes = get_posts(
				array(
					'post_type'      => 'dcs_quote',
					'post_status'    => array( 'private', 'publish' ),
					'posts_per_page' => 5,
					'orderby'        => 'date',
					'order'          => 'DESC',
				)
			);
			if ( empty( $quotes ) ) {
				echo '<p>' . esc_html__( 'No quote requests yet. Incoming blueprint submissions will appear here.', 'denson-construction' ) . '</p>';
			} else {
				echo '<ul style="margin:0;">';
				foreach ( $quotes as $q ) {
					$status = get_post_meta( $q->ID, '_dcs_quote_status', true ) ?: 'new';
					$type   = get_post_meta( $q->ID, '_dcs_quote_type', true );
					printf(
						'<li style="display:flex;justify-content:space-between;padding:6px 0;border-bottom:1px solid #eee;"><a href="%s"><strong>%s</strong>%s</a><span style="color:#666;font-size:12px;">%s &middot; %s</span></li>',
						esc_url( get_edit_post_link( $q->ID ) ),
						esc_html( $q->post_title ),
						$type ? ' — ' . esc_html( $type ) : '',
						esc_html( ucfirst( $status ) ),
						esc_html( get_the_date( 'M j', $q ) )
					);
				}
				echo '</ul>';
			}
			printf(
				'<p style="margin-top:12px;"><a href="%s">%s</a> &nbsp;|&nbsp; <a href="%s">%s</a></p>',
				esc_url( admin_url( 'edit.php?post_type=dcs_quote' ) ),
				esc_html__( 'All Quote Requests', 'denson-construction' ),
				esc_url( admin_url( 'edit.php?post_type=dcs_waitlist' ) ),
				esc_html__( 'Waitlist Signups', 'denson-construction' )
			);
		}
	);
}
add_action( 'wp_dashboard_setup', 'dcs_register_dashboard_widget' );
