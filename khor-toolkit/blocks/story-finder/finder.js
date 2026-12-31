/**
 * Filters stories in place. If anything fails, the form submits normally and the server answers.
 */
document.querySelectorAll( '.khor-finder' ).forEach( ( finder ) => {
	const form = finder.querySelector( 'form' );
	const list = finder.querySelector( '[data-results]' );
	const status = finder.querySelector( '[data-count]' );
	let pending;

	const make = ( tag, props = {}, ...children ) => {
		const node = Object.assign( document.createElement( tag ), props );
		node.append( ...children );
		return node;
	};

	// Text goes in as text, never as HTML.
	const card = ( story ) => {
		const item = make( 'li', { className: 'khor-card' } );
		if ( story.image ) {
			item.append( make( 'img', { className: 'khor-card__image', alt: '', loading: 'lazy', src: story.image.src, width: story.image.width, height: story.image.height } ) );
		}
		item.append(
			make( 'div', { className: 'khor-card__body' },
				make( 'h3', {}, make( 'a', { href: story.url, textContent: story.title } ) ),
				make( 'p', { textContent: story.excerpt } ),
				make( 'p', { className: 'khor-meta', textContent: story.reading } )
			)
		);
		return item;
	};

	const search = async () => {
		const choices = Object.fromEntries( [ ...new FormData( form ) ].filter( ( [ , value ] ) => value ) );
		const url = new URL( finder.dataset.endpoint );
		Object.entries( choices ).forEach( ( [ name, value ] ) => url.searchParams.set( name, value ) );

		// A newer choice cancels the one still loading.
		pending?.abort();
		pending = new AbortController();
		const { signal } = pending;
		list.setAttribute( 'aria-busy', 'true' );
		try {
			const response = await fetch( url, { signal } );
			if ( ! response.ok ) {
				throw new Error( response.status );
			}
			const stories = await response.json();
			list.replaceChildren( ...stories.map( card ) );
			status.textContent = stories.length
				? `${ stories.length } ${ stories.length === 1 ? 'story' : 'stories' }`
				: 'No stories match both choices. Try another length or all topics.';
			const query = new URLSearchParams( choices ).toString();
			history.replaceState( null, '', query ? `?${ query }#find` : location.pathname );
			list.removeAttribute( 'aria-busy' );
		} catch ( error ) {
			if ( error.name !== 'AbortError' ) {
				form.submit();
			}
		}
	};

	form.addEventListener( 'submit', ( event ) => {
		event.preventDefault();
		search();
	} );
	form.addEventListener( 'change', search );
} );
