<?php
/**
 * Updates from GitHub releases (Plugin Update Checker): a release tagged
 * "vX.Y.Z" with a success-screens.zip asset shows up under Plugins like any
 * other update. It also adds "View details" and "Check for updates" to the
 * plugin's row.
 *
 * Not for a git working copy (a ".git" folder in the plugin folder): an
 * update replaces the whole folder and would wipe the work in progress.
 *
 * @package Success_Screens
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Success_Screens_Updates {

	const SLUG = 'success-screens';

	public static function init() {
		add_action( 'plugins_loaded', array( __CLASS__, 'start' ) );
	}

	public static function start() {
		$library = SUCCESS_SCREENS_DIR . 'vendor/plugin-update-checker/plugin-update-checker.php';
		// Only where WordPress looks for updates: the admin and its cron.
		if ( ( ! is_admin() && ! wp_doing_cron() ) || ! file_exists( $library ) || self::is_working_copy() ) {
			return;
		}
		require_once $library;

		$checker = YahnisElsts\PluginUpdateChecker\v5\PucFactory::buildUpdateChecker( SUCCESS_SCREENS_REPOSITORY, SUCCESS_SCREENS_FILE, self::SLUG );
		// The release's zip holds just the plugin, not the repository's dev files.
		$checker->getVcsApi()->enableReleaseAssets( '/success-screens\.zip($|[?&#])/i' );
	}

	/**
	 * @return bool Whether the plugin folder is a git working copy.
	 */
	public static function is_working_copy() {
		/**
		 * Filters whether the plugin folder counts as a git working copy.
		 *
		 * @param bool $working_copy True when the folder holds ".git".
		 */
		return (bool) apply_filters( 'success_screens_is_working_copy', file_exists( SUCCESS_SCREENS_DIR . '.git' ) );
	}
}
