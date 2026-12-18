<?php
/**
 * Success Screens → All Screens: the screens as tiles, each playing its
 * animation. It takes the place of the post type's list (edit.php), which
 * is kept only for the Trash.
 *
 * @package Success_Screens
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Success_Screens_List_Page {

	const SLUG = 'success-screens';

	public static function init() {
		// Before Settings (priority 10), which goes under this menu.
		add_action( 'admin_menu', array( __CLASS__, 'menu' ), 9 );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
		add_action( 'load-edit.php', array( __CLASS__, 'redirect_list' ) );
		add_filter( 'parent_file', array( __CLASS__, 'parent_file' ) );
		add_filter( 'submenu_file', array( __CLASS__, 'submenu_file' ) );
	}

	public static function menu() {
		$access = Success_Screens_Roles::ACCESS;
		add_menu_page( __( 'Success Screens', 'success-screens' ), __( 'Success Screens', 'success-screens' ), $access, self::SLUG, array( __CLASS__, 'render' ), 'dashicons-yes-alt', 26 );
		add_submenu_page( self::SLUG, __( 'All Screens', 'success-screens' ), __( 'All Screens', 'success-screens' ), $access, self::SLUG, array( __CLASS__, 'render' ) );
		add_submenu_page( self::SLUG, __( 'Add New Screen', 'success-screens' ), __( 'Add New Screen', 'success-screens' ), $access, self::new_url() );
	}

	/**
	 * @return string post-new.php for a success screen (relative, as menus want it).
	 */
	public static function new_url() {
		return 'post-new.php?post_type=' . Success_Screens_Post_Type::POST_TYPE;
	}

	/**
	 * @param string $hook The admin page.
	 */
	public static function enqueue( $hook ) {
		if ( 'toplevel_page_' . self::SLUG !== $hook ) {
			return;
		}
		$animations = Success_Screens_Assets::enqueue();
		success_screens_enqueue_style( 'accent' );
		success_screens_enqueue_style( 'list' );
		success_screens_enqueue_style( 'copy' );
		success_screens_enqueue_script( 'list', $animations );
		success_screens_enqueue_script( 'copy' );
	}

	public static function render() {
		if ( ! current_user_can( Success_Screens_Roles::ACCESS ) ) {
			return;
		}
		success_screens_view(
			'list/page',
			array(
				'screens' => self::screens(),
				'trash'   => (int) wp_count_posts( Success_Screens_Post_Type::POST_TYPE )->trash,
			)
		);
	}

	/**
	 * @return WP_Post[] Every screen not in the Trash, newest first.
	 */
	private static function screens() {
		return get_posts(
			array(
				'post_type'      => Success_Screens_Post_Type::POST_TYPE,
				'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'future' ),
				'posts_per_page' => -1,
				'orderby'        => 'date',
				'order'          => 'DESC',
			)
		);
	}

	/**
	 * The post type's list → the tiles. Its Trash view stays.
	 */
	public static function redirect_list() {
		$type   = isset( $_GET['post_type'] ) ? sanitize_key( $_GET['post_type'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- navigation only.
		$status = isset( $_GET['post_status'] ) ? sanitize_key( $_GET['post_status'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- navigation only.
		if ( Success_Screens_Post_Type::POST_TYPE === $type && 'trash' !== $status ) {
			wp_safe_redirect( admin_url( 'admin.php?page=' . self::SLUG ) );
			exit;
		}
	}

	/**
	 * The menu stays open on the editor and the Trash.
	 *
	 * @param string $file Parent menu.
	 * @return string
	 */
	public static function parent_file( $file ) {
		return self::is_post_type_screen() ? self::SLUG : $file;
	}

	/**
	 * @param string|null $file Highlighted submenu.
	 * @return string|null
	 */
	public static function submenu_file( $file ) {
		if ( ! self::is_post_type_screen() ) {
			return $file;
		}
		return 'post-new.php' === $GLOBALS['pagenow'] ? self::new_url() : self::SLUG;
	}

	/**
	 * @return bool
	 */
	private static function is_post_type_screen() {
		$screen = get_current_screen();
		return $screen && Success_Screens_Post_Type::POST_TYPE === $screen->post_type;
	}
}
