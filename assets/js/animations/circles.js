/**
 * "Circles" (from the "success 2" prototype): the outer and inner circles
 * grow from the center, then the check is drawn over them.
 */
( function ( SS ) {
	'use strict';

	var U = SS.util;
	var OUTER = 500;
	var INNER = 361.97;

	function setup( svg ) {
		var tick = svg.querySelector( '.ssa-tick' );
		return {
			outer: svg.querySelector( '.ssa-outer' ),
			inner: svg.querySelector( '.ssa-inner' ),
			tick: tick,
			tickLength: tick.getTotalLength()
		};
	}

	function grow( value ) {
		return 1 - Math.pow( 1 - value, 3 );
	}

	function render( s, time ) {
		var check = U.progress( time, 0.95, 0.55 );
		s.outer.setAttribute( 'r', OUTER * grow( U.progress( time, 0, 0.6 ) ) );
		s.inner.setAttribute( 'r', INNER * grow( U.progress( time, 0.25, 0.7 ) ) );
		s.tick.setAttribute( 'stroke-dasharray', s.tickLength );
		s.tick.setAttribute( 'stroke-dashoffset', s.tickLength * Math.pow( 1 - check, 3 ) );
		s.tick.setAttribute( 'opacity', check > 0 ? '1' : '0' );
	}

	SS.animations.circles = { duration: 1.5, setup: setup, render: render };
}( window.SuccessScreens ) );
