<?php
/**
 * Editor side box: the screen's shortcode and where it goes.
 *
 * @package Success_Screens
 *
 * @var WP_Post $post The success screen.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<?php success_screens_view( 'shortcode-copy', array( 'id' => $post->ID ) ); ?>
<p class="description"><?php esc_html_e( 'Paste it into WPForms → your form → Settings → Confirmations → Message. Text around it shows too.', 'success-screens' ); ?></p>
<?php if ( 'publish' !== $post->post_status ) : ?>
	<p class="description"><strong><?php esc_html_e( 'Publish the screen: drafts do not show on the site.', 'success-screens' ); ?></strong></p>
<?php endif; ?>
