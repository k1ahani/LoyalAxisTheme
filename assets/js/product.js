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
	const show = ( i ) => track.scrollTo( { left: slides[ i ].offsetLeft - slides[ 0 ].offsetLeft, behavior: 'smooth' } );
	if ( slides.length > 1 ) {
		const thumbs = slides.map( ( slide, i ) => {
			const image = slide.querySelector( 'img' );
			const button = el( 'button', { type: 'button', 'aria-label': `${ i + 1 }`, 'aria-current': String( i === 0 ) }, el( 'img', { src: slide.dataset.thumb || image.src, alt: '', loading: 'lazy' } ) );
			button.addEventListener( 'click', () => show( i ) );
			return button;
		} );
		gallery.append( el( 'div', { className: 'la-thumbs' }, ...thumbs ) );
		const observer = new IntersectionObserver( ( entries ) => entries.forEach( ( entry ) => {
			if ( entry.isIntersecting ) {
				thumbs.forEach( ( thumb, i ) => thumb.setAttribute( 'aria-current', String( slides[ i ] === entry.target ) ) );
			}
		} ), { root: track, threshold: .6 } );
		slides.forEach( ( slide ) => observer.observe( slide ) );
	}
	if ( window.loyalaxisProduct?.zoom ) {
		track?.addEventListener( 'click', ( event ) => {
			const slide = event.target.closest( '.woocommerce-product-gallery__image' );
			if ( ! slide ) {
				return;
			}
			event.preventDefault();
			const list = el( 'div', {}, ...slides.map( ( item ) => el( 'figure', {}, el( 'img', { src: item.querySelector( 'a' )?.href || item.querySelector( 'img' ).src, alt: item.querySelector( 'img' ).alt } ) ) ) );
			const zoom = el( 'dialog', { className: 'la-zoom' }, el( 'button', { type: 'button', className: 'la-act', 'data-la-close': '', 'aria-label': '×', html: icon( '<path d="M6 6l12 12M18 6L6 18"/>' ) } ), list );
			zoom.addEventListener( 'close', () => zoom.remove() );
			document.body.append( zoom );
			zoom.showModal();
			list.children[ slides.indexOf( slide ) ].scrollIntoView();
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
		const plan = JSON.parse( box.dataset.laInstallments );
		const price = chosen ?? plan.price;
		box.hidden = ! ( price > 0 && price >= plan.min && price <= plan.max );
		if ( box.hidden ) {
			return;
		}
		const amount = String( Math.ceil( price / plan.count ) ).replace( /\B(?=(\d{3})+(?!\d))/g, ',' );
		box.querySelectorAll( '[data-la-inst-amount] bdi' ).forEach( ( node ) => {
			// Only the number changes; the currency sign and its place stay as WooCommerce printed them.
			const number = [ ...node.childNodes ].find( ( child ) => child.nodeType === 3 && /[\d۰-۹]/.test( child.data ) );
			if ( number ) {
				const persian = /[۰-۹]/.test( number.data );
				number.data = number.data.replace( /[\d۰-۹.,٬]+/, persian ? amount.replace( /\d/g, ( digit ) => '۰۱۲۳۴۵۶۷۸۹'[ digit ] ) : amount );
			}
		} );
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
	const header = document.querySelector( '.la-header.is-sticky' );
	if ( header ) {
		document.documentElement.style.setProperty( '--la-sticky', `${ header.offsetHeight }px` );
	}
} )();
