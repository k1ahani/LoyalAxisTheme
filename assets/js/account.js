/* Login forms and links in the panel under the account link. theme.js loads this file on first use. */
window.loyalaxisAccount = ( () => {
	const { ajax } = window.loyalaxis;

	const post = async ( data ) => {
		const response = await fetch( ajax, { method: 'POST', credentials: 'same-origin', body: new URLSearchParams( data ) } );
		return response.json();
	};
	const latin = ( text ) => text.replace( /[۰-۹٠-٩]/g, ( digit ) => String( digit.charCodeAt( 0 ) % 16 ) );
	const load = ( tag, props ) => new Promise( ( resolve, reject ) => {
		document.head.append( Object.assign( document.createElement( tag ), props, { onload: resolve, onerror: reject } ) );
	} );

	const setup = ( panel, { login, i18n } ) => {
		const form = ( name ) => panel.querySelector( `[data-la-login="${ name }"]` );
		const error = panel.querySelector( '.la-login-error' );
		const tabs = [ ...panel.querySelectorAll( '[role="tab"]' ) ];
		let phone = null;
		let session = {};
		let sent = {};
		let timer = 0;

		const fail = ( message ) => {
			error.textContent = message ? new DOMParser().parseFromString( message, 'text/html' ).body.textContent : i18n.error;
			error.hidden = false;
		};
		const show = ( name ) => {
			error.hidden = true;
			panel.querySelectorAll( '[data-la-login]' ).forEach( ( item ) => {
				item.hidden = item.dataset.laLogin !== name;
			} );
			tabs.forEach( ( tab ) => tab.setAttribute( 'aria-selected', String( tab.id === `la-login-tab-${ name }` ) ) );
			form( name ).querySelector( 'input:not([type="hidden"])' )?.focus();
		};
		const busy = async ( target, task ) => {
			const button = target.querySelector( '[type="submit"]' ) || target;
			button.disabled = true;
			error.hidden = true;
			try {
				await task();
			} catch ( e ) {
				fail();
			}
			button.disabled = false;
		};
		const done = () => location.reload();

		tabs.forEach( ( tab ) => tab.addEventListener( 'click', () => show( tab.id.replace( 'la-login-tab-', '' ) ) ) );

		if ( login.international && form( 'sms' ) ) {
			load( 'link', { rel: 'stylesheet', href: login.phone.css } );
			load( 'script', { src: login.phone.js } ).then( () => {
				phone = window.intlTelInput( form( 'sms' ).elements.phone, {
					separateDialCode: true,
					initialCountry: login.phone.country,
					preferredCountries: login.phone.preferred,
					dropdownContainer: panel,
					utilsScript: login.phone.utils,
				} );
			} ).catch( () => {} );
		}

		const countdown = () => {
			const again = panel.querySelector( '[data-la-login-again]' );
			let left = 60;
			clearInterval( timer );
			const tick = () => {
				again.disabled = left > 0;
				again.textContent = left > 0 ? i18n.wait.replace( '%s', left ) : i18n.again;
				if ( left-- <= 0 ) {
					clearInterval( timer );
				}
			};
			tick();
			timer = setInterval( tick, 1000 );
		};
		const send = async ( data ) => {
			sent = data;
			const result = await post( { action: 'la24woopanel_send_data_otp', nonce: login.nonces.send, key: 'disable', ...data } );
			if ( Number( result.status ) !== 200 ) {
				fail( result.message );
				return;
			}
			// Email codes only go to existing accounts, and the panel leaves type_action empty for them.
			session = { temp_id: result.temp_id, type_action: data.type_otp === 'email' ? 'old' : result.type_action, temp_rememberme: data.rememberme };
			show( 'code' );
			panel.querySelector( '[data-la-login-info]' ).textContent = i18n.sent;
			countdown();
		};

		form( 'sms' )?.addEventListener( 'submit', ( event ) => {
			event.preventDefault();
			const { elements } = event.target;
			const number = latin( elements.phone.value ).replace( /[^\d+]/g, '' );
			const full = phone ? phone.getNumber() || `+${ phone.getSelectedCountryData().dialCode }${ number.replace( /^0+/, '' ) }` : '';
			if ( number.replace( /\D/g, '' ).length < 7 || ( phone && window.intlTelInputUtils && ! phone.isValidNumber() ) ) {
				fail( i18n.number );
				return;
			}
			busy( event.target, () => send( {
				type_otp: 'phone',
				international_mobile: latin( full ),
				national_mobile: number,
				country_code: phone ? phone.getSelectedCountryData().dialCode : '',
				email: '',
				pass: '',
				rememberme: elements.rememberme.checked ? 'forever' : '',
			} ) );
		} );
		form( 'email' )?.addEventListener( 'submit', ( event ) => {
			event.preventDefault();
			const { elements } = event.target;
			busy( event.target, () => send( { type_otp: 'email', email: elements.username.value, pass: elements.password.value, rememberme: elements.rememberme.checked ? 'forever' : '' } ) );
		} );
		panel.querySelector( '[data-la-login-again]' )?.addEventListener( 'click', ( event ) => busy( event.target, () => send( sent ) ).then( countdown ) );
		panel.querySelector( '[data-la-login-back]' )?.addEventListener( 'click', () => show( sent.type_otp === 'phone' ? 'sms' : 'email' ) );

		form( 'code' )?.addEventListener( 'submit', ( event ) => {
			event.preventDefault();
			busy( event.target, async () => {
				const result = await post( { action: 'la24_send_verification_code', nonce: login.nonces.verify, code: latin( event.target.elements.code.value ), current_page: 'website', ...session } );
				const status = Number( result.status );
				if ( status === 200 ) {
					done();
				} else if ( status === 201 ) {
					session.verify_code = result.verify_code;
					show( 'name' );
				} else {
					fail( result.message );
				}
			} );
		} );
		form( 'name' )?.addEventListener( 'submit', ( event ) => {
			event.preventDefault();
			busy( event.target, async () => {
				const { firstname, lastname, email } = event.target.elements;
				const result = await post( {
					action: 'la24_register_after_ath_otp', nonce: login.nonces.register, current_page: 'website',
					temp_id: session.temp_id, temp_rememberme: session.temp_rememberme, verify_code: session.verify_code,
					firstname: firstname.value, lastname: lastname.value, email: email ? email.value : '',
				} );
				if ( Number( result.status ) === 200 ) {
					done();
				} else {
					fail( result.message );
				}
			} );
		} );
	};

	return async ( panel ) => {
		const data = await post( { action: 'loyalaxis_account', back: location.href } );
		panel.innerHTML = data.html;
		setup( panel, data );
	};
} )();
