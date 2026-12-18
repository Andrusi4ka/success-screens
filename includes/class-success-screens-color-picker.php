<?php
/**
 * The color fields' picker (Pickr): its files, the palette and the texts.
 * The fields themselves: Success_Screens_Fields::color(); the behaviour:
 * assets/js/color-picker.js.
 *
 * @package Success_Screens
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Success_Screens_Color_Picker {

	const PICKR_VERSION = '1.9.1';

	public static function enqueue() {
		$vendor = SUCCESS_SCREENS_URL . 'vendor/pickr/';
		wp_enqueue_style( 'success-screens-pickr', $vendor . 'classic.min.css', array(), self::PICKR_VERSION );
		wp_enqueue_script( 'success-screens-pickr', $vendor . 'pickr.min.js', array(), self::PICKR_VERSION, true );
		success_screens_enqueue_style( 'color-picker' );
		$handle = success_screens_enqueue_script( 'color-picker', array( 'success-screens-pickr' ) );
		wp_localize_script(
			$handle,
			'successScreensColors',
			array(
				'swatches' => Success_Screens_Palette::colors(),
				'i18n'     => self::texts(),
			)
		);
	}

	/**
	 * Pickr's own texts (its i18n keys), plus Default and the eyedropper.
	 *
	 * @return array
	 */
	private static function texts() {
		return array(
			'ui:dialog'       => __( 'Color picker', 'success-screens' ),
			'btn:swatch'      => __( 'Color', 'success-screens' ),
			'btn:cancel'      => __( 'Cancel', 'success-screens' ),
			'aria:btn:cancel' => __( 'Back to the color it had when opened', 'success-screens' ),
			'aria:input'      => __( 'Color value', 'success-screens' ),
			'aria:palette'    => __( 'Color and brightness', 'success-screens' ),
			'aria:hue'        => __( 'Hue', 'success-screens' ),
			'aria:opacity'    => __( 'Opacity', 'success-screens' ),
			'default'         => __( 'Default', 'success-screens' ),
			'defaultLabel'    => __( 'Back to the default color', 'success-screens' ),
			'eyedropper'      => __( 'Pick a color from the screen', 'success-screens' ),
		);
	}
}
