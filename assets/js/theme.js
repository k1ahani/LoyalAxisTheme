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

	const open = ( id ) => {
		const dialog = document.getElementById( id );
		if ( ! dialog || dialog.open ) {
			return !! dialog;
		}
		document.querySelectorAll( 'dialog[open]' ).forEach( ( other ) => other.close() );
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
