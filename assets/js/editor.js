/**
 * Success Screens editor: the live preview.
 *
 * Controls say what they change with data-ss-* attributes
 * (Success_Screens_Fields): var (+ unit) a CSS variable, text a part's text,
 * class a modifier class, attr an attribute, anim the
 * animation a color belongs to, animation the animation tiles.
 */
( function ( SS ) {
	'use strict';

	var editor, preview, templates = {};

	function screen() {
		return preview.querySelector( '.success-screen' );
	}

	function currentAnimation() {
		var checked = editor.querySelector( '[data-ss-animation]:checked' );
		return checked ? checked.value : 'none';
	}

	function setVar( element, input ) {
		element.style.setProperty( input.dataset.ssVar, input.value + ( input.dataset.ssUnit || '' ) );
	}

	function escapeHtml( text ) {
		var div = document.createElement( 'div' );
		div.textContent = text;
		return div.innerHTML;
	}

	// Blank lines make paragraphs, single line breaks <br>, as wpautop() does.
	function paragraphs( text ) {
		return text.trim().split( /\n\s*\n/ ).filter( Boolean ).map( function ( part ) {
			return '<p>' + escapeHtml( part ).replace( /\n/g, '<br>' ) + '</p>';
		} ).join( '' );
	}

	function setText( input ) {
		var part = screen().querySelector( '.success-screen__' + input.dataset.ssText );
		var value = input.value;
		if ( 'text' === input.dataset.ssText ) {
			part.innerHTML = paragraphs( value );
		} else {
			// The button keeps its icon: its text has a span of its own.
			( part.querySelector( '.success-screen__label' ) || part ).textContent = value;
		}
		part.hidden = '' === value.trim();
	}

	function setClass( input ) {
		var root = screen();
		var prefix = 'success-screen--' + input.dataset.ssClass + '-';
		Array.prototype.slice.call( root.classList ).forEach( function ( name ) {
			if ( 0 === name.indexOf( prefix ) ) {
				root.classList.remove( name );
			}
		} );
		root.classList.add( prefix + input.value );
	}

	function applyAnimationVars( key ) {
		editor.querySelectorAll( '[data-ss-anim="' + key + '"]' ).forEach( function ( input ) {
			setVar( screen(), input );
		} );
	}

	function showAnimationControls( key ) {
		editor.querySelectorAll( '.sse-anim-controls' ).forEach( function ( group ) {
			group.hidden = group.dataset.for !== key;
		} );
		editor.querySelector( '.sse-anim-common' ).hidden = ! templates[ key ];
	}

	function setAnimation( key ) {
		var root = screen();
		var box = root.querySelector( '.success-screen__animation' );
		SS.stop( root );
		box.innerHTML = templates[ key ] ? templates[ key ].innerHTML : '';
		box.hidden = ! templates[ key ];
		showAnimationControls( key );
		if ( ! templates[ key ] ) {
			root.removeAttribute( 'data-animation' );
			return;
		}
		root.setAttribute( 'data-animation', key );
		applyAnimationVars( key );
		SS.play( root );
	}

	// A color of an animation: its tile, and the preview when it is the chosen one.
	function setAnimationControl( input ) {
		var tile = editor.querySelector( '.sse-anim-tile__art[data-animation="' + input.dataset.ssAnim + '"]' );
		if ( tile ) {
			setVar( tile, input );
		}
		if ( input.dataset.ssAnim === currentAnimation() ) {
			setVar( screen(), input );
		}
	}

	function onChange( event ) {
		var input = event.target;
		var data = input.dataset || {};
		if ( data.ssAnimation ) {
			setAnimation( input.value );
		} else if ( data.ssAnim ) {
			setAnimationControl( input );
		} else if ( data.ssVar ) {
			setVar( screen(), input );
		} else if ( data.ssText ) {
			setText( input );
		} else if ( data.ssClass ) {
			setClass( input );
		} else if ( data.ssAttr ) {
			screen().setAttribute( data.ssAttr, input.value );
		}
	}

	function bindTiles() {
		editor.querySelectorAll( '.sse-anim-tile__art[data-animation]' ).forEach( function ( art ) {
			SS.play( art );
			art.closest( '.sse-anim-tile' ).addEventListener( 'mouseenter', function () {
				SS.play( art );
			} );
		} );
	}

	document.addEventListener( 'DOMContentLoaded', function () {
		editor = document.querySelector( '.sse' );
		if ( ! editor ) {
			return;
		}
		preview = editor.querySelector( '.sse-preview' );
		preview.querySelectorAll( 'template[data-ss-svg]' ).forEach( function ( template ) {
			templates[ template.dataset.ssSvg ] = template;
		} );
		editor.addEventListener( 'input', onChange );
		editor.addEventListener( 'change', onChange );
		preview.querySelector( '.sse-preview__replay' ).addEventListener( 'click', function () {
			SS.play( screen() );
		} );
		bindTiles();
		SS.play( screen() );
	} );
}( window.SuccessScreens ) );
