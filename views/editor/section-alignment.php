<?php
/**
 * Editor group: alignment and the space inside the screen.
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
	<?php success_screens_view( 'editor/section-head', array( 'label' => __( 'Alignment', 'success-screens' ) ) ); ?>
	<div class="sse-row">
		<?php
		$f::select(
			__( 'Align', 'success-screens' ),
			$f::name( 'align' ),
			$s['align'],
			array(
				'center' => __( 'Center', 'success-screens' ),
				'left'   => __( 'Left', 'success-screens' ),
			),
			array( 'class' => 'align' )
		);
		$f::number( __( 'Padding', 'success-screens' ), $f::name( 'padding' ), $s['padding'], array( 'max' => 120, 'unit' => 'px' ), array( 'var' => '--ss-padding', 'unit' => 'px' ) );
		?>
	</div>
</section>
