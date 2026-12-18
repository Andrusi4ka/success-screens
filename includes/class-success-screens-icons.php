<?php
/**
 * Font Awesome Free icons (assets/icons, see its README.txt): one is named
 * "style/name", e.g. "solid/check". Each set is read once a request.
 *
 * @package Success_Screens
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Success_Screens_Icons {

	const VERSION = '7.3.1';
	const HEIGHT  = 512;

	/**
	 * @var array style => [ name => [ width, path ] ]
	 */
	private static $sets = array();

	/**
	 * @return array style => label
	 */
	public static function styles() {
		return array(
			'solid'   => __( 'Solid', 'success-screens' ),
			'regular' => __( 'Regular', 'success-screens' ),
			'brands'  => __( 'Brands', 'success-screens' ),
		);
	}

	/**
	 * @return string URL of the folder with the JSON files.
	 */
	public static function url() {
		return SUCCESS_SCREENS_URL . 'assets/icons/';
	}

	/**
	 * An icon's [ width, path ], or null when there is no such icon.
	 *
	 * @param string $ref "style/name".
	 * @return array|null
	 */
	public static function get( $ref ) {
		$parts = explode( '/', (string) $ref );
		if ( 2 !== count( $parts ) || ! isset( self::styles()[ $parts[0] ] ) ) {
			return null;
		}
		$set = self::set( $parts[0] );
		return isset( $set[ $parts[1] ] ) ? $set[ $parts[1] ] : null;
	}

	/**
	 * @param mixed $ref Posted "style/name".
	 * @return string The same when it is an icon, else ''.
	 */
	public static function sanitize( $ref ) {
		$ref = is_string( $ref ) ? trim( $ref ) : '';
		return null !== self::get( $ref ) ? $ref : '';
	}

	/**
	 * An icon as SVG in the color of the text around it; '' when unknown.
	 *
	 * @param string $ref   "style/name".
	 * @param string $class The SVG's class.
	 * @return string
	 */
	public static function svg( $ref, $class = '' ) {
		$icon = self::get( $ref );
		if ( null === $icon ) {
			return '';
		}
		return sprintf(
			'<svg class="%1$s" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 %2$d %3$d" width="%2$d" height="%3$d" aria-hidden="true" focusable="false"><path fill="currentColor" d="%4$s"/></svg>',
			esc_attr( $class ),
			(int) $icon[0],
			self::HEIGHT,
			esc_attr( $icon[1] )
		);
	}

	/**
	 * @param string $style Style key.
	 * @return array name => [ width, path ]
	 */
	private static function set( $style ) {
		if ( ! isset( self::$sets[ $style ] ) ) {
			$file                 = SUCCESS_SCREENS_DIR . 'assets/icons/' . $style . '.json';
			$data                 = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- a local file.
			self::$sets[ $style ] = is_array( $data ) ? $data : array();
		}
		return self::$sets[ $style ];
	}
}
