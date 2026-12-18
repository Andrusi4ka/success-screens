<?php
/**
 * The button's icon or image: what is shown next to its text.
 * Settings: button_media (none, icon, image), button_icon ("style/name"),
 * button_image (attachment ID), button_media_pos and button_media_size.
 *
 * @package Success_Screens
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Success_Screens_Button_Media {

	const NONE  = 'none';
	const ICON  = 'icon';
	const IMAGE = 'image';

	/**
	 * The icon (SVG) or image (<img>) to show; '' for none.
	 *
	 * @param array $settings Success screen settings.
	 * @return string
	 */
	public static function html( $settings ) {
		if ( self::ICON === $settings['button_media'] ) {
			return Success_Screens_Icons::svg( $settings['button_icon'], 'success-screen__icon' );
		}
		if ( self::IMAGE === $settings['button_media'] ) {
			$url = self::image_url( $settings['button_image'] );
			return '' === $url ? '' : sprintf( '<img class="success-screen__image" src="%s" alt="">', esc_url( $url ) );
		}
		return '';
	}

	/**
	 * An image's URL: a size big enough for a button (medium), or the file.
	 *
	 * @param int $id Attachment ID.
	 * @return string '' when it is not an image.
	 */
	public static function image_url( $id ) {
		if ( ! self::is_image( $id ) ) {
			return '';
		}
		$url = wp_get_attachment_image_url( $id, 'medium' );
		return $url ? $url : (string) wp_get_attachment_url( $id );
	}

	/**
	 * @param mixed $id Posted attachment ID.
	 * @return int The same when it is an image, else 0.
	 */
	public static function sanitize_image( $id ) {
		$id = absint( $id );
		return self::is_image( $id ) ? $id : 0;
	}

	/**
	 * @param int $id Attachment ID.
	 * @return bool Whether it is an image in the media library (SVG too).
	 */
	private static function is_image( $id ) {
		return $id > 0 && 'attachment' === get_post_type( $id ) && 0 === strpos( (string) get_post_mime_type( $id ), 'image/' );
	}
}
