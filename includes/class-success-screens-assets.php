<?php
/**
 * The screen's own styles and the animations' scripts, shared by the site,
 * the editor and the tiles.
 *
 * @package Success_Screens
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Success_Screens_Assets {

	const PLAYER = 'success-screens-player';

	public static function init() {
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'register' ), 5 );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'register' ), 5 );
	}

	public static function register() {
		self::register_style( 'animations', array() );
		self::register_style( 'screen', array( 'success-screens-animations' ) );
		self::register_script( 'animations/player', self::PLAYER, array() );
		foreach ( array_keys( Success_Screens_Animations::all() ) as $key ) {
			self::register_script( 'animations/' . $key, 'success-screens-anim-' . $key, array( self::PLAYER ) );
		}
	}

	/**
	 * Enqueue a screen's styles and every animation (the player included).
	 *
	 * @return string[] The animations' script handles.
	 */
	public static function enqueue() {
		wp_enqueue_style( 'success-screens-screen' );
		$handles = array();
		foreach ( array_keys( Success_Screens_Animations::all() ) as $key ) {
			$handles[] = 'success-screens-anim-' . $key;
			wp_enqueue_script( 'success-screens-anim-' . $key );
		}
		return $handles;
	}

	/**
	 * @param string $name File in assets/css, without ".css".
	 * @param array  $deps Dependencies.
	 */
	private static function register_style( $name, $deps ) {
		$path = 'assets/css/' . $name . '.css';
		wp_register_style( 'success-screens-' . $name, SUCCESS_SCREENS_URL . $path, $deps, success_screens_asset_version( $path ) );
	}

	/**
	 * @param string $name   File in assets/js, without ".js".
	 * @param string $handle Script handle.
	 * @param array  $deps   Dependencies.
	 */
	private static function register_script( $name, $handle, $deps ) {
		$path = 'assets/js/' . $name . '.js';
		wp_register_script( $handle, SUCCESS_SCREENS_URL . $path, $deps, success_screens_asset_version( $path ), true );
	}
}
