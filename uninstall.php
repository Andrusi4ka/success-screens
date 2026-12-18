<?php
/**
 * Runs when the plugin is deleted under Plugins (not on deactivation or an
 * update): removes everything the plugin stored in the database. Files in
 * the media library are kept.
 *
 * @package Success_Screens
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

require_once __DIR__ . '/beacon/load.php';

( function () {
	$uninstall_site = function () {
		global $wpdb;

		// The success screens, in any status, Trash included; wp_delete_post()
		// also removes their post meta.
		$ids = $wpdb->get_col( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type = %s", 'success_screen' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery -- one-off cleanup.
		foreach ( $ids as $id ) {
			wp_delete_post( (int) $id, true );
		}

		// Options: roles, versions for "What's new", and any later ones.
		$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s", $wpdb->esc_like( 'success_screens_' ) . '%' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery -- one-off cleanup.
		$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s", $wpdb->esc_like( '_transient_success_screens_' ) . '%', $wpdb->esc_like( '_transient_timeout_success_screens_' ) . '%' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery -- one-off cleanup.

		// Tells the centre, and removes what the beacon stored.
		Relevant_Beacon_Loader::uninstall( 'success-screens' );
	};

	if ( is_multisite() ) {
		foreach ( get_sites( array( 'fields' => 'ids', 'number' => 0 ) ) as $site_id ) {
			switch_to_blog( $site_id );
			$uninstall_site();
			restore_current_blog();
		}
	} else {
		$uninstall_site();
	}

	// Per user: the version whose "What's new" they have seen.
	delete_metadata( 'user', 0, 'success_screens_seen_version', '', true );

	// The update checker's stored state.
	delete_site_option( 'external_updates-success-screens' );
} )();
