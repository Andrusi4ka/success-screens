/**
 * Success Screens: ask before leaving a plugin screen with unsaved changes.
 *
 * Watches the forms marked data-success-screens-unsaved and, on a success
 * screen's edit screen, the post form (#post). A change marks the page dirty;
 * submitting the form clears it.
 */
( function () {
	'use strict';

	var dirty = false;

	function forms() {
		var list = Array.prototype.slice.call( document.querySelectorAll( 'form[data-success-screens-unsaved]' ) );
		var post = document.getElementById( 'post' );
		if ( post ) {
			list.push( post );
		}
		return list;
	}

	function markDirty( event ) {
		// Fields marked data-success-screens-ignore (e.g. preview controls) do not count.
		if ( event.target && event.target.closest && event.target.closest( '[data-success-screens-ignore]' ) ) {
			return;
		}
		dirty = true;
	}

	function watch( form ) {
		form.addEventListener( 'input', markDirty );
		form.addEventListener( 'change', markDirty );
		form.addEventListener( 'submit', function () {
			dirty = false;
		} );
	}

	function warn( event ) {
		if ( ! dirty ) {
			return undefined;
		}
		// Browsers show their own text; returnValue must be set for the dialog.
		event.preventDefault();
		event.returnValue = '';
		return '';
	}

	document.addEventListener( 'DOMContentLoaded', function () {
		var list = forms();
		if ( ! list.length ) {
			return;
		}
		list.forEach( watch );
		window.addEventListener( 'beforeunload', warn );
	} );

	// Other scripts (e.g. the screen editor's controls) can mark changes too.
	window.successScreensUnsaved = {
		markDirty: function () {
			dirty = true;
		},
		clear: function () {
			dirty = false;
		}
	};
}() );
