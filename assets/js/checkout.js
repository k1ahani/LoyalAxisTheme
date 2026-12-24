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

	const visible = ( node ) => {
		const row = node.closest( '.form-row' );
		return node.type !== 'hidden' && row && row.offsetParent !== null;
	};
	const fail = ( row, message ) => {
		row.classList.add( 'la-invalid' );
		const control = row.querySelector( 'input, select, textarea' );
		if ( ! row.querySelector( '.la-field-error' ) ) {
			const id = `${ control.id }-error`;
			row.append( el( 'span', { className: 'la-field-error', id, textContent: message } ) );
			control.setAttribute( 'aria-describedby', id );
		}
		control.setAttribute( 'aria-invalid', 'true' );
	};
	const clear = ( row ) => {
		row.classList.remove( 'la-invalid' );
		row.querySelector( '.la-field-error' )?.remove();
		const control = row.querySelector( 'input, select, textarea' );
		control?.removeAttribute( 'aria-invalid' );
		control?.removeAttribute( 'aria-describedby' );
	};
	const parts = [ 'country', 'state', 'city', 'address_1', 'address_2', 'postcode' ];
	const isAddress = ( row ) => parts.some( ( part ) => row.id === `billing_${ part }_field` );
	const check = () => {
		const rows = [];
		panels.address.querySelectorAll( '.form-row' ).forEach( ( row ) => {
			const control = row.querySelector( 'input, select, textarea' );
			if ( ! control ) {
				return;
			}
			clear( row );
			const saved = form.classList.contains( 'la-using-saved' ) && isAddress( row );
			if ( ! saved && ! visible( control ) ) {
				return;
			}
			const value = control.type === 'checkbox' ? ( control.checked ? '1' : '' ) : control.value.trim();
			if ( row.classList.contains( 'validate-required' ) && ! value ) {
				fail( row, text.required );
				rows.push( row );
			} else if ( value && ( control.type === 'email' || row.classList.contains( 'validate-email' ) ) && ! /^\S+@\S+\.\S+$/.test( value ) ) {
				fail( row, text.email );
				rows.push( row );
			}
		} );
		// A saved address that lacks a required part has to be completed in the form.
		if ( rows.some( isAddress ) ) {
			form.classList.remove( 'la-using-saved' );
		}
		if ( rows[ 0 ] ) {
			rows[ 0 ].scrollIntoView( { block: 'center' } );
			rows[ 0 ].querySelector( 'input:not([type="hidden"]), select, textarea' )?.focus( { preventScroll: true } );
		}
		return ! rows.length;
	};
	form.addEventListener( 'input', ( event ) => {
		const row = event.target.closest( '.form-row.la-invalid' );
		if ( row ) {
			clear( row );
		}
	} );

	form.addEventListener( 'click', ( event ) => {
		const next = event.target.closest( '[data-la-next]' );
		if ( next && ( current !== 'address' || check() ) ) {
			go( next.dataset.laNext );
		}
	} );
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
	// An error WooCommerce reports about an address field can only be corrected on the first step.
	$( document.body ).on( 'checkout_error', () => {
		if ( document.querySelector( '.woocommerce-error [data-id^="billing_"], .woocommerce-error [data-id^="shipping_"], .woocommerce-error [data-id^="account_"]' ) ) {
			form.classList.remove( 'la-using-saved' );
			go( 'address', false );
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
	const point = ( lat = '', lng = '' ) => {
		field( 'la_lat' ).value = lat;
		field( 'la_lng' ).value = lng;
	};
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
			point( address.lat ?? '', address.lng ?? '' );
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
	let leaflet, marker, found = null, lookups = 0, lookup = null;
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
	form.querySelector( '[data-la-map]' )?.addEventListener( 'click', async () => {
		dialog.showModal();
		if ( leaflet ) {
			return;
		}
		const hint = dialog.querySelector( '[data-la-map-note]' ).textContent;
		note( text.loadingMap );
		try {
			await library();
		} catch ( error ) {
			note( text.noMap );
			return;
		}
		note( hint );
		const { L } = window;
		const start = field( 'la_lat' ).value ? [ Number( field( 'la_lat' ).value ), Number( field( 'la_lng' ).value ), 16 ] : [ map.lat ?? 35.6997, map.lng ?? 51.338, map.zoom ?? 11 ];
		leaflet = L.map( dialog.querySelector( '[data-la-map-canvas]' ) ).setView( start.slice( 0, 2 ), start[ 2 ] );
		L.tileLayer( map.tileUrl, { attribution: map.attribution, maxZoom: 19 } ).addTo( leaflet );
		if ( map.icons ) {
			L.Icon.Default.imagePath = map.icons;
		}
		marker = L.marker( start.slice( 0, 2 ), { draggable: true, autoPan: true } ).addTo( leaflet );
		marker.on( 'dragend', () => {
			const at = marker.getLatLng();
			place( at.lat, at.lng );
		} );
		leaflet.on( 'click', ( event ) => place( event.latlng.lat, event.latlng.lng ) );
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
	dialog?.querySelector( '[data-la-map-use]' ).addEventListener( 'click', async ( event ) => {
		if ( ! marker ) {
			dialog.close();
			return;
		}
		// The address may still be on its way; a slow service must not hold up the checkout.
		const button = event.currentTarget;
		button.disabled = true;
		await Promise.race( [ lookup, new Promise( ( resolve ) => setTimeout( resolve, 5000 ) ) ] );
		button.disabled = false;
		const at = marker.getLatLng();
		const fresh = form.querySelector( '[name="la_address"][value="new"]' );
		if ( fresh && ! fresh.checked ) {
			fresh.checked = true;
			await pick( 'new' );
		}
		point( at.lat.toFixed( 7 ), at.lng.toFixed( 7 ) );
		dialog.close();
		if ( ! found ) {
			return;
		}
		const a = found.address;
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
	} );

	go( 'address', false );
	const checked = form.querySelector( '[name="la_address"]:checked' ) || form.querySelector( '[name="la_address"]' );
	if ( checked ) {
		checked.checked = true;
		form.classList.toggle( 'la-using-saved', !! config.addresses[ checked.value ] );
		// WooCommerce fills its state list during its own start-up.
		$( () => setTimeout( () => pick( checked.value ), 50 ) );
	} else {
		$( () => cities( 'billing' ) );
	}
} )( window.jQuery );
