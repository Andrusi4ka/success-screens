<?php
/**
 * "Ring and check" SVG (from the "Success 1" prototype). Animated by
 * assets/js/animations/ring.js: a mask draws the ring, then the check.
 *
 * @package Success_Screens
 *
 * @var string $uid Unique ID prefix for the mask.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$mask = $uid . '-mask';
?>
<svg class="ssa ssa-ring" viewBox="0 0 1000 1000" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
	<defs>
		<mask id="<?php echo esc_attr( $mask ); ?>" maskUnits="userSpaceOnUse" x="0" y="0" width="1000" height="1000">
			<circle class="ssa-reveal" cx="500" cy="500" r="475" fill="none" stroke="#fff" stroke-width="52" transform="rotate(-90 500 500)"/>
		</mask>
	</defs>
	<g mask="url(#<?php echo esc_attr( $mask ); ?>)">
		<path class="ssa-shape" d="M500,50c60.77,0,119.7,11.89,175.15,35.34,53.58,22.66,101.71,55.12,143.05,96.46,41.34,41.34,73.8,89.47,96.46,143.05,23.45,55.45,35.34,114.37,35.34,175.14s-11.89,119.7-35.34,175.15c-22.66,53.58-55.12,101.71-96.46,143.05-41.34,41.34-89.47,73.8-143.05,96.46-55.45,23.45-114.37,35.34-175.15,35.34s-119.7-11.89-175.14-35.34c-53.58-22.66-101.71-55.12-143.05-96.46-41.34-41.34-73.8-89.47-96.46-143.05-23.45-55.45-35.34-114.37-35.34-175.15s11.89-119.7,35.34-175.14c22.66-53.58,55.12-101.71,96.46-143.05,41.34-41.34,89.47-73.8,143.05-96.46,55.45-23.45,114.37-35.34,175.14-35.34M500,0C223.86,0,0,223.86,0,500s223.86,500,500,500,500-223.86,500-500S776.14,0,500,0h0Z"/>
	</g>
	<polyline class="ssa-tick" points="223.53 464.5 431.51 672.48 776.47 327.52"/>
</svg>
