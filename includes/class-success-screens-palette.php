<?php
/**
 * The color picker's palette: the theme's colors (Woodmart's own when it is
 * the theme, and any theme's theme.json palette), then black, greys and
 * white. Each color once.
 *
 * @package Success_Screens
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Success_Screens_Palette {

	/**
	 * @return array [ [ 'color' => '#rrggbb', 'name' => string ], … ]
	 */
	public static function colors() {
		$all  = array();
		$seen = array();
		foreach ( array_merge( self::woodmart(), self::theme_json(), self::basic() ) as $entry ) {
			if ( '' === $entry['color'] || isset( $seen[ $entry['color'] ] ) ) {
				continue;
			}
			$seen[ $entry['color'] ] = true;
			$all[]                   = array(
				'color' => $entry['color'],
				'name'  => '' !== $entry['name'] ? $entry['name'] : $entry['color'],
			);
		}
		return $all;
	}

	/**
	 * Woodmart → Theme Settings: primary, secondary and link colors.
	 *
	 * @return array
	 */
	private static function woodmart() {
		$names  = array(
			'primary-color'   => __( 'Primary color', 'success-screens' ),
			'secondary-color' => __( 'Secondary color', 'success-screens' ),
			'link-color'      => __( 'Link color', 'success-screens' ),
		);
		$colors = array();
		foreach ( $names as $key => $name ) {
			$colors[] = array( 'color' => Success_Screens_Theme_Color::woodmart( $key ), 'name' => $name );
		}
		return $colors;
	}

	/**
	 * Any theme's palette (theme.json or its editor color palette).
	 *
	 * @return array
	 */
	private static function theme_json() {
		if ( ! function_exists( 'wp_get_global_settings' ) ) {
			return array();
		}
		$palette = wp_get_global_settings( array( 'color', 'palette', 'theme' ) );
		$colors  = array();
		foreach ( is_array( $palette ) ? $palette : array() as $entry ) {
			if ( is_array( $entry ) && isset( $entry['color'] ) ) {
				$colors[] = array(
					'color' => Success_Screens_Color::hex( (string) $entry['color'] ),
					'name'  => isset( $entry['name'] ) ? sanitize_text_field( (string) $entry['name'] ) : '',
				);
			}
		}
		return $colors;
	}

	/**
	 * @return array Black, greys and white, always there.
	 */
	private static function basic() {
		return array(
			array( 'color' => '#000000', 'name' => __( 'Black', 'success-screens' ) ),
			array( 'color' => '#444444', 'name' => __( 'Dark gray', 'success-screens' ) ),
			array( 'color' => '#888888', 'name' => __( 'Gray', 'success-screens' ) ),
			array( 'color' => '#cccccc', 'name' => __( 'Light gray', 'success-screens' ) ),
			array( 'color' => '#ffffff', 'name' => __( 'White', 'success-screens' ) ),
		);
	}
}
