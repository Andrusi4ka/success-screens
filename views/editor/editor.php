<?php
/**
 * The editor: settings on the left, live preview on the right.
 *
 * @package Success_Screens
 *
 * @var array $s Settings.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="sse">
	<div class="sse__controls">
		<?php
		foreach ( array( 'animation', 'content', 'button', 'style', 'alignment' ) as $section ) {
			success_screens_view( 'editor/section-' . $section, array( 's' => $s ) );
		}
		?>
	</div>
	<div class="sse__preview">
		<?php success_screens_view( 'editor/preview', array( 's' => $s ) ); ?>
	</div>
</div>
