/**
 * Success Screens: a window to pick a Font Awesome Free icon.
 *
 *   SuccessScreensIconPicker.open( 'solid/check', function ( ref, svg ) {} );
 *
 * The icons come from assets/icons/<style>.json ({ name: [ width, path ] }),
 * loaded when first needed; terms.json has the words search looks in.
 * Config: window.successScreensIcons (Success_Screens_Icon_Picker).
 */
( function () {
	'use strict';

	var config = window.successScreensIcons || {};
	var i18n = config.i18n || {};
	var files = {};
	var modal, grid, search, style = 'solid', current = '', onPick = null, token = 0, timer;

	function load( name ) {
		if ( ! files[ name ] ) {
			files[ name ] = fetch( config.url + name + '.json?ver=' + config.version ).then( function ( response ) {
				if ( ! response.ok ) {
					throw new Error( response.status );
				}
				return response.json();
			} );
			files[ name ].catch( function () {
				delete files[ name ];
			} );
		}
		return files[ name ];
	}

	function svg( icon, className ) {
		return '<svg class="' + ( className || '' ) + '" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' + icon[ 0 ] + ' 512" width="' + icon[ 0 ] + '" height="512" aria-hidden="true" focusable="false"><path fill="currentColor" d="' + icon[ 1 ] + '"/></svg>';
	}

	// Icon names are a-z, 0-9 and "-": safe in HTML as they are.
	function item( name, icon ) {
		var ref = style + '/' + name;
		return '<button type="button" class="ss-icons__item' + ( ref === current ? ' is-current' : '' ) + '" data-name="' + name + '" title="' + name + '">' + svg( icon ) + '<span>' + name + '</span></button>';
	}

	function render() {
		// "arrow right" finds arrow-right: names are searched with spaces for "-".
		var query = search.value.trim().toLowerCase().replace( /-/g, ' ' );
		var mine = ++token;
		grid.innerHTML = '<p class="ss-icons__note">' + i18n.loading + '</p>';
		Promise.all( [ load( style ), load( 'terms' ) ] ).then( function ( data ) {
			if ( mine !== token ) {
				return;
			}
			var set = data[ 0 ], terms = data[ 1 ];
			var html = Object.keys( set ).filter( function ( name ) {
				return ! query || -1 !== name.replace( /-/g, ' ' ).indexOf( query ) || -1 !== ( terms[ name ] || '' ).indexOf( query );
			} ).map( function ( name ) {
				return item( name, set[ name ] );
			} ).join( '' );
			grid.innerHTML = html || '<p class="ss-icons__note">' + i18n.empty + '</p>';
		} ).catch( function () {
			grid.innerHTML = '<p class="ss-icons__note">' + i18n.error + '</p>';
		} );
	}

	function setStyle( key ) {
		style = key;
		modal.querySelectorAll( '[data-style]' ).forEach( function ( tab ) {
			tab.setAttribute( 'aria-pressed', tab.dataset.style === key ? 'true' : 'false' );
		} );
		render();
	}

	function close() {
		modal.hidden = true;
		document.removeEventListener( 'keydown', onKey );
	}

	function onKey( event ) {
		if ( 'Escape' === event.key ) {
			close();
		}
	}

	function pick( name ) {
		load( style ).then( function ( set ) {
			onPick( style + '/' + name, svg( set[ name ], 'success-screen__icon' ) );
			close();
		} );
	}

	function build() {
		var tabs = Object.keys( config.styles || {} ).map( function ( key ) {
			return '<button type="button" class="ss-icons__tab" data-style="' + key + '" aria-pressed="false">' + config.styles[ key ] + '</button>';
		} ).join( '' );
		modal = document.createElement( 'div' );
		modal.className = 'ss-icons';
		modal.hidden = true;
		modal.innerHTML = '<div class="ss-icons__box" role="dialog" aria-modal="true" aria-labelledby="ss-icons-title">' +
			'<div class="ss-icons__head"><h2 id="ss-icons-title">' + i18n.title + '</h2>' +
			'<button type="button" class="ss-icons__close" aria-label="' + i18n.close + '"><span class="dashicons dashicons-no-alt"></span></button></div>' +
			'<div class="ss-icons__bar"><input type="search" class="ss-icons__search" placeholder="' + i18n.search + '" aria-label="' + i18n.search + '">' +
			'<span class="ss-icons__tabs">' + tabs + '</span></div>' +
			'<div class="ss-icons__grid"></div>' +
			'<p class="ss-icons__credit">' + i18n.credit + '</p></div>';
		document.body.appendChild( modal );
		grid = modal.querySelector( '.ss-icons__grid' );
		search = modal.querySelector( '.ss-icons__search' );

		modal.addEventListener( 'click', function ( event ) {
			var target = event.target;
			if ( target === modal || target.closest( '.ss-icons__close' ) ) {
				close();
			} else if ( target.closest( '[data-style]' ) ) {
				setStyle( target.closest( '[data-style]' ).dataset.style );
			} else if ( target.closest( '.ss-icons__item' ) ) {
				pick( target.closest( '.ss-icons__item' ).dataset.name );
			}
		} );
		search.addEventListener( 'input', function () {
			clearTimeout( timer );
			timer = setTimeout( render, 150 );
		} );
	}

	window.SuccessScreensIconPicker = {
		open: function ( ref, callback ) {
			if ( ! modal ) {
				build();
			}
			current = ref || '';
			onPick = callback;
			search.value = '';
			modal.hidden = false;
			document.addEventListener( 'keydown', onKey );
			setStyle( current ? current.split( '/' )[ 0 ] : style );
			search.focus();
		},
	};
}() );
