/* Cart and checkout steps. Validation of the order and its totals stay with WooCommerce. */
( ( $ ) => {
	const { el, icon } = window.loyalaxisUI || {};
	if ( ! el ) {
		return;
	}

	/* Cart: a changed quantity is applied by itself. */
	const cartForm = () => document.querySelector( '.woocommerce-cart-form' );
	if ( cartForm() ) {
		document.body.classList.add( 'la-steps-on' );
		const dress = () => document.querySelectorAll( '.woocommerce-cart-form .quantity' ).forEach( ( box ) => {
			const input = box.querySelector( 'input.qty' );
			if ( ! input || input.type === 'hidden' || box.querySelector( 'button' ) ) {
				return;
			}
			const add = ( direction, path ) => {
				const button = el( 'button', { type: 'button', tabIndex: -1, 'aria-hidden': 'true', html: icon( path, 18 ) } );
				button.addEventListener( 'click', () => {
					direction > 0 ? input.stepUp() : input.stepDown();
					$( input ).trigger( 'change' );
				} );
				return button;
			};
			input.before( add( 1, '<path d="M12 5v14M5 12h14"/>' ) );
			input.after( add( -1, '<path d="M5 12h14"/>' ) );
		} );
		dress();
		const bar = document.querySelector( '[data-la-cart-bar]' );
		if ( bar ) {
			let watcher;
			const follow = () => {
				const total = document.querySelector( '.cart_totals .order-total .amount' );
				const button = document.querySelector( '.wc-proceed-to-checkout' );
				if ( total ) {
					bar.querySelector( 'b' ).replaceChildren( total.cloneNode( true ) );
				}
				watcher?.disconnect();
				bar.hidden = ! button;
				if ( button ) {
					watcher = new IntersectionObserver( ( [ entry ] ) => bar.classList.toggle( 'is-away', entry.isIntersecting ) );
					watcher.observe( button );
				}
			};
			follow();
			$( document.body ).on( 'updated_wc_div updated_cart_totals', follow );
		}
		let timer;
		$( document.body ).on( 'updated_wc_div', dress ).on( 'change', '.woocommerce-cart-form input.qty', () => {
			clearTimeout( timer );
			timer = setTimeout( () => $( '[name="update_cart"]' ).prop( 'disabled', false ).trigger( 'click' ), 600 );
		} );
		return;
	}

	const form = document.querySelector( 'form.la-checkout' );
	const config = window.loyalaxisCheckout;
	if ( ! form || ! config ) {
		return;
	}
	const text = config.i18n;
	const order = [ 'address', 'delivery', 'payment' ];
	const panels = Object.fromEntries( order.map( ( name ) => [ name, form.querySelector( `[data-la-panel="${ name }"]` ) ] ) );
	const field = ( name ) => form.elements[ name ];
	let current = 'address';
	form.classList.add( 'la-js' );

	/* Steps */
	const go = ( name, scroll = true ) => {
		current = name;
		const at = order.indexOf( name );
		order.forEach( ( step ) => panels[ step ].classList.toggle( 'is-active', step === name ) );
		document.querySelectorAll( '[data-la-steps] li' ).forEach( ( item ) => {
			const i = order.indexOf( item.dataset.step );
			item.className = i < at ? 'is-done' : ( i === at ? 'is-current' : 'is-next' );
			i === at ? item.setAttribute( 'aria-current', 'step' ) : item.removeAttribute( 'aria-current' );
			const button = item.querySelector( 'button' );
			if ( button ) {
				button.disabled = i > at;
			}
		} );
		if ( name !== 'address' ) {
			shipTo();
		}
		if ( scroll ) {
			document.querySelector( '[data-la-steps]' ).scrollIntoView( { block: 'start' } );
			const heading = panels[ name ].querySelector( 'h2, h3, legend' );
			if ( heading ) {
				heading.tabIndex = -1;
				heading.focus( { preventScroll: true } );
			}
		}
	};

	/* Required fields. WooCommerce's address script unmarks a field that only a plugin made required. */
	const forced = ( form.dataset.laRequired || '' ).split( ',' ).filter( Boolean );
	const mark = () => forced.forEach( ( name ) => {
		const row = document.getElementById( `${ name }_field` );
		if ( ! row || row.classList.contains( 'validate-required' ) ) {
			return;
		}
		row.classList.add( 'validate-required' );
		row.querySelector( 'label .optional' )?.remove();
		if ( ! row.querySelector( 'label .required' ) ) {
			row.querySelector( 'label' )?.append( ' ', el( 'span', { className: 'required', 'aria-hidden': 'true', textContent: '*' } ) );
		}
	} );
	$( document.body ).on( 'country_to_state_changing', () => setTimeout( mark ) );
	$( () => setTimeout( mark, 50 ) );

	/* Every step is checked before the next one opens. */
	const controlOf = ( row ) => ( row.id.endsWith( '_field' ) && document.getElementById( row.id.slice( 0, -6 ) ) ) || row.querySelector( 'input:not([type="hidden"]), select, textarea' );
	const nameOf = ( row ) => {
		const label = row.querySelector( 'label' )?.cloneNode( true );
		label?.querySelectorAll( '.required, .optional, input' ).forEach( ( node ) => node.remove() );
		return label?.textContent.replace( /\s+/g, ' ' ).trim() || controlOf( row )?.placeholder || '';
	};
	const parts = [ 'country', 'state', 'city', 'address_1', 'address_2', 'postcode' ];
	const isAddress = ( row ) => parts.some( ( part ) => row.id === `billing_${ part }_field` );
	const inUse = ( row ) => {
		const control = controlOf( row );
		return !! control && control.type !== 'hidden' && ( row.offsetParent !== null || ( form.classList.contains( 'la-using-saved' ) && isAddress( row ) ) );
	};
	// WooCommerce accepts only Latin digits in a phone number or postcode.
	const latin = ( value ) => value.replace( /[۰-۹٠-٩]/g, ( digit ) => digit.charCodeAt( 0 ) & 15 );
	const tidy = ( row ) => {
		const control = row && controlOf( row );
		if ( control && row.matches( '.validate-phone, .validate-postcode' ) && latin( control.value ) !== control.value ) {
			control.value = latin( control.value );
		}
	};
	const problem = ( row ) => {
		const control = controlOf( row );
		const is = ( rule ) => row.classList.contains( `validate-${ rule }` );
		if ( control.type === 'checkbox' || control.type === 'radio' ) {
			return is( 'required' ) && ! row.querySelector( ':checked' ) ? ( control.type === 'radio' ? text.choose : text.tick ) : '';
		}
		const value = latin( control.value.trim() );
		if ( ! value ) {
			return is( 'required' ) ? ( control.nodeName === 'SELECT' ? text.choose : text.required ) : '';
		}
		if ( ( control.type === 'email' || is( 'email' ) ) && ! /^\S+@\S+\.\S+$/.test( value ) ) {
			return text.email;
		}
		if ( is( 'phone' ) && /[^\s#0-9_\-+/().]/.test( value ) ) {
			return text.phone;
		}
		return is( 'postcode' ) && /[^\s\-A-Za-z0-9]/.test( value ) ? text.postcode : '';
	};
	const fail = ( row, message, server = false ) => {
		const control = controlOf( row );
		const id = `${ control.id || control.name }-error`;
		clear( row );
		row.classList.add( 'la-invalid' );
		row.toggleAttribute( 'data-la-server', server );
		row.append( el( 'span', { className: 'la-field-error', id, html: icon( '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5v5.5M12 16.2h.01"/>', 16 ) }, el( 'span', { textContent: message } ) ) );
		control.setAttribute( 'aria-describedby', id );
		control.setAttribute( 'aria-invalid', 'true' );
	};
	const clear = ( row ) => {
		row.classList.remove( 'la-invalid' );
		row.querySelectorAll( '.la-field-error, .checkout-inline-error-message' ).forEach( ( node ) => node.remove() );
		const control = controlOf( row );
		control?.removeAttribute( 'aria-invalid' );
		control?.removeAttribute( 'aria-describedby' );
	};
	const focusRow = ( row ) => {
		row.scrollIntoView( { block: 'center' } );
		( row.querySelector( '.select2-selection' ) || controlOf( row ) )?.focus( { preventScroll: true } );
	};

	/* One message above the step, with a shortcut to every field that needs attention. */
	const alerts = {};
	const unalert = ( name ) => {
		alerts[ name ]?.remove();
		delete alerts[ name ];
	};
	const shortcuts = ( rows ) => rows.map( ( row ) => {
		const button = el( 'button', { type: 'button', textContent: nameOf( row ) } );
		button.addEventListener( 'click', () => focusRow( row ) );
		return el( 'li', {}, button );
	} );
	const alertIn = ( name, message, rows = [] ) => {
		unalert( name );
		const list = el( 'ul', {}, ...shortcuts( rows ) );
		list.hidden = ! rows.length;
		alerts[ name ] = el( 'div', { className: 'la-alert', role: 'alert', html: icon( '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5v5.5M12 16.2h.01"/>', 22 ) }, el( 'div', {}, el( 'strong', { textContent: message } ), list ) );
		panels[ name ].prepend( alerts[ name ] );
	};
	const shippingProblem = () => {
		const box = panels.delivery.querySelector( '.la-shipping[data-needs]' );
		if ( ! box ) {
			return '';
		}
		const methods = [ ...box.querySelectorAll( '[name^="shipping_method["]' ) ];
		const names = [ ...new Set( methods.map( ( method ) => method.name ) ) ];
		if ( ! names.length || names.length < box.querySelectorAll( '.woocommerce-shipping-totals' ).length ) {
			return text.noShipping;
		}
		return names.every( ( name ) => methods.some( ( method ) => method.name === name && ( method.type !== 'radio' || method.checked ) ) ) ? '' : text.shipping;
	};
	// Takes back the messages about everything that is in order by now.
	const recheck = () => {
		form.querySelectorAll( '.form-row.la-invalid' ).forEach( ( row ) => {
			const message = inUse( row ) ? ( row.hasAttribute( 'data-la-server' ) ? null : problem( row ) ) : '';
			if ( message === '' ) {
				clear( row );
			} else if ( message ) {
				row.querySelector( '.la-field-error > span' ).textContent = message;
			}
		} );
		Object.keys( alerts ).forEach( ( name ) => {
			const list = alerts[ name ].querySelector( 'ul' );
			const rows = [ ...panels[ name ].querySelectorAll( '.form-row.la-invalid' ) ];
			if ( rows.length ? false : ( ! list.hidden || ! shippingProblem() ) ) {
				unalert( name );
			} else if ( list.children.length !== rows.length ) {
				list.replaceChildren( ...shortcuts( rows ) );
			}
		} );
	};
	const check = ( name ) => {
		mark();
		const rows = [ ...panels[ name ].querySelectorAll( '.form-row' ) ].filter( ( row ) => {
			clear( row );
			if ( ! inUse( row ) ) {
				return false;
			}
			tidy( row );
			const message = problem( row );
			if ( message ) {
				fail( row, message );
			}
			return !! message;
		} );
		// A saved address that lacks a required part has to be completed in the form.
		if ( rows.some( isAddress ) ) {
			form.classList.remove( 'la-using-saved' );
		}
		const delivery = name === 'delivery' ? shippingProblem() : '';
		if ( rows.length ) {
			alertIn( name, text.incomplete, rows );
			focusRow( rows[ 0 ] );
		} else if ( delivery ) {
			alertIn( name, delivery );
			alerts[ name ].scrollIntoView( { block: 'center' } );
		} else {
			unalert( name );
		}
		return ! rows.length && ! delivery;
	};
	// jQuery, because select2 and WooCommerce do not send native events.
	$( form ).on( 'input change', ( event ) => {
		const row = event.target.closest( '.form-row' );
		row?.removeAttribute( 'data-la-server' );
		if ( event.type === 'change' ) {
			tidy( row );
		}
		recheck();
		if ( event.target.id === 'ship-to-different-address-checkbox' ) {
			setTimeout( recheck, 600 );
		}
	} );
	$( document.body ).on( 'updated_checkout', recheck );

	form.addEventListener( 'click', ( event ) => {
		const next = event.target.closest( '[data-la-next]' );
		if ( next && check( current ) ) {
			go( next.dataset.laNext );
		}
	} );
	// Before WooCommerce and the gateways see the order, for example for the terms.
	document.addEventListener( 'submit', ( event ) => {
		if ( event.target === form && ! check( current ) ) {
			event.preventDefault();
			event.stopImmediatePropagation();
		}
	}, true );
	document.addEventListener( 'click', ( event ) => {
		const target = event.target.closest( '[data-la-go]' );
		if ( target && order.indexOf( target.dataset.laGo ) < order.indexOf( current ) ) {
			go( target.dataset.laGo );
		}
	} );
	form.addEventListener( 'keydown', ( event ) => {
		if ( event.key === 'Enter' && current !== 'payment' && event.target.matches( 'input:not([type="checkbox"],[type="radio"])' ) ) {
			event.preventDefault();
			panels[ current ].querySelector( '[data-la-next]' ).click();
		}
	} );
	// What only the server can find is shown at the field as well, on the step it belongs to.
	$( document.body ).on( 'checkout_error', () => {
		const group = form.querySelector( '.woocommerce-NoticeGroup-checkout' );
		const rows = [];
		group?.querySelectorAll( 'li[data-id]' ).forEach( ( item ) => {
			const row = document.getElementById( item.dataset.id )?.closest( '.form-row' );
			if ( row && form.contains( row ) ) {
				fail( row, item.textContent.trim(), true );
				rows.push( row );
				item.remove();
			}
		} );
		if ( ! rows.length ) {
			return;
		}
		if ( ! group.textContent.trim() ) {
			group.remove();
		}
		if ( rows.some( isAddress ) ) {
			form.classList.remove( 'la-using-saved' );
		}
		const step = order.find( ( name ) => rows.some( ( row ) => panels[ name ].contains( row ) ) );
		if ( step ) {
			const here = rows.filter( ( row ) => panels[ step ].contains( row ) );
			go( step, false );
			alertIn( step, text.incomplete, here );
			$( 'html, body' ).stop();
			focusRow( here[ 0 ] );
		}
	} );

	/* Summary: folded on small screens, with its own coupon field */
	const toggle = form.querySelector( '[data-la-summary]' );
	toggle?.addEventListener( 'click', () => toggle.setAttribute( 'aria-expanded', String( toggle.getAttribute( 'aria-expanded' ) !== 'true' ) ) );
	$( document.body ).on( 'updated_checkout', () => {
		const total = form.querySelector( '.order-total .amount' );
		if ( toggle && total ) {
			toggle.querySelector( 'b' ).replaceChildren( total.cloneNode( true ) );
		}
	} );
	const coupon = form.querySelector( '[data-la-coupon]' );
	const shop = window.wc_checkout_params;
	if ( coupon && shop?.apply_coupon_nonce ) {
		const input = coupon.querySelector( 'input' );
		const button = coupon.querySelector( 'button' );
		const answer = coupon.querySelector( '[role="status"]' );
		const use = async () => {
			const code = input.value.trim();
			if ( ! code || button.disabled ) {
				return;
			}
			button.disabled = true;
			button.setAttribute( 'aria-busy', 'true' );
			answer.textContent = '';
			try {
				const body = new URLSearchParams( { security: shop.apply_coupon_nonce, coupon_code: code, billing_email: field( 'billing_email' )?.value || '' } );
				const response = await fetch( shop.wc_ajax_url.toString().replace( '%%endpoint%%', 'apply_coupon' ), { method: 'POST', credentials: 'same-origin', body } );
				if ( ! response.ok ) {
					throw new Error( response.status );
				}
				const reply = new DOMParser().parseFromString( await response.text(), 'text/html' );
				const failed = !! reply.querySelector( '.woocommerce-error, .is-error' );
				answer.textContent = reply.body.textContent.trim();
				answer.className = failed ? 'is-error' : '';
				if ( ! failed ) {
					input.value = '';
					$( document.body ).trigger( 'applied_coupon_in_checkout', [ code ] ).trigger( 'update_checkout', { update_shipping_method: false } );
				}
			} catch ( error ) {
				answer.textContent = text.failed;
				answer.className = 'is-error';
			}
			button.disabled = false;
			button.removeAttribute( 'aria-busy' );
		};
		coupon.hidden = false;
		document.body.classList.add( 'la-has-coupon' );
		button.addEventListener( 'click', use );
		input.addEventListener( 'keydown', ( event ) => {
			if ( event.key === 'Enter' ) {
				event.preventDefault();
				event.stopPropagation();
				use();
			}
		} );
	}

	const line = ( prefix ) => {
		const label = ( name ) => {
			const node = field( `${ prefix }_${ name }` );
			return node?.nodeName === 'SELECT' ? node.selectedOptions[ 0 ]?.value && node.selectedOptions[ 0 ].textContent : node?.value;
		};
		const comma = config.lang === 'fa' || config.lang === 'ar' ? '، ' : ', ';
		return [ [ label( 'first_name' ), label( 'last_name' ) ].filter( Boolean ).join( ' ' ), label( 'state' ), label( 'city' ), label( 'address_1' ), label( 'address_2' ) ].filter( Boolean ).join( comma );
	};
	const shipTo = () => {
		const other = document.querySelector( '#ship-to-different-address-checkbox' )?.checked;
		const button = el( 'button', { type: 'button', textContent: text.change } );
		button.dataset.laGo = 'address';
		form.querySelector( '[data-la-ship-to]' ).replaceChildren( line( other ? 'shipping' : 'billing' ), button );
	};

	/* Saved addresses */
	const set = ( name, value ) => {
		const node = field( `billing_${ name }` );
		if ( ! node || value === undefined || value === null ) {
			return;
		}
		if ( node.nodeName === 'SELECT' && value && ! [ ...node.options ].some( ( option ) => option.value === value ) ) {
			const match = [ ...node.options ].find( ( option ) => option.textContent.trim() === value );
			if ( match ) {
				value = match.value;
			} else {
				node.append( new Option( value, value ) );
			}
		}
		node.value = value;
	};
	/* The chosen point. Once there is one, its place on the page says so instead of asking for it again. */
	const mapOpen = form.querySelector( '.la-map-open' );
	const mapDone = form.querySelector( '[data-la-map-done]' );
	let pointName = '';
	const point = ( lat = '', lng = '', name = '' ) => {
		field( 'la_lat' ).value = lat;
		field( 'la_lng' ).value = lng;
		pointName = name;
		if ( mapDone ) {
			const known = lat !== '' && lng !== '';
			mapDone.hidden = ! known;
			mapOpen.hidden = known;
			mapDone.querySelector( '[data-la-map-place]' ).textContent = name || text.pointSaved;
		}
	};
	// WooCommerce keeps the typed address when the page is loaded again; the point has to stay with it.
	const memory = 'loyalaxis-map-point';
	const typed = () => [ 'country', 'state', 'city', 'address_1' ].map( ( name ) => field( `billing_${ name }` )?.value || '' ).join( '|' );
	const remember = () => {
		try {
			if ( field( 'la_lat' )?.value && ! field( 'la_address' ) ) {
				sessionStorage.setItem( memory, JSON.stringify( { lat: field( 'la_lat' ).value, lng: field( 'la_lng' ).value, name: pointName, typed: typed() } ) );
			}
		} catch ( error ) {} // Storage can be switched off.
	};
	const recall = () => {
		try {
			const kept = JSON.parse( sessionStorage.getItem( memory ) );
			if ( kept && field( 'la_lat' ) && ! field( 'la_lat' ).value && kept.typed === typed() ) {
				point( kept.lat, kept.lng, kept.name );
			}
		} catch ( error ) {}
	};
	$( form ).on( 'change', remember ).on( 'checkout_place_order_success', () => {
		try {
			sessionStorage.removeItem( memory );
		} catch ( error ) {}
	} );
	const apply = async ( address ) => {
		// The country decides which states exist, and the state which cities do.
		if ( address.country ) {
			set( 'country', address.country );
			$( field( 'billing_country' ) ).trigger( 'change' );
		}
		set( 'state', address.state || '' );
		$( field( 'billing_state' ) ).trigger( 'change' );
		await cities( 'billing', address.city );
		[ 'first_name', 'last_name', 'phone' ].forEach( ( name ) => address[ name ] && set( name, address[ name ] ) );
		[ 'city', 'address_1', 'address_2', 'postcode' ].forEach( ( name ) => set( name, address[ name ] || '' ) );
		recheck();
		$( document.body ).trigger( 'update_checkout' );
	};
	const save = form.querySelector( '[data-la-save]' );
	const pick = async ( value ) => {
		const address = config.addresses[ value ];
		form.classList.toggle( 'la-using-saved', !! address );
		if ( save ) {
			save.hidden = !! address;
			save.querySelector( '[type="checkbox"]' ).disabled = !! address;
		}
		if ( address ) {
			point( address.lat ?? '', address.lng ?? '', [ address.city, address.address_1 ].filter( Boolean ).join( config.lang === 'fa' || config.lang === 'ar' ? '، ' : ', ' ) );
			await apply( address );
		} else {
			point();
			[ 'city', 'address_1', 'address_2', 'postcode' ].forEach( ( name ) => set( name, '' ) );
		}
	};
	form.addEventListener( 'change', ( event ) => {
		if ( event.target.name === 'la_address' ) {
			pick( event.target.value );
		}
	} );
	form.addEventListener( 'click', async ( event ) => {
		const button = event.target.closest( '[data-la-address-delete]' );
		if ( ! button ) {
			return;
		}
		event.preventDefault();
		if ( ! window.confirm( config.i18n.confirm ) ) {
			return;
		}
		button.disabled = true;
		const url = new URL( config.delete );
		url.searchParams.set( 'id', button.dataset.laAddressDelete );
		const response = await fetch( url, { method: 'DELETE', headers: { 'X-WP-Nonce': config.nonce } } ).catch( () => null );
		if ( ! response?.ok ) {
			button.disabled = false;
			return;
		}
		const row = button.closest( '.la-address' );
		const wasChecked = row.querySelector( 'input' ).checked;
		row.remove();
		if ( wasChecked ) {
			const first = form.querySelector( '[name="la_address"]' );
			first.checked = true;
			pick( first.value );
		}
	} );

	/* City list of the chosen state, when the site has one */
	const lists = new Map();
	async function cities( prefix, value ) {
		const country = field( `${ prefix }_country` )?.value;
		const state = field( `${ prefix }_state` )?.value;
		const control = field( `${ prefix }_city` );
		// Another plugin may already offer a list of its own.
		if ( ! control || ( control.nodeName === 'SELECT' && ! control.dataset.la ) ) {
			return;
		}
		const key = `${ country }|${ state }`;
		if ( country && state && ! lists.has( key ) ) {
			const url = new URL( config.cities );
			url.searchParams.set( 'country', country );
			url.searchParams.set( 'state', state );
			lists.set( key, fetch( url ).then( ( response ) => response.ok ? response.json() : [] ).catch( () => [] ) );
		}
		const names = country && state ? await lists.get( key ) : [];
		const wanted = value ?? control.value;
		let next;
		if ( names.length ) {
			next = el( 'select', {}, new Option( '', '' ), ...names.map( ( name ) => new Option( name, name ) ) );
			if ( wanted && ! names.includes( wanted ) ) {
				next.append( new Option( wanted, wanted ) );
			}
			next.dataset.la = '1';
		} else if ( control.nodeName === 'SELECT' ) {
			next = el( 'input', { type: 'text' } );
		}
		if ( next && field( `${ prefix }_city` ) === control ) {
			next.id = control.id;
			next.name = control.name;
			next.autocomplete = 'address-level2';
			next.className = 'input-text';
			next.value = wanted || '';
			control.replaceWith( next );
		}
	}
	$( document.body ).on( 'change', '#billing_state, #shipping_state', ( event ) => cities( event.target.id.split( '_' )[ 0 ] ) );
	$( document.body ).on( 'country_to_state_changed', () => [ 'billing', 'shipping' ].forEach( ( prefix ) => cities( prefix ) ) );

	/* Map */
	const map = config.map;
	const dialog = document.getElementById( 'la-map-dialog' );
	const note = ( message ) => {
		dialog.querySelector( '[data-la-map-note]' ).textContent = message;
	};
	const useButton = dialog?.querySelector( '[data-la-map-use]' );
	const hint = dialog?.querySelector( '[data-la-map-note]' ).textContent;
	let leaflet, marker, loading = false, found = null, lookups = 0, lookup = null;
	const library = () => window.L ? Promise.resolve() : new Promise( ( resolve, reject ) => {
		document.head.append( el( 'link', { rel: 'stylesheet', href: map.css } ) );
		document.head.append( el( 'script', { src: map.js, onload: resolve, onerror: reject } ) );
	} );
	const geocode = async ( path, params ) => {
		const url = new URL( map.geocodeUrl.replace( /\/?$/, '/' ) + path );
		Object.entries( { format: 'jsonv2', addressdetails: 1, 'accept-language': config.lang, ...params } ).forEach( ( [ key, value ] ) => url.searchParams.set( key, value ) );
		const response = await fetch( url );
		if ( ! response.ok ) {
			throw new Error( response.status );
		}
		return response.json();
	};
	const place = ( ...args ) => ( lookup = locate( ...args ) );
	const locate = async ( lat, lng, zoom ) => {
		marker.setLatLng( [ lat, lng ] );
		leaflet.setView( [ lat, lng ], zoom || leaflet.getZoom() );
		found = null;
		useButton.disabled = false;
		if ( ! map.geocodeUrl ) {
			return;
		}
		const ticket = ++lookups;
		note( text.looking );
		try {
			const result = await geocode( 'reverse', { lat, lon: lng } );
			if ( ticket === lookups ) {
				found = result.address ? result : null;
				note( found ? result.display_name : text.notFound );
			}
		} catch ( error ) {
			if ( ticket === lookups ) {
				note( text.notFound );
			}
		}
	};
	const start = () => field( 'la_lat' ).value ? [ Number( field( 'la_lat' ).value ), Number( field( 'la_lng' ).value ), 16 ] : [ map.lat ?? 35.6997, map.lng ?? 51.338, map.zoom ?? 11 ];
	// Opens at the saved point; a pin that was moved but not saved is forgotten.
	const reset = () => {
		const [ lat, lng, zoom ] = start();
		lookups++;
		lookup = found = null;
		useButton.disabled = true;
		leaflet.invalidateSize();
		leaflet.setView( [ lat, lng ], zoom );
		marker.setLatLng( [ lat, lng ] );
		note( field( 'la_lat' ).value && pointName ? pointName : hint );
	};
	form.addEventListener( 'click', async ( event ) => {
		if ( ! dialog || dialog.open || ! event.target.closest( '[data-la-map]' ) ) {
			return;
		}
		dialog.showModal();
		if ( leaflet ) {
			reset();
			return;
		}
		if ( loading ) {
			return;
		}
		loading = true;
		useButton.disabled = true;
		note( text.loadingMap );
		try {
			await library();
		} catch ( error ) {
			note( text.noMap );
			return;
		} finally {
			loading = false;
		}
		const { L } = window;
		const [ lat, lng, zoom ] = start();
		leaflet = L.map( dialog.querySelector( '[data-la-map-canvas]' ) ).setView( [ lat, lng ], zoom );
		L.tileLayer( map.tileUrl, { attribution: map.attribution, maxZoom: 19 } ).addTo( leaflet );
		if ( map.icons ) {
			L.Icon.Default.imagePath = map.icons;
		}
		marker = L.marker( [ lat, lng ], { draggable: true, autoPan: true } ).addTo( leaflet );
		marker.on( 'dragend', () => {
			const at = marker.getLatLng();
			place( at.lat, at.lng );
		} );
		leaflet.on( 'click', ( click ) => place( click.latlng.lat, click.latlng.lng ) );
		reset();
	} );
	dialog?.querySelector( '[data-la-map-search]' ).addEventListener( 'submit', async ( event ) => {
		event.preventDefault();
		const term = event.target.querySelector( 'input' ).value.trim();
		if ( ! term || ! map.geocodeUrl || ! leaflet ) {
			return;
		}
		note( text.searching );
		const results = await geocode( 'search', { q: term, limit: 1 } ).catch( () => [] );
		results[ 0 ] ? place( Number( results[ 0 ].lat ), Number( results[ 0 ].lon ), 16 ) : note( text.notFound );
	} );
	dialog?.querySelector( '[data-la-map-locate]' ).addEventListener( 'click', () => {
		if ( ! leaflet ) {
			return;
		}
		note( text.locating );
		if ( ! navigator.geolocation ) {
			note( text.denied );
			return;
		}
		navigator.geolocation.getCurrentPosition( ( position ) => place( position.coords.latitude, position.coords.longitude, 17 ), () => note( text.denied ), { enableHighAccuracy: true, timeout: 12000 } );
	} );
	useButton?.addEventListener( 'click', async () => {
		// The address may still be on its way; a slow service must not hold up the checkout.
		useButton.disabled = true;
		useButton.setAttribute( 'aria-busy', 'true' );
		await Promise.race( [ lookup, new Promise( ( resolve ) => setTimeout( resolve, 5000 ) ) ] );
		useButton.removeAttribute( 'aria-busy' );
		if ( ! dialog.open ) {
			return;
		}
		const at = marker.getLatLng();
		const result = found;
		const fresh = form.querySelector( '[name="la_address"][value="new"]' );
		if ( fresh && ! fresh.checked ) {
			fresh.checked = true;
			await pick( 'new' );
		}
		point( at.lat.toFixed( 7 ), at.lng.toFixed( 7 ), result?.display_name );
		dialog.close();
		mapDone.classList.add( 'is-new' );
		mapDone.scrollIntoView( { block: 'center' } );
		mapDone.querySelector( '[tabindex]' ).focus( { preventScroll: true } );
		if ( ! result ) {
			remember();
			return;
		}
		const a = result.address;
		const select = field( 'billing_state' );
		const plain = ( value ) => String( value || '' ).replace( /^استان\s+/, '' ).replace( /ي/g, 'ی' ).replace( /ك/g, 'ک' ).trim().toLowerCase();
		const states = select?.nodeName === 'SELECT' ? [ ...select.options ] : [];
		const state = states.find( ( option ) => plain( option.textContent.split( '(' )[ 0 ] ) === plain( a.state || a.province ) || plain( option.textContent ).includes( plain( a.state || a.province ) || '\0' ) );
		await apply( {
			country: ( a.country_code || '' ).toUpperCase(),
			state: states.length ? state?.value || '' : a.state || '',
			city: a.city || a.town || a.village || a.county || '',
			address_1: [ a.neighbourhood || a.suburb, a.road, a.house_number ].filter( Boolean ).join( config.lang === 'fa' ? '، ' : ' ' ),
			postcode: ( a.postcode || '' ).replace( /\D/g, '' ),
		} );
		remember();
	} );

	go( 'address', false );
	const checked = form.querySelector( '[name="la_address"]:checked' ) || form.querySelector( '[name="la_address"]' );
	if ( checked ) {
		checked.checked = true;
		form.classList.toggle( 'la-using-saved', !! config.addresses[ checked.value ] );
		// WooCommerce fills its state list during its own start-up.
		$( () => setTimeout( () => pick( checked.value ), 50 ) );
	} else {
		$( () => setTimeout( () => cities( 'billing' ).then( recall ), 50 ) );
	}
} )( window.jQuery );
