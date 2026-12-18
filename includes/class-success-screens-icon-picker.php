<?php
/**
 * The editor's icon picker (assets/js/icon-picker.js) and its texts.
 *
 * @package Success_Screens
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Success_Screens_Icon_Picker {

	/**
	 * @return string The picker script's handle.
	 */
	public static function enqueue() {
		success_screens_enqueue_style( 'icon-picker' );
		$handle = success_screens_enqueue_script( 'icon-picker' );
		wp_localize_script(
			$handle,
			'successScreensIcons',
			array(
				'url'     => Success_Screens_Icons::url(),
				'version' => Success_Screens_Icons::VERSION,
				'styles'  => array_map( 'esc_html', Success_Screens_Icons::styles() ),
				'i18n'    => array_map( 'esc_html', self::texts() ),
			)
		);
		return $handle;
	}

	/**
	 * @return array
	 */
	private static function texts() {
		return array(
			'title'   => __( 'Choose an icon', 'success-screens' ),
			'search'  => __( 'Search icons', 'success-screens' ),
			'close'   => __( 'Close', 'success-screens' ),
			'loading' => __( 'Loading…', 'success-screens' ),
			'empty'   => __( 'No icons found.', 'success-screens' ),
			'error'   => __( 'The icons could not be loaded.', 'success-screens' ),
			/* translators: %s: Font Awesome version. */
			'credit'  => sprintf( __( 'Icons: Font Awesome Free %s by Fonticons, Inc. — CC BY 4.0.', 'success-screens' ), Success_Screens_Icons::VERSION ),
		);
	}
}
