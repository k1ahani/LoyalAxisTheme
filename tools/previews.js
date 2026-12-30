/*
 * Takes the pictures of the website templates and their sections: website-templates/<id>/previews/.
 * Run it after adding or changing a template, on a site with WooCommerce where the theme is active.
 *
 *   npm run previews -- http://localhost/site admin password [template ...]
 *
 * CHROME is the path of the browser, when it is not Google Chrome in its usual place.
 */
const fs = require( 'fs' );
const path = require( 'path' );
const puppeteer = require( 'puppeteer-core' );

const [ site, user, password, ...only ] = process.argv.slice( 2 );
const AT_ONCE = 4;

( async () => {
	const browser = await puppeteer.launch( process.env.CHROME ? { executablePath: process.env.CHROME } : { channel: 'chrome' } );
	const page = await browser.newPage();
	await page.goto( `${ site }/wp-login.php`, { waitUntil: 'domcontentloaded', timeout: 60000 } );
	// Typing would fail: the page moves the focus while it loads.
	await page.evaluate( ( name, pass ) => {
		document.querySelector( '#user_login' ).value = name;
		document.querySelector( '#user_pass' ).value = pass;
	}, user, password );
	await Promise.all( [ page.waitForNavigation( { waitUntil: 'domcontentloaded', timeout: 60000 } ), page.click( '#wp-submit' ) ] );
	const answer = await page.evaluate( async ( base ) => {
		const nonce = await ( await fetch( `${ base }/wp-admin/admin-ajax.php?action=rest-nonce` ) ).text();
		return ( await ( await fetch( `${ base }/index.php?rest_route=/loyalaxis/v1/settings/state`, { headers: { 'X-WP-Nonce': nonce } } ) ).json() );
	}, site );
	if ( ! answer.success ) {
		throw new Error( `The settings could not be read: ${ answer.message }` );
	}
	const { templates, library } = answer.data;

	const jobs = [
		...templates.items.map( ( { id, preview } ) => ( { id, url: preview, file: 'template' } ) ),
		...library.items.map( ( { id, template, preview } ) => ( { id: template, url: `${ preview }&la-own-colors=1`, file: id.split( '.' ).slice( 1 ).join( '-' ) } ) ),
	].filter( ( { id } ) => ! only.length || only.includes( id ) );
	const context = await browser.defaultBrowserContext();
	const cookies = await context.cookies();
	const total = jobs.length;

	// A picture needs a visible tab, so each worker has a window of its own.
	await Promise.all( Array.from( { length: AT_ONCE }, async () => {
		const own = await puppeteer.launch( process.env.CHROME ? { executablePath: process.env.CHROME } : { channel: 'chrome' } );
		await own.defaultBrowserContext().setCookie( ...cookies );
		const tab = await own.newPage();
		for ( let job = jobs.shift(); job; job = jobs.shift() ) {
			const whole = job.file === 'template';
			await tab.setViewport( { width: 1280, height: 960, deviceScaleFactor: whole ? .625 : .4375 } );
			await tab.goto( job.url, { waitUntil: 'load', timeout: 60000 } );
			await tab.addStyleTag( { content: '.la-reveal{opacity:1!important;transform:none!important;transition:none!important}' } );
			await tab.evaluate( () => Promise.all( [ ...document.images ].map( ( image ) => {
				image.loading = 'eager';
				return image.decode().catch( () => {} );
			} ) ) );
			await new Promise( ( done ) => setTimeout( done, 900 ) );
			const height = whole ? 960 : await tab.evaluate( () => Math.ceil( document.querySelector( 'main' ).getBoundingClientRect().height ) );
			if ( ! height ) {
				process.stdout.write( `${ job.id }/${ job.file }: nothing to show\n` );
				continue;
			}
			const folder = path.resolve( __dirname, '../website-templates', job.id, 'previews' );
			fs.mkdirSync( folder, { recursive: true } );
			await tab.screenshot( { path: path.join( folder, `${ job.file }.webp` ), type: 'webp', quality: 74, clip: { x: 0, y: 0, width: 1280, height: Math.min( 1300, height ) } } );
		}
		await own.close();
	} ) );
	await browser.close();
	process.stdout.write( `${ total } pictures\n` );
} )().catch( ( error ) => {
	process.stderr.write( `${ error.stack }\n` );
	process.exit( 1 );
} );
