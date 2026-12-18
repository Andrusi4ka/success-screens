<?php
/**
 * Editor group: the screen's box — background, border, corners and shadow.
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
	<?php success_screens_view( 'editor/section-head', array( 'label' => __( 'Style', 'success-screens' ) ) ); ?>
	<div class="sse-row">
		<?php
		$f::screen_color( __( 'Background', 'success-screens' ), 'bg_color', $s );
		$f::screen_color( __( 'Border', 'success-screens' ), 'border_color', $s );
		$f::number( __( 'Border width', 'success-screens' ), $f::name( 'border_width' ), $s['border_width'], array( 'max' => 10, 'unit' => 'px' ), array( 'var' => '--ss-border-width', 'unit' => 'px' ) );
		$f::number( __( 'Corner radius', 'success-screens' ), $f::name( 'radius' ), $s['radius'], array( 'max' => 60, 'unit' => 'px' ), array( 'var' => '--ss-radius', 'unit' => 'px' ) );
		$f::select(
			__( 'Shadow', 'success-screens' ),
			$f::name( 'shadow' ),
			$s['shadow'],
			array(
				'none'   => __( 'None', 'success-screens' ),
				'soft'   => __( 'Soft', 'success-screens' ),
				'strong' => __( 'Strong', 'success-screens' ),
			),
			array( 'class' => 'shadow' )
		);
		?>
	</div>
	<p class="description"><?php esc_html_e( 'Any color can be see-through: set its opacity in the picker.', 'success-screens' ); ?></p>
</section>
