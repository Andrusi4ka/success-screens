<?php
/**
 * Editor group: title and text, and their colors.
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
	<?php success_screens_view( 'editor/section-head', array( 'label' => __( 'Content', 'success-screens' ) ) ); ?>
	<?php
	$f::text( __( 'Title', 'success-screens' ), $f::name( 'title' ), $s['title'], array( 'text' => 'title' ) );
	$f::textarea( __( 'Text', 'success-screens' ), $f::name( 'text' ), $s['text'], array( 'text' => 'text' ) );
	?>
	<p class="description"><?php esc_html_e( 'Shortcodes work in the text. WPForms smart tags such as {field_id="1"} work in the title and text when the screen is shown by a form. Both are filled in on the site only.', 'success-screens' ); ?></p>
	<div class="sse-row">
		<?php
		$f::screen_color( __( 'Title color', 'success-screens' ), 'title_color', $s );
		$f::screen_color( __( 'Text color', 'success-screens' ), 'text_color', $s );
		?>
	</div>
</section>
