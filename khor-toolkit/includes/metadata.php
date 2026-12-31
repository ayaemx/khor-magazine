<?php
/**
 * Description, sharing tags, hreflang and structured data.
 *
 * @package KhorToolkit
 */

defined( 'ABSPATH' ) || exit;

/** An SEO plugin that already prints these should win. */
function khor_has_seo_plugin() {
	return defined( 'WPSEO_VERSION' ) || class_exists( 'RankMath' ) || defined( 'AIOSEO_VERSION' );
}

/** Print the head tags. */
function khor_head_tags() {
	if ( khor_has_seo_plugin() ) {
		return;
	}
	if ( is_front_page() ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( get_bloginfo( 'description' ) ) );
		return;
	}
	if ( ! is_singular() ) {
		return;
	}
	$id        = get_queried_object_id();
	$lang      = khor_get_lang( $id );
	$languages = khor_languages();
	$summary   = has_excerpt( $id ) ? wp_strip_all_tags( get_the_excerpt( $id ) ) : '';
	$image     = get_the_post_thumbnail_url( $id, 'full' );

	if ( $summary ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $summary ) );
	}
	$tags = array(
		'og:type'        => is_single() ? 'article' : 'website',
		'og:title'       => wp_strip_all_tags( get_the_title( $id ) ),
		'og:description' => $summary,
		'og:url'         => get_permalink( $id ),
		'og:image'       => $image,
		'og:locale'      => $languages[ $lang ]['og'],
		'og:site_name'   => get_bloginfo( 'name' ),
	);
	foreach ( array_filter( $tags ) as $property => $content ) {
		printf( '<meta property="%s" content="%s">' . "\n", esc_attr( $property ), esc_attr( $content ) );
	}

	// Each version names itself and the other one, which is what search engines require.
	$other = khor_get_translation( $id );
	if ( $other ) {
		foreach ( array( $id, $other ) as $version ) {
			printf( '<link rel="alternate" hreflang="%s" href="%s">' . "\n", esc_attr( khor_get_lang( $version ) ), esc_url( get_permalink( $version ) ) );
		}
	}

	if ( is_single() ) {
		$words = khor_count_words( get_post_field( 'post_content', $id ) );
		$data  = array(
			'@context'         => 'https://schema.org',
			'@type'            => 'Article',
			'headline'         => wp_strip_all_tags( get_the_title( $id ) ),
			'description'      => $summary,
			'inLanguage'       => $lang,
			'wordCount'        => $words,
			'timeRequired'     => 'PT' . khor_get_minutes( $id ) . 'M',
			'datePublished'    => get_the_date( DATE_W3C, $id ),
			'dateModified'     => get_the_modified_date( DATE_W3C, $id ),
			'mainEntityOfPage' => get_permalink( $id ),
			'author'           => array(
				'@type' => 'Person',
				'name'  => get_the_author_meta( 'display_name', get_post_field( 'post_author', $id ) ),
			),
			'publisher'        => array(
				'@type' => 'Organization',
				'name'  => get_bloginfo( 'name' ),
			),
		);
		if ( $image ) {
			$data['image'] = $image;
		}
		wp_print_inline_script_tag( wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ), array( 'type' => 'application/ld+json' ) );
	}
}
add_action( 'wp_head', 'khor_head_tags', 5 );
