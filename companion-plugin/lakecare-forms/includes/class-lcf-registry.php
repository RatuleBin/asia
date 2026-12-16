<?php
/**
 * Finds every form in /forms/<name>/form.php, boots it, and owns the shared
 * "LakeCare Forms" admin menu.
 *
 * To add a form: create /forms/<name>/form.php that defines a class extending
 * LCF_Form and ends with `return 'Your_Class_Name';`. Nothing else to edit.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class LCF_Registry {

	private static $instance = null;

	/** @var LCF_Form[] keyed by form id */
	private $forms = array();

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {}

	public function boot() {
		foreach ( (array) glob( LCF_DIR . 'forms/*/form.php' ) as $file ) {
			$class = require_once $file;
			if ( is_string( $class ) && class_exists( $class ) && is_subclass_of( $class, 'LCF_Form' ) ) {
				$form = new $class();
				$form->boot();
				$this->forms[ $form->id() ] = $form;
			}
		}

		/**
		 * Lets other code react once all forms are loaded.
		 *
		 * @param LCF_Form[] $forms
		 */
		do_action( 'lcf_forms_loaded', $this->forms );

		add_action( 'admin_menu', array( $this, 'add_menu' ), 9 );
	}

	public function forms() {
		return $this->forms;
	}

	public function add_menu() {
		add_menu_page(
			'LakeCare Forms',
			'LakeCare Forms',
			'manage_options',
			LCF_MENU_SLUG,
			array( $this, 'render_overview' ),
			'dashicons-feedback',
			26
		);
		add_submenu_page( LCF_MENU_SLUG, 'LakeCare Forms', 'Overview', 'manage_options', LCF_MENU_SLUG, array( $this, 'render_overview' ) );
	}

	public function render_overview() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		?>
		<div class="wrap">
			<h1>LakeCare Forms</h1>
			<p>Manage contact inquiries and other form submissions here. Open a submissions list to search by title, name, organization, email, phone, or topic, review individual records, or use WordPress bulk actions to trash records. Form settings control recipients, confirmation emails, and whether entries are saved. Place a form on a page with its shortcode (in Elementor use a <em>Shortcode</em> widget).</p>
			<table class="widefat striped" style="max-width:900px">
				<thead>
					<tr><th>Form</th><th>Shortcode</th><th>Submissions</th><th>Settings</th></tr>
				</thead>
				<tbody>
					<?php foreach ( $this->forms as $form ) : ?>
						<tr>
							<td><strong><?php echo esc_html( $form->label() ); ?></strong></td>
							<td><code>[<?php echo esc_html( $form->shortcode() ); ?>]</code></td>
							<td>
								<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=' . $form->cpt() ) ); ?>">
									<?php echo esc_html( (int) wp_count_posts( $form->cpt() )->publish ); ?> saved
								</a>
							</td>
							<td><a href="<?php echo esc_url( admin_url( 'admin.php?page=' . $form->settings_slug() ) ); ?>">Open settings</a></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
		<?php
	}
}
