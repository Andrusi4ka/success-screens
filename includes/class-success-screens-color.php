<?php
/**
 * Color values: "#rrggbb", or "rgba(r,g,b,a)" when not fully opaque.
 *
 * @package Success_Screens
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Success_Screens_Color {

	/**
	 * A clean color: "#rrggbb" or "rgba(r,g,b,a)"; $default for anything else.
	 * Accepts "#rgb", "#rrggbb", "rgb()" and "rgba()".
	 *
	 * @param mixed  $value   Posted color.
	 * @param string $default Fallback.
	 * @return string
	 */
	public static function sanitize( $value, $default ) {
		$value = strtolower( preg_replace( '/\s+/', '', (string) $value ) );
		$hex   = self::hex( $value );
		if ( '' !== $hex ) {
			return $hex;
		}
		if ( preg_match( '/^rgba?\((\d{1,3}),(\d{1,3}),(\d{1,3})(?:,(\d*\.?\d+))?\)$/', $value, $m ) ) {
			$alpha = isset( $m[4] ) ? min( 1, (float) $m[4] ) : 1;
			$rgb   = array( min( 255, (int) $m[1] ), min( 255, (int) $m[2] ), min( 255, (int) $m[3] ) );
			return $alpha >= 1 ? vsprintf( '#%02x%02x%02x', $rgb ) : self::rgba( $rgb, $alpha );
		}
		return $default;
	}

	/**
	 * "#rrggbb" from "#rgb" or "#rrggbb"; '' for anything else.
	 *
	 * @param string $value Color.
	 * @return string
	 */
	public static function hex( $value ) {
		$value = strtolower( trim( (string) $value ) );
		if ( preg_match( '/^#([0-9a-f])([0-9a-f])([0-9a-f])$/', $value, $m ) ) {
			return '#' . $m[1] . $m[1] . $m[2] . $m[2] . $m[3] . $m[3];
		}
		return preg_match( '/^#[0-9a-f]{6}$/', $value ) ? $value : '';
	}

	/**
	 * @param int[] $rgb   Red, green, blue.
	 * @param float $alpha 0–1.
	 * @return string
	 */
	private static function rgba( $rgb, $alpha ) {
		$alpha = rtrim( rtrim( number_format( max( 0, $alpha ), 2, '.', '' ), '0' ), '.' );
		return 'rgba(' . implode( ',', $rgb ) . ',' . ( '' === $alpha ? '0' : $alpha ) . ')';
	}
}
