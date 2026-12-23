/*
 * Writes a .min copy beside every .css and .js file of a folder.
 * Usage: node tools/minify.js <assets folder> <node_modules folder>
 */
const fs = require( 'fs' );
const path = require( 'path' );

const [ assets, modules ] = process.argv.slice( 2 ).map( ( dir ) => path.resolve( dir ) );
const load = ( name ) => require( require.resolve( name, { paths: [ modules ] } ) );
const { minify } = load( 'terser' );
const CleanCSS = load( 'clean-css' );

( async () => {
	for ( const type of [ 'css', 'js' ] ) {
		for ( const name of fs.readdirSync( path.join( assets, type ) ) ) {
			if ( ! name.endsWith( `.${ type }` ) || name.includes( '.min.' ) ) {
				continue;
			}
			const file = path.join( assets, type, name );
			const source = fs.readFileSync( file, 'utf8' );
			let result;
			if ( type === 'js' ) {
				result = ( await minify( source, { ecma: 2020 } ) ).code;
			} else {
				const output = new CleanCSS( { level: 1, rebase: false } ).minify( source );
				if ( output.errors.length ) {
					throw new Error( `${ name }: ${ output.errors.join( ', ' ) }` );
				}
				result = output.styles;
			}
			fs.writeFileSync( file.replace( /\.(css|js)$/, '.min.$1' ), result );
			process.stdout.write( `${ type }/${ name } ${ source.length } -> ${ result.length }\n` );
		}
	}
} )().catch( ( error ) => {
	process.stderr.write( `${ error.message }\n` );
	process.exitCode = 1;
} );
