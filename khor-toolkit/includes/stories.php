<?php
/**
 * Finding stories and drawing one card. Used by the blocks and the REST endpoint.
 *
 * @package KhorToolkit
 */

defined( 'ABSPATH' ) || exit;

/** Card-sized crop, so phones do not download the full picture. */
function khor_image_sizes() {
	add_image_size( 'khor-card', 800, 500, true );
}
add_action( 'after_setup_theme', 'khor_image_sizes' );

/**
 * Query stories.
 *
 * @param array $args lang, topic (slug), length (short|long), count, offset, exclude.
 */
function khor_query_stories( $args = array() ) {
	$args  = wp_parse_args(
		$args,
		array(
			'lang'    => 'en',
			'topic'   => '',
			'length'  => '',
			'count'   => 6,
			'offset'  => 0,
			'exclude' => array(),
		)
	);
	$meta  = array( khor_lang_meta_query( khor_sanitize_lang( $args['lang'] ) ) );
	$query = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => min( 24, max( 1, (int) $args['count'] ) ),
		'offset'              => max( 0, (int) $args['offset'] ),
		'post__not_in'        => array_map( 'absint', $args['exclude'] ), // phpcs:ignore WordPressVIPMinimum
		'ignore_sticky_posts' => true,
		'has_password'        => false,
	);
	if ( in_array( $args['length'], array( 'short', 'long' ), true ) ) {
		$meta[] = array(
			'key'     => '_khor_minutes',
			'value'   => 1,
			'type'    => 'NUMERIC',
			'compare' => 'short' === $args['length'] ? '<=' : '>',
		);
	}
	$query['meta_query'] = $meta; // phpcs:ignore WordPress.DB.SlowDBQuery
	if ( $args['topic'] ) {
		$query['category_name'] = sanitize_title( $args['topic'] );
	}
	return new WP_Query( $query );
}

/** One story as a list item. */
function khor_story_card( $post_id, $page_lang = 'en' ) {
	$lang      = khor_get_lang( $post_id );
	$languages = khor_languages();
	$attrs     = $lang === $page_lang ? '' : sprintf( ' lang="%s" dir="%s"', esc_attr( $lang ), esc_attr( $languages[ $lang ]['dir'] ) );
	// The headline beside it already names the story, so the picture is decorative here.
	$image = get_the_post_thumbnail(
		$post_id,
		'khor-card',
		array(
			'class' => 'khor-card__image',
			'alt'   => '',
			'sizes' => '(max-width: 560px) 100vw, (max-width: 900px) 50vw, 400px',
		)
	);
	return sprintf(
		'<li class="khor-card"%1$s>%2$s<div class="khor-card__body"><h3><a href="%3$s">%4$s</a></h3><p>%5$s</p><p class="khor-meta">%6$s</p></div></li>',
		$attrs,
		$image,
		esc_url( get_permalink( $post_id ) ),
		esc_html( get_the_title( $post_id ) ),
		esc_html( get_the_excerpt( $post_id ) ),
		esc_html( khor_minutes_label( khor_get_minutes( $post_id ), $lang ) )
	);
}

/** How many stories were found, or what to do when none were. */
function khor_count_label( $total ) {
	if ( ! $total ) {
		return __( 'No stories match both choices. Try another length or all topics.', 'khor-toolkit' );
	}
	/* translators: %d: number of stories. */
	return sprintf( _n( '%d story', '%d stories', $total, 'khor-toolkit' ), $total );
}
