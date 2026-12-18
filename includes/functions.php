<?php
/**
 * Small helpers shared by the plugin's classes.
 *
 * @package Success_Screens
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Version string for an asset: the plugin version plus the file's
 * modification time, so browsers fetch it again whenever it changes.
 *
 * @param string $path Path relative to the plugin folder.
 * @return string
 */
function success_screens_asset_version( $path ) {
	$time = @filemtime( SUCCESS_SCREENS_DIR . $path ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged -- a missing file keeps the plain version.
	return $time ? SUCCESS_SCREENS_VERSION . '.' . $time : SUCCESS_SCREENS_VERSION;
}

/**
 * Enqueue one of the plugin's stylesheets.
 *
 * @param string $name File name in assets/css, without ".css".
 */
function success_screens_enqueue_style( $name ) {
	$path = 'assets/css/' . $name . '.css';
	wp_enqueue_style( 'success-screens-' . $name, SUCCESS_SCREENS_URL . $path, array(), success_screens_asset_version( $path ) );
}

/**
 * Enqueue one of the plugin's scripts (in the footer).
 *
 * @param string $name File name in assets/js, without ".js".
 * @param array  $deps Script dependencies.
 * @return string The script handle.
 */
function success_screens_enqueue_script( $name, $deps = array() ) {
	$path   = 'assets/js/' . $name . '.js';
	$handle = 'success-screens-' . $name;
	wp_enqueue_script( $handle, SUCCESS_SCREENS_URL . $path, $deps, success_screens_asset_version( $path ), true );
	return $handle;
}

/**
 * Include a template from the views folder.
 *
 * @param string $name File name in views, without ".php".
 * @param array  $vars Variables made available to the template.
 */
function success_screens_view( $name, $vars = array() ) {
	extract( $vars, EXTR_SKIP ); // phpcs:ignore WordPress.PHP.DontExtract.extract_extract -- template variables.
	include SUCCESS_SCREENS_DIR . 'views/' . $name . '.php';
}
