/* Product page: gallery, option buttons, quantity buttons, section links, and what follows a chosen variation. */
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
	let thumbs = [];
	let current = 0;
	if ( track && slides.length ) {
		stage = el( 'div', { className: 'la-stage' } );
		track.before( stage );
		stage.append( track );
	}
	if ( slides.length > 1 ) {
		const paged = pager( stage, slides.length, show );
		thumbs = slides.map( ( slide, i ) => {
			const image = slide.querySelector( 'img' );
			const button = el( 'button', { type: 'button', 'aria-label': `${ i + 1 }`, 'aria-current': String( i === 0 ) }, el( 'img', { src: slide.dataset.thumb || image.src, alt: '', loading: 'lazy' } ) );
			button.addEventListener( 'click', () => show( i ) );
			return button;
		} );
		gallery.append( el( 'div', { className: 'la-thumbs' }, ...thumbs ) );
		const observer = new IntersectionObserver( ( entries ) => entries.forEach( ( entry ) => {
			if ( entry.isIntersecting ) {
				const now = current = slides.indexOf( entry.target );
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

	const zoom = ( start ) => {
		const list = el( 'div', {}, ...slides.map( ( item ) => el( 'figure', {}, el( 'img', { src: item.querySelector( 'a' )?.href || item.querySelector( 'img' ).src, alt: item.querySelector( 'img' ).alt } ) ) ) );
		const dialog = el( 'dialog', { className: 'la-zoom', 'aria-label': options.i18n.zoom }, el( 'button', { type: 'button', className: 'la-act', 'data-la-close': '', 'aria-label': options.i18n.close, html: icon( '<path d="M6 6l12 12M18 6L6 18"/>' ) } ), list );
		dialog.addEventListener( 'close', () => dialog.remove() );
		document.body.append( dialog );
		dialog.showModal();
		const move = ( i, behavior = 'smooth' ) => list.scrollTo( { left: list.children[ i ].offsetLeft - list.children[ 0 ].offsetLeft, behavior } );
		if ( slides.length > 1 ) {
			const paged = pager( dialog, slides.length, move );
			list.addEventListener( 'scroll', () => paged( Math.round( Math.abs( list.scrollLeft ) / list.clientWidth ) ), { passive: true } );
		}
		move( start, 'instant' );
	};
	if ( options.zoom && slides.length ) {
		track.addEventListener( 'click', ( event ) => {
			const slide = event.target.closest( '.woocommerce-product-gallery__image' );
			if ( slide ) {
				event.preventDefault();
				zoom( slides.indexOf( slide ) );
			}
		} );
		const button = el( 'button', { type: 'button', className: 'la-zoom-open', html: icon( '<circle cx="11" cy="11" r="7"/><path d="m20 20-4-4M11 8v6M8 11h6"/>', 18 ) }, options.i18n.zoom );
		button.addEventListener( 'click', () => zoom( current ) );
		stage.append( button );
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
			const colors = JSON.parse( select.parentElement.querySelector( '[data-la-colors]' )?.dataset.laColors || '{}' );
			const picked = el( 'b', { className: 'la-picked' } );
			label?.append( picked );
			[ ...select.options ].filter( ( option ) => option.value ).forEach( ( option ) => {
				const button = el( 'button', { type: 'button', role: 'radio', value: option.value }, option.textContent );
				if ( colors[ option.value ] ) {
					const dot = el( 'i' );
					dot.style.background = colors[ option.value ];
					button.prepend( dot );
				}
				button.addEventListener( 'click', () => $( select ).val( select.value === option.value ? '' : option.value ).trigger( 'change' ) );
				group.append( button );
			} );
			select.before( group );
			select.tabIndex = -1;
			return [ select, group, picked ];
		} );
		const sync = () => groups.forEach( ( [ select, group, picked ] ) => {
			picked.textContent = select.value ? select.selectedOptions[ 0 ].textContent : '';
			const available = [ ...select.options ].filter( ( option ) => ! option.disabled ).map( ( option ) => option.value );
			[ ...group.children ].forEach( ( button ) => {
				button.setAttribute( 'aria-checked', String( button.value === select.value ) );
				button.disabled = ! available.includes( button.value );
			} );
		} );
		$( form ).on( 'woocommerce_update_variation_values change reset_data', () => setTimeout( sync ) );
		sync();

		/* Price, stock and installments of the choice. Taking the choice back restores what the page came with. */
		const buybox = form.closest( '.la-buybox' );
		const part = ( name ) => document.querySelector( `[data-la-${ name }]` );
		const first = { price: part( 'price' )?.outerHTML, stock: part( 'stock' )?.outerHTML };
		const swap = ( name, html ) => {
			const node = part( name );
			if ( node && html && node.outerHTML !== html ) {
				node.outerHTML = html;
			}
		};
		const plans = part( 'installments' );
		const list = plans?.querySelector( '.la-inst-plans' );
		const plansBefore = list?.innerHTML || '';
		const installments = ( html ) => {
			if ( list && list.innerHTML !== html ) {
				list.innerHTML = html;
				plans.hidden = html === '';
			}
		};
		const thumb = thumbs[ 0 ]?.querySelector( 'img' );
		const thumbBefore = thumb?.src;
		let picture = '';
		const photo = ( image ) => {
			const src = image?.src || '';
			if ( src === picture || ! slides.length ) {
				return;
			}
			picture = src;
			if ( thumb ) {
				thumb.src = image?.gallery_thumbnail_src || thumbBefore;
			}
			show( 0 );
			slides[ 0 ].animate?.( [ { opacity: .2 }, { opacity: 1 } ], { duration: matchMedia( '(prefers-reduced-motion:reduce)' ).matches ? 0 : 350, easing: 'ease-out' } );
		};
		$( form ).on( 'found_variation', ( event, variation ) => {
			buybox?.classList.toggle( 'has-variation', !! first.price );
			swap( 'price', variation.la_price );
			swap( 'stock', variation.la_stock );
			installments( variation.la_installments ?? plansBefore );
			photo( variation.image );
		} ).on( 'reset_data', () => {
			buybox?.classList.remove( 'has-variation' );
			swap( 'price', first.price );
			swap( 'stock', first.stock );
			installments( plansBefore );
			if ( picture ) {
				photo();
			}
		} );
	}

	/* A long description starts folded. */
	const description = document.querySelector( '#tab-description' );
	if ( description && description.scrollHeight > 620 ) {
		const button = el( 'button', { type: 'button', className: 'la-btn is-outline la-unfold', 'aria-expanded': 'false', textContent: options.i18n.more } );
		description.classList.add( 'is-folded' );
		button.addEventListener( 'click', () => {
			const folded = description.classList.toggle( 'is-folded' );
			button.setAttribute( 'aria-expanded', String( ! folded ) );
			button.textContent = folded ? options.i18n.more : options.i18n.less;
			if ( folded ) {
				description.scrollIntoView( { block: 'nearest' } );
			}
		} );
		description.append( button );
	}

	/* Description and reviews one after another: the tab links scroll to their part. */
	const tabs = document.querySelector( '.woocommerce-tabs ul.tabs' );
	if ( tabs && document.body.classList.contains( 'la-tabs-stacked' ) ) {
		const follow = new IntersectionObserver( ( entries ) => entries.forEach( ( entry ) => entry.isIntersecting && tabs.querySelectorAll( 'li' ).forEach( ( tab ) => tab.classList.toggle( 'active', tab.querySelector( 'a' )?.hash === `#${ entry.target.id }` ) ) ), { rootMargin: '-25% 0px -70% 0px' } );
		document.querySelectorAll( '.woocommerce-tabs .panel' ).forEach( ( panel ) => follow.observe( panel ) );
		tabs.addEventListener( 'click', ( event ) => {
			const link = event.target.closest( 'a' );
			if ( link ) {
				event.preventDefault();
				event.stopPropagation();
				document.querySelector( link.getAttribute( 'href' ) )?.scrollIntoView( { behavior: 'smooth' } );
			}
		}, true );
	}
} )();
