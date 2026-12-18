<?php
/**
 * Success Screens → Settings: the roles with access, and the beacon's
 * switch. Site managers only.
 *
 * @package Success_Screens
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Success_Screens_Roles_Page {

	const PAGE  = 'success-screens-settings';
	const GROUP = 'success_screens_settings';

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_init', array( __CLASS__, 'register' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
	}

	public static function register() {
		register_setting(
			self::GROUP,
			Success_Screens_Roles::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( 'Success_Screens_Roles', 'sanitize' ),
				'default'           => array(),
				'show_in_rest'      => false,
			)
		);
		Relevant_Beacon_Setting::register( self::GROUP );
	}

	public static function menu() {
		add_submenu_page(
			Success_Screens_List_Page::SLUG,
			__( 'Success Screens settings', 'success-screens' ),
			__( 'Settings', 'success-screens' ),
			Success_Screens_Roles::MANAGE,
			self::PAGE,
			array( __CLASS__, 'render' )
		);
	}

	/**
	 * @param string $hook The admin page.
	 */
	public static function enqueue( $hook ) {
		if ( false !== strpos( (string) $hook, self::PAGE ) ) {
			success_screens_enqueue_style( 'accent' );
			success_screens_enqueue_style( 'settings' );
		}
	}

	public static function render() {
		if ( ! current_user_can( Success_Screens_Roles::MANAGE ) ) {
			return;
		}
		success_screens_view(
			'settings-page',
			array(
				'roles'   => wp_roles()->roles,
				'allowed' => Success_Screens_Roles::allowed(),
			)
		);
	}
}
