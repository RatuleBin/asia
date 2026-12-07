<?php
/** Isolated helper regressions. Run with PHP 8+; no WordPress install required. */
define( 'ABSPATH', __DIR__ );
function add_action( ...$args ) {}
function trailingslashit( $path ) { return rtrim( $path, '/' ) . '/'; }
function wp_delete_file( $path ) { unlink( $path ); }
require dirname( __DIR__ ) . '/inc/rest-api.php';
set_error_handler( static function ( $severity, $message ) { throw new RuntimeException( $message ); } );
$checks = 0;
function verify( $condition, $name ) {
	global $checks;
	if ( ! $condition ) { throw new RuntimeException( $name ); }
	++$checks;
}
verify( array() === dcs_normalize_uploaded_files( array() ), 'empty upload' );
verify( array() === dcs_normalize_uploaded_files( array( 'error' => 0 ) ), 'missing filename' );
verify( array() === dcs_normalize_uploaded_files( array( 'name' => array( array( 'nested' ) ) ) ), 'nested malformed name' );
verify( array() === dcs_normalize_uploaded_files( array( 'name' => '', 'error' => UPLOAD_ERR_NO_FILE ) ), 'no-file sentinel' );
$single = dcs_normalize_uploaded_files( array( 'name' => 'plan.pdf', 'type' => 'application/pdf', 'error' => 0, 'tmp_name' => '/tmp/plan', 'size' => 20 ) );
verify( 1 === count( $single ) && 'plan.pdf' === $single[0]['name'], 'single upload retained' );
$multiple = dcs_normalize_uploaded_files( array( 'name' => array( 'a.pdf', 'b.png' ), 'error' => array( 0, 0 ), 'size' => array( 10, 20 ) ) );
verify( 2 === count( $multiple ) && 20 === $multiple[1]['size'], 'multiple uploads retained' );
$directory = sys_get_temp_dir() . '/dcs-regression-' . uniqid();
mkdir( $directory );
file_put_contents( $directory . '/owned.pdf', 'test' );
file_put_contents( $directory . '/keep.pdf', 'keep' );
dcs_cleanup_blueprint_files( $directory, array( array( 'stored_name' => 'owned.pdf' ) ) );
verify( ! file_exists( $directory . '/owned.pdf' ), 'failed transaction file removed' );
verify( file_exists( $directory . '/keep.pdf' ), 'unrelated file preserved' );
unlink( $directory . '/keep.pdf' );
rmdir( $directory );
echo $checks . " PHP regression checks passed\n";
