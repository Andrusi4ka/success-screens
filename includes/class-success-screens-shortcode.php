<?php
/**
 * [success_screen id="5"]: a published success screen. Put in a WPForms
 * confirmation message it shows after the form is sent, with the form's
 * smart tags filled in; anywhere else it shows as it is.
 *
 * @package Success_Screens
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Success_Screens_Shortcode {

	const TAG = 'success_screen';

	/** @var int[] Screens being rendered (one inside its own text renders nothing). */
	private static $rendering = array();

	public static function init() {
		add_action( 'init', array( __CLASS__, 'register' ) );
	}

	public static function register() {
		add_shortcode( self::TAG, array( __CLASS__, 'render' ) );
	}

	/**
	 * @param int $id Success screen ID.
	 * @return string The shortcode for it.
	 */
	public static function code( $id ) {
		return '[' . self::TAG . ' id="' . (int) $id . '"]';
	}

	/**
	 * @param array|string $atts Shortcode attributes.
	 * @return string
	 */
	public static function render( $atts ) {
		$atts = shortcode_atts( array( 'id' => 0 ), $atts, self::TAG );
		$id   = absint( $atts['id'] );
		$post = $id ? get_post( $id ) : null;
		if ( ! $post || Success_Screens_Post_Type::POST_TYPE !== $post->post_type || 'publish' !== $post->post_status ) {
			return self::missing();
		}
		if ( in_array( $id, self::$rendering, true ) ) {
			return '';
		}

		self::$rendering[] = $id;
		$settings          = Success_Screens_Settings::get( $id );
		$html              = Success_Screens_Renderer::render( $settings, Success_Screens_Content::prepare( $settings ) );
		array_pop( self::$rendering );

		Success_Screens_Frontend::enqueue();
		return $html;
	}

	/**
	 * Nothing for visitors; a hint for those who manage the screens.
	 *
	 * @return string
	 */
	private static function missing() {
		if ( ! current_user_can( Success_Screens_Roles::ACCESS ) ) {
			return '';
		}
		return '<p class="success-screen-missing">' . esc_html__( 'Success Screens: this screen is not found or not published.', 'success-screens' ) . '</p>';
	}
}
