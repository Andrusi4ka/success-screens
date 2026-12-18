<?php
/**
 * The theme's colors: Woodmart's own (Theme Settings), and the color new
 * screens start with — Woodmart's primary color, or green without it.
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
	 * '' without Woodmart or that color.
	 *
	 * @param string $key Woodmart option key.
	 * @return string
	 */
	public static function woodmart( $key ) {
		if ( 'woodmart' !== get_template() ) {
			return '';
		}
		$options = get_option( self::WOODMART_OPTION );
		$value   = is_array( $options ) && isset( $options[ $key ] ) ? $options[ $key ] : '';
		// Some are saved as [ 'idle' => color, 'hover' => color ].
		if ( is_array( $value ) ) {
			$value = isset( $value['idle'] ) ? $value['idle'] : '';
		}
		return Success_Screens_Color::hex( (string) $value );
	}
}
