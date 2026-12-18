<?php
/**
 * Form fields of the success screen editor. Each prints a labelled control;
 * $data becomes data-* attributes that tell assets/js/editor.js how the
 * control changes the preview.
 *
 * @package Success_Screens
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Success_Screens_Fields {

	const NAME = 'success_screen';

	/**
	 * success_screen[a][b]… for the keys given.
	 *
	 * @param string ...$keys Keys.
	 * @return string
	 */
	public static function name( ...$keys ) {
		return self::NAME . '[' . implode( '][', $keys ) . ']';
	}

	/**
	 * A swatch that opens the color picker (assets/js/color-picker.js); the
	 * value ("#rrggbb" or "rgba()") in a hidden input.
	 */
	public static function color( $label, $name, $value, $default, $data = array() ) {
		printf(
			'<div class="sse-field sse-field--color"><span class="sse-field__label">%1$s</span><span class="ss-color" data-default="%2$s"><input type="hidden" class="ss-color__value" name="%3$s" value="%4$s"%5$s><button type="button" class="ss-color__swatch" aria-label="%6$s" aria-expanded="false"><span class="ss-color__chip"></span></button></span></div>',
			esc_html( $label ),
			esc_attr( $default ),
			esc_attr( $name ),
			esc_attr( $value ),
			self::data( $data ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped there.
			/* translators: %s: the color's name (Background, Title…). */
			esc_attr( sprintf( __( '%s: choose a color', 'success-screens' ), $label ) )
		);
	}

	/**
	 * A color of the screen's own (bg_color, button_bg…): its default from the
	 * schema, its CSS variable from Success_Screens_Style.
	 *
	 * @param string $label    Label.
	 * @param string $key      Field key.
	 * @param array  $settings Settings.
	 */
	public static function screen_color( $label, $key, $settings ) {
		$fields = Success_Screens_Schema::fields();
		self::color( $label, self::name( $key ), $settings[ $key ], $fields[ $key ]['default'], array( 'var' => Success_Screens_Style::VARS[ $key ][0] ) );
	}

	public static function number( $label, $name, $value, $limits, $data = array() ) {
		$limits  = wp_parse_args( $limits, array( 'min' => 0, 'max' => 100, 'step' => 1, 'unit' => '' ) );
		$control = sprintf(
			'<span class="sse-number"><input type="number" name="%s" value="%s" min="%s" max="%s" step="%s"%s><span class="sse-number__unit">%s</span></span>',
			esc_attr( $name ),
			esc_attr( $value ),
			esc_attr( $limits['min'] ),
			esc_attr( $limits['max'] ),
			esc_attr( $limits['step'] ),
			self::data( $data ),
			esc_html( $limits['unit'] )
		);
		self::wrap( $label, $control, 'number' );
	}

	public static function text( $label, $name, $value, $data = array(), $type = 'text' ) {
		$control = sprintf( '<input type="%s" class="widefat" name="%s" value="%s"%s>', esc_attr( $type ), esc_attr( $name ), esc_attr( $value ), self::data( $data ) );
		self::wrap( $label, $control, 'text' );
	}

	public static function textarea( $label, $name, $value, $data = array() ) {
		$control = sprintf( '<textarea class="widefat" rows="4" name="%s"%s>%s</textarea>', esc_attr( $name ), self::data( $data ), esc_textarea( $value ) );
		self::wrap( $label, $control, 'text' );
	}

	public static function select( $label, $name, $value, $options, $data = array() ) {
		$items = '';
		foreach ( $options as $key => $text ) {
			$items .= sprintf( '<option value="%s"%s>%s</option>', esc_attr( $key ), selected( $value, $key, false ), esc_html( $text ) );
		}
		$control = sprintf( '<select name="%s"%s>%s</select>', esc_attr( $name ), self::data( $data ), $items );
		self::wrap( $label, $control, 'select' );
	}

	/**
	 * @param string $label   Label text.
	 * @param string $control The control's HTML (escaped).
	 * @param string $type    Field type, for styling.
	 */
	private static function wrap( $label, $control, $type ) {
		printf(
			'<label class="sse-field sse-field--%s"><span class="sse-field__label">%s</span>%s</label>',
			esc_attr( $type ),
			esc_html( $label ),
			$control // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built escaped.
		);
	}

	/**
	 * @param array $data name => value, as data-ss-<name>.
	 * @return string
	 */
	private static function data( $data ) {
		$out = '';
		foreach ( $data as $key => $value ) {
			$out .= sprintf( ' data-ss-%s="%s"', esc_attr( $key ), esc_attr( $value ) );
		}
		return $out;
	}
}
