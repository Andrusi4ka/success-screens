/**
 * Builds assets/icons/*.json from the Font Awesome Free npm package:
 *   npm pack @fortawesome/fontawesome-free && tar xzf fortawesome-fontawesome-free-*.tgz
 *   node tools/build-icons.js path/to/package assets/icons
 * <style>.json: { name: [ width, path ] } (every icon is 512 high);
 * terms.json: { name: "search words" }.
 */
const fs = require( 'fs' );
const path = require( 'path' );

const [ pkg, out ] = process.argv.slice( 2 );
const meta = require( path.resolve( pkg, 'metadata/icon-families.json' ) );
const sets = { solid: {}, regular: {}, brands: {} };
const terms = {};

Object.keys( meta ).sort().forEach( ( name ) => {
	const icon = meta[ name ];
	const classic = icon.svgs && icon.svgs.classic;
	if ( ! classic ) {
		return;
	}
	Object.keys( sets ).forEach( ( style ) => {
		if ( classic[ style ] ) {
			sets[ style ][ name ] = [ classic[ style ].width, classic[ style ].path ];
		}
	} );
	const words = new Set( [ icon.label.toLowerCase(), ...( ( icon.search && icon.search.terms ) || [] ).map( String ) ] );
	words.delete( name.replace( /-/g, ' ' ) );
	terms[ name ] = [ ...words ].join( ' ' );
} );

fs.mkdirSync( out, { recursive: true } );
Object.keys( sets ).forEach( ( style ) => {
	fs.writeFileSync( path.join( out, style + '.json' ), JSON.stringify( sets[ style ] ) );
	console.log( style, Object.keys( sets[ style ] ).length ); // eslint-disable-line no-console
} );
fs.writeFileSync( path.join( out, 'terms.json' ), JSON.stringify( terms ) );
