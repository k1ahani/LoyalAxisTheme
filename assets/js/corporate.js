/* Sections for company websites: picture comparison, tabs, filter, counting figures, moving logos,
   client comments, price switch and the line of the steps. Each works without this file as well. */
( () => {
	const { el } = window.loyalaxisUI || {};
	if ( ! el ) {
		return;
	}
	const still = matchMedia( '(prefers-reduced-motion:reduce)' );
	const editing = document.body.classList.contains( 'elementor-editor-active' );

	/* Calls back once, when half of a part (or as much as fits) is on the screen. */
	const seen = ( node, callback, threshold = .4 ) => new IntersectionObserver( ( [ entry ], observer ) => {
		if ( entry.isIntersecting ) {
			observer.disconnect();
			callback();
		}
	}, { threshold } ).observe( node );

	const compare = ( box ) => {
		const input = box.querySelector( 'input' );
		const start = Number( box.dataset.corpCompare );
		const set = ( value ) => box.style.setProperty( '--at', `${ value }%` );
		input.hidden = false;
		input.addEventListener( 'input', () => {
			box.classList.remove( 'c-moving' );
			set( input.value );
		} );
		if ( still.matches || editing ) {
			return;
		}
		// The first picture gives way to the second one, once.
		set( 100 );
		seen( box, () => setTimeout( () => {
			if ( box.classList.contains( 'is-used' ) ) {
				return;
			}
			box.classList.add( 'c-moving' );
			set( start );
			setTimeout( () => box.classList.remove( 'c-moving' ), 1600 );
		}, 500 ) );
		input.addEventListener( 'pointerdown', () => box.classList.add( 'is-used' ) );
	};

	const tabs = ( box ) => {
		const list = box.querySelector( '.corp-tabs' );
		const buttons = [ ...list.children ];
		const panels = [ ...box.querySelectorAll( '.corp-panel' ) ];
		const seconds = Number( box.dataset.corpTabs );
		let now = 0;
		const show = ( i, focus ) => {
			now = ( i + buttons.length ) % buttons.length;
			buttons.forEach( ( button, n ) => {
				button.setAttribute( 'aria-selected', String( n === now ) );
				button.tabIndex = n === now ? 0 : -1;
				panels[ n ].hidden = n !== now;
			} );
			const button = buttons[ now ];
			if ( focus ) {
				button.focus( { preventScroll: true } );
			}
			if ( list.scrollWidth > list.clientWidth ) {
				const a = button.getBoundingClientRect(), b = list.getBoundingClientRect();
				list.scrollBy( { left: a.left + a.width / 2 - b.left - b.width / 2, behavior: still.matches ? 'instant' : 'smooth' } );
			}
		};
		list.setAttribute( 'role', 'tablist' );
		list.hidden = false;
		buttons.forEach( ( button, i ) => {
			button.setAttribute( 'role', 'tab' );
			panels[ i ].setAttribute( 'role', 'tabpanel' );
			panels[ i ].setAttribute( 'aria-labelledby', button.id );
			button.addEventListener( 'click', () => {
				box.classList.remove( 'c-timed' );
				show( i );
			} );
		} );
		list.addEventListener( 'keydown', ( event ) => {
			const forward = getComputedStyle( list ).direction === 'rtl' ? -1 : 1;
			const step = { ArrowDown: 1, ArrowUp: -1, ArrowRight: forward, ArrowLeft: -forward }[ event.key ];
			const to = step ? now + step : { Home: 0, End: buttons.length - 1 }[ event.key ];
			if ( to !== undefined ) {
				event.preventDefault();
				box.classList.remove( 'c-timed' );
				show( to, true );
			}
		} );
		box.classList.add( 'is-ready' );
		show( 0 );
		if ( seconds >= 3 && ! still.matches && ! editing ) {
			box.style.setProperty( '--time', `${ seconds }s` );
			seen( box, () => box.classList.add( 'c-timed' ) );
			// The bar on the open tab is the clock: it stops while someone points at the tabs or uses them.
			list.addEventListener( 'animationend', ( event ) => event.animationName === 'corp-fill' && show( now + 1 ) );
		}
	};

	const filter = ( bar ) => {
		const list = bar.parentElement.querySelector( '.corp-projects' );
		const buttons = [ ...bar.children ];
		bar.hidden = false;
		bar.addEventListener( 'click', ( event ) => {
			const button = event.target.closest( 'button' );
			if ( ! button ) {
				return;
			}
			const group = button.dataset.group;
			const apply = () => {
				buttons.forEach( ( other ) => other.setAttribute( 'aria-pressed', String( other === button ) ) );
				list.classList.toggle( 'c-filtered', group !== undefined );
				[ ...list.children ].forEach( ( item ) => {
					item.hidden = group !== undefined && item.dataset.group !== group;
				} );
			};
			if ( document.startViewTransition && ! still.matches ) {
				document.startViewTransition( apply );
			} else {
				apply();
			}
		} );
	};

	const LATIN = { '۰': 0, '۱': 1, '۲': 2, '۳': 3, '۴': 4, '۵': 5, '۶': 6, '۷': 7, '۸': 8, '۹': 9, '٠': 0, '١': 1, '٢': 2, '٣': 3, '٤': 4, '٥': 5, '٦': 6, '٧': 7, '٨': 8, '٩': 9 };
	const count = ( list ) => {
		if ( still.matches || editing || list.getBoundingClientRect().top < innerHeight * .9 ) {
			return;
		}
		// Whole numbers only, in the way they were typed: digits, separators and leading zeros stay.
		const items = [ ...list.querySelectorAll( 'strong > span' ) ].map( ( node ) => {
			const text = node.textContent.trim();
			const zero = text.match( /[۰-۹]/ ) ? '۰' : text.match( /[٠-٩]/ ) ? '٠' : '0';
			const plain = text.replace( /[۰-۹٠-٩]/g, ( digit ) => LATIN[ digit ] );
			const mark = ( plain.match( /[,٬\u00a0 .]/ ) || [ '' ] )[ 0 ];
			return /^\d{1,3}([,٬\u00a0 .]\d{3})*$|^\d+$/.test( plain ) && Number( plain.replace( /\D/g, '' ) ) > 0 ? { node, text, zero, mark, length: mark ? 1 : plain.length, value: Number( plain.replace( /\D/g, '' ) ) } : null;
		} ).filter( Boolean );
		const write = ( { node, zero, mark, length, value }, part ) => {
			const plain = String( Math.round( value * part ) ).padStart( length, '0' ).replace( /\B(?=(\d{3})+(?!\d))/g, mark );
			node.textContent = plain.replace( /\d/g, ( digit ) => String.fromCharCode( zero.charCodeAt( 0 ) + Number( digit ) ) );
		};
		list.classList.add( 'c-waiting' );
		items.forEach( ( item ) => write( item, 0 ) );
		seen( list, () => {
			list.classList.remove( 'c-waiting' );
			let begin;
			const frame = ( time ) => {
				begin = begin || time;
				const part = Math.min( 1, ( time - begin ) / 1500 );
				items.forEach( ( item ) => part === 1 ? item.node.textContent = item.text : write( item, 1 - ( 1 - part ) ** 3 ) );
				if ( part < 1 ) {
					requestAnimationFrame( frame );
				}
			};
			requestAnimationFrame( frame );
		} );
	};

	const marquee = ( box ) => {
		const button = box.querySelector( '.corp-round' );
		if ( still.matches ) {
			return;
		}
		button.hidden = false;
		button.addEventListener( 'click', () => button.setAttribute( 'aria-pressed', String( box.classList.toggle( 'c-stopped' ) ) ) );
	};

	const quotes = ( box ) => {
		const figures = [ ...box.querySelectorAll( 'figure' ) ];
		const people = el( 'div', { className: 'corp-people' } );
		const show = ( now ) => figures.forEach( ( figure, i ) => {
			figure.hidden = i !== now;
			people.children[ i ].setAttribute( 'aria-pressed', String( i === now ) );
		} );
		figures.forEach( ( figure, i ) => {
			const button = el( 'button', { type: 'button' } );
			button.append( ...[ ...figure.querySelector( 'figcaption' ).children ].map( ( node ) => node.cloneNode( true ) ) );
			button.addEventListener( 'click', () => show( i ) );
			people.append( button );
		} );
		box.append( people );
		box.classList.add( 'is-ready' );
		show( 0 );
	};

	const plans = ( box ) => {
		const bar = box.querySelector( '.corp-switch' );
		const list = box.querySelector( ':scope > ul' );
		const show = ( second ) => {
			list.classList.toggle( 'is-first', ! second );
			list.classList.toggle( 'is-second', second );
			[ ...bar.children ].forEach( ( button, i ) => button.setAttribute( 'aria-pressed', String( second === ( i === 1 ) ) ) );
			// A plan without a second price keeps its only one, see [data-price].
		};
		bar.hidden = false;
		[ ...bar.children ].forEach( ( button, i ) => button.addEventListener( 'click', () => show( i === 1 ) ) );
		show( false );
	};

	const line = ( list ) => {
		if ( still.matches || editing ) {
			return;
		}
		const items = [ ...list.children ];
		let waiting = false;
		const draw = () => {
			waiting = false;
			const box = list.getBoundingClientRect();
			const wide = items.length > 1 && items[ 1 ].offsetTop === items[ 0 ].offsetTop;
			const way = wide ? innerHeight * .45 : box.height;
			const part = Math.min( 1, Math.max( 0, ( innerHeight * ( wide ? .85 : .7 ) - box.top ) / way ) );
			list.style.setProperty( '--draw', part );
			items.forEach( ( item, i ) => item.classList.toggle( 'c-ahead', part * ( items.length - 1 ) < i - .02 ) );
		};
		const later = () => {
			if ( ! waiting ) {
				waiting = true;
				requestAnimationFrame( draw );
			}
		};
		new IntersectionObserver( ( [ entry ] ) => {
			removeEventListener( 'scroll', later );
			if ( entry.isIntersecting ) {
				addEventListener( 'scroll', later, { passive: true } );
			}
			later();
		}, { rootMargin: '20% 0px' } ).observe( list );
	};

	const video = ( node ) => {
		if ( still.matches || navigator.connection?.saveData ) {
			return;
		}
		node.src = node.dataset.corpVideo;
		new IntersectionObserver( ( [ entry ] ) => entry.isIntersecting ? node.play().catch( () => {} ) : node.pause() ).observe( node );
	};

	const parts = { '[data-corp-compare]': compare, '[data-corp-tabs]': tabs, '[data-corp-filter]': filter, '[data-corp-count]': count, '[data-corp-marquee]': marquee, '[data-corp-quotes]': quotes, '[data-corp-plans]': plans, '[data-corp-line]': line, '[data-corp-video]': video };
	const start = ( root ) => Object.entries( parts ).forEach( ( [ selector, run ] ) => root.querySelectorAll( selector ).forEach( ( node ) => {
		if ( ! node.dataset.ready ) {
			node.dataset.ready = '1';
			run( node );
		}
	} ) );
	start( document );
	if ( window.jQuery ) {
		window.jQuery( window ).on( 'elementor/frontend/init', () => window.elementorFrontend.hooks.addAction( 'frontend/element_ready/global', ( scope ) => start( scope[ 0 ] ) ) );
	}
} )();
