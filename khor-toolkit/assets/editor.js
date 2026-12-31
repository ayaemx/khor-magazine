/**
 * Editor side of the Khor blocks, plus the language panel. Plain JavaScript, so there is no build step.
 */
( ( wp ) => {
	const { createElement: el, Fragment } = wp.element;
	const { registerBlockType } = wp.blocks;
	const { InspectorControls, useBlockProps } = wp.blockEditor;
	const { PanelBody, TextControl, SelectControl, RangeControl, Disabled } = wp.components;
	const ServerSideRender = wp.serverSideRender;
	const { useSelect } = wp.data;
	const { useEntityProp } = wp.coreData;

	const languages = [ { label: 'English', value: 'en' }, { label: 'العربية', value: 'ar' } ];
	const text = ( props, name, label ) =>
		el( TextControl, { key: name, label, value: props.attributes[ name ], onChange: ( value ) => props.setAttributes( { [ name ]: value } ), __nextHasNoMarginBottom: true, __next40pxDefaultSize: true } );

	const controls = {
		'khor/story-row': ( props ) => [
			text( props, 'heading', 'Heading' ),
			el( SelectControl, { key: 'lang', label: 'Language', value: props.attributes.lang, options: languages, onChange: ( lang ) => props.setAttributes( { lang } ), __nextHasNoMarginBottom: true, __next40pxDefaultSize: true } ),
			text( props, 'topic', 'Topic slug (empty for all)' ),
			el( RangeControl, { key: 'count', label: 'Stories', min: 1, max: 12, value: props.attributes.count, onChange: ( count ) => props.setAttributes( { count } ), __nextHasNoMarginBottom: true, __next40pxDefaultSize: true } ),
			el( RangeControl, { key: 'offset', label: 'Skip the newest', min: 0, max: 12, value: props.attributes.offset, onChange: ( offset ) => props.setAttributes( { offset } ), __nextHasNoMarginBottom: true, __next40pxDefaultSize: true } ),
		],
		'khor/compare': ( props ) => [
			text( props, 'before', 'First picture address' ),
			text( props, 'after', 'Second picture address' ),
			text( props, 'beforeLabel', 'First label' ),
			text( props, 'afterLabel', 'Second label' ),
			text( props, 'description', 'What both pictures show' ),
		],
	};

	[ 'khor/cover', 'khor/story-row', 'khor/story-finder', 'khor/story-meta', 'khor/compare' ].forEach( ( name ) => {
		registerBlockType( name, {
			edit: ( props ) =>
				el( Fragment, null,
					controls[ name ] && el( InspectorControls, null, el( PanelBody, { title: 'Settings' }, controls[ name ]( props ) ) ),
					el( 'div', useBlockProps(), el( Disabled, null, el( ServerSideRender, { block: name, attributes: props.attributes, urlQueryArgs: props.context && props.context.postId ? { post_id: props.context.postId } : {} } ) ) )
				),
			save: () => null,
		} );
	} );

	const LanguagePanel = () => {
		const { type, id } = useSelect( ( select ) => ( { type: select( 'core/editor' ).getCurrentPostType(), id: select( 'core/editor' ).getCurrentPostId() } ), [] );
		const supported = type === 'post' || type === 'page';
		const [ meta = {}, setMeta ] = useEntityProp( 'postType', supported ? type : 'post', 'meta' );
		const others = useSelect(
			( select ) => ( supported ? select( 'core' ).getEntityRecords( 'postType', type, { per_page: 50, exclude: [ id ], status: 'publish', _fields: 'id,title,meta' } ) : [] ) || [],
			[ type, id ]
		);
		if ( ! supported ) {
			return null;
		}
		const lang = meta.khor_lang || 'en';
		const options = others
			.filter( ( post ) => ( ( post.meta && post.meta.khor_lang ) || 'en' ) !== lang )
			.map( ( post ) => ( { label: post.title.rendered, value: String( post.id ) } ) );
		return el( wp.editor.PluginDocumentSettingPanel, { name: 'khor-language', title: 'Language' },
			el( SelectControl, { label: 'Written in', value: lang, options: languages, onChange: ( khor_lang ) => setMeta( { ...meta, khor_lang } ), __nextHasNoMarginBottom: true, __next40pxDefaultSize: true } ),
			el( SelectControl, { label: 'Translation', value: String( meta.khor_translation || 0 ), options: [ { label: 'None', value: '0' }, ...options ], onChange: ( value ) => setMeta( { ...meta, khor_translation: Number( value ) } ), __nextHasNoMarginBottom: true, __next40pxDefaultSize: true } )
		);
	};
	wp.plugins.registerPlugin( 'khor-language', { render: LanguagePanel } );
} )( window.wp );
