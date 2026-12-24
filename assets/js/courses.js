/* Course pages and course sections: free lessons, chapters, page links, category buttons, copying the site address. */
( () => {
	const { el, icon } = window.loyalaxisUI || {};
	const { preview, nonce, i18n } = window.loyalaxisCourses || {};
	if ( ! el || ! i18n ) {
		return;
	}

	/* Free lessons */
	const show = async ( id ) => {
		const body = el( 'div', { className: 'la-lesson-body' }, el( 'p', { role: 'status' }, i18n.loading ) );
		const title = el( 'h2', { id: 'la-lesson-title' } );
		const dialog = el( 'dialog', { className: 'la-lesson-view', 'aria-labelledby': 'la-lesson-title' },
			el( 'div', { className: 'la-dialog-head' }, title, el( 'button', { type: 'button', className: 'la-act', 'data-la-close': '', 'aria-label': i18n.close, html: icon( '<path d="M6 6l12 12M18 6L6 18"/>' ) } ) ),
			body );
		dialog.addEventListener( 'click', ( event ) => event.target === dialog && dialog.close() );
		dialog.addEventListener( 'close', () => dialog.remove() );
		document.body.append( dialog );
		dialog.showModal();

		const say = ( text ) => body.replaceChildren( el( 'p', { role: 'alert' }, text ) );
		let lesson;
		try {
			const url = new URL( preview );
			url.searchParams.set( 'lesson', id );
			const answer = await fetch( url, { headers: nonce ? { 'X-WP-Nonce': nonce } : {} } );
			if ( ! answer.ok ) {
				throw new Error( answer.status );
			}
			lesson = await answer.json();
		} catch ( error ) {
			say( i18n.failed );
			return;
		}
		title.textContent = lesson.title;
		if ( lesson.type === 'text' ) {
			// The server has cleaned this HTML.
			body.replaceChildren( el( 'div', { className: 'la-lesson-text', html: lesson.html } ) );
		} else if ( lesson.type === 'pdf' ) {
			body.replaceChildren( el( 'p', {}, el( 'a', { className: 'la-btn', href: lesson.url, target: '_blank', rel: 'noopener' }, i18n.pdf ) ) );
		} else {
			const media = el( lesson.type === 'audio' ? 'audio' : 'video', { controls: true, autoplay: true, src: lesson.url, playsInline: true } );
			media.addEventListener( 'error', () => dialog.open && say( i18n.media ) );
			body.replaceChildren( media );
		}
	};
	document.addEventListener( 'click', ( event ) => {
		const lesson = event.target.closest( '[data-la-lesson]' );
		if ( lesson ) {
			show( lesson.dataset.laLesson );
		}
		const copy = event.target.closest( '[data-la-copy]' );
		if ( copy ) {
			const label = copy.querySelector( 'span' );
			const before = label.textContent;
			// Without permission, or on a site without HTTPS, the address stays visible to type.
			navigator.clipboard?.writeText( copy.dataset.laCopy ).then( () => {
				label.textContent = i18n.copied;
				setTimeout( () => {
					label.textContent = before;
				}, 2000 );
			} ).catch( () => {} );
		}
	} );

	/* Open or close all chapters */
	const all = document.querySelector( '[data-la-chapters]' );
	if ( all ) {
		const chapters = [ ...document.querySelectorAll( '.la-chapters details' ) ];
		const closed = () => chapters.some( ( chapter ) => ! chapter.open );
		const label = () => {
			all.textContent = closed() ? i18n.openAll : i18n.closeAll;
		};
		all.hidden = false;
		all.addEventListener( 'click', () => {
			const open = closed();
			chapters.forEach( ( chapter ) => {
				chapter.open = open;
			} );
		} );
		chapters.forEach( ( chapter ) => chapter.addEventListener( 'toggle', label ) );
		label();
	}

	/* A purchase card taller than the screen sticks at its lower edge, so all of it can be read. */
	const card = document.querySelector( '.la-course-card' );
	if ( card ) {
		const fit = () => {
			const top = ( document.querySelector( '.la-header.is-sticky' )?.offsetHeight || 0 ) + 16;
			card.style.setProperty( '--card-top', `${ Math.min( top, innerHeight - card.offsetHeight - 16 ) }px` );
		};
		new ResizeObserver( fit ).observe( card );
		addEventListener( 'resize', fit );
	}

	/* Mark the part of the page being read */
	const nav = document.querySelector( '.la-course-nav' );
	if ( nav ) {
		const links = new Map( [ ...nav.querySelectorAll( 'a' ) ].map( ( link ) => [ document.querySelector( link.hash ), link ] ) );
		links.forEach( ( link, part ) => {
			if ( ! part ) {
				link.remove();
			}
		} );
		const watch = new IntersectionObserver( ( entries ) => entries.forEach( ( entry ) => {
			if ( ! entry.isIntersecting ) {
				return;
			}
			links.forEach( ( link ) => link.removeAttribute( 'aria-current' ) );
			const now = links.get( entry.target );
			now.setAttribute( 'aria-current', 'true' );
			nav.scrollTo( { left: now.offsetLeft - ( nav.clientWidth - now.offsetWidth ) / 2, behavior: 'smooth' } );
		} ), { rootMargin: '-25% 0px -70% 0px' } );
		links.forEach( ( link, part ) => part && watch.observe( part ) );
	}

	/* Category buttons above course cards. Elementor adds sections after the page has loaded. */
	const filters = ( root ) => root.querySelectorAll( '[data-la-course-filter][hidden]' ).forEach( ( row ) => {
		const cards = [ ...row.parentElement.querySelectorAll( '[data-la-in]' ) ];
		row.hidden = false;
		row.addEventListener( 'click', ( event ) => {
			const button = event.target.closest( 'button' );
			if ( ! button ) {
				return;
			}
			row.querySelectorAll( 'button' ).forEach( ( other ) => other.setAttribute( 'aria-pressed', String( other === button ) ) );
			cards.forEach( ( item ) => {
				item.hidden = button.value !== '' && ! item.dataset.laIn.split( ' ' ).includes( button.value );
			} );
		} );
	} );
	filters( document );
	addEventListener( 'elementor/frontend/init', () => window.elementorFrontend?.hooks.addAction( 'frontend/element_ready/loyalaxis-courses.default', ( node ) => filters( node[ 0 ] ) ) );
} )();
