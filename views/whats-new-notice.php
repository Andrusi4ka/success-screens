<?php
/**
 * Dashboard notice that opens the "What's new" window.
 *
 * @package Success_Screens
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="notice notice-info is-dismissible success-screens-news-notice">
	<p>
		<?php
		/* translators: %s: plugin version. */
		echo esc_html( sprintf( __( 'Success Screens has been updated to %s.', 'success-screens' ), SUCCESS_SCREENS_VERSION ) );
		?>
		<button type="button" class="button-link success-screens-news-open"><?php esc_html_e( 'See what\'s new', 'success-screens' ); ?></button>
	</p>
</div>
