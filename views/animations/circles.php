<?php
/**
 * "Circles" SVG (from the "success 2" prototype). Animated by
 * assets/js/animations/circles.js: two circles grow, then the check.
 *
 * @package Success_Screens
 *
 * @var string $uid Unique ID prefix (unused: no IDs needed).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<svg class="ssa ssa-circles" viewBox="0 0 1000 1000" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
	<circle class="ssa-outer" cx="500" cy="500" r="500"/>
	<circle class="ssa-inner" cx="500" cy="500" r="361.97"/>
	<polyline class="ssa-tick" points="288.3 496.44 425.9 642.9 711.7 357.1"/>
</svg>
