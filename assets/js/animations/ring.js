/**
 * "Ring and check" (from the "Success 1" prototype): a mask draws the ring
 * round, then the check is drawn.
 */
( function ( SS ) {
	'use strict';

	var U = SS.util;

	function setup( svg ) {
		var reveal = svg.querySelector( '.ssa-reveal' );
		var tick = svg.querySelector( '.ssa-tick' );
		return {
			reveal: reveal,
			tick: tick,
			revealLength: reveal.getTotalLength(),
			tickLength: tick.getTotalLength()
		};
	}

	function render( s, time ) {
		var ring = U.easeInOut( U.progress( time, 0, 1 ) );
		var check = U.progress( time, 1, 0.55 );
		U.dash( s.reveal, s.revealLength, ring );
		s.tick.setAttribute( 'stroke-dasharray', s.tickLength );
		s.tick.setAttribute( 'stroke-dashoffset', s.tickLength * Math.pow( 1 - check, 3 ) );
		s.tick.setAttribute( 'opacity', check > 0 ? '1' : '0' );
	}

	SS.animations.ring = { duration: 1.55, setup: setup, render: render };
}( window.SuccessScreens ) );
