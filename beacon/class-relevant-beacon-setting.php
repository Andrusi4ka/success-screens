<?php
/**
 * The switch, for a plugin's settings page. One for the whole site: every
 * plugin of ours shows the same.
 *
 * @package Relevant_Beacon
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Relevant_Beacon_Setting {

	public static function init() {
		// Switched on again: report at once. Off: forget what was waiting.
		add_action( 'update_option_' . Relevant_Beacon_State::ENABLED, array( __CLASS__, 'changed' ), 10, 0 );
		add_action( 'add_option_' . Relevant_Beacon_State::ENABLED, array( __CLASS__, 'changed' ), 10, 0 );
	}

	/**
	 * @param string $group The settings group of the page it is on.
	 */
	public static function register( $group ) {
		register_setting(
			$group,
			Relevant_Beacon_State::ENABLED,
			array(
				'type'              => 'string',
				'sanitize_callback' => array( __CLASS__, 'sanitize' ),
				'default'           => '1',
				'show_in_rest'      => false,
			)
		);
	}

	/**
	 * @param mixed $value Posted.
	 * @return string "1" or "0".
	 */
	public static function sanitize( $value ) {
		return '1' === $value ? '1' : '0';
	}

	public static function changed() {
		if ( Relevant_Beacon_State::is_enabled() ) {
			Relevant_Beacon_Sender::request();
			return;
		}
		Relevant_Beacon_State::forget_events( wp_list_pluck( Relevant_Beacon_State::queue(), 'id' ) );
		Relevant_Beacon_Sender::unschedule();
	}

	public static function render() {
		include __DIR__ . '/views/setting.php';
	}
}
