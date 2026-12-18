/**
 * "Check burst" (from the "check" prototype): the ring unwinds while the
 * check is drawn and straightens, a flash fills the circle and eight rays
 * shoot out.
 */
( function ( SS ) {
	'use strict';

	var U = SS.util;
	var CENTER = 500;
	var FILL_RADIUS = 317.33;
	// The check's start shape and its final shape (the right end stays put).
	var FINAL = [ { x: 319.87, y: 465.93 }, { x: 462, y: 608.07 }, { x: 680.13, y: 389.93 } ];
	var START = [ { x: 214.41, y: 361.47 }, { x: 461.5, y: 608.57 }, FINAL[ 2 ] ];

	var T = {
		ring: [ 0, 0.8 ],
		mark: [ 0.5, 0.7 ],
		leftShrink: [ 0.85, 0.35 ],
		morph: [ 1.2, 0.4 ],
		fillGrow: [ 0.5, 0.25 ],
		fillShrink: [ 1.2, 0.25 ],
		rays: [ 1.2, 0.45 ],
		raysShrink: [ 1.45, 0.2 ],
		rayLength: 50
	};

	function points( list ) {
		return list.map( function ( p ) {
			return p.x + ' ' + p.y;
		} ).join( ' ' );
	}

	function ray( line ) {
		var dx = Number( line.getAttribute( 'x1' ) ) - CENTER;
		var dy = Number( line.getAttribute( 'y1' ) ) - CENTER;
		var distance = Math.hypot( dx, dy );
		return { line: line, distance: distance, ux: dx / distance, uy: dy / distance };
	}

	function setup( svg ) {
		var ring = svg.querySelector( '.ssa-ring' );
		var mark = svg.querySelector( '.ssa-mark' );
		mark.setAttribute( 'points', points( START ) );
		// The ring unwinds from where the check starts.
		var angle = Math.atan2( START[ 0 ].y - CENTER, START[ 0 ].x - CENTER ) * 180 / Math.PI;
		ring.setAttribute( 'transform', 'rotate(' + angle + ' ' + CENTER + ' ' + CENTER + ')' );
		return {
			ring: ring,
			mark: mark,
			fill: svg.querySelector( '.ssa-fill' ),
			raysGroup: svg.querySelector( '.ssa-rays' ),
			rays: Array.prototype.map.call( svg.querySelectorAll( '.ssa-ray' ), ray ),
			ringLength: ring.getTotalLength(),
			markLength: mark.getTotalLength()
		};
	}

	function at( time, timing ) {
		return U.progress( time, timing[ 0 ], timing[ 1 ] );
	}

	function draw( element, length, value ) {
		U.dash( element, length, value );
		element.setAttribute( 'opacity', value > 0 ? '1' : '0' );
	}

	function renderRing( s, time ) {
		draw( s.ring, s.ringLength, 1 - U.easeInOut( at( time, T.ring ) ) );
	}

	function renderMark( s, time ) {
		var left = U.easeOut( at( time, T.leftShrink ) );
		var morph = U.easeOut( at( time, T.morph ) );
		var shape = START.map( function ( p, i ) {
			var amount = 0 === i ? left : morph;
			return { x: p.x + ( FINAL[ i ].x - p.x ) * amount, y: p.y + ( FINAL[ i ].y - p.y ) * amount };
		} );
		s.mark.setAttribute( 'points', points( shape ) );
		draw( s.mark, s.markLength, at( time, T.mark ) );
	}

	function renderFill( s, time ) {
		var grow = U.easeOut( at( time, T.fillGrow ) );
		var shrink = U.easeOut( at( time, T.fillShrink ) );
		s.fill.setAttribute( 'r', FILL_RADIUS * grow * ( 1 - shrink ) );
	}

	function renderRays( s, time ) {
		var reach = U.easeOut( at( time, T.rays ) );
		var length = T.rayLength * ( 1 - U.easeOut( at( time, T.raysShrink ) ) );
		s.raysGroup.setAttribute( 'opacity', reach > 0 && length > 0 ? '1' : '0' );
		s.rays.forEach( function ( r ) {
			var head = r.distance * reach;
			var tail = Math.max( 0, head - length );
			r.line.setAttribute( 'x1', CENTER + r.ux * tail );
			r.line.setAttribute( 'y1', CENTER + r.uy * tail );
			r.line.setAttribute( 'x2', CENTER + r.ux * head );
			r.line.setAttribute( 'y2', CENTER + r.uy * head );
		} );
	}

	function render( s, time ) {
		renderRing( s, time );
		renderMark( s, time );
		renderFill( s, time );
		renderRays( s, time );
	}

	SS.animations.check = { duration: 1.65, setup: setup, render: render };
}( window.SuccessScreens ) );
