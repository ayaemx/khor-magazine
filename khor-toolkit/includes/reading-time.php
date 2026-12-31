<?php
/**
 * Reading time, counted in a way that works for Arabic as well as English.
 *
 * @package KhorToolkit
 */

defined( 'ABSPATH' ) || exit;

/**
 * Count words. str_word_count() ignores Arabic, so letters are matched by Unicode class.
 */
function khor_count_words( $html ) {
	$text = html_entity_decode( wp_strip_all_tags( strip_shortcodes( excerpt_remove_blocks( $html ) ) ), ENT_QUOTES, 'UTF-8' );
	return (int) preg_match_all( "/[\p{L}\p{N}][\p{L}\p{M}\p{N}'’\-]*/u", $text );
}

/** Minutes to read, never less than one. */
function khor_calculate_minutes( $html, $lang = 'en' ) {
	$speeds = apply_filters(
		'khor_words_per_minute',
		array(
			'en' => 230,
			'ar' => 180,
		)
	);
	$speed  = isset( $speeds[ $lang ] ) ? max( 1, (int) $speeds[ $lang ] ) : 230;
	return max( 1, (int) ceil( khor_count_words( $html ) / $speed ) );
}

/** Store the figure when a story is saved, so stories can be filtered by it. */
function khor_store_minutes( $post_id, $post ) {
	if ( 'post' !== $post->post_type || wp_is_post_revision( $post_id ) ) {
		return;
	}
	update_post_meta( $post_id, '_khor_minutes', khor_calculate_minutes( $post->post_content, khor_get_lang( $post_id ) ) );
}
add_action( 'save_post', 'khor_store_minutes', 20, 2 );

/** Recount when only the language changes: the REST API saves fields after the post itself. */
function khor_recount_on_language( $meta_id, $post_id, $key ) {
	if ( 'khor_lang' === $key && get_post( $post_id ) ) {
		khor_store_minutes( $post_id, get_post( $post_id ) );
	}
}
add_action( 'added_post_meta', 'khor_recount_on_language', 10, 3 );
add_action( 'updated_post_meta', 'khor_recount_on_language', 10, 3 );

/** Stored minutes, worked out on the spot for stories saved before the plugin was active. */
function khor_get_minutes( $post_id ) {
	$minutes = (int) get_post_meta( $post_id, '_khor_minutes', true );
	return $minutes ? $minutes : khor_calculate_minutes( get_post_field( 'post_content', $post_id ), khor_get_lang( $post_id ) );
}

/** Reading time as a phrase in the story's own language. */
function khor_minutes_label( $minutes, $lang ) {
	if ( 'ar' !== $lang ) {
		return sprintf( '%d min read', $minutes );
	}
	if ( 1 === $minutes ) {
		return 'قراءة في دقيقة';
	}
	if ( 2 === $minutes ) {
		return 'قراءة في دقيقتين';
	}
	return sprintf( $minutes <= 10 ? 'قراءة في %d دقائق' : 'قراءة في %d دقيقة', $minutes );
}
