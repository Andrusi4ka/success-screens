<?php
/**
 * The theme's colors: Woodmart's own (Theme Settings), and the color new
 * screens start with — Woodmart's primary color, or green without Woodmart.
 *
 * @package Success_Screens
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Success_Screens_Theme_Color {

	const WOODMART_OPTION = 'xts-woodmart-options';
	const FALLBACK        = '#2cda94';

	/**
	 * Woodmart's own defaults, used while a color was never saved in
	 * Theme Settings (Woodmart then does not store it).
	 */
	const WOODMART_DEFAULTS = array(
		'primary-color'   => '#83b735',
		'secondary-color' => '#fbbc34',
		'link-color'      => '#333333',
	);

	/**
	 * The color new screens start with (animations, button).
	 *
	 * @return string
	 */
	public static function primary() {
		$color = self::woodmart( 'primary-color' );
		return '' !== $color ? $color : self::FALLBACK;
	}

	/**
	 * One of Woodmart's colors ('primary-color', 'link-color'…) as #rrggbb;
	 * '' without Woodmart.
	 *
	 * @param string $key Woodmart option key.
	 * @return string
	 */
	public static function woodmart( $key ) {
		if ( ! self::is_woodmart() ) {
			return '';
		}
		$color = self::hex( self::from_theme( $key ) );
		if ( '' === $color ) {
			$color = self::hex( self::from_option( $key ) );
		}
		if ( '' === $color && isset( self::WOODMART_DEFAULTS[ $key ] ) ) {
			$color = self::WOODMART_DEFAULTS[ $key ];
		}
		return $color;
	}

	/**
	 * Woodmart is the theme (or the parent theme), whatever its folder is called.
	 *
	 * @return bool
	 */
	private static function is_woodmart() {
		return function_exists( 'woodmart_get_opt' ) || 'woodmart' === get_template();
	}

	/**
	 * Through Woodmart itself: presets and its filters included. Its options
	 * are loaded on "wp", so not in every request (AJAX form sends).
	 *
	 * @param string $key Woodmart option key.
	 * @return mixed
	 */
	private static function from_theme( $key ) {
		return function_exists( 'woodmart_get_opt' ) ? woodmart_get_opt( $key ) : '';
	}

	/**
	 * Straight from Woodmart's saved Theme Settings.
	 *
	 * @param string $key Woodmart option key.
	 * @return mixed
	 */
	private static function from_option( $key ) {
		$options = get_option( self::WOODMART_OPTION );
		return is_array( $options ) && isset( $options[ $key ] ) ? $options[ $key ] : '';
	}

	/**
	 * A color as Woodmart keeps it — "#rrggbb", or [ 'idle' => color, … ].
	 *
	 * @param mixed $value Saved value.
	 * @return string #rrggbb, or ''.
	 */
	private static function hex( $value ) {
		if ( is_array( $value ) ) {
			$value = isset( $value['idle'] ) ? $value['idle'] : '';
		}
		return is_string( $value ) ? Success_Screens_Color::hex( $value ) : '';
	}
}
