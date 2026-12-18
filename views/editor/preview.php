<?php
/**
 * Editor preview: the screen as it is set, a Replay button and every
 * animation's SVG in <template>s for switching.
 *
 * @package Success_Screens
 *
 * @var array $s Settings.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="sse-preview">
	<div class="sse-preview__bar">
		<span class="sse-preview__label"><?php esc_html_e( 'Preview', 'success-screens' ); ?></span>
		<button type="button" class="button sse-preview__replay">
			<span class="dashicons dashicons-controls-repeat" aria-hidden="true"></span>
			<?php esc_html_e( 'Replay', 'success-screens' ); ?>
		</button>
	</div>
	<div class="sse-preview__stage">
		<?php echo Success_Screens_Renderer::render( $s ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the view. ?>
	</div>
	<?php foreach ( array_keys( Success_Screens_Animations::all() ) as $key ) : ?>
		<template data-ss-svg="<?php echo esc_attr( $key ); ?>"><?php echo Success_Screens_Animations::svg( $key ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- plugin SVG. ?></template>
	<?php endforeach; ?>
</div>
