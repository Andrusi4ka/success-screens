/**
 * Success Screens: plays a screen's animation.
 *
 * Each animation file registers itself in SuccessScreens.animations as
 * { duration, setup( svg ) → state, render( state, time ) }. The player runs
 * render() frame by frame, scaled by the screen's data-speed. With
 * "reduce motion" on, only the last frame is drawn.
 */
( function () {
	'use strict';

	var SS = window.SuccessScreens = window.SuccessScreens || {};
	SS.animations = SS.animations || {};

	var reduced = window.matchMedia ? window.matchMedia( '(prefers-reduced-motion: reduce)' ) : { matches: false };

	SS.util = {
		progress: function ( time, start, length ) {
			return Math.max( 0, Math.min( 1, ( time - start ) / length ) );
		},
		easeOut: function ( value ) {
			return 1 - Math.pow( 1 - value, 3 );
		},
		easeInOut: function ( value ) {
			return value < 0.5 ? 4 * value * value * value : 1 - Math.pow( -2 * value + 2, 3 ) / 2;
		},
		// Show `value` (0–1) of a stroke of the given length.
		dash: function ( element, length, value ) {
			element.setAttribute( 'stroke-dasharray', length );
			element.setAttribute( 'stroke-dashoffset', length * ( 1 - value ) );
		}
	};

	// Set up once per SVG: a new SVG (another animation chosen) gets its own.
	function stateOf( svg, animation ) {
		if ( ! svg.ssState ) {
			svg.ssState = animation.setup( svg );
		}
		return svg.ssState;
	}

	// Show the first frame (the last one with "reduce motion"), until play().
	SS.prepare = function ( screen ) {
		var svg = screen.querySelector( '.ssa' );
		var animation = SS.animations[ screen.getAttribute( 'data-animation' ) ];
		if ( svg && animation ) {
			animation.render( stateOf( svg, animation ), reduced.matches ? animation.duration : 0 );
		}
	};

	SS.stop = function ( screen ) {
		if ( screen.ssFrame ) {
			cancelAnimationFrame( screen.ssFrame );
		}
		screen.ssFrame = null;
	};

	SS.play = function ( screen ) {
		var svg = screen.querySelector( '.ssa' );
		var animation = SS.animations[ screen.getAttribute( 'data-animation' ) ];
		SS.stop( screen );
		if ( ! svg || ! animation ) {
			return;
		}
		var state = stateOf( svg, animation );
		if ( reduced.matches ) {
			animation.render( state, animation.duration );
			return;
		}
		var speed = parseFloat( screen.getAttribute( 'data-speed' ) ) || 1;
		var start = performance.now();
		animation.render( state, 0 );

		function tick( now ) {
			var time = Math.min( animation.duration, ( now - start ) / 1000 * speed );
			animation.render( state, time );
			screen.ssFrame = time < animation.duration ? requestAnimationFrame( tick ) : null;
		}
		screen.ssFrame = requestAnimationFrame( tick );
	};

	SS.playAll = function ( root ) {
		Array.prototype.forEach.call( ( root || document ).querySelectorAll( '.success-screen[data-animation]' ), SS.play );
	};
}() );
