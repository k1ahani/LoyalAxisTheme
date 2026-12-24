/* Cart: add buttons and quantity steppers on cards, the cart panel and the options dialog.
   Everything goes through the WooCommerce Store API. */
( () => {
	const config = window.loyalaxisCart;
	const { el, icon, open } = window.loyalaxisUI || {};
	if ( ! config || ! el ) {
		return;
	}
	const text = config.i18n;
	const plus = '<path d="M12 5v14M5 12h14"/>';
	const minus = '<path d="M5 12h14"/>';
	const trash = '<path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/>';
	const digits = new Intl.NumberFormat( document.documentElement.lang || undefined, { useGrouping: false } );

	let nonce = '';
	let cart = null;
	let loading = null;

	const api = async ( path, body ) => {
		const response = await fetch( config.api + path, body
			? { method: 'POST', credentials: 'same-origin', headers: { 'Content-Type': 'application/json', Nonce: nonce }, body: JSON.stringify( body ) }
			: { credentials: 'same-origin' } );
		nonce = response.headers.get( 'Nonce' ) || nonce;
		const data = await response.json();
		if ( ! response.ok ) {
			throw new Error( data.message || '' );
		}
		return data;
	};
	const load = () => {
		loading = loading || api( 'cart' ).then( update ).finally( () => {
			loading = null;
		} );
		return loading;
	};
	const change = async ( path, body ) => {
		if ( ! nonce ) {
			await load();
		}
		update( await api( path, body ) );
		if ( window.jQuery ) {
			window.jQuery( document.body ).trigger( 'wc_fragment_refresh' );
		}
	};

	let toastTimer;
	const toast = ( message ) => {
		const plain = new DOMParser().parseFromString( message || text.error, 'text/html' ).body.textContent;
		document.querySelector( '.la-toast' )?.remove();
		const node = el( 'div', { className: 'la-toast', role: 'status', textContent: plain } );
		document.body.append( node );
		// The top layer, so the message is not hidden behind an open panel.
		if ( node.showPopover ) {
			node.setAttribute( 'popover', 'manual' );
			node.showPopover();
		}
		clearTimeout( toastTimer );
		toastTimer = setTimeout( () => node.remove(), 3500 );
	};

	const money = ( value, totals ) => {
		const number = Number( value ) / 10 ** totals.currency_minor_unit;
		const parts = number.toFixed( totals.currency_minor_unit ).split( '.' );
		parts[ 0 ] = parts[ 0 ].replace( /\B(?=(\d{3})+(?!\d))/g, totals.currency_thousand_separator );
		const amount = parts.join( totals.currency_decimal_separator );
		// Isolated from the text around it, so sign and number keep the order the shop has set.
		return `\u2066${ config.price.format.replace( '%1$s', config.price.symbol ).replace( '%2$s', config.price.fa ? amount.replace( /\d/g, ( digit ) => '۰۱۲۳۴۵۶۷۸۹'[ digit ] ) : amount ) }\u2069`;
	};

	/* For screen readers: the spinner on the button is only visible. */
	const live = el( 'span', { className: 'screen-reader-text', role: 'status' } );
	document.body.append( live );

	/* What follows an added product is a setting of the shop. */
	const added = () => {
		if ( config.after === 'cart' || config.after === 'checkout' ) {
			location.href = config[ config.after ];
		} else if ( config.after !== 'panel' || ! open( 'la-cart-drawer' ) ) {
			toast( text.added );
		}
	};

	const lines = ( productId ) => ( cart?.items || [] ).filter( ( item ) => item.id === productId );

	const stepper = ( item ) => {
		const one = item.quantity <= ( item.quantity_limits?.minimum || 1 );
		const step = item.quantity_limits?.multiple_of || 1;
		const more = el( 'button', { type: 'button', 'aria-label': text.more, html: icon( plus, 18 ) } );
		const less = el( 'button', { type: 'button', 'aria-label': one ? text.remove : text.less, html: icon( one ? trash : minus, 18 ) } );
		const box = el( 'div', { className: 'la-stepper' }, more, el( 'output', { textContent: digits.format( item.quantity ) } ), less );
		more.disabled = item.quantity >= ( item.quantity_limits?.maximum || 9999 );
		const run = async ( path, body ) => {
			box.setAttribute( 'aria-busy', 'true' );
			try {
				await change( path, body );
			} catch ( error ) {
				box.removeAttribute( 'aria-busy' );
				toast( error.message );
			}
		};
		more.addEventListener( 'click', () => run( 'cart/update-item', { key: item.key, quantity: item.quantity + step } ) );
		less.addEventListener( 'click', () => one ? run( 'cart/remove-item', { key: item.key } ) : run( 'cart/update-item', { key: item.key, quantity: item.quantity - step } ) );
		return box;
	};

	const freeShipping = () => {
		const totals = cart.totals;
		const goal = config.freeFrom * 10 ** totals.currency_minor_unit;
		if ( ! config.freeBar || ! goal || ! cart.needs_shipping ) {
			return null;
		}
		const left = goal - Number( totals.total_items ) + Number( totals.total_discount );
		return el( 'div', { className: 'la-free-shipping' },
			left > 0 ? text.freeLeft.replace( '%s', money( left, totals ) ) : text.freeDone,
			el( 'progress', { max: goal, value: Math.min( goal, goal - Math.max( 0, left ) ) } ) );
	};

	const panel = () => {
		const box = document.querySelector( '[data-la-minicart]' );
		if ( ! box || ! cart ) {
			return;
		}
		if ( ! cart.items.length ) {
			box.replaceChildren( el( 'div', { className: 'la-mini-empty' }, el( 'p', { textContent: text.empty } ), el( 'a', { className: 'la-btn', href: config.shop, textContent: text.browse } ) ) );
			return;
		}
		const items = cart.items.map( ( item ) => el( 'li', { className: 'la-mini-item' },
			item.images[ 0 ] ? el( 'img', { src: item.images[ 0 ].thumbnail, alt: '', width: 64, height: 64 } ) : el( 'span', { className: 'la-noimg' } ),
			el( 'a', { href: item.permalink || '#' }, el( 'span', { html: item.name } ), item.variation.length ? el( 'small', { textContent: item.variation.map( ( part ) => part.value ).join( '، ' ) } ) : null ),
			stepper( item ),
			el( 'b', { textContent: money( item.totals.line_subtotal, item.totals ) } ) ) );
		const totals = cart.totals;
		box.replaceChildren( ...[
			freeShipping(),
			el( 'ul', { className: 'la-mini-items' }, ...items ),
			el( 'div', { className: 'la-mini-foot' },
				el( 'p', {}, el( 'span', { textContent: text.total } ), el( 'span', { textContent: money( Number( totals.total_items ) - Number( totals.total_discount ), totals ) } ) ),
				el( 'div', {}, el( 'button', { type: 'button', className: 'la-btn is-outline', 'data-la-close': '', textContent: text.goOn } ), el( 'a', { className: 'la-btn', href: config.checkout, textContent: text.checkout } ) ),
				el( 'a', { className: 'la-mini-link', href: config.cart, textContent: text.viewCart } ) ),
		].filter( Boolean ) );
	};

	const cards = () => {
		document.querySelectorAll( '[data-la-add]' ).forEach( ( link ) => {
			const item = lines( Number( link.dataset.laAdd ) )[ 0 ];
			link.parentElement.querySelector( '.la-stepper' )?.remove();
			link.hidden = !! item;
			if ( item ) {
				link.after( stepper( item ) );
			}
		} );
	};

	function update( data ) {
		cart = data;
		document.querySelectorAll( '[data-la-count]' ).forEach( ( badge ) => {
			badge.textContent = digits.format( cart.items_count );
			badge.hidden = ! cart.items_count;
		} );
		cards();
		panel();
		return cart;
	}

	/* Options of a variable product, without leaving the list */
	const choose = async ( id, first ) => {
		const box = document.querySelector( '[data-la-options]' );
		box.replaceChildren( el( 'div', { className: 'la-loading', role: 'status' } ) );
		open( 'la-options-dialog' );
		let product;
		try {
			product = await api( `products/${ id }` );
		} catch ( error ) {
			document.getElementById( 'la-options-dialog' ).close();
			toast( error.message );
			return;
		}
		const chosen = {};
		const attributes = product.attributes.filter( ( attribute ) => attribute.has_variations );
		const price = el( 'p', { className: 'price', html: product.price_html } );
		const button = el( 'button', { type: 'button', className: 'la-btn', textContent: text.add } );
		// A variation with an empty value accepts any choice for that attribute.
		const fits = ( variation, choice ) => variation.attributes.every( ( attribute ) => ! choice[ attribute.name ] || ! attribute.value || attribute.value === choice[ attribute.name ] );
		const details = new Map();
		let current = null;

		const refresh = async () => {
			box.querySelectorAll( '.la-swatches button' ).forEach( ( swatch ) => {
				swatch.setAttribute( 'aria-checked', String( chosen[ swatch.dataset.name ] === swatch.value ) );
				swatch.disabled = ! product.variations.some( ( variation ) => fits( variation, { ...chosen, [ swatch.dataset.name ]: swatch.value } ) );
			} );
			const complete = attributes.every( ( attribute ) => chosen[ attribute.name ] );
			const match = complete ? product.variations.find( ( variation ) => fits( variation, chosen ) ) : null;
			current = null;
			button.disabled = ! match;
			if ( ! match ) {
				return;
			}
			if ( ! details.has( match.id ) ) {
				button.disabled = true;
				details.set( match.id, await api( `products/${ match.id }` ).catch( () => null ) );
			}
			const variation = details.get( match.id );
			if ( variation && product.variations.find( ( other ) => fits( other, chosen ) ) === match ) {
				current = match;
				price.innerHTML = variation.price_html;
				button.disabled = ! variation.is_in_stock;
				button.textContent = variation.is_in_stock ? text.add : text.noStock;
			}
		};

		const rows = attributes.map( ( attribute ) => {
			const group = el( 'div', { className: 'la-swatches', role: 'radiogroup', 'aria-label': attribute.name } );
			attribute.terms.forEach( ( term ) => {
				const swatch = el( 'button', { type: 'button', role: 'radio', value: term.slug, html: term.name } );
				swatch.dataset.name = attribute.name;
				swatch.addEventListener( 'click', () => {
					chosen[ attribute.name ] = chosen[ attribute.name ] === term.slug ? '' : term.slug;
					refresh();
				} );
				group.append( swatch );
				if ( term.default ) {
					chosen[ attribute.name ] = term.slug;
				}
			} );
			// The option clicked on the card. Options typed on the product have their name as value.
			if ( first && attribute === attributes[ 0 ] ) {
				chosen[ attribute.name ] = attribute.terms.find( ( term ) => term.slug === first || term.name === first )?.slug || chosen[ attribute.name ];
			}
			return el( 'div', { className: 'la-choose-row' }, el( 'span', { textContent: attribute.name } ), group );
		} );

		button.addEventListener( 'click', async () => {
			if ( ! current ) {
				toast( text.choose );
				return;
			}
			button.disabled = true;
			try {
				await change( 'cart/add-item', { id: current.id, quantity: 1, variation: attributes.map( ( attribute ) => ( { attribute: attribute.taxonomy || attribute.name, value: chosen[ attribute.name ] } ) ) } );
				document.getElementById( 'la-options-dialog' ).close();
				added();
			} catch ( error ) {
				button.disabled = false;
				toast( error.message );
			}
		} );

		box.replaceChildren(
			el( 'div', { className: 'la-choose-head' }, product.images[ 0 ] ? el( 'img', { src: product.images[ 0 ].thumbnail, alt: '' } ) : null, el( 'h3', { html: product.name } ) ),
			...rows,
			el( 'div', { className: 'la-choose-foot' }, price, button ) );
		refresh();
	};

	document.addEventListener( 'click', async ( event ) => {
		if ( event.ctrlKey || event.metaKey || event.shiftKey ) {
			return;
		}
		const add = event.target.closest( '[data-la-add]' );
		const variable = event.target.closest( '[data-la-choose]' );
		if ( variable ) {
			event.preventDefault();
			choose( Number( variable.dataset.laChoose ), variable.dataset.laValue );
		} else if ( add ) {
			event.preventDefault();
			add.setAttribute( 'aria-busy', 'true' );
			live.textContent = text.adding;
			try {
				await change( 'cart/add-item', { id: Number( add.dataset.laAdd ), quantity: 1 } );
				added();
			} catch ( error ) {
				toast( error.message );
			}
			add.removeAttribute( 'aria-busy' );
			live.textContent = '';
		}
	} );

	document.addEventListener( 'la:open', ( event ) => {
		if ( event.target.id === 'la-cart-drawer' ) {
			load().catch( () => toast() );
		}
	} );
	document.addEventListener( 'la:list', cards );

	// The first add needs a security token. Asking for it when a visitor reaches for the button saves
	// that wait, and pages that are only read cause no request.
	const prepare = ( event ) => {
		if ( event.target.closest?.( 'form.cart, .la-add, [data-la-choose]' ) ) {
			removeEventListener( 'pointerover', prepare );
			removeEventListener( 'focusin', prepare );
			if ( ! nonce ) {
				load().catch( () => {} );
			}
		}
	};
	addEventListener( 'pointerover', prepare );
	addEventListener( 'focusin', prepare );

	/* Product page: the form is sent in the background */
	document.addEventListener( 'submit', async ( event ) => {
		const form = event.target;
		const button = event.submitter;
		if ( ! form.matches( 'form.cart' ) || form.method !== 'post' || event.defaultPrevented || ! button?.matches( '.single_add_to_cart_button' ) ) {
			return;
		}
		const data = new FormData( form, button );
		const variation = Number( data.get( 'variation_id' ) || 0 );
		if ( form.matches( '.variations_form' ) && ! variation ) {
			return;
		}
		event.preventDefault();
		button.disabled = true;
		button.setAttribute( 'aria-busy', 'true' );
		const names = [ ...new Set( data.keys() ) ];
		try {
			// Fields of other plugins (gift text, booking dates) need WooCommerce's own handler.
			if ( names.every( ( name ) => /^(add-to-cart|quantity|product_id|variation_id|attribute_pa_.+)$/.test( name ) ) ) {
				await change( 'cart/add-item', {
					id: variation || Number( data.get( 'add-to-cart' ) ),
					quantity: Number( data.get( 'quantity' ) || 1 ),
					variation: names.filter( ( name ) => name.startsWith( 'attribute_' ) ).map( ( name ) => ( { attribute: name.slice( 10 ), value: data.get( name ) } ) ),
				} );
			} else {
				const response = await fetch( form.action, { method: 'POST', credentials: 'same-origin', body: data } );
				const page = new DOMParser().parseFromString( await response.text(), 'text/html' );
				const problem = page.querySelector( '.woocommerce-error' );
				if ( problem || ! response.ok ) {
					throw new Error( problem?.textContent.trim() );
				}
				await load();
			}
			added();
		} catch ( error ) {
			toast( error.message );
		}
		button.disabled = false;
		button.removeAttribute( 'aria-busy' );
	} );

	// WooCommerce sets this cookie once the cart has something in it. Without it no request is
	// needed, and cached pages stay free of per-visitor work.
	if ( /(^|; )woocommerce_items_in_cart=1/.test( document.cookie ) ) {
		load().catch( () => {} );
	}
	if ( window.jQuery ) {
		window.jQuery( document.body ).on( 'updated_wc_div updated_cart_totals wc_cart_emptied removed_from_cart added_to_cart', () => load().catch( () => {} ) );
	}
} )();
