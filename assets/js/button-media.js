/**
 * Success Screens editor: the button's icon or image (views/editor/button-media.php).
 * Picks the icon (SuccessScreensIconPicker) or the image (media library),
 * keeps its thumbnail, and shows the chosen one in the preview's button.
 */
( function () {
	'use strict';

	var root, frame;

	function pickOf( kind ) {
		return root.querySelector( '.sse-media__pick[data-for="' + kind + '"]' );
	}

	function mode() {
		return root.querySelector( '[data-ss-media="mode"]' ).value;
	}

	// The preview's button gets the thumbnail of the kind that is chosen.
	function update() {
		var kind = mode();
		var box = document.querySelector( '.sse-preview .success-screen__media' );
		var pick = pickOf( kind );
		var html = pick ? pick.querySelector( '.sse-media__thumb' ).innerHTML.trim() : '';
		root.dataset.mode = kind;
		if ( box ) {
			box.innerHTML = html;
			box.hidden = '' === html;
		}
	}

	function choose( kind, value, thumb ) {
		var pick = pickOf( kind );
		var input = pick.querySelector( '.sse-media__value' );
		var box = pick.querySelector( '.sse-media__thumb' );
		box.innerHTML = '';
		if ( thumb ) {
			box.appendChild( thumb );
		}
		pick.querySelector( '.sse-media__remove' ).hidden = ! thumb;
		input.value = value;
		input.dispatchEvent( new Event( 'change', { bubbles: true } ) );
		update();
	}

	function fromHtml( html ) {
		var holder = document.createElement( 'span' );
		holder.innerHTML = html;
		return holder.firstElementChild;
	}

	function image( url ) {
		var img = document.createElement( 'img' );
		img.src = url;
		img.alt = '';
		return img;
	}

	function chooseIcon() {
		var input = pickOf( 'icon' ).querySelector( '.sse-media__value' );
		window.SuccessScreensIconPicker.open( input.value, function ( ref, svg ) {
			choose( 'icon', ref, fromHtml( svg ) );
		} );
	}

	function chooseImage() {
		if ( ! frame ) {
			frame = window.wp.media( {
				title: root.dataset.imageTitle,
				button: { text: root.dataset.imageButton },
				library: { type: 'image' },
				multiple: false,
			} );
			frame.on( 'select', function () {
				var file = frame.state().get( 'selection' ).first().toJSON();
				var url = file.sizes && file.sizes.medium ? file.sizes.medium.url : file.url;
				choose( 'image', String( file.id ), image( url ) );
			} );
		}
		frame.open();
	}

	function onClick( event ) {
		var pick = event.target.closest( '.sse-media__pick' );
		if ( ! pick ) {
			return;
		}
		if ( event.target.closest( '.sse-media__choose' ) ) {
			( 'icon' === pick.dataset.for ? chooseIcon : chooseImage )();
		} else if ( event.target.closest( '.sse-media__remove' ) ) {
			choose( pick.dataset.for, '', null );
		}
	}

	document.addEventListener( 'DOMContentLoaded', function () {
		root = document.querySelector( '.sse-media' );
		if ( ! root ) {
			return;
		}
		root.addEventListener( 'click', onClick );
		root.querySelector( '[data-ss-media="mode"]' ).addEventListener( 'change', update );
	} );
}() );
