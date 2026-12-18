<?php
/**
 * "What's new" window after an update: the changelog of the versions since
 * the one a user last saw. It opens by itself on the plugin's screens; the
 * Dashboard gets a notice that opens it. Once per user, never after a first
 * install.
 *
 * @package Success_Screens
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Success_Screens_Whats_New {

	const OPTION_VERSION = 'success_screens_version';
	const OPTION_FROM    = 'success_screens_updated_from';
	const META_SEEN      = 'success_screens_seen_version';
	const AJAX           = 'success_screens_whats_new_seen';

	/** @var array|null Versions to show the current user. */
	private static $entries = null;

	public static function init() {
		add_action( 'admin_init', array( __CLASS__, 'track_version' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
		add_action( 'admin_notices', array( __CLASS__, 'notice' ) );
		add_action( 'admin_footer', array( __CLASS__, 'modal' ) );
		add_action( 'wp_ajax_' . self::AJAX, array( __CLASS__, 'ajax_seen' ) );
	}

	/**
	 * Remember a new version and the one before it. A first install has
	 * nothing new to show.
	 */
	public static function track_version() {
		$stored = get_option( self::OPTION_VERSION );
		if ( SUCCESS_SCREENS_VERSION === $stored ) {
			return;
		}
		$from = false === $stored ? SUCCESS_SCREENS_VERSION : (string) $stored;
		update_option( self::OPTION_VERSION, SUCCESS_SCREENS_VERSION );
		update_option( self::OPTION_FROM, $from );
		self::$entries = null;
	}

	/**
	 * @return array version => items, for the current user.
	 */
	public static function entries() {
		if ( null === self::$entries ) {
			self::$entries = self::work_out();
		}
		return self::$entries;
	}

	/**
	 * @return array See entries().
	 */
	private static function work_out() {
		if ( ! current_user_can( Success_Screens_Roles::ACCESS ) ) {
			return array();
		}
		$seen = (string) get_user_meta( get_current_user_id(), self::META_SEEN, true );
		$from = '' !== $seen ? $seen : (string) get_option( self::OPTION_FROM, SUCCESS_SCREENS_VERSION );
		if ( version_compare( $from, SUCCESS_SCREENS_VERSION, '>=' ) ) {
			return array();
		}
		return Success_Screens_Changelog::between( Success_Screens_Changelog::read(), $from, SUCCESS_SCREENS_VERSION );
	}

	/**
	 * @return string 'plugin' (opens by itself), 'dashboard' (notice) or ''.
	 */
	private static function place() {
		$screen = get_current_screen();
		if ( ! $screen ) {
			return '';
		}
		// The tiles, Settings (both "…success-screens…") and the editor.
		$on_plugin = Success_Screens_Post_Type::POST_TYPE === $screen->post_type
			|| false !== strpos( $screen->id, Success_Screens_List_Page::SLUG );
		if ( $on_plugin ) {
			return 'plugin';
		}
		return 'dashboard' === $screen->id ? 'dashboard' : '';
	}

	public static function enqueue() {
		if ( ! self::place() || ! self::entries() ) {
			return;
		}
		success_screens_enqueue_style( 'whats-new' );
		$handle = success_screens_enqueue_script( 'whats-new' );
		wp_localize_script(
			$handle,
			'successScreensWhatsNew',
			array(
				'ajaxUrl'  => admin_url( 'admin-ajax.php' ),
				'action'   => self::AJAX,
				'nonce'    => wp_create_nonce( self::AJAX ),
				'autoOpen' => 'plugin' === self::place(),
			)
		);
	}

	public static function notice() {
		if ( 'dashboard' === self::place() && self::entries() ) {
			success_screens_view( 'whats-new-notice' );
		}
	}

	public static function modal() {
		if ( self::place() && self::entries() ) {
			success_screens_view( 'whats-new-modal', array( 'entries' => self::entries() ) );
		}
	}

	public static function ajax_seen() {
		check_ajax_referer( self::AJAX );
		if ( ! is_user_logged_in() ) {
			wp_send_json_error( null, 403 );
		}
		update_user_meta( get_current_user_id(), self::META_SEEN, SUCCESS_SCREENS_VERSION );
		wp_send_json_success();
	}
}
