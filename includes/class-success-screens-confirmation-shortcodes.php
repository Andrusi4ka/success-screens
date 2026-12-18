<?php
/**
 * Shortcodes in a WPForms confirmation message (Settings → Confirmations →
 * Message). Only the admin's own text: values typed by visitors are never
 * run as shortcodes.
 *
 * 1. Before WPForms replaces its smart tags ({field_id="1"} etc.), every
 *    shortcode in the message is rendered and swapped for a placeholder.
 *    At that point the text is still exactly what the admin wrote.
 * 2. WPForms then replaces the smart tags and runs wpautop(); a "[...]"
 *    typed by a visitor only appears now and stays plain text.
 * 3. Finally the placeholders are swapped back for the rendered shortcodes.
 *
 * @package Success_Screens
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Success_Screens_Confirmation_Shortcodes {

	/** @var array placeholder => rendered HTML */
	private static $rendered = array();

	public static function init() {
		// Priority 9: before WPForms' own smart tags processing (priority 10).
		add_filter( 'wpforms_process_smart_tags', array( __CLASS__, 'extract' ), 9, 5 );
		add_filter( 'wpforms_frontend_confirmation_message', array( __CLASS__, 'restore' ), 20 );
	}

	/**
	 * @param string $content   The message as the admin wrote it.
	 * @param array  $form_data Form data.
	 * @param array  $fields    Fields.
	 * @param string $entry_id  Entry ID.
	 * @param string $context   Where the smart tags are processed.
	 * @return string
	 */
	public static function extract( $content, $form_data, $fields, $entry_id, $context ) {
		if ( 'confirmation' !== $context || false === strpos( $content, '[' ) ) {
			return $content;
		}
		// A success screen among them fills the form's smart tags in (Success_Screens_Content).
		Success_Screens_Form_Context::set( $form_data, $fields, $entry_id );
		$content = preg_replace_callback( '/' . get_shortcode_regex() . '/', array( __CLASS__, 'placeholder' ), $content );
		Success_Screens_Form_Context::clear();
		return $content;
	}

	/**
	 * @param array $m A shortcode match (get_shortcode_regex()).
	 * @return string
	 */
	private static function placeholder( $m ) {
		// [[tag]] means a literal "[tag]".
		if ( '[' === $m[1] && ']' === $m[6] ) {
			return substr( $m[0], 1, -1 );
		}
		$key                    = 'SSCRN' . wp_generate_password( 16, false ) . 'X';
		self::$rendered[ $key ] = do_shortcode( $m[0] );
		return $key;
	}

	/**
	 * @param string $message The final message (smart tags replaced, wpautop()).
	 * @return string
	 */
	public static function restore( $message ) {
		foreach ( self::$rendered as $key => $html ) {
			// wpautop() puts a shortcode on its own line in <p></p>: drop that wrapper.
			$message = str_replace( array( '<p>' . $key . '</p>', $key ), $html, $message );
		}
		self::$rendered = array();
		return $message;
	}
}
