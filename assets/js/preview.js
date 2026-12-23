/* Preview frame of the settings screen: keeps the preview on while browsing, applies colours and
   sizes without a reload, and outlines the part a setting changes. */
( () => {
	const { args, vars } = window.loyalaxisPreview;
	const root = document.documentElement;
	const send = ( type, data = {} ) => parent !== window && parent.postMessage( { source: 'loyalaxis-preview', type, ...data }, location.origin );

	document.addEventListener( 'click', ( event ) => {
		const link = event.target.closest( 'a[href]' );
		if ( ! link || event.defaultPrevented ) {
			return;
		}
		const url = new URL( link.href, location.href );
		if ( url.origin !== location.origin || /\/wp-admin\/|\/wp-login\.php/.test( url.pathname ) ) {
			event.preventDefault();
			return;
		}
		if ( url.pathname === location.pathname && url.search === '' && url.hash ) {
			return;
		}
		Object.entries( args ).forEach( ( [ key, value ] ) => url.searchParams.set( key, value ) );
		link.href = url.href;
	} );
	document.addEventListener( 'submit', ( event ) => {
		if ( event.target.method === 'get' ) {
			Object.entries( args ).forEach( ( [ name, value ] ) => {
				const input = document.createElement( 'input' );
				Object.assign( input, { type: 'hidden', name, value } );
				event.target.append( input );
			} );
		}
	} );

	const ink = ( hex ) => {
		const [ r, g, b ] = [ 1, 3, 5 ].map( ( i ) => {
			const c = parseInt( hex.slice( i, i + 2 ), 16 ) / 255;
			return c <= 0.03928 ? c / 12.92 : ( ( c + 0.055 ) / 1.055 ) ** 2.4;
		} );
		return 0.2126 * r + 0.7152 * g + 0.0722 * b > 0.36 ? '#14181f' : '#ffffff';
	};

	const marks = [];
	const outline = ( selector ) => {
		marks.splice( 0 ).forEach( ( mark ) => mark.remove() );
		if ( ! selector ) {
			return;
		}
		const nodes = [ ...document.querySelectorAll( selector ) ].filter( ( node ) => node.getClientRects().length ).slice( 0, 12 );
		if ( ! nodes.length ) {
			return;
		}
		const first = nodes[ 0 ].getBoundingClientRect();
		if ( first.bottom < 0 || first.top > innerHeight ) {
			nodes[ 0 ].scrollIntoView( { block: 'center' } );
		}
		nodes.forEach( ( node ) => {
			const box = node.getBoundingClientRect();
			const mark = document.createElement( 'div' );
			mark.style.cssText = `position:absolute;z-index:99999;pointer-events:none;border:2px solid #e8590c;border-radius:6px;top:${ box.top + scrollY - 3 }px;left:${ box.left + scrollX - 3 }px;width:${ box.width + 6 }px;height:${ box.height + 6 }px`;
			document.body.append( mark );
			marks.push( mark );
		} );
	};

	addEventListener( 'message', ( event ) => {
		if ( event.origin !== location.origin || event.data?.source !== 'loyalaxis-settings' ) {
			return;
		}
		const { type, values, selector } = event.data;
		if ( type === 'vars' ) {
			Object.entries( values ).forEach( ( [ key, value ] ) => {
				const property = vars[ key ];
				if ( property ) {
					root.style.setProperty( property.name, value + property.unit );
					if ( property.contrast && /^#[0-9a-f]{6}$/i.test( value ) ) {
						root.style.setProperty( `${ property.name }-ink`, ink( value ) );
					}
				}
			} );
		} else if ( type === 'outline' ) {
			outline( selector );
		} else if ( type === 'scroll' ) {
			scrollTo( 0, event.data.top );
		}
	} );
	addEventListener( 'scroll', () => send( 'scroll', { top: scrollY } ), { passive: true } );
	send( 'ready', { url: location.pathname + location.search, title: document.title } );
} )();
