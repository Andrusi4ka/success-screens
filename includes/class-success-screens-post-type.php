<?php
/**
 * The success screens themselves: a private post type, edited in the
 * classic editor (Success_Screens_Editor) and listed as tiles.
 * Every capability of it maps to the plugin's access capability
 * (Success_Screens_Roles), so the roles chosen in Settings may do all of it.
 *
 * @package Success_Screens
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Success_Screens_Post_Type {

	const POST_TYPE = 'success_screen';

	public static function init() {
		add_action( 'init', array( __CLASS__, 'register' ) );
	}

	public static function register() {
		register_post_type(
			self::POST_TYPE,
			array(
				'labels'          => self::labels(),
				'public'          => false,
				'show_ui'         => true,
				// The menu is the plugin's own (Success_Screens_List_Page).
				'show_in_menu'    => false,
				'show_in_rest'    => false,
				'supports'        => array( 'title' ),
				'capability_type' => 'post',
				'capabilities'    => self::capabilities(),
				'map_meta_cap'    => true,
				'rewrite'         => false,
				'query_var'       => false,
			)
		);
	}

	/**
	 * @return array
	 */
	private static function labels() {
		return array(
			'name'               => __( 'Success Screens', 'success-screens' ),
			'singular_name'      => __( 'Success Screen', 'success-screens' ),
			'menu_name'          => __( 'Success Screens', 'success-screens' ),
			'all_items'          => __( 'All Screens', 'success-screens' ),
			'add_new'            => __( 'Add New Screen', 'success-screens' ),
			'add_new_item'       => __( 'Add New Success Screen', 'success-screens' ),
			'edit_item'          => __( 'Edit Success Screen', 'success-screens' ),
			'new_item'           => __( 'New Success Screen', 'success-screens' ),
			'search_items'       => __( 'Search Screens', 'success-screens' ),
			'not_found'          => __( 'No success screens found.', 'success-screens' ),
			'not_found_in_trash' => __( 'No success screens found in Trash.', 'success-screens' ),
		);
	}

	/**
	 * Every primitive capability of the post type → the access capability.
	 *
	 * @return array
	 */
	private static function capabilities() {
		$primitive = array(
			'edit_posts',
			'edit_others_posts',
			'edit_private_posts',
			'edit_published_posts',
			'read_private_posts',
			'publish_posts',
			'create_posts',
			'delete_posts',
			'delete_others_posts',
			'delete_private_posts',
			'delete_published_posts',
		);
		return array_fill_keys( $primitive, Success_Screens_Roles::ACCESS );
	}
}
