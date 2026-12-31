/** Moves the dividing line. The range input gives keyboard and touch control for free. */
document.querySelectorAll( '.khor-compare-range' ).forEach( ( range ) => {
	const figure = range.previousElementSibling;
	range.hidden = false;
	range.addEventListener( 'input', () => figure.style.setProperty( '--khor-split', `${ range.value }%` ) );
} );
