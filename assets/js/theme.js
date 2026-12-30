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

	/* One-page websites: the menu marks the section on the screen */
	const places = [ ...document.querySelectorAll( '.la-menu a[href*="#"], .la-bottom-nav a[href*="#"]' ) ].map( ( link ) => {
		const url = new URL( link.href, location.href );
		return { link, target: url.pathname === location.pathname && url.hash.length > 1 ? document.getElementById( decodeURIComponent( url.hash.slice( 1 ) ) ) : null };
	} ).filter( ( { target } ) => target );
	if ( places.length ) {
		// WordPress marks every link to the page itself as the current one.
		places.forEach( ( { link } ) => link.parentElement.classList.remove( 'current-menu-item' ) );
		new Set( places.map( ( { target } ) => target ) ).forEach( ( target ) => new IntersectionObserver( ( [ entry ] ) => {
			places.filter( ( place ) => place.target === target ).forEach( ( { link } ) => link.parentElement.classList.toggle( 'current-menu-item', entry.isIntersecting ) );
		}, { rootMargin: '-45% 0px -54% 0px' } ).observe( target ) );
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
		const text = config.i18n;
		let timer, request, box, active = -1;
		const status = el( 'span', { className: 'screen-reader-text', role: 'status' } );
		const clear = el( 'button', { type: 'button', className: 'la-search-clear', 'aria-label': text.clear, hidden: ! input.value, html: icon( '<path d="M6 6l12 12M18 6L6 18"/>', 18 ) } );
		form.append( clear, status );
		input.setAttribute( 'role', 'combobox' );
		input.setAttribute( 'aria-autocomplete', 'list' );
		input.setAttribute( 'aria-expanded', 'false' );

		const busy = ( on ) => form.classList.toggle( 'is-busy', on );
		const close = () => {
			box?.remove();
			box = null;
			active = -1;
			input.removeAttribute( 'aria-activedescendant' );
			input.removeAttribute( 'aria-controls' );
			input.setAttribute( 'aria-expanded', 'false' );
		};
		const links = () => box ? [ ...box.querySelectorAll( 'a' ) ] : [];

		/* The panel stays while its content changes, so typing does not make it flicker. */
		const fill = ( ...content ) => {
			if ( ! box ) {
				box = el( 'div', { className: 'la-results', id: `${ input.id }-results`, role: 'listbox', 'aria-label': input.placeholder } );
				form.append( box );
				input.setAttribute( 'aria-controls', box.id );
				input.setAttribute( 'aria-expanded', 'true' );
			}
			active = -1;
			input.removeAttribute( 'aria-activedescendant' );
			box.classList.remove( 'is-old' );
			box.replaceChildren( ...content );
			box.scrollTop = 0;
		};

		/* The typed words in bold. Built from text nodes: a title never becomes HTML. */
		const marked = ( title, term ) => {
			const words = term.split( /\s+/ ).filter( Boolean ).map( ( word ) => word.replace( /[.*+?^${}()|[\]\\]/g, '\\$&' ) );
			const line = el( 'span', { className: 'la-hit-title' } );
			title.split( new RegExp( `(${ words.join( '|' ) })`, 'gi' ) ).forEach( ( part, i ) => part && line.append( i % 2 ? el( 'mark', { textContent: part } ) : part ) );
			return line;
		};

		const waiting = () => {
			status.textContent = text.searching;
			if ( box && ! box.querySelector( '.la-results-note' ) ) {
				box.classList.add( 'is-old' );
				return;
			}
			fill( ...Array.from( { length: 4 }, () => el( 'div', { className: 'la-hit is-empty', 'aria-hidden': 'true' }, el( 'i' ), el( 'span', {}, el( 'b' ), el( 'b' ) ) ) ) );
		};

		const note = ( path, title, more, ...rest ) => fill( el( 'div', { className: 'la-results-note' }, el( 'span', { html: icon( path, 34 ) } ), el( 'strong', { textContent: title } ), more ? el( 'p', { textContent: more } ) : null, ...rest ) );

		const show = ( data, term ) => {
			const content = [];
			const group = ( title, items, className, row ) => {
				if ( items?.length ) {
					content.push( el( 'div', { className, role: 'group', 'aria-label': title }, el( 'h3', { textContent: title } ), ...items.map( row ) ) );
				}
			};
			group( text.terms, data.terms, 'la-hits-terms', ( item ) => el( 'a', { href: item.url, role: 'option' }, marked( item.title, term ), el( 'small', { textContent: item.type } ) ) );
			group( text.products, data.products, 'la-hits-products', ( item ) => el( 'a', { href: item.url, role: 'option', className: 'la-hit' },
				el( 'span', { className: 'la-hit-media' }, item.image ? el( 'img', { src: item.image, alt: '', width: 64, height: 64 } ) : el( 'span', { html: item.icon || '' } ) ),
				el( 'span', { className: 'la-hit-text' }, item.category ? el( 'small', { textContent: item.category } ) : null, marked( item.title, term ), el( 'span', { className: 'la-hit-price' }, item.stock ? el( 'span', { className: 'la-price', html: item.price } ) : el( 'em', { textContent: text.noStock } ), el( 'span', { html: item.badge || '' } ) ) ) ) );
			group( text.posts, data.posts, 'la-hits-posts', ( item ) => el( 'a', { href: item.url, role: 'option' }, marked( item.title, term ) ) );
			if ( content.length ) {
				const url = new URL( form.action );
				new FormData( form ).forEach( ( value, key ) => url.searchParams.set( key, value ) );
				fill( ...content, el( 'a', { href: url.href, className: 'la-results-all', role: 'option' }, text.all, el( 'span', { html: icon( '<path d="M9 6l6 6-6 6"/>', 16 ) } ) ) );
			} else {
				note( '<circle cx="11" cy="11" r="7"/><path d="m20 20-4-4M8.8 8.8l4.4 4.4M13.2 8.8l-4.4 4.4"/>', text.noResults.replace( '%s', term ), text.tryOther );
			}
			status.textContent = content.length ? '' : text.noResults.replace( '%s', term );
			links().forEach( ( link, i ) => {
				link.id = `${ input.id }-r${ i }`;
			} );
		};

		const failed = () => {
			const again = el( 'button', { type: 'button', className: 'la-btn is-outline', textContent: text.retry } );
			again.addEventListener( 'click', () => {
				input.focus();
				search( input.value.trim() );
			} );
			note( '<path d="M12 4 2.8 19.5h18.4zM12 10v4.5M12 17h.01"/>', text.failed, '', again );
			status.textContent = text.failed;
		};

		async function search( term ) {
			request?.abort();
			const own = request = new AbortController();
			try {
				if ( ! cache.has( term ) ) {
					busy( true );
					waiting();
					const url = new URL( config.search );
					url.searchParams.set( 'q', term );
					const response = await fetch( url, { signal: own.signal } );
					if ( ! response.ok ) {
						throw new Error( response.status );
					}
					cache.set( term, await response.json() );
				}
				if ( own === request && input.value.trim() === term ) {
					show( cache.get( term ), term );
				}
			} catch ( error ) {
				if ( own === request && error.name !== 'AbortError' ) {
					failed();
				}
			}
			if ( own === request ) {
				busy( false );
			}
		}

		const stop = () => {
			clearTimeout( timer );
			request?.abort();
			request = null;
			busy( false );
			status.textContent = '';
			close();
		};
		input.addEventListener( 'input', () => {
			clearTimeout( timer );
			const term = input.value.trim();
			clear.hidden = ! input.value;
			if ( term.length < 2 ) {
				stop();
				return;
			}
			timer = setTimeout( search, cache.has( term ) ? 0 : 220, term );
		} );
		input.addEventListener( 'focus', () => {
			const term = input.value.trim();
			if ( ! box && cache.has( term ) ) {
				show( cache.get( term ), term );
			}
		} );
		clear.addEventListener( 'click', () => {
			input.value = '';
			clear.hidden = true;
			stop();
			input.focus();
		} );
		input.addEventListener( 'keydown', ( event ) => {
			const list = links();
			if ( event.key === 'Escape' && box ) {
				event.preventDefault();
				stop();
			} else if ( ( event.key === 'ArrowDown' || event.key === 'ArrowUp' ) && list.length ) {
				event.preventDefault();
				active = ( active + ( event.key === 'ArrowDown' ? 1 : active < 0 ? 0 : -1 ) + list.length ) % list.length;
				list.forEach( ( link, i ) => link.setAttribute( 'aria-selected', String( i === active ) ) );
				list[ active ].scrollIntoView( { block: 'nearest' } );
				input.setAttribute( 'aria-activedescendant', list[ active ].id );
			} else if ( event.key === 'Enter' && list[ active ] ) {
				event.preventDefault();
				location.href = list[ active ].href;
			}
		} );
		document.addEventListener( 'click', ( event ) => {
			if ( box && ! event.composedPath().includes( form ) ) {
				stop();
			}
		} );
		form.addEventListener( 'focusout', ( event ) => event.relatedTarget && ! form.contains( event.relatedTarget ) && stop() );
	} );
} )();
