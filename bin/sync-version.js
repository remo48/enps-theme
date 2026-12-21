/**
 * Runs during `npm version <x.y.z>`: copies the new package.json version into
 * the theme header (themes/enps/style.css), which WordPress and the updater read.
 */
const fs = require( 'fs' );
const path = require( 'path' );

const { version } = require( '../package.json' );
const file = path.join( __dirname, '../themes/enps/style.css' );
const css = fs.readFileSync( file, 'utf8' );
const updated = css.replace( /^Version: .*$/m, `Version: ${ version }` );

if ( updated === css && ! css.includes( `Version: ${ version }` ) ) {
	throw new Error( 'No "Version:" line found in style.css' );
}
fs.writeFileSync( file, updated );
console.log( `style.css → Version: ${ version }` );
