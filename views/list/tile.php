<?php
/**
 * One screen's tile: its look in miniature, name, status and actions.
 *
 * @package Success_Screens
 *
 * @var WP_Post $screen The screen.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$settings = Success_Screens_Settings::get( $screen->ID );
$edit_url = get_edit_post_link( $screen->ID );
$name     = _draft_or_post_title( $screen );
// Shortcodes and smart tags are filled in on the site only.
$text = wpautop( strip_shortcodes( $settings['text'] ) );
?>
<div class="ss-tile">
	<?php // A link laid over the stage, not around it: the screen has a link (its button) of its own. ?>
	<div class="ss-tile__preview">
		<div class="ss-tile__stage">
			<?php echo Success_Screens_Renderer::render( $settings, array( 'text_html' => $text ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the view. ?>
		</div>
		<a class="ss-tile__link" href="<?php echo esc_url( $edit_url ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: screen name. */ __( 'Edit “%s”', 'success-screens' ), $name ) ); ?>"></a>
	</div>
	<div class="ss-tile__info">
		<a class="ss-tile__name" href="<?php echo esc_url( $edit_url ); ?>"><?php echo esc_html( $name ); ?></a>
		<?php if ( 'publish' !== $screen->post_status ) : ?>
			<span class="ss-tile__status"><?php echo esc_html( get_post_status_object( $screen->post_status )->label ); ?></span>
		<?php endif; ?>
	</div>
	<div class="ss-tile__shortcode">
		<?php success_screens_view( 'shortcode-copy', array( 'id' => $screen->ID ) ); ?>
	</div>
	<div class="ss-tile__actions">
		<a href="<?php echo esc_url( $edit_url ); ?>"><?php esc_html_e( 'Edit', 'success-screens' ); ?></a>
		<a href="<?php echo esc_url( Success_Screens_Actions::url( Success_Screens_Actions::DUPLICATE, $screen->ID ) ); ?>"><?php esc_html_e( 'Duplicate', 'success-screens' ); ?></a>
		<a class="ss-tile__delete" href="<?php echo esc_url( Success_Screens_Actions::url( Success_Screens_Actions::DELETE, $screen->ID ) ); ?>" data-ss-confirm="<?php echo esc_attr( sprintf( /* translators: %s: screen name. */ __( 'Delete “%s” for good? Forms that use it will show their plain message.', 'success-screens' ), $name ) ); ?>"><?php esc_html_e( 'Delete', 'success-screens' ); ?></a>
	</div>
</div>
