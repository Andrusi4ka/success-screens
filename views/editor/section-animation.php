<?php
/**
 * Editor section: the animation, picked from tiles, its size, speed and
 * its own colors (one group per animation, the chosen one shown).
 *
 * @package Success_Screens
 *
 * @var array $s Settings.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$animations = Success_Screens_Animations::all();
$has_one    = isset( $animations[ $s['animation'] ] );
?>
<section class="sse-section">
	<?php success_screens_view( 'editor/section-head', array( 'label' => __( 'Animation', 'success-screens' ) ) ); ?>
	<div class="sse-anim-tiles" role="radiogroup" aria-label="<?php esc_attr_e( 'Animation', 'success-screens' ); ?>">
		<?php foreach ( $animations as $key => $animation ) : ?>
			<?php success_screens_view( 'editor/animation-tile', array( 's' => $s, 'key' => $key, 'label' => $animation['label'] ) ); ?>
		<?php endforeach; ?>
		<?php success_screens_view( 'editor/animation-tile', array( 's' => $s, 'key' => Success_Screens_Animations::NONE, 'label' => __( 'None', 'success-screens' ) ) ); ?>
	</div>

	<div class="sse-row sse-anim-common"<?php echo $has_one ? '' : ' hidden'; ?>>
		<?php
		Success_Screens_Fields::number( __( 'Size', 'success-screens' ), Success_Screens_Fields::name( 'anim_size' ), $s['anim_size'], array( 'min' => 40, 'max' => 400, 'unit' => 'px' ), array( 'var' => '--ss-anim-size', 'unit' => 'px' ) );
		Success_Screens_Fields::number( __( 'Speed', 'success-screens' ), Success_Screens_Fields::name( 'anim_speed' ), $s['anim_speed'], array( 'min' => 0.25, 'max' => 3, 'step' => 0.25, 'unit' => '×' ), array( 'attr' => 'data-speed' ) );
		?>
	</div>

	<?php foreach ( $animations as $key => $animation ) : ?>
		<div class="sse-row sse-anim-controls" data-for="<?php echo esc_attr( $key ); ?>"<?php echo $key === $s['animation'] ? '' : ' hidden'; ?>>
			<?php
			foreach ( $animation['controls'] as $control => $def ) {
				$name = Success_Screens_Fields::name( 'anim', $key, $control );
				$data = array( 'anim' => $key, 'var' => Success_Screens_Animations::css_var( $control ) );
				Success_Screens_Fields::color( $def[1], $name, $s['anim'][ $key ][ $control ], $def[2], $data );
			}
			?>
		</div>
	<?php endforeach; ?>
</section>
