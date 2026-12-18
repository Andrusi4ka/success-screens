<?php
/**
 * Editor group: the button — its text, link, icon or image, and colors.
 *
 * @package Success_Screens
 *
 * @var array $s Settings.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$f = 'Success_Screens_Fields';
?>
<section class="sse-section">
	<?php success_screens_view( 'editor/section-head', array( 'label' => __( 'Button', 'success-screens' ) ) ); ?>
	<div class="sse-row">
		<?php
		$f::text( __( 'Button text', 'success-screens' ), $f::name( 'button_text' ), $s['button_text'], array( 'text' => 'button' ) );
		$f::text( __( 'Button link', 'success-screens' ), $f::name( 'button_url' ), $s['button_url'], array(), 'url' );
		?>
	</div>
	<p class="description"><?php esc_html_e( 'No button text, no button.', 'success-screens' ); ?></p>
	<?php success_screens_view( 'editor/button-media', array( 's' => $s ) ); ?>
	<p class="description"><?php esc_html_e( 'An icon takes the color of the button text.', 'success-screens' ); ?></p>
	<div class="sse-row">
		<?php
		$f::screen_color( __( 'Background', 'success-screens' ), 'button_bg', $s );
		$f::screen_color( __( 'Text', 'success-screens' ), 'button_color', $s );
		$f::screen_color( __( 'Border', 'success-screens' ), 'button_border', $s );
		$f::number( __( 'Corner radius', 'success-screens' ), $f::name( 'button_radius' ), $s['button_radius'], array( 'max' => 60, 'unit' => 'px' ), array( 'var' => '--ss-button-radius', 'unit' => 'px' ) );
		?>
	</div>
</section>
