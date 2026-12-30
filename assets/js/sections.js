/* Sliders and rows (buttons, dots, dragging, autoplay), sections that fade in, maps on request. */
( () => {
	const { el, icon } = window.loyalaxisUI || {};
	const text = window.loyalaxis?.i18n;
	if ( ! el || ! text ) {
		return;
	}
	const still = matchMedia( '(prefers-reduced-motion:reduce)' );
	const editing = document.body.classList.contains( 'elementor-editor-active' );
	const digits = new Intl.NumberFormat( document.documentElement.lang || undefined, { useGrouping: false } );
	const arrow = icon( '<path d="M9 6l6 6-6 6"/>', 22 );

	const slider = ( track ) => {
		const items = [ ...track.children ];
		const hero = track.matches( '.la-hero-track' );
		if ( track.closest( '.la-slider' ) || items.length < 2 || ( hero && ! track.closest( '.is-slides' ) ) ) {
			return;
		}
		const box = el( 'div', { className: `la-slider ${ hero ? 'is-hero' : 'is-row' }` } );
		track.before( box );
		box.append( track );

		const middle = ( node ) => {
			const rect = node.getBoundingClientRect();
			return rect.left + rect.width / 2;
		};
		const forward = () => getComputedStyle( track ).direction === 'rtl' ? -1 : 1;
		const room = () => track.scrollWidth - track.clientWidth;
		const at = () => items.reduce( ( best, item, i ) => Math.abs( middle( item ) - middle( track ) ) < Math.abs( middle( items[ best ] ) - middle( track ) ) ? i : best, 0 );
		const move = ( left ) => track.scrollBy( { left, behavior: still.matches ? 'instant' : 'smooth' } );
		const show = ( i ) => move( middle( items[ ( i + items.length ) % items.length ] ) - middle( track ) );
		const step = ( direction ) => hero ? show( at() + direction ) : move( direction * forward() * track.clientWidth * .8 );

		const button = ( direction, label ) => {
			const node = el( 'button', { type: 'button', className: `la-pager ${ direction > 0 ? 'is-next' : 'is-prev' }`, 'aria-label': label, html: arrow } );
			node.addEventListener( 'click', () => step( direction ) );
			return node;
		};
		const prev = button( -1, text.prev );
		const next = button( 1, text.next );
		box.append( prev, next );

		let dots = [];
		if ( hero ) {
			dots = items.map( ( item, i ) => {
				const dot = el( 'button', { type: 'button', 'aria-label': text.slide.replace( '%s', digits.format( i + 1 ) ) } );
				dot.addEventListener( 'click', () => show( i ) );
				return dot;
			} );
			box.append( el( 'div', { className: 'la-dots' }, ...dots ) );
		}

		let frame;
		const mark = () => {
			frame = null;
			const place = Math.abs( track.scrollLeft );
			box.classList.toggle( 'is-short', room() < 8 );
			if ( hero ) {
				const now = at();
				dots.forEach( ( dot, i ) => dot.setAttribute( 'aria-current', String( i === now ) ) );
				items.forEach( ( item, i ) => item.classList.toggle( 'is-now', i === now ) );
			} else {
				prev.disabled = place < 4;
				next.disabled = place > room() - 4;
			}
		};
		const later = () => {
			frame = frame || requestAnimationFrame( mark );
		};
		track.addEventListener( 'scroll', later, { passive: true } );
		new ResizeObserver( later ).observe( track );
		mark();

		if ( hero ) {
			track.addEventListener( 'keydown', ( event ) => {
				const direction = { ArrowLeft: -1, ArrowRight: 1 }[ event.key ];
				if ( direction && event.target === track ) {
					event.preventDefault();
					step( direction * forward() );
				}
			} );
		}

		/* A mouse cannot swipe, so it drags the row. Touch keeps the browser's own scrolling. */
		let from = null;
		let dragged = false;
		track.addEventListener( 'pointerdown', ( event ) => {
			dragged = false;
			if ( event.pointerType === 'mouse' && event.button === 0 && ! event.target.closest( 'input, select, textarea, button' ) ) {
				from = { x: event.clientX, left: track.scrollLeft };
			}
		} );
		addEventListener( 'pointermove', ( event ) => {
			if ( ! from ) {
				return;
			}
			const distance = event.clientX - from.x;
			if ( ! dragged && Math.abs( distance ) > 6 ) {
				dragged = true;
				track.classList.add( 'is-dragged' );
			}
			if ( dragged ) {
				track.scrollLeft = from.left - distance;
			}
		} );
		const drop = ( event ) => {
			if ( ! from ) {
				return;
			}
			const distance = event.clientX - from.x;
			const start = from.left;
			from = null;
			if ( ! dragged ) {
				return;
			}
			if ( hero ) {
				// A short pull is enough to turn the slide.
				const near = at();
				track.scrollLeft = start;
				const begin = at();
				track.scrollLeft = start - distance;
				show( near !== begin || Math.abs( distance ) < 50 ? near : Math.min( items.length - 1, Math.max( 0, begin - Math.sign( distance ) * forward() ) ) );
			}
			setTimeout( () => track.classList.remove( 'is-dragged' ), hero ? 450 : 0 );
		};
		addEventListener( 'pointerup', drop );
		addEventListener( 'pointercancel', drop );
		track.addEventListener( 'dragstart', ( event ) => event.preventDefault() );
		track.addEventListener( 'click', ( event ) => {
			if ( dragged ) {
				event.preventDefault();
				event.stopPropagation();
				dragged = false;
			}
		}, true );

		/* Autoplay waits while someone reads, points at or uses the slides. */
		const seconds = Number( track.dataset.laAutoplay || 0 );
		if ( ! hero || seconds < 2 || still.matches || editing ) {
			return;
		}
		let stopped = false;
		let visible = false;
		const pause = el( 'button', { type: 'button', className: 'la-pause' } );
		const label = () => {
			pause.innerHTML = icon( stopped ? '<path d="M8 5.5v13l10-6.5z"/>' : '<path d="M9 6v12M15 6v12"/>', 18 );
			pause.setAttribute( 'aria-label', stopped ? text.play : text.pause );
			box.classList.toggle( 'is-stopped', stopped );
		};
		pause.addEventListener( 'click', () => {
			stopped = ! stopped;
			label();
		} );
		label();
		box.querySelector( '.la-dots' ).append( pause );
		new IntersectionObserver( ( [ entry ] ) => {
			visible = entry.isIntersecting;
		}, { threshold: .5 } ).observe( box );
		let waited = 0;
		track.addEventListener( 'scroll', () => {
			waited = 0;
		}, { passive: true } );
		setInterval( () => {
			waited += .5;
			if ( stopped || ! visible || document.hidden || from || box.matches( ':hover' ) || box.contains( document.activeElement ) || document.querySelector( 'dialog[open]' ) ) {
				waited = 0;
			} else if ( waited >= seconds ) {
				waited = 0;
				step( 1 );
			}
		}, 500 );
	};

	/* Only parts below the visible area are hidden first, so nothing on the screen disappears. */
	const shown = still.matches || editing || ! window.IntersectionObserver ? null : new IntersectionObserver( ( entries ) => entries.forEach( ( entry ) => {
		if ( entry.isIntersecting ) {
			entry.target.classList.add( 'is-shown' );
			shown.unobserve( entry.target );
			setTimeout( () => entry.target.classList.remove( 'la-reveal', 'is-shown' ), 1200 );
		}
	} ), { rootMargin: '0px 0px -6% 0px' } );
	const reveal = ( root ) => shown && root.querySelectorAll( '.la-sec > .la-container > *, [data-la-steps] > *' ).forEach( ( node ) => {
		if ( node.classList.contains( 'la-reveal' ) || node.querySelector( '[data-la-steps]' ) || node.getBoundingClientRect().top < innerHeight ) {
			return;
		}
		if ( node.parentElement.matches( '[data-la-steps]' ) ) {
			node.style.setProperty( '--wait', `${ ( [ ...node.parentElement.children ].indexOf( node ) % 6 ) * 70 }ms` );
		}
		node.classList.add( 'la-reveal' );
		shown.observe( node );
	} );

	/* Legal pages: marks the part being read in the table of contents. */
	const contents = ( nav ) => {
		const links = [ ...nav.querySelectorAll( 'a[href^="#"]' ) ];
		const parts = links.map( ( link ) => document.getElementById( link.hash.slice( 1 ) ) );
		if ( nav.dataset.ready || parts.includes( null ) ) {
			return;
		}
		nav.dataset.ready = '1';
		let now = -1, waiting = false;
		const mark = () => {
			waiting = false;
			const line = innerHeight * 0.35;
			const end = scrollY + innerHeight >= document.documentElement.scrollHeight - 4;
			const next = end ? parts.length - 1 : Math.max( 0, parts.findLastIndex( ( part ) => part.getBoundingClientRect().top <= line ) );
			if ( next === now ) {
				return;
			}
			links[ now ]?.removeAttribute( 'aria-current' );
			links[ now = next ].setAttribute( 'aria-current', 'true' );
			const row = links[ now ].closest( 'ol' );
			if ( row.scrollWidth > row.clientWidth ) {
				const a = links[ now ].getBoundingClientRect(), b = row.getBoundingClientRect();
				row.scrollBy( { left: a.left + a.width / 2 - b.left - b.width / 2, behavior: still.matches ? 'instant' : 'smooth' } );
			}
		};
		addEventListener( 'scroll', () => {
			if ( ! waiting ) {
				waiting = true;
				requestAnimationFrame( mark );
			}
		}, { passive: true } );
		mark();
	};
	const unfold = () => {
		const part = location.hash.length > 1 && document.getElementById( decodeURIComponent( location.hash.slice( 1 ) ) );
		if ( part && part.matches( '.la-policy details' ) ) {
			part.open = true;
		}
	};
	addEventListener( 'hashchange', unfold );
	unfold();

	/* Dispatch hours: marks the current round in the shop's own time, whatever the visitor's clock shows. */
	const rounds = ( box ) => {
		if ( box.dataset.ready ) {
			return;
		}
		box.dataset.ready = '1';
		const list = JSON.parse( box.dataset.laRounds );
		const rows = box.querySelectorAll( 'li' );
		const line = box.querySelector( '.la-rounds-now' );
		const tick = () => {
			const now = ( ( Date.now() / 60000 + Number( box.dataset.offset ) ) % 1440 + 1440 ) % 1440;
			list.forEach( ( [ from, to ], i ) => {
				rows[ i ].classList.toggle( 'is-now', now >= from && now < to );
				rows[ i ].style.setProperty( '--part', Math.min( 1, Math.max( 0, ( now - from ) / ( to - from ) ) ) * 100 + '%' );
			} );
			const current = list.findIndex( ( [ from, to ] ) => now >= from && now < to );
			const later = list.findIndex( ( [ from ] ) => from > now );
			const [ text, i ] = current >= 0 ? [ box.dataset.now, current ] : later >= 0 ? [ box.dataset.next, later ] : [ box.dataset.tomorrow, 0 ];
			line.textContent = text.replace( '%s', rows[ i ].textContent.trim() );
			line.hidden = false;
		};
		tick();
		setInterval( tick, 60000 );
	};

	const start = ( root ) => {
		root.querySelectorAll( '.la-hero-track, .la-rail' ).forEach( slider );
		root.querySelectorAll( '[data-la-contents]' ).forEach( contents );
		root.querySelectorAll( '[data-la-print]' ).forEach( ( button ) => {
			button.hidden = false;
		} );
		root.querySelectorAll( '[data-la-rounds]' ).forEach( rounds );
		reveal( root );
	};
	start( document );
	document.addEventListener( 'la:list', () => start( document ) );
	if ( window.jQuery ) {
		window.jQuery( window ).on( 'elementor/frontend/init', () => window.elementorFrontend.hooks.addAction( 'frontend/element_ready/global', ( scope ) => start( scope[ 0 ] ) ) );
	}

	document.addEventListener( 'click', ( event ) => {
		if ( event.target.closest( '[data-la-print]' ) ) {
			document.querySelectorAll( '.la-policy details' ).forEach( ( part ) => {
				part.open = true;
			} );
			print();
		}
	} );

	/* A map loads from another website, so it waits until the visitor asks for it. */
	document.addEventListener( 'click', ( event ) => {
		const button = event.target.closest( '[data-la-map]' );
		if ( button ) {
			button.replaceWith( el( 'iframe', { src: button.dataset.laMap, title: button.dataset.title, loading: 'lazy', allowFullscreen: true, referrerPolicy: 'no-referrer-when-downgrade' } ) );
		}
	} );
} )();
