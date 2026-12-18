<?php
/**
 * The form being confirmed, while its confirmation message runs its
 * shortcodes (Success_Screens_Confirmation_Shortcodes). A success screen
 * shown there fills WPForms smart tags in with this form's data.
 *
 * @package Success_Screens
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Success_Screens_Form_Context {

	/** @var array|null [ 'form_data', 'fields', 'entry_id' ] */
	private static $current = null;

	/**
	 * @param array      $form_data Form data.
	 * @param array      $fields    Sanitized fields.
	 * @param int|string $entry_id  Entry ID.
	 */
	public static function set( $form_data, $fields, $entry_id ) {
		self::$current = array(
			'form_data' => (array) $form_data,
			'fields'    => (array) $fields,
			'entry_id'  => $entry_id,
		);
	}

	public static function clear() {
		self::$current = null;
	}

	/**
	 * @return array|null The form, or null outside a confirmation.
	 */
	public static function get() {
		return self::$current;
	}
}
