// Keeps the price in step with the chosen clean and home size. Without JavaScript the form still leads to the quote page.
document.querySelectorAll( '.hf-est' ).forEach( ( form ) => {
	const out = ( name ) => form.querySelector( `[data-out="${ name }"]` );
	const plural = ( n, word ) => `${ n } ${ word }${ n === 1 ? '' : 's' }`;
	const count = ( input ) => Math.min( +input.max, Math.max( +input.min, Math.round( +input.value ) || +input.min ) );

	function update() {
		const clean = form.querySelector( '[name="clean"]:checked' );
		const beds = count( form.elements.beds ), baths = count( form.elements.baths );
		// Same sum as hf_estimate() in PHP.
		const total = Math.round( clean.dataset.base * ( 1 + 0.2 * Math.max( 0, beds - 2 ) + 0.2 * Math.max( 0, baths - 1 ) ) / 5 ) * 5;
		out( 'total' ).textContent = '$' + total.toLocaleString( 'en-US' );
		out( 'what' ).textContent = `${ clean.dataset.name }, ${ plural( beds, 'bedroom' ) }, ${ plural( baths, 'bathroom' ) }`;
		out( 'desc' ).textContent = clean.dataset.desc;
		out( 'link' ).href = clean.dataset.url;
	}
	form.addEventListener( 'click', ( e ) => {
		const step = e.target.dataset.step;
		if ( ! step ) return;
		const input = e.target.parentElement.querySelector( 'input' );
		input.value = count( input ) + +step;
		input.value = count( input );
		update();
	} );
	form.addEventListener( 'input', update );
	form.addEventListener( 'change', ( e ) => { if ( e.target.type === 'number' ) { e.target.value = count( e.target ); update(); } } );
	form.classList.add( 'live' );
	update();
} );
