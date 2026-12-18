<?php
/**
 * A success screen. Empty parts are kept, hidden, so the editor's preview
 * can show them as they are filled in.
 *
 * @package Success_Screens
 *
 * @var array  $s         Settings.
 * @var string $title     The title, ready (escaped here).
 * @var string $svg      The animation's SVG, or ''.
 * @var string $text_html The text, ready to print.
 * @var string $media     The button's icon or image, or ''.
 * @var array  $attrs     Root attributes.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<?php // .ss-scope: screen.css rules outweigh resets of the page around (WPForms' "div.wpforms-container-full *"). ?>
<div class="ss-scope"><div<?php echo Success_Screens_Renderer::attributes( $attrs ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped there. ?>>
	<div class="success-screen__animation"<?php echo '' === $svg ? ' hidden' : ''; ?>>
		<?php echo $svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- plugin SVG. ?>
	</div>
	<div class="success-screen__title"<?php echo '' === trim( $title ) ? ' hidden' : ''; ?>><?php echo esc_html( wp_strip_all_tags( $title ) ); ?></div>
	<div class="success-screen__text"<?php echo '' === trim( $text_html ) ? ' hidden' : ''; ?>><?php echo wp_kses_post( $text_html ); ?></div>
	<a class="success-screen__button" href="<?php echo esc_url( $s['button_url'] ? $s['button_url'] : '#' ); ?>"<?php echo '' === $s['button_text'] ? ' hidden' : ''; ?>><span class="success-screen__media"<?php echo '' === $media ? ' hidden' : ''; ?>><?php echo $media; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in Success_Screens_Button_Media. ?></span><span class="success-screen__label"><?php echo esc_html( $s['button_text'] ); ?></span></a>
</div></div>
