<?php
/**
 * The site's side: the screens' styles and scripts where they may show.
 *
 * A form sent with AJAX gets its confirmation after the page has loaded, so
 * the files load with every WPForms form, ahead of time. A screen rendered
 * with the page (a form sent without AJAX, or the shortcode in a page)
 * loads them itself (Success_Screens_Shortcode).
 *
 * @package Success_Screens
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Success_Screens_Frontend {

	public static function init() {
		add_action( 'wpforms_frontend_output_before', array( __CLASS__, 'enqueue' ) );
	}

	public static function enqueue() {
		if ( is_admin() && ! wp_doing_ajax() ) {
			return;
		}
		if ( ! wp_style_is( 'success-screens-screen', 'registered' ) ) {
			Success_Screens_Assets::register();
		}
		$animations = Success_Screens_Assets::enqueue();
		wp_enqueue_script(
			'success-screens-frontend',
			SUCCESS_SCREENS_URL . 'assets/js/frontend.js',
			$animations,
			success_screens_asset_version( 'assets/js/frontend.js' ),
			true
		);
	}
}
