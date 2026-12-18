<?php
/**
 * One tile of the animation picker: a radio with the animation playing in
 * this screen's colors.
 *
 * @package Success_Screens
 *
 * @var array  $s     Settings.
 * @var string $key   Animation key, or Success_Screens_Animations::NONE.
 * @var string $label Its name.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$is_none = Success_Screens_Animations::NONE === $key;
$style   = $is_none ? '' : Success_Screens_Style::to_css( Success_Screens_Style::animation_vars( $s, $key ) );
?>
<label class="sse-anim-tile">
	<input type="radio" class="screen-reader-text" name="<?php echo esc_attr( Success_Screens_Fields::name( 'animation' ) ); ?>" value="<?php echo esc_attr( $key ); ?>" data-ss-animation="1" <?php checked( $s['animation'], $key ); ?>>
	<span class="sse-anim-tile__art"<?php echo $is_none ? '' : ' data-animation="' . esc_attr( $key ) . '" style="' . esc_attr( $style ) . '"'; ?>>
		<?php if ( $is_none ) : ?>
			<span class="dashicons dashicons-text" aria-hidden="true"></span>
		<?php else : ?>
			<?php echo Success_Screens_Animations::svg( $key ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- plugin SVG. ?>
		<?php endif; ?>
	</span>
	<span class="sse-anim-tile__name"><?php echo esc_html( $label ); ?></span>
</label>
