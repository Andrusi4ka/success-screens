<?php
/**
 * A screen's shortcode with a Copy button (assets/js/copy.js).
 *
 * @package Success_Screens
 *
 * @var int $id Success screen ID.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$code = Success_Screens_Shortcode::code( $id );
?>
<span class="ss-copy">
	<code class="ss-copy__code"><?php echo esc_html( $code ); ?></code>
	<button type="button" class="button button-small ss-copy__button" data-ss-copy="<?php echo esc_attr( $code ); ?>" data-ss-copied="<?php esc_attr_e( 'Copied!', 'success-screens' ); ?>"><?php esc_html_e( 'Copy shortcode', 'success-screens' ); ?></button>
</span>
