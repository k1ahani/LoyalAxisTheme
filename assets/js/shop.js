/* Filters and sorting without a full page load. The links work without this file. */
( () => {
	const shop = document.querySelector( '[data-la-shop]' );
	const grid = shop?.querySelector( '.la-shop' );
	if ( ! shop ) {
		return;
	}
	let request;
	const load = async ( url, push = true ) => {
		request?.abort();
		request = new AbortController();
		grid.classList.add( 'is-loading' );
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
			[ 'strip', 'filters', 'list' ].forEach( ( part ) => {
				const from = next.querySelector( `[data-la-part="${ part }"]` );
				const to = shop.querySelector( `[data-la-part="${ part }"]` );
				if ( from && to ) {
					const top = to.scrollTop;
					to.replaceChildren( ...from.childNodes );
					to.scrollTop = top;
				}
			} );
			// A category link changes the title, description and breadcrumb above the list too.
			[ '.woocommerce-products-header', '.la-breadcrumb' ].forEach( ( selector ) => {
				const to = document.querySelector( selector );
				const from = page.querySelector( selector );
				if ( to && from ) {
					to.replaceWith( from );
				}
			} );
			strip();
			document.title = page.title;
			if ( push ) {
				history.pushState( { laShop: true }, '', url );
			}
			document.dispatchEvent( new CustomEvent( 'la:list' ) );
			if ( push && ! document.querySelector( '#la-filters[open]' ) && shop.getBoundingClientRect().top < 0 ) {
				shop.scrollIntoView( { block: 'start' } );
			}
			grid.classList.remove( 'is-loading' );
		} catch ( error ) {
			if ( error.name !== 'AbortError' ) {
				location.href = url;
			}
		}
	};

	/* Category row: arrows scroll it, and a category with subcategories opens them */
	const strip = () => {
		const row = shop.querySelector( '.la-strip-row' );
		const current = row?.querySelector( '[aria-current]' );
		if ( current ) {
			const box = current.getBoundingClientRect();
			const around = row.getBoundingClientRect();
			row.scrollLeft += box.left - around.left - ( around.width - box.width ) / 2;
		}
	};
	let timer;
	const menus = ( link ) => {
		shop.querySelectorAll( '.la-strip-menu' ).forEach( ( menu ) => {
			menu.hidden = menu.id !== link?.dataset.laStripMenu;
			if ( ! menu.hidden ) {
				const nav = menu.parentElement.getBoundingClientRect();
				const box = link.getBoundingClientRect();
				const left = document.documentElement.dir === 'rtl' ? box.right - menu.offsetWidth : box.left;
				menu.style.left = `${ Math.max( 0, Math.min( left - nav.left, nav.width - menu.offsetWidth ) ) }px`;
			}
		} );
	};
	shop.addEventListener( 'pointerover', ( event ) => {
		if ( event.pointerType === 'mouse' && ( event.target.closest( '.la-strip-row a' ) || event.target.closest( '.la-strip-menu' ) ) ) {
			clearTimeout( timer );
			const link = event.target.closest( '.la-strip-row a' );
			if ( link ) {
				timer = setTimeout( menus, 120, link );
			}
		}
	} );
	shop.addEventListener( 'pointerout', ( event ) => {
		if ( event.target.closest( '.la-strip' ) && ! event.relatedTarget?.closest?.( '.la-strip' ) ) {
			clearTimeout( timer );
			timer = setTimeout( menus, 250 );
		}
	} );
	shop.addEventListener( 'keydown', ( event ) => {
		const link = event.target.closest( '[data-la-strip-menu]' );
		if ( event.key === 'ArrowDown' && link ) {
			event.preventDefault();
			menus( link );
			document.getElementById( link.dataset.laStripMenu ).querySelector( 'a' ).focus();
		} else if ( event.key === 'Escape' && event.target.closest( '.la-strip-menu' ) ) {
			const opener = shop.querySelector( `[data-la-strip-menu="${ event.target.closest( '.la-strip-menu' ).id }"]` );
			menus();
			opener.focus();
		}
	} );
	strip();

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
