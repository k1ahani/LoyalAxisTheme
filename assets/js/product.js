/* Product page: gallery, option buttons, quantity buttons, section links and installments. */
( () => {
	const { el, icon } = window.loyalaxisUI || {};
	const $ = window.jQuery;
	if ( ! el ) {
		return;
	}

	/* Gallery */
	const gallery = document.querySelector( '.woocommerce-product-gallery' );
	const track = gallery?.querySelector( '.woocommerce-product-gallery__wrapper' );
	const slides = track ? [ ...track.querySelectorAll( '.woocommerce-product-gallery__image' ) ] : [];
	const options = window.loyalaxisProduct || { i18n: {} };
	const rtl = document.documentElement.dir === 'rtl';
	const show = ( i ) => track.scrollTo( { left: slides[ i ].offsetLeft - slides[ 0 ].offsetLeft, behavior: 'smooth' } );
	/* Previous and next buttons, arrow keys and a counter for a row of images that scrolls sideways. */
	const pager = ( box, count, go ) => {
		let now = 0;
		const counter = el( 'span', { className: 'la-pager-count', 'aria-hidden': 'true' } );
		const button = ( step, label ) => {
			const node = el( 'button', { type: 'button', className: `la-pager ${ step > 0 ? 'is-next' : 'is-prev' }`, 'aria-label': label, html: icon( '<path d="M9 6l6 6-6 6"/>', 22 ) } );
			node.addEventListener( 'click', () => go( now + step ) );
			return node;
		};
		const prev = button( -1, options.i18n.prev );
		const next = button( 1, options.i18n.next );
		const set = ( i ) => {
			now = i;
			prev.disabled = i === 0;
			next.disabled = i === count - 1;
			counter.textContent = `${ i + 1 } / ${ count }`;
		};
		box.append( prev, next, counter );
		box.addEventListener( 'keydown', ( event ) => {
			const step = { ArrowLeft: rtl ? 1 : -1, ArrowRight: rtl ? -1 : 1 }[ event.key ];
			if ( step && now + step >= 0 && now + step < count ) {
				event.preventDefault();
				go( now + step );
			}
		} );
		set( 0 );
		return set;
	};
	let stage = track;
	if ( track && slides.length ) {
		stage = el( 'div', { className: 'la-stage' } );
		track.before( stage );
		stage.append( track );
	}
	if ( slides.length > 1 ) {
		const paged = pager( stage, slides.length, show );
		const thumbs = slides.map( ( slide, i ) => {
			const image = slide.querySelector( 'img' );
			const button = el( 'button', { type: 'button', 'aria-label': `${ i + 1 }`, 'aria-current': String( i === 0 ) }, el( 'img', { src: slide.dataset.thumb || image.src, alt: '', loading: 'lazy' } ) );
			button.addEventListener( 'click', () => show( i ) );
			return button;
		} );
		gallery.append( el( 'div', { className: 'la-thumbs' }, ...thumbs ) );
		const observer = new IntersectionObserver( ( entries ) => entries.forEach( ( entry ) => {
			if ( entry.isIntersecting ) {
				const now = slides.indexOf( entry.target );
				thumbs.forEach( ( thumb, i ) => thumb.setAttribute( 'aria-current', String( i === now ) ) );
				paged( now );
				// Only the row of thumbnails moves; scrollIntoView would also scroll the page.
				const row = thumbs[ now ].parentElement;
				row.scrollTo( { left: thumbs[ now ].offsetLeft - ( row.clientWidth - thumbs[ now ].offsetWidth ) / 2, behavior: 'smooth' } );
			}
		} ), { root: track, threshold: .6 } );
		slides.forEach( ( slide ) => observer.observe( slide ) );
	}

	/* Enlarged part of the image under the mouse */
	if ( options.hover && matchMedia( '(hover:hover) and (pointer:fine)' ).matches ) {
		slides.forEach( ( slide ) => {
			let lens;
			slide.addEventListener( 'pointermove', ( event ) => {
				const image = slide.querySelector( 'img' );
				const large = image.dataset.large_image || slide.querySelector( 'a' )?.href;
				if ( ! large ) {
					return;
				}
				if ( lens?.dataset.src !== large ) {
					lens?.remove();
					lens = el( 'div', { className: 'la-lens' } );
					lens.dataset.src = large;
					lens.style.backgroundImage = `url("${ encodeURI( decodeURI( large ) ) }")`;
					slide.append( lens );
				}
				const box = slide.getBoundingClientRect();
				lens.style.backgroundPosition = `${ ( event.clientX - box.left ) / box.width * 100 }% ${ ( event.clientY - box.top ) / box.height * 100 }%`;
			} );
			slide.addEventListener( 'pointerleave', () => {
				lens?.remove();
				lens = null;
			} );
		} );
	}

	/* A gallery taller than the window would hide its lower part, so it sticks only when it fits. */
	if ( options.sticky && gallery ) {
		const fit = () => gallery.classList.toggle( 'is-sticky', gallery.offsetHeight + ( document.querySelector( '.la-header.is-sticky' )?.offsetHeight || 0 ) + 32 < innerHeight );
		new ResizeObserver( fit ).observe( gallery );
		addEventListener( 'resize', fit );
	}

	if ( options.zoom ) {
		track?.addEventListener( 'click', ( event ) => {
			const slide = event.target.closest( '.woocommerce-product-gallery__image' );
			if ( ! slide ) {
				return;
			}
			event.preventDefault();
			const list = el( 'div', {}, ...slides.map( ( item ) => el( 'figure', {}, el( 'img', { src: item.querySelector( 'a' )?.href || item.querySelector( 'img' ).src, alt: item.querySelector( 'img' ).alt } ) ) ) );
			const zoom = el( 'dialog', { className: 'la-zoom' }, el( 'button', { type: 'button', className: 'la-act', 'data-la-close': '', 'aria-label': options.i18n.close, html: icon( '<path d="M6 6l12 12M18 6L6 18"/>' ) } ), list );
			zoom.addEventListener( 'close', () => zoom.remove() );
			document.body.append( zoom );
			zoom.showModal();
			const start = slides.indexOf( slide );
			const move = ( i, behavior = 'smooth' ) => list.scrollTo( { left: list.children[ i ].offsetLeft - list.children[ 0 ].offsetLeft, behavior } );
			if ( slides.length > 1 ) {
				const paged = pager( zoom, slides.length, move );
				list.addEventListener( 'scroll', () => paged( Math.round( Math.abs( list.scrollLeft ) / list.clientWidth ) ), { passive: true } );
			}
			move( start, 'instant' );
		} );
	} else {
		track?.addEventListener( 'click', ( event ) => event.target.closest( 'a' ) && event.preventDefault() );
	}

	/* Quantity buttons */
	document.querySelectorAll( 'form.cart .quantity' ).forEach( ( box ) => {
		const input = box.querySelector( 'input.qty' );
		if ( ! input || input.type === 'hidden' ) {
			return;
		}
		const button = ( direction, path ) => {
			const node = el( 'button', { type: 'button', tabIndex: -1, 'aria-hidden': 'true', html: icon( path, 18 ) } );
			node.addEventListener( 'click', () => {
				direction > 0 ? input.stepUp() : input.stepDown();
				input.dispatchEvent( new Event( 'change', { bubbles: true } ) );
			} );
			return node;
		};
		input.before( button( 1, '<path d="M12 5v14M5 12h14"/>' ) );
		input.after( button( -1, '<path d="M5 12h14"/>' ) );
	} );

	/* Buttons in place of the option lists. The lists stay in the form and keep the value. */
	const form = document.querySelector( 'form.variations_form' );
	if ( form && $ ) {
		const groups = [ ...form.querySelectorAll( 'table.variations select' ) ].map( ( select ) => {
			const label = form.querySelector( `label[for="${ select.id }"]` );
			const group = el( 'div', { className: 'la-swatches', role: 'radiogroup', 'aria-label': label?.textContent || '' } );
			[ ...select.options ].filter( ( option ) => option.value ).forEach( ( option ) => {
				const button = el( 'button', { type: 'button', role: 'radio', value: option.value, textContent: option.textContent } );
				button.addEventListener( 'click', () => $( select ).val( select.value === option.value ? '' : option.value ).trigger( 'change' ) );
				group.append( button );
			} );
			select.before( group );
			select.tabIndex = -1;
			return [ select, group ];
		} );
		const sync = () => groups.forEach( ( [ select, group ] ) => {
			const available = [ ...select.options ].filter( ( option ) => ! option.disabled ).map( ( option ) => option.value );
			[ ...group.children ].forEach( ( button ) => {
				button.setAttribute( 'aria-checked', String( button.value === select.value ) );
				button.disabled = ! available.includes( button.value );
			} );
		} );
		$( form ).on( 'woocommerce_update_variation_values change reset_data', () => setTimeout( sync ) );
		sync();

		$( form ).on( 'found_variation', ( event, variation ) => {
			installments( variation.display_price );
			form.closest( '.la-buybox' )?.classList.toggle( 'has-variation', !! variation.price_html );
			if ( variation.image?.src && slides.length ) {
				show( 0 );
			}
		} ).on( 'reset_data', () => {
			installments();
			form.closest( '.la-buybox' )?.classList.remove( 'has-variation' );
		} );
	}

	/* Installments follow the price of the chosen variation, and start from the lowest one. */
	function installments( chosen ) {
		const box = document.querySelector( '[data-la-installments]' );
		if ( ! box ) {
			return;
		}
		const price = chosen ?? Number( box.dataset.laInstallments );
		// Only the number changes; the currency sign and its place stay as WooCommerce printed them.
		const write = ( row, name, value ) => row.querySelectorAll( `[${ name }] bdi` ).forEach( ( node ) => {
			const number = [ ...node.childNodes ].find( ( child ) => child.nodeType === 3 && /[\d۰-۹]/.test( child.data ) );
			if ( number ) {
				const amount = String( value ).replace( /\B(?=(\d{3})+(?!\d))/g, ',' );
				number.data = number.data.replace( /[\d۰-۹.,٬]+/, /[۰-۹]/.test( number.data ) ? amount.replace( /\d/g, ( digit ) => '۰۱۲۳۴۵۶۷۸۹'[ digit ] ) : amount );
			}
		} );
		const rows = [ ...box.querySelectorAll( '[data-la-plan]' ) ];
		rows.forEach( ( row ) => {
			const plan = JSON.parse( row.dataset.laPlan );
			row.hidden = ! ( price > 0 && price >= plan.min && price <= plan.max );
			const amount = Math.ceil( Number( ( price * ( 1 - plan.discount / 100 ) / plan.count ).toFixed( 4 ) ) );
			write( row, 'data-la-inst-amount', amount );
			write( row, 'data-la-inst-rest', amount * ( plan.count - 1 ) );
		} );
		box.hidden = rows.every( ( row ) => row.hidden );
	}

	/* Description and reviews one after another: the tab links scroll to their part. */
	if ( document.body.classList.contains( 'la-tabs-stacked' ) ) {
		document.querySelector( '.woocommerce-tabs ul.tabs' )?.addEventListener( 'click', ( event ) => {
			const link = event.target.closest( 'a' );
			if ( link ) {
				event.preventDefault();
				event.stopPropagation();
				document.querySelector( link.getAttribute( 'href' ) )?.scrollIntoView( { behavior: 'smooth' } );
			}
		}, true );
	}
} )();
