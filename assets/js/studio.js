/* Creative sections: pictures that tilt, the 3D ring, the light, the gallery, the stacked cards, the
   moving words and the 3D object. The object is drawn with WebGL here, without a library. */
( () => {
	const still = matchMedia( '(prefers-reduced-motion:reduce)' );
	const editing = document.body.classList.contains( 'elementor-editor-active' );
	const mouse = matchMedia( '(hover:hover) and (pointer:fine)' );

	/* Runs a frame loop only while the part is on the screen. */
	const loop = ( node, frame ) => {
		let id = 0;
		const run = ( time ) => {
			frame( time );
			id = requestAnimationFrame( run );
		};
		new IntersectionObserver( ( [ entry ] ) => {
			cancelAnimationFrame( id );
			if ( entry.isIntersecting ) {
				id = requestAnimationFrame( run );
			}
		} ).observe( node );
	};

	/* Calls back on scrolling, once per frame and only while the part is near the screen. */
	const scrolling = ( node, callback ) => {
		let waiting = false;
		const later = () => {
			if ( ! waiting ) {
				waiting = true;
				requestAnimationFrame( () => {
					waiting = false;
					callback();
				} );
			}
		};
		new IntersectionObserver( ( [ entry ] ) => {
			removeEventListener( 'scroll', later );
			if ( entry.isIntersecting ) {
				addEventListener( 'scroll', later, { passive: true } );
			}
			later();
		}, { rootMargin: '20% 0px' } ).observe( node );
	};

	/* Turns with the pointer or a finger that moves sideways. */
	const drag = ( node, turn ) => {
		let last = null;
		node.addEventListener( 'pointerdown', ( event ) => {
			last = [ event.clientX, event.clientY ];
			node.setPointerCapture( event.pointerId );
		} );
		node.addEventListener( 'pointermove', ( event ) => {
			if ( last ) {
				turn( event.clientX - last[ 0 ], event.clientY - last[ 1 ] );
				last = [ event.clientX, event.clientY ];
			}
		} );
		[ 'pointerup', 'pointercancel' ].forEach( ( name ) => node.addEventListener( name, () => {
			last = null;
		} ) );
		return () => last !== null;
	};

	const tilt = ( box ) => {
		if ( still.matches || ! mouse.matches ) {
			return;
		}
		const section = box.closest( '.la-sec' );
		section.addEventListener( 'pointermove', ( event ) => {
			const area = section.getBoundingClientRect();
			box.style.setProperty( '--rx', ( ( event.clientX - area.left ) / area.width - .5 ).toFixed( 3 ) );
			box.style.setProperty( '--ry', ( ( event.clientY - area.top ) / area.height - .5 ).toFixed( 3 ) );
		} );
		section.addEventListener( 'pointerleave', () => {
			box.style.removeProperty( '--rx' );
			box.style.removeProperty( '--ry' );
		} );
	};

	const ring = ( box ) => {
		let angle = 0;
		let last = 0;
		const set = () => box.style.setProperty( '--turn', `${ angle.toFixed( 2 ) }deg` );
		const held = drag( box, ( x ) => {
			angle += x * .25;
			set();
		} );
		if ( still.matches ) {
			return;
		}
		loop( box, ( time ) => {
			const step = Math.min( 50, time - last );
			last = time;
			if ( ! held() ) {
				angle -= step * .009;
				set();
			}
		} );
	};

	const light = ( box ) => {
		if ( still.matches || ! mouse.matches ) {
			return;
		}
		const image = box.querySelector( 'img' );
		const lit = image.cloneNode();
		lit.className = 'fx-lit';
		lit.alt = '';
		box.append( lit );
		box.classList.add( 'is-live' );
		box.closest( '.la-sec' ).addEventListener( 'pointermove', ( event ) => {
			const area = box.getBoundingClientRect();
			box.style.setProperty( '--x', `${ event.clientX - area.left }px` );
			box.style.setProperty( '--y', `${ event.clientY - area.top }px` );
		} );
	};

	const flow = ( box ) => {
		const list = box.querySelector( 'ul' );
		const items = [ ...list.children ];
		const nav = box.querySelector( '.fx-flow-nav' );
		const middle = ( node ) => {
			const area = node.getBoundingClientRect();
			return area.left + area.width / 2;
		};
		const offsets = () => items.map( ( item ) => item.offsetLeft + item.offsetWidth / 2 - list.scrollLeft - list.clientWidth / 2 );
		let waiting = false;
		const place = () => {
			waiting = false;
			offsets().forEach( ( offset, i ) => items[ i ].style.setProperty( '--off', Math.max( -1, Math.min( 1, offset / ( items[ i ].offsetWidth * 1.4 ) ) ).toFixed( 3 ) ) );
		};
		const go = ( item ) => list.scrollBy( { left: middle( item ) - middle( list ), behavior: still.matches ? 'auto' : 'smooth' } );
		const current = () => {
			const far = offsets().map( Math.abs );
			return far.indexOf( Math.min( ...far ) );
		};
		if ( ! still.matches ) {
			list.addEventListener( 'scroll', () => {
				if ( ! waiting ) {
					waiting = true;
					requestAnimationFrame( place );
				}
			}, { passive: true } );
			new ResizeObserver( place ).observe( list );
		}
		nav.hidden = items.length < 2;
		nav.addEventListener( 'click', ( event ) => {
			const button = event.target.closest( 'button' );
			if ( button ) {
				go( items[ ( current() + Number( button.dataset.step ) + items.length ) % items.length ] );
			}
		} );
		// Begins at the second picture, so there is one on each side.
		if ( items.length > 2 ) {
			list.scrollLeft += items[ 1 ].offsetLeft - items[ 0 ].offsetLeft;
		}
		place();
	};

	const stack = ( list ) => {
		if ( still.matches || editing ) {
			return;
		}
		const items = [ ...list.children ];
		scrolling( list, () => items.forEach( ( item, i ) => {
			const next = items[ i + 1 ];
			if ( ! next ) {
				return;
			}
			const height = item.offsetHeight;
			const covered = Math.min( 1, Math.max( 0, ( item.getBoundingClientRect().top + height - next.getBoundingClientRect().top ) / height ) );
			item.style.setProperty( '--scale', ( 1 - covered * .06 ).toFixed( 4 ) );
		} ) );
	};

	const marquee = ( box ) => {
		if ( still.matches ) {
			return;
		}
		const width = box.firstElementChild.offsetWidth;
		scrolling( box, () => box.style.setProperty( '--move', ( ( innerHeight - box.getBoundingClientRect().top ) * .55 % width ).toFixed( 1 ) ) );
	};

	/* The 3D object */

	const VERTEX = `#version 300 es
	in vec3 point; in vec3 normal; in float part;
	uniform mat3 turn; uniform float time, soft, aspect; out vec3 n; out vec3 p;
	float wave( vec3 q ) { return .16 * sin( q.x * 2.6 + time ) + .13 * sin( q.y * 3.1 + time * 1.3 ) + .11 * sin( q.z * 3.7 - time * .8 ); }
	mat3 spin( float a, float b ) { float c = cos( a ), s = sin( a ), d = cos( b ), t = sin( b ); return mat3( c, 0, -s, 0, 1, 0, s, 0, c ) * mat3( 1, 0, 0, 0, d, t, 0, -t, d ); }
	void main() {
		vec3 q = point, m = normal;
		if ( soft > 0. ) {
			vec3 a = normalize( cross( m, vec3( .3, 1., .2 ) ) ), b = cross( m, a );
			vec3 u = normalize( q + a * .02 ), v = normalize( q + b * .02 );
			q *= 1. + wave( q ); u *= 1. + wave( u ); v *= 1. + wave( v );
			m = normalize( cross( u - q, v - q ) ); m *= sign( dot( m, point ) );
		}
		if ( part > 0. ) { mat3 r = spin( time * ( .3 + part * .22 ), time * ( .5 - part * .17 ) + part ); q = r * q; m = r * m; }
		p = turn * q; n = turn * m;
		float depth = 4.4 - p.z;
		gl_Position = vec4( p.xy * 2.5 / vec2( max( aspect, 1. ), max( 1. / aspect, 1. ) ), ( depth - 3. ) * .5 * depth, depth );
	}`;
	const FRAGMENT = `#version 300 es
	precision highp float; in vec3 n; in vec3 p; uniform vec3 one, two; uniform float flat_; out vec4 color;
	void main() {
		vec3 m = normalize( flat_ > 0. ? cross( dFdx( p ), dFdy( p ) ) : n ), eye = normalize( vec3( 0, 0, 4.4 ) - p );
		if ( dot( m, eye ) < 0. ) m = -m;
		vec3 key = normalize( vec3( -.5, .8, .7 ) );
		float lit = max( dot( m, key ), 0. ), edge = pow( 1. - max( dot( m, eye ), 0. ), 2.6 );
		float shine = pow( max( dot( m, normalize( key + eye ) ), 0. ), 70. ), low = max( dot( m, normalize( vec3( .7, -.6, .4 ) ) ), 0. );
		vec3 base = one * ( .3 + .8 * lit ) + two * low * .55;
		color = vec4( base + mix( two, vec3( 1 ), .45 ) * edge * .7 + shine * .75, 1 );
	}`;

	/* A grid of points on a closed surface, as triangles. */
	const surface = ( across, along, at, part = 0 ) => {
		const out = [];
		const corner = ( i, j ) => {
			const [ point, normal ] = at( i / across, j / along );
			return [ ...point, ...normal, part ];
		};
		for ( let i = 0; i < across; i++ ) {
			for ( let j = 0; j < along; j++ ) {
				const [ a, b, c, d ] = [ corner( i, j ), corner( i + 1, j ), corner( i + 1, j + 1 ), corner( i, j + 1 ) ];
				out.push( ...a, ...b, ...c, ...a, ...c, ...d );
			}
		}
		return out;
	};
	const cross = ( a, b ) => [ a[ 1 ] * b[ 2 ] - a[ 2 ] * b[ 1 ], a[ 2 ] * b[ 0 ] - a[ 0 ] * b[ 2 ], a[ 0 ] * b[ 1 ] - a[ 1 ] * b[ 0 ] ];
	const unit = ( a ) => {
		const size = Math.hypot( ...a );
		return a.map( ( value ) => value / size );
	};
	const FULL = Math.PI * 2;
	const tube = ( path, radius ) => ( u, v ) => {
		const here = path( u * FULL );
		const next = path( u * FULL + .01 );
		const way = unit( next.map( ( value, i ) => value - here[ i ] ) );
		const side = unit( cross( way, next.map( ( value, i ) => value + here[ i ] ) ) );
		const up = cross( side, way );
		const normal = side.map( ( value, i ) => value * Math.cos( v * FULL ) + up[ i ] * Math.sin( v * FULL ) );
		return [ here.map( ( value, i ) => value + normal[ i ] * radius ), normal ];
	};
	const SHAPES = {
		knot: () => surface( 260, 26, tube( ( t ) => [ ( 2 + Math.cos( 3 * t ) ) * Math.cos( 2 * t ) * .4, ( 2 + Math.cos( 3 * t ) ) * Math.sin( 2 * t ) * .4, Math.sin( 3 * t ) * .46 ], .23 ) ),
		ring: () => [ [ 1.32, .085 ], [ 1.02, .105 ], [ .7, .13 ] ].flatMap( ( [ size, radius ], i ) => surface( 110, 22, tube( ( t ) => [ Math.cos( t ) * size, Math.sin( t ) * size, .001 * Math.sin( 2 * t ) ], radius ), i + 1 ) ),
		blob: () => surface( 120, 70, ( u, v ) => {
			const point = [ Math.cos( u * FULL ) * Math.sin( v * Math.PI ), Math.cos( v * Math.PI ), Math.sin( u * FULL ) * Math.sin( v * Math.PI ) ];
			return [ point, point ];
		} ),
		crystal: () => {
			const layers = [ [ 1.45, 0 ], [ .72, .82 ], [ .1, 1.08 ], [ -.62, .78 ], [ -1.4, 0 ] ];
			return surface( 7, layers.length - 1, ( u, v ) => {
				const step = Math.round( v * ( layers.length - 1 ) );
				const [ height, size ] = layers[ step ];
				const angle = ( u + ( step % 2 ) / 14 ) * FULL;
				return [ [ Math.cos( angle ) * size, height, Math.sin( angle ) * size ], [ 0, 1, 0 ] ];
			} );
		},
	};

	const scene = ( canvas ) => {
		const box = canvas.parentElement;
		const shape = canvas.dataset.fxScene;
		const gl = canvas.getContext( 'webgl2', { alpha: true, antialias: true, powerPreference: 'low-power' } );
		if ( ! gl ) {
			return;
		}
		const program = gl.createProgram();
		[ [ gl.VERTEX_SHADER, VERTEX ], [ gl.FRAGMENT_SHADER, FRAGMENT ] ].forEach( ( [ type, source ] ) => {
			const shader = gl.createShader( type );
			gl.shaderSource( shader, source );
			gl.compileShader( shader );
			gl.attachShader( program, shader );
		} );
		gl.linkProgram( program );
		if ( ! gl.getProgramParameter( program, gl.LINK_STATUS ) ) {
			return;
		}
		gl.useProgram( program );
		const data = new Float32Array( SHAPES[ shape ]() );
		gl.bindBuffer( gl.ARRAY_BUFFER, gl.createBuffer() );
		gl.bufferData( gl.ARRAY_BUFFER, data, gl.STATIC_DRAW );
		[ [ 'point', 3, 0 ], [ 'normal', 3, 12 ], [ 'part', 1, 24 ] ].forEach( ( [ name, size, offset ] ) => {
			const at = gl.getAttribLocation( program, name );
			if ( at >= 0 ) {
				gl.enableVertexAttribArray( at );
				gl.vertexAttribPointer( at, size, gl.FLOAT, false, 28, offset );
			}
		} );
		const uniform = ( name ) => gl.getUniformLocation( program, name );
		const at = { turn: uniform( 'turn' ), time: uniform( 'time' ), aspect: uniform( 'aspect' ), one: uniform( 'one' ), two: uniform( 'two' ) };
		gl.uniform1f( uniform( 'soft' ), shape === 'blob' ? 1 : 0 );
		gl.uniform1f( uniform( 'flat_' ), shape === 'crystal' ? 1 : 0 );
		gl.enable( gl.DEPTH_TEST );

		// Any CSS color as numbers: a canvas converts it.
		const pen = document.createElement( 'canvas' ).getContext( '2d', { willReadFrequently: true } );
		const probe = box.appendChild( document.createElement( 'i' ) );
		probe.hidden = true;
		const read = ( name ) => {
			probe.style.color = `var(${ name })`;
			pen.fillStyle = getComputedStyle( probe ).color;
			pen.fillRect( 0, 0, 1, 1 );
			return [ ...pen.getImageData( 0, 0, 1, 1 ).data ].slice( 0, 3 ).map( ( value ) => value / 255 );
		};
		let x = .5;
		let y = .35;
		let time = 0;
		const draw = () => {
			const [ a, b, c, d ] = [ Math.cos( y ), Math.sin( y ), Math.cos( x ), Math.sin( x ) ];
			gl.uniformMatrix3fv( at.turn, false, [ c, b * d, -a * d, 0, a, b, d, -b * c, a * c ] );
			gl.uniform1f( at.time, time );
			gl.clear( gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT );
			gl.drawArrays( gl.TRIANGLES, 0, data.length / 7 );
		};
		const paint = () => {
			gl.uniform3fv( at.one, read( '--fx-color' ) );
			gl.uniform3fv( at.two, read( '--fx-second' ) );
			draw();
		};
		new ResizeObserver( () => {
			const scale = Math.min( 2, devicePixelRatio || 1 );
			canvas.width = Math.max( 1, Math.round( canvas.clientWidth * scale ) );
			canvas.height = Math.max( 1, Math.round( canvas.clientHeight * scale ) );
			gl.viewport( 0, 0, canvas.width, canvas.height );
			gl.uniform1f( at.aspect, canvas.width / canvas.height );
			draw();
		} ).observe( canvas );
		new MutationObserver( paint ).observe( document.documentElement, { attributeFilter: [ 'data-la-scheme' ] } );
		matchMedia( '(prefers-color-scheme:dark)' ).addEventListener( 'change', paint );
		canvas.addEventListener( 'webglcontextlost', () => box.classList.remove( 'is-live' ) );
		const held = drag( canvas, ( right, down ) => {
			x += right * .008;
			y = Math.max( -1.3, Math.min( 1.3, y + down * .008 ) );
			draw();
		} );
		paint();
		box.classList.add( 'is-live' );
		if ( still.matches ) {
			return;
		}
		let last = 0;
		loop( canvas, ( now ) => {
			const step = Math.min( 50, now - last ) / 1000;
			last = now;
			time += step;
			x += held() ? 0 : step * .32;
			draw();
		} );
	};

	const parts = { '[data-fx-tilt]': tilt, '[data-fx-ring]': ring, '[data-fx-light]': light, '[data-fx-flow]': flow, '[data-fx-stack]': stack, '[data-fx-marquee]': marquee, '[data-fx-scene]': scene };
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
