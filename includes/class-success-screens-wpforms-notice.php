<?php
/**
 * WPForms is not a hard requirement (no "Requires Plugins" header: that
 * would lock WPForms on, and misses WPForms Lite's "wpforms-lite" folder).
 * Without it the plugin's own pages say so; the rest of the admin is left alone.
 *
 * @package Success_Screens
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Success_Screens_WPForms_Notice {

	public static function init() {
		add_action( 'admin_notices', array( __CLASS__, 'notice' ) );
	}

	/**
	 * @return bool Whether WPForms (Lite or Pro) is active.
	 */
	public static function is_active() {
		return defined( 'WPFORMS_VERSION' ) || function_exists( 'wpforms' );
	}

	public static function notice() {
		if ( self::is_active() || ! self::on_plugin_page() || ! current_user_can( Success_Screens_Roles::ACCESS ) ) {
			return;
		}
		printf(
			'<div class="notice notice-warning"><p>%s</p></div>',
			esc_html__( 'WPForms is not active: success screens show up only in WPForms confirmations. Install and activate WPForms (Lite or Pro) to use them.', 'success-screens' )
		);
	}

	/**
	 * @return bool Whether this is one of Success Screens' admin pages.
	 */
	private static function on_plugin_page() {
		$screen = get_current_screen();
		if ( ! $screen ) {
			return false;
		}
		return Success_Screens_Post_Type::POST_TYPE === $screen->post_type || false !== strpos( $screen->id, 'success-screens' );
	}
}
