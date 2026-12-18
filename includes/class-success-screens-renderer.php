<?php
/**
 * A success screen's markup (views/screen.php): on the site, in the editor's
 * preview and on the tiles.
 *
 * @package Success_Screens
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Success_Screens_Renderer {

	/**
	 * @param array $settings Success screen settings (Success_Screens_Settings::get()).
	 * @param array $args     'title': the title, ready; 'text_html': the text, ready
	 *                        (else both as set); 'attrs': more root attributes.
	 * @return string
	 */
	public static function render( $settings, $args = array() ) {
		$args = wp_parse_args(
			$args,
			array(
				'title'     => $settings['title'],
				'text_html' => wpautop( $settings['text'] ),
				'attrs'     => array(),
			)
		);
		$has_animation = Success_Screens_Animations::exists( $settings['animation'] );

		ob_start();
		success_screens_view(
			'screen',
			array(
				's'         => $settings,
				'title'     => (string) $args['title'],
				'svg'       => $has_animation ? Success_Screens_Animations::svg( $settings['animation'] ) : '',
				'text_html' => $args['text_html'],
				'media'     => Success_Screens_Button_Media::html( $settings ),
				'attrs'     => array_merge( self::attrs( $settings, $has_animation ), $args['attrs'] ),
			)
		);
		return trim( ob_get_clean() );
	}

	/**
	 * @param array $settings      Success screen settings.
	 * @param bool  $has_animation Whether it shows an animation.
	 * @return array Root attributes.
	 */
	private static function attrs( $settings, $has_animation ) {
		$attrs = array(
			'class'      => Success_Screens_Style::classes( $settings ),
			'style'      => Success_Screens_Style::inline( $settings ),
			'data-speed' => $settings['anim_speed'],
		);
		if ( $has_animation ) {
			$attrs['data-animation'] = $settings['animation'];
		}
		return $attrs;
	}

	/**
	 * @param array $attrs name => value.
	 * @return string Escaped attributes.
	 */
	public static function attributes( $attrs ) {
		$out = '';
		foreach ( $attrs as $name => $value ) {
			$out .= ' ' . esc_attr( $name ) . '="' . esc_attr( (string) $value ) . '"';
		}
		return $out;
	}
}
