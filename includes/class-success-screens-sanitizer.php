<?php
/**
 * Cleans posted success screen settings against the schema. Anything
 * missing or invalid falls back to its default.
 *
 * @package Success_Screens
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Success_Screens_Sanitizer {

	/**
	 * @param array $input Posted settings (unslashed).
	 * @return array Clean settings: every field and 'anim'.
	 */
	public static function sanitize( $input ) {
		$input = is_array( $input ) ? $input : array();
		$clean = array();
		foreach ( Success_Screens_Schema::fields() as $key => $field ) {
			$clean[ $key ] = self::field( $field, array_key_exists( $key, $input ) ? $input[ $key ] : null );
		}
		$clean['anim'] = self::animations( isset( $input['anim'] ) ? $input['anim'] : array() );
		return $clean;
	}

	/**
	 * @param array $field Schema field.
	 * @param mixed $value Posted value, null when missing.
	 * @return mixed
	 */
	private static function field( $field, $value ) {
		if ( null === $value || ! is_scalar( $value ) ) {
			return $field['default'];
		}
		switch ( $field['type'] ) {
			case 'text':
				return sanitize_text_field( $value );
			case 'textarea':
				return trim( wp_kses_post( $value ) );
			case 'url':
				return esc_url_raw( trim( $value ) );
			case 'color':
				return Success_Screens_Color::sanitize( $value, $field['default'] );
			case 'int':
				return (int) self::clamp( (int) $value, $field['min'], $field['max'] );
			case 'float':
				return round( self::clamp( (float) $value, $field['min'], $field['max'] ), 2 );
			case 'choice':
				return in_array( (string) $value, $field['choices'], true ) ? (string) $value : $field['default'];
			case 'icon':
				return Success_Screens_Icons::sanitize( $value );
			case 'image':
				return Success_Screens_Button_Media::sanitize_image( $value );
		}
		return $field['default'];
	}

	/**
	 * Every animation's colors.
	 *
	 * @param mixed $input animation => [ control => value ].
	 * @return array
	 */
	private static function animations( $input ) {
		$input = is_array( $input ) ? $input : array();
		$clean = array();
		foreach ( Success_Screens_Animations::all() as $key => $animation ) {
			$values = isset( $input[ $key ] ) && is_array( $input[ $key ] ) ? $input[ $key ] : array();
			foreach ( $animation['controls'] as $control => $def ) {
				$value                     = isset( $values[ $control ] ) && is_scalar( $values[ $control ] ) ? $values[ $control ] : $def[2];
				$clean[ $key ][ $control ] = Success_Screens_Color::sanitize( $value, $def[2] );
			}
		}
		return $clean;
	}

	/**
	 * @param int|float $value Number.
	 * @param int|float $min   Lowest.
	 * @param int|float $max   Highest.
	 * @return int|float
	 */
	private static function clamp( $value, $min, $max ) {
		return max( $min, min( $max, $value ) );
	}
}
