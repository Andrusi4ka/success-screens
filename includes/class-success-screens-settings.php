<?php
/**
 * A success screen's saved settings (post meta), over the defaults.
 *
 * @package Success_Screens
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Success_Screens_Settings {

	const META = '_success_screen_settings';

	/**
	 * @param int $post_id Success screen ID; 0 for the defaults.
	 * @return array Every field and 'anim'.
	 */
	public static function get( $post_id ) {
		$defaults = Success_Screens_Schema::defaults();
		$saved    = $post_id ? get_post_meta( $post_id, self::META, true ) : array();
		if ( ! is_array( $saved ) ) {
			return $defaults;
		}
		$settings         = array_merge( $defaults, array_intersect_key( $saved, $defaults ) );
		$settings['anim'] = self::merge_anim( $defaults['anim'], isset( $saved['anim'] ) ? $saved['anim'] : array() );
		return $settings;
	}

	/**
	 * @param int   $post_id Success screen ID.
	 * @param array $input   Posted settings (unslashed).
	 */
	public static function save( $post_id, $input ) {
		// wp_slash(): update_post_meta() unslashes, which would eat backslashes in the text.
		update_post_meta( $post_id, self::META, wp_slash( Success_Screens_Sanitizer::sanitize( $input ) ) );
	}

	/**
	 * Saved animation values over the defaults, per animation.
	 *
	 * @param array $defaults key => [ control => value ].
	 * @param mixed $saved    Saved, the same shape.
	 * @return array
	 */
	private static function merge_anim( $defaults, $saved ) {
		if ( ! is_array( $saved ) ) {
			return $defaults;
		}
		foreach ( $defaults as $key => $values ) {
			if ( isset( $saved[ $key ] ) && is_array( $saved[ $key ] ) ) {
				$defaults[ $key ] = array_merge( $values, array_intersect_key( $saved[ $key ], $values ) );
			}
		}
		return $defaults;
	}
}
