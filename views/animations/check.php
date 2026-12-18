<?php
/**
 * "Check burst" SVG (from the "check" prototype). Animated by
 * assets/js/animations/check.js; colors from CSS variables.
 *
 * @package Success_Screens
 *
 * @var string $uid Unique ID prefix (unused: no IDs needed).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<svg class="ssa ssa-check" viewBox="0 0 1000 1000" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
	<?php // The final frame as markup: rays gone, ring erased, check drawn. ?>
	<g class="ssa-rays" opacity="0">
		<line class="ssa-ray" x1="500" y1="22.33" x2="500" y2="500"/>
		<line class="ssa-ray" x1="500" y1="977.67" x2="500" y2="500"/>
		<line class="ssa-ray" x1="22.33" y1="500" x2="500" y2="500"/>
		<line class="ssa-ray" x1="977.67" y1="500" x2="500" y2="500"/>
		<line class="ssa-ray" x1="162.24" y1="837.76" x2="500" y2="500"/>
		<line class="ssa-ray" x1="837.76" y1="162.24" x2="500" y2="500"/>
		<line class="ssa-ray" x1="837.76" y1="837.76" x2="500" y2="500"/>
		<line class="ssa-ray" x1="162.24" y1="162.24" x2="500" y2="500"/>
	</g>
	<circle class="ssa-ring" cx="500" cy="500" r="317.33" opacity="0"/>
	<circle class="ssa-fill" cx="500" cy="500" r="0"/>
	<polyline class="ssa-mark" points="319.87 465.93 462 608.07 680.13 389.93"/>
</svg>
