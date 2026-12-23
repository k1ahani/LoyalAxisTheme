/* Filters and sorting without a full page load. The links work without this file. */
( () => {
	const shop = document.querySelector( '[data-la-shop]' );
	if ( ! shop ) {
		return;
	}
	let request;
	const load = async ( url, push = true ) => {
		request?.abort();
		request = new AbortController();
		shop.classList.add( 'is-loading' );
		try {
			const response = await fetch( url, { signal: request.signal, credentials: 'same-origin' } );
			const page = new DOMParser().parseFromString( await response.text(), 'text/html' );
			const next = page.querySelector( '[data-la-shop]' );
			// A search with one hit redirects to the product; other pages have no list either.
			if ( ! response.ok || ! next ) {
				location.href = url;
				return;
			}
			const opened = new Set( [ ...shop.querySelectorAll( '.la-filter[open] summary' ) ].map( ( summary ) => summary.textContent ) );
			next.querySelectorAll( '.la-filter' ).forEach( ( group ) => {
				group.open = group.open || opened.has( group.querySelector( 'summary' )?.textContent );
			} );
			[ 'filters', 'list' ].forEach( ( part ) => {
				const from = next.querySelector( `[data-la-part="${ part }"]` );
				const to = shop.querySelector( `[data-la-part="${ part }"]` );
				if ( from && to ) {
					const top = to.scrollTop;
					to.replaceChildren( ...from.childNodes );
					to.scrollTop = top;
				}
			} );
			document.title = page.title;
			if ( push ) {
				history.pushState( { laShop: true }, '', url );
			}
			document.dispatchEvent( new CustomEvent( 'la:list' ) );
			if ( push && ! document.querySelector( '#la-filters[open]' ) && shop.getBoundingClientRect().top < 0 ) {
				shop.scrollIntoView( { block: 'start' } );
			}
			shop.classList.remove( 'is-loading' );
		} catch ( error ) {
			if ( error.name !== 'AbortError' ) {
				location.href = url;
			}
		}
	};

	shop.addEventListener( 'click', ( event ) => {
		const link = event.target.closest( 'a[data-la-filter], .woocommerce-pagination a' );
		if ( link && ! event.ctrlKey && ! event.metaKey && ! event.shiftKey ) {
			event.preventDefault();
			load( link.href );
		}
	} );
	shop.addEventListener( 'keydown', ( event ) => {
		if ( event.key === ' ' && event.target.matches( '[role="checkbox"]' ) ) {
			event.preventDefault();
			event.target.click();
		}
	} );
	const submit = ( form ) => {
		const url = new URL( form.getAttribute( 'action' ) || location.pathname, location.href );
		new FormData( form ).forEach( ( value, key ) => {
			if ( value !== '' && key !== 'paged' ) {
				url.searchParams.set( key, value );
			}
		} );
		load( url.href );
	};
	shop.addEventListener( 'submit', ( event ) => {
		if ( event.target.matches( '[data-la-price], .woocommerce-ordering' ) ) {
			event.preventDefault();
			submit( event.target );
		}
	} );
	shop.addEventListener( 'change', ( event ) => {
		if ( event.target.matches( '.woocommerce-ordering select' ) ) {
			event.stopPropagation();
			submit( event.target.form );
		}
	} );
	addEventListener( 'popstate', () => load( location.href, false ) );
} )();
