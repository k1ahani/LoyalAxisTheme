/* Panels, menus and search suggestions. */
( () => {
	const config = window.loyalaxis || { i18n: {} };
	const $ = ( selector, root = document ) => root.querySelector( selector );

	const el = ( tag, props = {}, ...children ) => {
		const node = document.createElement( tag );
		Object.entries( props ).forEach( ( [ key, value ] ) => {
			if ( key === 'html' ) {
				node.innerHTML = value;
			} else if ( key in node && key !== 'list' ) {
				node[ key ] = value;
			} else {
				node.setAttribute( key, value );
			}
		} );
		node.append( ...children.filter( ( child ) => child !== null && child !== undefined ) );
		return node;
	};
	const icon = ( path, size = 20 ) => `<svg class="la-icon" width="${ size }" height="${ size }" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${ path }</svg>`;

	/* The cart opens below its icon. While the header is scrolled away it opens at the top edge. */
	const drop = ( dialog ) => {
		const anchor = [ ...document.querySelectorAll( '.la-header .la-cart' ) ].find( ( node ) => node.getClientRects().length );
		const box = anchor?.getBoundingClientRect();
		const width = document.documentElement.clientWidth;
		const side = ! box ? 16 : getComputedStyle( dialog ).direction === 'rtl' ? box.left : width - box.right;
		dialog.style.setProperty( '--top', `${ Math.max( 12, box ? box.bottom + 8 : 0 ) }px` );
		dialog.style.setProperty( '--side', `${ Math.max( 12, Math.min( side, width - 412 ) ) }px` );
	};

	const open = ( id ) => {
		const dialog = document.getElementById( id );
		if ( ! dialog || dialog.open ) {
			return !! dialog;
		}
		document.querySelectorAll( 'dialog[open]' ).forEach( ( other ) => other.close() );
		if ( dialog.classList.contains( 'la-drop' ) ) {
			drop( dialog );
		}
		dialog.showModal();
		$( 'input[type="search"]', dialog )?.focus();
		dialog.dispatchEvent( new CustomEvent( 'la:open', { bubbles: true } ) );
		return true;
	};
	window.loyalaxisUI = { el, icon, open };

	document.addEventListener( 'click', ( event ) => {
		const opener = event.target.closest( '[data-la-open]' );
		if ( opener && ! event.ctrlKey && ! event.metaKey && open( opener.dataset.laOpen ) ) {
			event.preventDefault();
			return;
		}
		if ( event.target.closest( '[data-la-close]' ) || ( event.target.nodeName === 'DIALOG' && event.target.matches( '.la-drawer, .la-zoom' ) ) ) {
			event.target.closest( 'dialog' )?.close();
			return;
		}

		const toggle = event.target.closest( '.la-cats-toggle' );
		document.querySelectorAll( '.la-cats-toggle' ).forEach( ( button ) => {
			const inside = button.parentElement.contains( event.target );
			if ( button === toggle ) {
				button.setAttribute( 'aria-expanded', String( button.getAttribute( 'aria-expanded' ) !== 'true' ) );
			} else if ( ! inside ) {
				button.setAttribute( 'aria-expanded', 'false' );
			}
		} );

		const expand = event.target.closest( '.la-expand' );
		if ( expand ) {
			expand.setAttribute( 'aria-expanded', String( expand.parentElement.classList.toggle( 'is-open' ) ) );
		}
	} );
	document.addEventListener( 'keydown', ( event ) => {
		if ( event.key === 'Escape' ) {
			document.querySelectorAll( '.la-cats-toggle[aria-expanded="true"]' ).forEach( ( button ) => {
				button.setAttribute( 'aria-expanded', 'false' );
				button.focus();
			} );
		}
	} );

	document.querySelectorAll( '.la-menu-tree .menu-item-has-children > a' ).forEach( ( link ) => {
		link.after( el( 'button', { type: 'button', className: 'la-expand', 'aria-expanded': 'false', 'aria-label': link.textContent, html: icon( '<path d="M9 6l6 6-6 6"/>', 18 ) } ) );
	} );

	/* Room a sticky header takes, for everything that sticks below it */
	const header = $( '.la-header.is-sticky' );
	if ( header ) {
		new ResizeObserver( () => document.documentElement.style.setProperty( '--la-sticky', `${ header.offsetHeight }px` ) ).observe( header );
	}

	/* Light and dark */
	const scheme = window.loyalaxisScheme;
	const switches = document.querySelectorAll( '[data-la-scheme-switch]' );
	const mark = () => switches.forEach( ( button ) => button.setAttribute( 'aria-pressed', String( scheme.now() === 'dark' ) ) );
	if ( scheme && switches.length ) {
		mark();
		new MutationObserver( mark ).observe( document.documentElement, { attributeFilter: [ 'data-la-scheme' ] } );
		switches.forEach( ( button ) => button.addEventListener( 'click', () => scheme.set( scheme.now() === 'dark' ? 'light' : 'dark' ) ) );
	}

	/* Account panel: opens on hover, on keyboard focus with the arrow key, and on the first tap */
	document.querySelectorAll( '[data-la-account]' ).forEach( ( wrap ) => {
		const link = $( '.la-account', wrap );
		const panel = $( '.la-account-panel', wrap );
		if ( ! config.account ) {
			return;
		}
		let timer;
		let ready;
		link.setAttribute( 'aria-haspopup', 'true' );
		const toggle = ( show ) => {
			clearTimeout( timer );
			panel.hidden = ! show;
			link.setAttribute( 'aria-expanded', String( show ) );
			if ( show && ! ready ) {
				ready = ( window.loyalaxisAccount ? Promise.resolve() : new Promise( ( resolve, reject ) => {
					document.head.append( el( 'script', { src: config.account, onload: resolve, onerror: reject } ) );
				} ) ).then( () => window.loyalaxisAccount( panel ) ).catch( () => {
					// Without the panel the link still opens the account page.
					ready = null;
					panel.hidden = true;
				} );
			}
		};
		toggle( false );
		wrap.addEventListener( 'pointerenter', ( event ) => event.pointerType === 'mouse' && ( clearTimeout( timer ), timer = setTimeout( toggle, 120, true ) ) );
		wrap.addEventListener( 'pointerleave', ( event ) => {
			clearTimeout( timer );
			// A half-filled login form must not disappear when the pointer slips off it.
			if ( event.pointerType === 'mouse' && ! panel.contains( document.activeElement ) ) {
				timer = setTimeout( toggle, 250, false );
			}
		} );
		link.addEventListener( 'click', ( event ) => {
			if ( panel.hidden && event.pointerType && event.pointerType !== 'mouse' ) {
				event.preventDefault();
				toggle( true );
			}
		} );
		link.addEventListener( 'keydown', ( event ) => {
			if ( event.key === 'ArrowDown' ) {
				event.preventDefault();
				toggle( true );
				ready?.then( () => $( 'a, input:not([type="hidden"]), button', panel )?.focus() );
			}
		} );
		wrap.addEventListener( 'keydown', ( event ) => {
			if ( event.key === 'Escape' && ! panel.hidden ) {
				toggle( false );
				link.focus();
			}
		} );
		document.addEventListener( 'click', ( event ) => ! wrap.contains( event.target ) && toggle( false ) );
		wrap.addEventListener( 'focusout', ( event ) => event.relatedTarget && ! wrap.contains( event.relatedTarget ) && toggle( false ) );
	} );

	/* Search suggestions */
	const cache = new Map();
	document.querySelectorAll( 'form[data-la-search]' ).forEach( ( form ) => {
		const input = $( 'input[type="search"]', form );
		if ( ! config.search || ! input ) {
			return;
		}
		let timer, request, box, active = -1;
		const close = () => {
			box?.remove();
			box = null;
			active = -1;
			input.removeAttribute( 'aria-activedescendant' );
		};
		const links = () => box ? [ ...box.querySelectorAll( 'a' ) ] : [];

		const show = ( data ) => {
			close();
			box = el( 'div', { className: 'la-results', role: 'listbox', 'aria-label': input.placeholder } );
			const group = ( title, items, row ) => {
				if ( items?.length ) {
					box.append( el( 'h3', { textContent: title } ), ...items.map( row ) );
				}
			};
			group( config.i18n.terms, data.terms, ( item ) => el( 'a', { href: item.url, role: 'option' }, item.title, el( 'small', { textContent: item.type } ) ) );
			group( config.i18n.products, data.products, ( item ) => el( 'a', { href: item.url, role: 'option' },
				item.image ? el( 'img', { src: item.image, alt: '', width: 44, height: 44 } ) : el( 'span', { className: 'la-noimg' } ),
				el( 'span', { textContent: item.title } ), el( 'small', { html: item.price } ) ) );
			group( config.i18n.posts, data.posts, ( item ) => el( 'a', { href: item.url, role: 'option', textContent: item.title } ) );
			if ( box.childElementCount ) {
				const url = new URL( form.action );
				new FormData( form ).forEach( ( value, key ) => url.searchParams.set( key, value ) );
				box.append( el( 'a', { href: url.href, className: 'la-results-all', role: 'option', textContent: config.i18n.all } ) );
			} else {
				box.append( el( 'p', { textContent: config.i18n.noResults, role: 'status' } ) );
			}
			links().forEach( ( link, i ) => {
				link.id = `${ input.id }-r${ i }`;
			} );
			form.append( box );
		};

		input.addEventListener( 'input', () => {
			clearTimeout( timer );
			request?.abort();
			const term = input.value.trim();
			if ( term.length < 2 ) {
				close();
				return;
			}
			timer = setTimeout( async () => {
				try {
					if ( ! cache.has( term ) ) {
						request = new AbortController();
						const url = new URL( config.search );
						url.searchParams.set( 'q', term );
						const response = await fetch( url, { signal: request.signal } );
						if ( ! response.ok ) {
							return;
						}
						cache.set( term, await response.json() );
					}
					if ( input.value.trim() === term ) {
						show( cache.get( term ) );
					}
				} catch ( error ) {
					// An aborted or failed request leaves the form as a normal search form.
				}
			}, 220 );
		} );
		input.addEventListener( 'keydown', ( event ) => {
			const list = links();
			if ( event.key === 'Escape' && box ) {
				event.preventDefault();
				close();
			} else if ( ( event.key === 'ArrowDown' || event.key === 'ArrowUp' ) && list.length ) {
				event.preventDefault();
				active = ( active + ( event.key === 'ArrowDown' ? 1 : -1 ) + list.length ) % list.length;
				list.forEach( ( link, i ) => link.setAttribute( 'aria-selected', String( i === active ) ) );
				list[ active ].scrollIntoView( { block: 'nearest' } );
				input.setAttribute( 'aria-activedescendant', list[ active ].id );
			} else if ( event.key === 'Enter' && list[ active ] ) {
				event.preventDefault();
				location.href = list[ active ].href;
			}
		} );
		document.addEventListener( 'click', ( event ) => {
			if ( ! form.contains( event.target ) ) {
				close();
			}
		} );
	} );
} )();
