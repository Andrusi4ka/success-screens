<?php
/**
 * The animations a success screen can show: their names, the colors each
 * one has, and its SVG (views/animations/<key>.php). The motion
 * itself is in assets/js/animations/<key>.js.
 *
 * @package Success_Screens
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Success_Screens_Animations {

	const NONE = 'none';

	/**
	 * key => [ 'label' => name, 'controls' => [ control => [ type, label, default ] ] ].
	 * Control type: 'color'. Colors start as the theme's primary color
	 * (Success_Screens_Theme_Color), white for a check drawn on a circle.
	 *
	 * @return array
	 */
	public static function all() {
		$primary = Success_Screens_Theme_Color::primary();
		return array(
			'check'   => array(
				'label'    => __( 'Check burst', 'success-screens' ),
				'controls' => array(
					'ring_color' => array( 'color', __( 'Ring', 'success-screens' ), $primary ),
					'mark_color' => array( 'color', __( 'Check', 'success-screens' ), $primary ),
					'fill_color' => array( 'color', __( 'Flash', 'success-screens' ), $primary ),
					'rays_color' => array( 'color', __( 'Rays', 'success-screens' ), $primary ),
				),
			),
			'ring'    => array(
				'label'    => __( 'Ring and check', 'success-screens' ),
				'controls' => array(
					'ring_color'  => array( 'color', __( 'Ring', 'success-screens' ), $primary ),
					'check_color' => array( 'color', __( 'Check', 'success-screens' ), $primary ),
				),
			),
			'circles' => array(
				'label'    => __( 'Circles', 'success-screens' ),
				'controls' => array(
					'outer_color' => array( 'color', __( 'Outer circle', 'success-screens' ), $primary ),
					'inner_color' => array( 'color', __( 'Inner circle', 'success-screens' ), $primary ),
					'check_color' => array( 'color', __( 'Check', 'success-screens' ), '#ffffff' ),
				),
			),
		);
	}

	/**
	 * @param string $key Animation key.
	 * @return bool
	 */
	public static function exists( $key ) {
		return isset( self::all()[ $key ] );
	}

	/**
	 * @param string $key Animation key.
	 * @return array control => [ type, label, default ]
	 */
	public static function controls( $key ) {
		$all = self::all();
		return isset( $all[ $key ] ) ? $all[ $key ]['controls'] : array();
	}

	/**
	 * Default values of every animation's controls.
	 *
	 * @return array key => [ control => value ]
	 */
	public static function defaults() {
		$out = array();
		foreach ( self::all() as $key => $animation ) {
			foreach ( $animation['controls'] as $control => $def ) {
				$out[ $key ][ $control ] = $def[2];
			}
		}
		return $out;
	}

	/**
	 * The CSS variable of a control: ring_color → --ssa-ring-color.
	 *
	 * @param string $control Control key.
	 * @return string
	 */
	public static function css_var( $control ) {
		return '--ssa-' . str_replace( '_', '-', $control );
	}

	/**
	 * An animation's SVG. Every call gets its own IDs (masks), so the same
	 * animation can be on a page more than once.
	 *
	 * @param string $key Animation key.
	 * @return string
	 */
	public static function svg( $key ) {
		if ( ! self::exists( $key ) ) {
			return '';
		}
		ob_start();
		success_screens_view( 'animations/' . $key, array( 'uid' => wp_unique_id( 'ssa-' ) ) );
		return trim( ob_get_clean() );
	}
}
