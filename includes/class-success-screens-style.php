<?php
/**
 * A success screen's look as CSS variables (inline style) and classes.
 * assets/css/screen.css and animations.css use them.
 *
 * @package Success_Screens
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Success_Screens_Style {

	/**
	 * Screen field => CSS variable; 'px' when it is a size.
	 */
	const VARS = array(
		'bg_color'          => array( '--ss-bg', '' ),
		'title_color'       => array( '--ss-title-color', '' ),
		'text_color'        => array( '--ss-text-color', '' ),
		'button_bg'         => array( '--ss-button-bg', '' ),
		'button_color'      => array( '--ss-button-color', '' ),
		'button_border'     => array( '--ss-button-border', '' ),
		'button_radius'     => array( '--ss-button-radius', 'px' ),
		'border_color'      => array( '--ss-border-color', '' ),
		'border_width'      => array( '--ss-border-width', 'px' ),
		'padding'           => array( '--ss-padding', 'px' ),
		'radius'            => array( '--ss-radius', 'px' ),
		'anim_size'         => array( '--ss-anim-size', 'px' ),
		'button_media_size' => array( '--ss-media-size', 'px' ),
	);

	/**
	 * Inline style: the screen's variables and its animation's.
	 *
	 * @param array $settings Success screen settings.
	 * @return string
	 */
	public static function inline( $settings ) {
		$vars = array();
		foreach ( self::VARS as $field => $var ) {
			$vars[ $var[0] ] = $settings[ $field ] . $var[1];
		}
		$vars = array_merge( $vars, self::animation_vars( $settings, $settings['animation'] ) );
		return self::to_css( $vars );
	}

	/**
	 * An animation's colors as CSS variables.
	 *
	 * @param array  $settings Success screen settings.
	 * @param string $key      Animation key.
	 * @return array var => value
	 */
	public static function animation_vars( $settings, $key ) {
		$vars = array();
		foreach ( Success_Screens_Animations::controls( $key ) as $control => $def ) {
			$value = isset( $settings['anim'][ $key ][ $control ] ) ? $settings['anim'][ $key ][ $control ] : $def[2];
			$vars[ Success_Screens_Animations::css_var( $control ) ] = $value;
		}
		return $vars;
	}

	/**
	 * @param array $settings Success screen settings.
	 * @return string The screen's classes.
	 */
	public static function classes( $settings ) {
		return implode(
			' ',
			array(
				'success-screen',
				'success-screen--align-' . $settings['align'],
				'success-screen--shadow-' . $settings['shadow'],
				'success-screen--media-' . $settings['button_media_pos'],
			)
		);
	}

	/**
	 * @param array $vars var => value.
	 * @return string
	 */
	public static function to_css( $vars ) {
		$css = '';
		foreach ( $vars as $var => $value ) {
			$css .= $var . ':' . $value . ';';
		}
		return $css;
	}
}
