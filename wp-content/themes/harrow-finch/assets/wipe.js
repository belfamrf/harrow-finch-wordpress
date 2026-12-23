// Hero: covers the clean photo with a dusty copy and lets the visitor wipe it off.
( () => {
	const hero = document.querySelector( '.hero' );
	const photo = hero && hero.querySelector( '.photo' );
	const img = photo && photo.querySelector( 'img' );
	if ( ! img ) return;

	const still = matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	const canvas = document.createElement( 'canvas' );
	const ctx = canvas.getContext( '2d' );
	const blade = Object.assign( document.createElement( 'div' ), { className: 'blade' } );
	const hint = Object.assign( document.createElement( 'p' ), { className: 'wipe-hint', textContent: matchMedia( '(hover: hover)' ).matches ? 'Move across the photo to clean it' : 'Swipe sideways to clean the photo' } );
	canvas.setAttribute( 'aria-hidden', 'true' );
	blade.setAttribute( 'aria-hidden', 'true' );
	hint.setAttribute( 'aria-hidden', 'true' );

	const dust = new Image();
	let w = 0, h = 0, size = 0, pos = null, dir = { x: 1, y: 0 }, target = null, running = false, auto = true, wiped = 0;

	// Same crop as object-fit: cover; object-position: 42% 50%.
	function cover() {
		const r = hero.getBoundingClientRect(), d = Math.min( devicePixelRatio || 1, 1.5 );
		w = r.width; h = r.height;
		size = Math.max( 150, Math.min( 340, h * 0.36 ) );
		blade.style.setProperty( '--w', size + 'px' );
		canvas.width = w * d; canvas.height = h * d;
		ctx.setTransform( d, 0, 0, d, 0, 0 );
		const s = Math.max( w / dust.naturalWidth, h / dust.naturalHeight );
		const dw = dust.naturalWidth * s, dh = dust.naturalHeight * s;
		ctx.globalCompositeOperation = 'source-over';
		ctx.drawImage( dust, ( w - dw ) * 0.42, ( h - dh ) * 0.5, dw, dh );
		ctx.globalCompositeOperation = 'destination-out';
	}

	// Draws a flat blade from the last position to p, always at right angles to the movement.
	function wipe( p ) {
		if ( pos ) {
			const dx = p.x - pos.x, dy = p.y - pos.y, len = Math.hypot( dx, dy );
			if ( len < 0.5 ) return;
			const steps = Math.ceil( len / 5 );
			for ( let i = 1; i <= steps; i++ ) {
				const k = Math.min( 0.16, 5 / 34 );
				dir.x += ( dx / len - dir.x ) * k; dir.y += ( dy / len - dir.y ) * k;
				ctx.save();
				ctx.translate( pos.x + dx * i / steps, pos.y + dy * i / steps );
				ctx.rotate( Math.atan2( dir.y, dir.x ) );
				ctx.fillRect( -7, -size / 2, 14, size );
				ctx.restore();
			}
			wiped += len;
			if ( ! auto && wiped > 900 ) hint.classList.add( 'done' );
		}
		pos = p;
		blade.style.transform = `translate(${ p.x }px, ${ p.y }px) rotate(${ Math.atan2( dir.y, dir.x ) }rad)`;
	}

	// Opening pass: over the windows, around, and back over the sofa. The left and far right stay dusty.
	const path = ( t ) => {
		const r = h * 0.17, turn = 0.62;
		if ( t < turn ) return { x: w * ( -0.08 + 0.88 * t / turn ), y: h * 0.25 };
		if ( t < 0.8 ) { const a = ( t - turn ) / 0.18 * Math.PI; return { x: w * 0.8 + Math.sin( a ) * r, y: h * 0.25 + r - Math.cos( a ) * r }; }
		return { x: w * ( 0.8 - 0.32 * ( t - 0.8 ) / 0.2 ), y: h * 0.25 + 2 * r };
	};
	function intro() {
		pos = null; dir = { x: 1, y: 0 };
		if ( still ) { for ( let i = 0; i <= 200; i++ ) wipe( path( i / 200 ) ); auto = false; return; }
		blade.classList.add( 'on' );
		const start = performance.now() + 500;
		let done = 0;
		( function frame( now ) {
			if ( ! auto ) return;
			const t = Math.max( 0, Math.min( 1, ( now - start ) / 2200 ) );
			// Small steps keep the curve intact when the browser drops frames.
			const to = t < 0.5 ? 2 * t * t : 1 - 2 * ( 1 - t ) * ( 1 - t );
			for ( ; done <= to; done += 0.005 ) wipe( path( done ) );
			if ( t < 1 ) return requestAnimationFrame( frame );
			auto = false; pos = null; blade.classList.remove( 'on' );
		} )( performance.now() );
	}

	function follow() {
		if ( ! target ) { running = false; return; }
		if ( ! pos ) pos = { ...target };
		wipe( { x: pos.x + ( target.x - pos.x ) * 0.32, y: pos.y + ( target.y - pos.y ) * 0.32 } );
		requestAnimationFrame( follow );
	}
	function leave() { target = null; pos = null; blade.classList.remove( 'on' ); }

	hero.addEventListener( 'pointermove', ( e ) => {
		const r = hero.getBoundingClientRect();
		if ( auto ) { auto = false; pos = null; }
		if ( e.target.closest( 'a' ) ) return leave();
		target = { x: e.clientX - r.left, y: e.clientY - r.top };
		blade.classList.add( 'on' );
		if ( ! running ) { running = true; requestAnimationFrame( follow ); }
	} );
	hero.addEventListener( 'pointerleave', leave );
	hero.addEventListener( 'pointercancel', leave );

	dust.onload = () => {
		cover();
		photo.append( canvas );
		hero.append( blade, hint );
		intro();
		let last = w;
		addEventListener( 'resize', () => {
			// Phones fire resize when the address bar hides; only a new width needs a fresh photo.
			if ( Math.abs( hero.clientWidth - last ) < 2 ) return;
			last = hero.clientWidth; auto = false; cover(); pos = null; dir = { x: 1, y: 0 };
			for ( let i = 0; i <= 200; i++ ) wipe( path( i / 200 ) );
			pos = null;
		} );
	};
	dust.src = harrowFinch.dust;
} )();
