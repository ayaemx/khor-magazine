<?php
/**
 * GET /wp-json/khor/v1/stories
 *
 * @package KhorToolkit
 */

defined( 'ABSPATH' ) || exit;

/** Public and read-only: it returns only published stories, which anyone can already open. */
function khor_register_routes() {
	register_rest_route(
		'khor/v1',
		'/stories',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'khor_rest_stories',
			'permission_callback' => '__return_true',
			'args'                => array(
				'lang'   => array(
					'type'    => 'string',
					'enum'    => array_keys( khor_languages() ),
					'default' => 'en',
				),
				'topic'  => array(
					'type'              => 'string',
					'default'           => '',
					// Wrapped: sanitize_title() would take the request object as its fallback title.
					'sanitize_callback' => static function ( $topic ) {
						return sanitize_title( $topic );
					},
				),
				'length' => array(
					'type'    => 'string',
					'enum'    => array( '', 'short', 'long' ),
					'default' => '',
				),
				'count'  => array(
					'type'    => 'integer',
					'default' => 6,
					'minimum' => 1,
					'maximum' => 24,
				),
			),
		)
	);
}
add_action( 'rest_api_init', 'khor_register_routes' );

/** Build the response. */
function khor_rest_stories( WP_REST_Request $request ) {
	$query   = khor_query_stories( $request->get_params() );
	$stories = array();
	foreach ( $query->posts as $post ) {
		$lang      = khor_get_lang( $post->ID );
		$minutes   = khor_get_minutes( $post->ID );
		$image     = wp_get_attachment_image_src( get_post_thumbnail_id( $post->ID ), 'khor-card' );
		$stories[] = array(
			'id'      => $post->ID,
			'title'   => html_entity_decode( get_the_title( $post ), ENT_QUOTES, 'UTF-8' ),
			'excerpt' => html_entity_decode( get_the_excerpt( $post ), ENT_QUOTES, 'UTF-8' ),
			'url'     => get_permalink( $post ),
			'lang'    => $lang,
			'minutes' => $minutes,
			'reading' => khor_minutes_label( $minutes, $lang ),
			'topics'  => wp_get_post_categories( $post->ID, array( 'fields' => 'slugs' ) ),
			'image'   => $image ? array(
				'src'    => $image[0],
				'width'  => $image[1],
				'height' => $image[2],
			) : null,
		);
	}
	$response = rest_ensure_response( $stories );
	$response->header( 'X-WP-Total', (string) $query->found_posts );
	return $response;
}
