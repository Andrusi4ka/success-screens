<?php
/**
 * A success screen's settings: every field, its type, limits and default.
 * One place for the editor, sanitizing and the output.
 *
 * The animations' own colors are kept apart, under 'anim'
 * (Success_Screens_Animations), one set per animation, so switching the
 * animation keeps what was set for each.
 *
 * @package Success_Screens
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Success_Screens_Schema {

	/**
	 * field => [ 'type' => …, 'default' => …, more by type ].
	 * Types: text, textarea, url, color, int (min, max), float (min, max),
	 * choice (choices), icon ("style/name"), image (attachment ID).
	 *
	 * @return array
	 */
	public static function fields() {
		return array_merge( self::animation_fields(), self::content_fields(), self::button_media_fields(), self::color_fields(), self::layout_fields() );
	}

	/**
	 * @return array Defaults of all fields, 'anim' included.
	 */
	public static function defaults() {
		$out = array();
		foreach ( self::fields() as $key => $field ) {
			$out[ $key ] = $field['default'];
		}
		$out['anim'] = Success_Screens_Animations::defaults();
		return $out;
	}

	private static function animation_fields() {
		$choices = array_merge( array_keys( Success_Screens_Animations::all() ), array( Success_Screens_Animations::NONE ) );
		return array(
			'animation'  => array( 'type' => 'choice', 'default' => 'check', 'choices' => $choices ),
			'anim_size'  => array( 'type' => 'int', 'default' => 120, 'min' => 40, 'max' => 400 ),
			'anim_speed' => array( 'type' => 'float', 'default' => 1, 'min' => 0.25, 'max' => 3 ),
		);
	}

	private static function content_fields() {
		return array(
			'title'       => array( 'type' => 'text', 'default' => __( 'Takk for din forespørsel!', 'success-screens' ) ),
			'text'        => array( 'type' => 'textarea', 'default' => __( "Vi har mottatt henvendelsen din og vil kontakte deg så snart som mulig.\n\nVanligvis svarer vi innen én virkedag.", 'success-screens' ) ),
			'button_text' => array( 'type' => 'text', 'default' => '' ),
			'button_url'  => array( 'type' => 'url', 'default' => '' ),
		);
	}

	private static function button_media_fields() {
		$media = array( Success_Screens_Button_Media::NONE, Success_Screens_Button_Media::ICON, Success_Screens_Button_Media::IMAGE );
		return array(
			'button_media'      => array( 'type' => 'choice', 'default' => Success_Screens_Button_Media::NONE, 'choices' => $media ),
			'button_icon'       => array( 'type' => 'icon', 'default' => '' ),
			'button_image'      => array( 'type' => 'image', 'default' => 0 ),
			'button_media_pos'  => array( 'type' => 'choice', 'default' => 'left', 'choices' => array( 'left', 'right' ) ),
			'button_media_size' => array( 'type' => 'int', 'default' => 16, 'min' => 8, 'max' => 64 ),
		);
	}

	private static function color_fields() {
		return array(
			// "#rrggbb", or "rgba()" when see-through (Success_Screens_Color).
			'bg_color'      => array( 'type' => 'color', 'default' => '#ffffff' ),
			'title_color'   => array( 'type' => 'color', 'default' => '#17352c' ),
			'text_color'    => array( 'type' => 'color', 'default' => '#50575e' ),
			'button_bg'     => array( 'type' => 'color', 'default' => Success_Screens_Theme_Color::primary() ),
			'button_color'  => array( 'type' => 'color', 'default' => '#ffffff' ),
			'button_border' => array( 'type' => 'color', 'default' => Success_Screens_Theme_Color::primary() ),
			'border_color'  => array( 'type' => 'color', 'default' => '#e2e8e5' ),
		);
	}

	private static function layout_fields() {
		return array(
			'align'         => array( 'type' => 'choice', 'default' => 'center', 'choices' => array( 'center', 'left' ) ),
			'padding'       => array( 'type' => 'int', 'default' => 40, 'min' => 0, 'max' => 120 ),
			'radius'        => array( 'type' => 'int', 'default' => 12, 'min' => 0, 'max' => 60 ),
			'border_width'  => array( 'type' => 'int', 'default' => 1, 'min' => 0, 'max' => 10 ),
			'button_radius' => array( 'type' => 'int', 'default' => 6, 'min' => 0, 'max' => 60 ),
			'shadow'        => array( 'type' => 'choice', 'default' => 'soft', 'choices' => array( 'none', 'soft', 'strong' ) ),
		);
	}
}
