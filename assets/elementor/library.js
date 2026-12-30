/* The tab "LoyalAxis sections" in Elementor's template library. The sections come from
   inc/Elementor/LibrarySource.php. */
( () => {
	const { source, type, title, all } = window.loyalaxisLibrary;

	// Elementor names the empty choice only for its own library.
	const nameEmptyChoice = () => {
		const empty = document.querySelector( '#elementor-template-library-filter-subtype option:first-child' );
		if ( empty && window.elementor.templates.getFilter( 'source' ) === source ) {
			empty.textContent = all;
		}
	};

	window.addEventListener( 'elementor/init', () => {
		const { hooks } = window.elementor;
		// The same cards as Elementor's own blocks: picture, preview, category filter and search.
		// Elementor asks for an account before it inserts one of its own, so not while a section is inserted.
		let inserting = false;
		document.addEventListener( 'click', ( event ) => {
			if ( event.target.closest( '.elementor-template-library-template-insert' ) ) {
				inserting = true;
				setTimeout( () => {
					inserting = false;
				} );
			}
		}, true );
		hooks.addFilter( 'templates/source/is-remote', ( remote, active ) => remote || ( active === source && ! inserting ) );
		hooks.addFilter( 'elementor/editor/template-library/template/classes', ( classes, view ) => {
			if ( view.model.get( 'source' ) !== source ) {
				return classes;
			}
			setTimeout( nameEmptyChoice );
			return classes.replace( ' elementor-template-library-pro-template', '' ) + ' elementor-template-library-template-remote elementor-template-library-template-block';
		} );
		hooks.addFilter( 'elementor/editor/template-library/template/action-button', ( id, data ) => ( data.source === source ? '#tmpl-elementor-template-library-insert-button' : id ) );
		window.elementor.once( 'document:loaded', () => {
			const library = window.$e.components.get( 'library' );
			if ( ! library.hasTab( 'templates/loyalaxis' ) ) {
				library.addTab( 'templates/loyalaxis', { title, filter: { source, type } }, 0 );
			}
		} );
	} );
} )();
