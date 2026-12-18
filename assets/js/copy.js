/**
 * Success Screens: "Copy shortcode" buttons ([data-ss-copy]).
 */
( function () {
	'use strict';

	// Clipboard API where allowed (https, localhost); else a hidden textarea.
	function copy( text ) {
		if ( navigator.clipboard && window.isSecureContext ) {
			return navigator.clipboard.writeText( text );
		}
		var area = document.createElement( 'textarea' );
		area.value = text;
		area.setAttribute( 'readonly', '' );
		area.style.cssText = 'position:fixed;opacity:0';
		document.body.appendChild( area );
		area.select();
		document.execCommand( 'copy' );
		area.remove();
		return Promise.resolve();
	}

	function confirmCopied( button ) {
		var label = button.textContent;
		button.textContent = button.dataset.ssCopied;
		setTimeout( function () {
			button.textContent = label;
		}, 1500 );
	}

	document.addEventListener( 'click', function ( event ) {
		var button = event.target.closest( '[data-ss-copy]' );
		if ( button ) {
			event.preventDefault();
			copy( button.dataset.ssCopy ).then( function () {
				confirmCopied( button );
			} );
		}
	} );
}() );
