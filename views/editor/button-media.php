<?php
/**
 * Button group: the icon or image next to the button's text, its place and
 * size. assets/js/button-media.js picks them (icon picker, media library)
 * and shows them in the preview; data-mode shows the fields that apply.
 *
 * @package Success_Screens
 *
 * @var array $s Settings.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$f     = 'Success_Screens_Fields';
$icon  = Success_Screens_Icons::svg( $s['button_icon'] );
$image = Success_Screens_Button_Media::image_url( $s['button_image'] );
$picks = array(
	Success_Screens_Button_Media::ICON  => array(
		'label'  => __( 'Icon', 'success-screens' ),
		'choose' => __( 'Choose icon', 'success-screens' ),
		'value'  => $s['button_icon'],
		'thumb'  => $icon,
	),
	Success_Screens_Button_Media::IMAGE => array(
		'label'  => __( 'Image', 'success-screens' ),
		'choose' => __( 'Choose image', 'success-screens' ),
		'value'  => $s['button_image'] ? $s['button_image'] : '',
		'thumb'  => '' === $image ? '' : '<img src="' . esc_url( $image ) . '" alt="">',
	),
);
?>
<div class="sse-row sse-media" data-mode="<?php echo esc_attr( $s['button_media'] ); ?>" data-image-title="<?php esc_attr_e( 'Button image', 'success-screens' ); ?>" data-image-button="<?php esc_attr_e( 'Use this image', 'success-screens' ); ?>">
	<?php
	$f::select(
		__( 'Icon or image', 'success-screens' ),
		$f::name( 'button_media' ),
		$s['button_media'],
		array(
			Success_Screens_Button_Media::NONE  => __( 'None', 'success-screens' ),
			Success_Screens_Button_Media::ICON  => __( 'Icon', 'success-screens' ),
			Success_Screens_Button_Media::IMAGE => __( 'Image', 'success-screens' ),
		),
		array( 'media' => 'mode' )
	);
	?>
	<?php foreach ( $picks as $kind => $pick ) : ?>
		<div class="sse-field sse-media__pick" data-for="<?php echo esc_attr( $kind ); ?>">
			<span class="sse-field__label"><?php echo esc_html( $pick['label'] ); ?></span>
			<span class="sse-media__choice">
				<span class="sse-media__thumb"><?php echo $pick['thumb']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- SVG from Success_Screens_Icons, or an <img> escaped above. ?></span>
				<input type="hidden" class="sse-media__value" name="<?php echo esc_attr( $f::name( 'button_' . $kind ) ); ?>" value="<?php echo esc_attr( $pick['value'] ); ?>">
				<button type="button" class="button sse-media__choose"><?php echo esc_html( $pick['choose'] ); ?></button>
				<button type="button" class="button-link sse-media__remove"<?php echo '' === $pick['thumb'] ? ' hidden' : ''; ?>><?php esc_html_e( 'Remove', 'success-screens' ); ?></button>
			</span>
		</div>
	<?php endforeach; ?>
	<div class="sse-media__layout" data-for="any">
		<?php
		$f::select(
			__( 'Position', 'success-screens' ),
			$f::name( 'button_media_pos' ),
			$s['button_media_pos'],
			array(
				'left'  => __( 'Left', 'success-screens' ),
				'right' => __( 'Right', 'success-screens' ),
			),
			array( 'class' => 'media' )
		);
		$f::number( __( 'Size', 'success-screens' ), $f::name( 'button_media_size' ), $s['button_media_size'], array( 'min' => 8, 'max' => 64, 'unit' => 'px' ), array( 'var' => '--ss-media-size', 'unit' => 'px' ) );
		?>
	</div>
</div>
