<?php
/**
 * A success screen's title and text as shown on the site: shortcodes run in
 * the text (the admin's own words), then WPForms smart tags are filled in
 * when a form is being confirmed. Smart tags come last, so nothing a
 * visitor typed is ever run as a shortcode; WPForms also makes "[" and "]"
 * in their values inert for this context (CONTEXT, a markup context).
 *
 * @package Success_Screens
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Success_Screens_Content {

	const CONTEXT = 'success_screen';

	public static function init() {
		add_filter( 'wpforms_smart_tags_get_markup_contexts', array( __CLASS__, 'markup_context' ) );
	}

	/**
	 * Smart tag values in a success screen are printed as markup.
	 *
	 * @param string[] $contexts Markup contexts.
	 * @return string[]
	 */
	public static function markup_context( $contexts ) {
		$contexts[] = self::CONTEXT;
		return $contexts;
	}

	/**
	 * @param array $settings Success screen settings.
	 * @return array [ 'title' => text, 'text_html' => HTML ] for the renderer.
	 */
	public static function prepare( $settings ) {
		$text = do_shortcode( shortcode_unautop( wpautop( $settings['text'] ) ) );
		return array(
			'title'     => self::smart_tags( $settings['title'] ),
			'text_html' => self::smart_tags( $text ),
		);
	}

	/**
	 * @param string $content Title or text.
	 * @return string
	 */
	private static function smart_tags( $content ) {
		$form = Success_Screens_Form_Context::get();
		if ( ! $form || ! function_exists( 'wpforms_process_smart_tags' ) || false === strpos( $content, '{' ) ) {
			return $content;
		}
		return wpforms_process_smart_tags( $content, $form['form_data'], $form['fields'], $form['entry_id'], self::CONTEXT );
	}
}
