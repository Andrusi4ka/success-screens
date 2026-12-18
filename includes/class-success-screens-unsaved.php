<?php
/**
 * "Leave without saving?" on the plugin's own screens: the Settings page
 * and a success screen's edit screen.
 *
 * A form opts in with the data-success-screens-unsaved attribute; on the
 * edit screen the script finds the post form itself (#post).
 *
 * @package Success_Screens
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Success_Screens_Unsaved {

	public static function init() {
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
	}

	public static function enqueue() {
		if ( self::is_plugin_screen() ) {
			success_screens_enqueue_script( 'unsaved' );
		}
	}

	/**
	 * @return bool
	 */
	private static function is_plugin_screen() {
		$screen = get_current_screen();
		if ( ! $screen ) {
			return false;
		}
		$is_editor   = 'post' === $screen->base && Success_Screens_Post_Type::POST_TYPE === $screen->post_type;
		$is_settings = false !== strpos( $screen->id, Success_Screens_Roles_Page::PAGE );
		return $is_editor || $is_settings;
	}
}
