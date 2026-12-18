<?php
/**
 * PHPUnit bootstrap: the WordPress test suite (wp-phpunit, installed by
 * Composer) with this plugin loaded as a must-use plugin.
 */

$success_screens_root = dirname( __DIR__ );
$success_screens_deps = $success_screens_root . '/tests/vendor';

if ( ! file_exists( $success_screens_deps . '/autoload.php' ) ) {
	fwrite( STDERR, "Run `composer install` first.\n" );
	exit( 1 );
}

define( 'WP_TESTS_PHPUNIT_POLYFILLS_PATH', $success_screens_deps . '/yoast/phpunit-polyfills' );
putenv( 'WP_PHPUNIT__TESTS_CONFIG=' . __DIR__ . '/wp-tests-config.php' );

$success_screens_tests_dir = $success_screens_deps . '/wp-phpunit/wp-phpunit';
require_once $success_screens_tests_dir . '/includes/functions.php';

tests_add_filter(
	'muplugins_loaded',
	function () use ( $success_screens_root ) {
		require $success_screens_root . '/success-screens.php';
	}
);

require $success_screens_tests_dir . '/includes/bootstrap.php';
