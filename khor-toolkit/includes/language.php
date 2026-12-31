<?php
/**
 * Language and direction for each story, and the link between a story and its translation.
 *
 * @package KhorToolkit
 */

defined( 'ABSPATH' ) || exit;

/** Languages the magazine publishes in. */
function khor_languages() {
	return array(
		'en' => array(
			'name' => 'English',
			'dir'  => 'ltr',
			'og'   => 'en_US',
		),
		'ar' => array(
			'name' => 'العربية',
			'dir'  => 'rtl',
			'og'   => 'ar_AR',
		),
	);
}

/** Keep only a known language code. */
function khor_sanitize_lang( $lang ) {
	return array_key_exists( (string) $lang, khor_languages() ) ? $lang : 'en';
}

/** Register the two editable fields. */
function khor_register_language_meta() {
	$can_edit = static function ( $allowed, $key, $post_id ) {
		return current_user_can( 'edit_post', $post_id );
	};
	foreach ( array( 'post', 'page' ) as $type ) {
		register_post_meta(
			$type,
			'khor_lang',
			array(
				'type'              => 'string',
				'single'            => true,
				'default'           => 'en',
				'show_in_rest'      => true,
				'sanitize_callback' => 'khor_sanitize_lang',
				'auth_callback'     => $can_edit,
			)
		);
		register_post_meta(
			$type,
			'khor_translation',
			array(
				'type'              => 'integer',
				'single'            => true,
				'default'           => 0,
				'show_in_rest'      => true,
				'sanitize_callback' => 'absint',
				'auth_callback'     => $can_edit,
			)
		);
	}
}
add_action( 'init', 'khor_register_language_meta' );

/** Language code of a post. */
function khor_get_lang( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	return khor_sanitize_lang( $post_id ? get_post_meta( $post_id, 'khor_lang', true ) : 'en' );
}

/** Published translation of a post, or 0. */
function khor_get_translation( $post_id ) {
	$other = (int) get_post_meta( $post_id, 'khor_translation', true );
	return $other && $other !== (int) $post_id && 'publish' === get_post_status( $other ) ? $other : 0;
}

/**
 * Keep the link two-way: choosing B as the translation of A also points B at A.
 */
function khor_sync_translation( $meta_id, $post_id, $key, $value ) {
	static $busy = false;
	if ( 'khor_translation' !== $key || $busy ) {
		return;
	}
	$busy  = true;
	$other = absint( $value );
	// Release any story that still points here but is no longer the chosen one.
	$old = get_posts(
		array(
			'post_type'   => array( 'post', 'page' ),
			'post_status' => 'any',
			'numberposts' => 20,
			'fields'      => 'ids',
			'meta_key'    => 'khor_translation', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'  => $post_id, // phpcs:ignore WordPress.DB.SlowDBQuery
			'exclude'     => array( $other ),
		)
	);
	foreach ( $old as $id ) {
		delete_post_meta( $id, 'khor_translation' );
	}
	if ( $other && get_post( $other ) && $other !== (int) $post_id ) {
		update_post_meta( $other, 'khor_translation', $post_id );
	}
	$busy = false;
}
add_action( 'added_post_meta', 'khor_sync_translation', 10, 4 );
add_action( 'updated_post_meta', 'khor_sync_translation', 10, 4 );

/** Language of the page being viewed. */
function khor_current_lang() {
	return is_singular() ? khor_get_lang( get_queried_object_id() ) : 'en';
}

/** Point WordPress itself at the right direction, so core loads its right-to-left rules too. */
function khor_set_direction() {
	$languages = khor_languages();
	$dir       = $languages[ khor_current_lang() ]['dir'];
	if ( 'rtl' === $dir ) {
		$GLOBALS['wp_locale']->text_direction = 'rtl';
		wp_styles()->text_direction           = 'rtl';
	}
}
add_action( 'wp', 'khor_set_direction' );

/** The lang and dir attributes on the html element. */
function khor_language_attributes( $output ) {
	if ( is_admin() || ! did_action( 'wp' ) || ! is_singular() ) {
		return $output;
	}
	$lang      = khor_current_lang();
	$languages = khor_languages();
	return sprintf( 'lang="%s" dir="%s"', esc_attr( $lang ), esc_attr( $languages[ $lang ]['dir'] ) );
}
add_filter( 'language_attributes', 'khor_language_attributes' );

/** Tell the theme which direction is being read. */
function khor_direction_filter() {
	$languages = khor_languages();
	return $languages[ khor_current_lang() ]['dir'];
}
add_filter( 'khor_direction', 'khor_direction_filter' );

/** Arabic stories use the theme's Arabic template without the editor having to pick it. */
function khor_single_template( $templates ) {
	if ( 'ar' === khor_current_lang() ) {
		array_unshift( $templates, 'single-ar.php' );
	}
	return $templates;
}
add_filter( 'single_template_hierarchy', 'khor_single_template' );

/** Limit a query to one language. Stories with no language set count as English. */
function khor_lang_meta_query( $lang ) {
	if ( 'en' !== $lang ) {
		return array(
			array(
				'key'   => 'khor_lang',
				'value' => $lang,
			),
		);
	}
	return array(
		'relation' => 'OR',
		array(
			'key'     => 'khor_lang',
			'compare' => 'NOT EXISTS',
		),
		array(
			'key'   => 'khor_lang',
			'value' => 'en',
		),
	);
}

/** English archives list English stories; Arabic ones live on the Arabic page. */
function khor_archive_language( $query ) {
	if ( ! is_admin() && $query->is_main_query() && ( $query->is_archive() || $query->is_home() ) ) {
		$query->set( 'meta_query', khor_lang_meta_query( 'en' ) );
	}
}
add_action( 'pre_get_posts', 'khor_archive_language' );
