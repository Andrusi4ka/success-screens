<?php
/**
 * Plugin Name:       Success Screens for WPForms
 * Description:       Ready-made success screens for WPForms: an animation, text and colors shown after a form is sent. Shortcodes also work in WPForms confirmation messages.
 * Version:           1.1.0
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Author:            Relevant AS
 * Author URI:        https://relevant.no/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       success-screens
 * Update URI:        https://github.com/Andrusi4ka/success-screens
 *
 * @package Success_Screens
 */

// No "Plugin URI" on purpose: the Plugins list then shows
// "Version | By Relevant AS | View details | Check for updates".

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SUCCESS_SCREENS_VERSION', '1.1.0' );
define( 'SUCCESS_SCREENS_REPOSITORY', 'https://github.com/Andrusi4ka/success-screens/' );
define( 'SUCCESS_SCREENS_FILE', __FILE__ );
define( 'SUCCESS_SCREENS_DIR', plugin_dir_path( __FILE__ ) );
define( 'SUCCESS_SCREENS_URL', plugin_dir_url( __FILE__ ) );

require_once SUCCESS_SCREENS_DIR . 'beacon/load.php';
require_once SUCCESS_SCREENS_DIR . 'includes/functions.php';
require_once SUCCESS_SCREENS_DIR . 'includes/class-success-screens-roles.php';
require_once SUCCESS_SCREENS_DIR . 'includes/class-success-screens-roles-page.php';
require_once SUCCESS_SCREENS_DIR . 'includes/class-success-screens-post-type.php';
require_once SUCCESS_SCREENS_DIR . 'includes/class-success-screens-animations.php';
require_once SUCCESS_SCREENS_DIR . 'includes/class-success-screens-icons.php';
require_once SUCCESS_SCREENS_DIR . 'includes/class-success-screens-button-media.php';
require_once SUCCESS_SCREENS_DIR . 'includes/class-success-screens-schema.php';
require_once SUCCESS_SCREENS_DIR . 'includes/class-success-screens-sanitizer.php';
require_once SUCCESS_SCREENS_DIR . 'includes/class-success-screens-settings.php';
require_once SUCCESS_SCREENS_DIR . 'includes/class-success-screens-style.php';
require_once SUCCESS_SCREENS_DIR . 'includes/class-success-screens-renderer.php';
require_once SUCCESS_SCREENS_DIR . 'includes/class-success-screens-assets.php';
require_once SUCCESS_SCREENS_DIR . 'includes/class-success-screens-color.php';
require_once SUCCESS_SCREENS_DIR . 'includes/class-success-screens-theme-color.php';
require_once SUCCESS_SCREENS_DIR . 'includes/class-success-screens-palette.php';
require_once SUCCESS_SCREENS_DIR . 'includes/class-success-screens-color-picker.php';
require_once SUCCESS_SCREENS_DIR . 'includes/class-success-screens-icon-picker.php';
require_once SUCCESS_SCREENS_DIR . 'includes/class-success-screens-fields.php';
require_once SUCCESS_SCREENS_DIR . 'includes/class-success-screens-editor.php';
require_once SUCCESS_SCREENS_DIR . 'includes/class-success-screens-list-page.php';
require_once SUCCESS_SCREENS_DIR . 'includes/class-success-screens-actions.php';
require_once SUCCESS_SCREENS_DIR . 'includes/class-success-screens-unsaved.php';
require_once SUCCESS_SCREENS_DIR . 'includes/class-success-screens-changelog.php';
require_once SUCCESS_SCREENS_DIR . 'includes/class-success-screens-whats-new.php';
require_once SUCCESS_SCREENS_DIR . 'includes/class-success-screens-updates.php';
require_once SUCCESS_SCREENS_DIR . 'includes/class-success-screens-form-context.php';
require_once SUCCESS_SCREENS_DIR . 'includes/class-success-screens-content.php';
require_once SUCCESS_SCREENS_DIR . 'includes/class-success-screens-shortcode.php';
require_once SUCCESS_SCREENS_DIR . 'includes/class-success-screens-frontend.php';
require_once SUCCESS_SCREENS_DIR . 'includes/class-success-screens-confirmation-shortcodes.php';
require_once SUCCESS_SCREENS_DIR . 'includes/class-success-screens-wpforms-notice.php';

Relevant_Beacon_Loader::plugin( 'success-screens', __FILE__, 'Success Screens for WPForms', Success_Screens_Roles::ACCESS, 'Andrusi4ka/success-screens' );

Success_Screens_Roles::init();
Success_Screens_Roles_Page::init();
Success_Screens_Post_Type::init();
Success_Screens_Assets::init();
Success_Screens_Editor::init();
Success_Screens_List_Page::init();
Success_Screens_Actions::init();
Success_Screens_Unsaved::init();
Success_Screens_Whats_New::init();
Success_Screens_Updates::init();
Success_Screens_Content::init();
Success_Screens_Shortcode::init();
Success_Screens_Frontend::init();
Success_Screens_Confirmation_Shortcodes::init();
Success_Screens_WPForms_Notice::init();
