/**
 * Success Screens → All Screens: tiles play their animation on load and
 * on hover; Delete asks first.
 */
( function ( SS ) {
	'use strict';

	function bindTile( tile ) {
		var screen = tile.querySelector( '.success-screen[data-animation]' );
		if ( ! screen ) {
			return;
		}
		SS.play( screen );
		tile.addEventListener( 'mouseenter', function () {
			SS.play( screen );
		} );
	}

	function confirmDelete( event ) {
		var link = event.target.closest( '[data-ss-confirm]' );
		if ( link && ! window.confirm( link.dataset.ssConfirm ) ) {
			event.preventDefault();
		}
	}

	document.addEventListener( 'DOMContentLoaded', function () {
		document.querySelectorAll( '.ss-tile' ).forEach( bindTile );
		document.addEventListener( 'click', confirmDelete );
	} );
}( window.SuccessScreens ) );
