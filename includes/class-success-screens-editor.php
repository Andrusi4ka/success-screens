<?php
/**
 * The success screen editor: one box with the settings on the left and a
 * live preview on the right (views/editor/*.php, assets/js/editor.js).
 *
 * @package Success_Screens
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Success_Screens_Editor {

	const NONCE = 'success_screens_save';

	public static function init() {
		$type = Success_Screens_Post_Type::POST_TYPE;
		add_action( 'add_meta_boxes_' . $type, array( __CLASS__, 'meta_boxes' ) );
		add_action( 'save_post_' . $type, array( __CLASS__, 'save' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
	}

	public static function meta_boxes() {
		$type = Success_Screens_Post_Type::POST_TYPE;
		remove_meta_box( 'slugdiv', $type, 'normal' );
		add_meta_box( 'success-screen-editor', __( 'Screen', 'success-screens' ), array( __CLASS__, 'render' ), $type, 'normal', 'high' );
		add_meta_box( 'success-screen-shortcode', __( 'Shortcode', 'success-screens' ), array( __CLASS__, 'render_shortcode' ), $type, 'side', 'high' );
	}

	/**
	 * The side box: the shortcode to put in a WPForms confirmation message.
	 *
	 * @param WP_Post $post The success screen.
	 */
	public static function render_shortcode( $post ) {
		success_screens_view( 'editor/shortcode-box', array( 'post' => $post ) );
	}

	/**
	 * @param WP_Post $post The success screen.
	 */
	public static function render( $post ) {
		wp_nonce_field( self::NONCE, self::NONCE . '_nonce' );
		success_screens_view( 'editor/editor', array( 's' => Success_Screens_Settings::get( $post->ID ) ) );
	}

	/**
	 * @param int $post_id The success screen.
	 */
	public static function save( $post_id ) {
		$nonce = isset( $_POST[ self::NONCE . '_nonce' ] ) ? sanitize_text_field( wp_unslash( $_POST[ self::NONCE . '_nonce' ] ) ) : '';
		if ( ! wp_verify_nonce( $nonce, self::NONCE ) || wp_is_post_revision( $post_id ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$input = isset( $_POST[ Success_Screens_Fields::NAME ] ) ? (array) wp_unslash( $_POST[ Success_Screens_Fields::NAME ] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized against the schema.
		Success_Screens_Settings::save( $post_id, $input );
	}

	public static function enqueue() {
		$screen = get_current_screen();
		if ( ! $screen || 'post' !== $screen->base || Success_Screens_Post_Type::POST_TYPE !== $screen->post_type ) {
			return;
		}
		$animations = Success_Screens_Assets::enqueue();
		Success_Screens_Color_Picker::enqueue();
		wp_enqueue_media();
		success_screens_enqueue_script( 'button-media', array( Success_Screens_Icon_Picker::enqueue() ) );
		success_screens_enqueue_style( 'accent' );
		success_screens_enqueue_style( 'editor' );
		success_screens_enqueue_style( 'copy' );
		success_screens_enqueue_script( 'editor', $animations );
		success_screens_enqueue_script( 'copy' );
	}
}
