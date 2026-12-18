/**
 * Success Screens on the site: each screen's animation plays once, when it
 * comes into view. Screens on the page from the start and those a form
 * puts in later (WPForms with AJAX) alike.
 */
( function ( SS ) {
	'use strict';

	var SELECTOR = '.success-screen[data-animation]';
	var observer = 'IntersectionObserver' in window ? new IntersectionObserver( onVisible, { threshold: 0.5 } ) : null;

	function onVisible( entries ) {
		entries.forEach( function ( entry ) {
			if ( entry.isIntersecting ) {
				observer.unobserve( entry.target );
				SS.play( entry.target.closest( '.success-screen' ) );
			}
		} );
	}

	// Once per screen: first frame now, play when (half) its animation is in view.
	function watch( screen ) {
		if ( screen.ssWatched ) {
			return;
		}
		screen.ssWatched = true;
		SS.prepare( screen );
		if ( observer ) {
			observer.observe( screen.querySelector( '.success-screen__animation' ) );
		} else {
			SS.play( screen );
		}
	}

	function scan( root ) {
		if ( root.matches && root.matches( SELECTOR ) ) {
			watch( root );
		}
		if ( root.querySelectorAll ) {
			root.querySelectorAll( SELECTOR ).forEach( watch );
		}
	}

	function start() {
		scan( document );
		new MutationObserver( function ( mutations ) {
			mutations.forEach( function ( mutation ) {
				mutation.addedNodes.forEach( function ( node ) {
					if ( 1 === node.nodeType ) {
						scan( node );
					}
				} );
			} );
		} ).observe( document.body, { childList: true, subtree: true } );
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', start );
	} else {
		start();
	}
}( window.SuccessScreens ) );
