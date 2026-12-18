<?php
/**
 * The tiles' Duplicate and Delete (admin-post.php, nonce checked), and the
 * notice after them.
 *
 * @package Success_Screens
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Success_Screens_Actions {

	const DUPLICATE = 'success_screens_duplicate';
	const DELETE    = 'success_screens_delete';

	public static function init() {
		add_action( 'admin_post_' . self::DUPLICATE, array( __CLASS__, 'duplicate' ) );
		add_action( 'admin_post_' . self::DELETE, array( __CLASS__, 'delete' ) );
		add_action( 'admin_notices', array( __CLASS__, 'notice' ) );
	}

	/**
	 * @param string $action self::DUPLICATE or self::DELETE.
	 * @param int    $id     Success screen ID.
	 * @return string
	 */
	public static function url( $action, $id ) {
		$url = add_query_arg( array( 'action' => $action, 'post' => $id ), admin_url( 'admin-post.php' ) );
		return wp_nonce_url( $url, $action . '_' . $id );
	}

	public static function duplicate() {
		$post = self::checked_post( self::DUPLICATE );
		if ( ! current_user_can( 'edit_post', $post->ID ) || ! current_user_can( Success_Screens_Roles::ACCESS ) ) {
			self::deny();
		}
		$id = wp_insert_post(
			wp_slash(
				array(
					'post_type'   => Success_Screens_Post_Type::POST_TYPE,
					'post_status' => 'draft',
					/* translators: %s: title of the screen copied. */
					'post_title'  => sprintf( __( '%s (copy)', 'success-screens' ), $post->post_title ),
				)
			)
		);
		if ( $id ) {
			// Through the sanitizer, as a save from the editor is.
			Success_Screens_Settings::save( $id, Success_Screens_Settings::get( $post->ID ) );
		}
		self::back( 'duplicated' );
	}

	public static function delete() {
		$post = self::checked_post( self::DELETE );
		if ( ! current_user_can( 'delete_post', $post->ID ) ) {
			self::deny();
		}
		wp_delete_post( $post->ID, true );
		self::back( 'deleted' );
	}

	public static function notice() {
		$screen = get_current_screen();
		$done   = isset( $_GET['ss_done'] ) ? sanitize_key( $_GET['ss_done'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.
		if ( ! $screen || 'toplevel_page_' . Success_Screens_List_Page::SLUG !== $screen->id || ! $done ) {
			return;
		}
		$messages = array(
			'duplicated' => __( 'Screen duplicated as a draft.', 'success-screens' ),
			'deleted'    => __( 'Screen deleted.', 'success-screens' ),
		);
		if ( isset( $messages[ $done ] ) ) {
			printf( '<div class="notice notice-success is-dismissible"><p>%s</p></div>', esc_html( $messages[ $done ] ) );
		}
	}

	/**
	 * The screen of the request, its nonce checked.
	 *
	 * @param string $action The action.
	 * @return WP_Post
	 */
	private static function checked_post( $action ) {
		$id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0;
		check_admin_referer( $action . '_' . $id );
		$post = get_post( $id );
		if ( ! $post || Success_Screens_Post_Type::POST_TYPE !== $post->post_type ) {
			self::deny();
		}
		return $post;
	}

	private static function deny() {
		wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'success-screens' ), '', array( 'response' => 403, 'back_link' => true ) );
	}

	/**
	 * @param string $done What was done, for the notice.
	 */
	private static function back( $done ) {
		wp_safe_redirect( add_query_arg( array( 'page' => Success_Screens_List_Page::SLUG, 'ss_done' => $done ), admin_url( 'admin.php' ) ) );
		exit;
	}
}
