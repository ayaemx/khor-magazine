<?php
/**
 * Builds the demo site: settings, topics, pictures, stories and pages. Safe to run more than once.
 *
 * Run from the WordPress folder: php /path/to/khor-demo/setup.php
 *
 * @package KhorDemo
 */

if ( ! defined( 'ABSPATH' ) ) {
	if ( 'cli' !== PHP_SAPI && ! defined( 'KHOR_DEMO_RUN' ) ) {
		exit;
	}
	require getcwd() . '/wp-load.php';
}
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/taxonomy.php';

wp_set_current_user( 1 );
switch_theme( 'khor' );
update_option( 'blogname', 'Khor' );
update_option( 'blogdescription', 'City stories from both sides of the creek, in English and Arabic.' );
update_option( 'permalink_structure', '/%postname%/' );
update_option( 'category_base', 'topic' );
update_option( 'default_comment_status', 'closed' );
update_option( 'timezone_string', 'Asia/Dubai' );
update_option( 'khor_look_switch', 1 );
wp_update_user( array( 'ID' => 1, 'display_name' => 'Aya Emad', 'nickname' => 'Aya Emad' ) );
update_user_meta( 1, 'khor_name_ar', 'آية عماد' );
update_user_meta( 1, 'show_admin_bar_front', 'false' );

// Remove WordPress's own sample content.
foreach ( array( 'hello-world' => 'post', 'sample-page' => 'page' ) as $khor_slug => $khor_type ) {
	$khor_sample = get_page_by_path( $khor_slug, OBJECT, $khor_type );
	if ( $khor_sample ) {
		wp_delete_post( $khor_sample->ID, true );
	}
}

/** Turn the short notation used in stories.php into blocks. */
function khor_demo_blocks( $lines ) {
	$html = '';
	foreach ( $lines as $line ) {
		if ( 0 === strpos( $line, '## ' ) ) {
			$html .= "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . substr( $line, 3 ) . "</h2>\n<!-- /wp:heading -->\n\n";
		} elseif ( 0 === strpos( $line, '> ' ) ) {
			$html .= "<!-- wp:quote -->\n<blockquote class=\"wp-block-quote\"><!-- wp:paragraph -->\n<p>" . substr( $line, 2 ) . "</p>\n<!-- /wp:paragraph --></blockquote>\n<!-- /wp:quote -->\n\n";
		} elseif ( 0 === strpos( $line, '<!--' ) ) {
			$html .= $line . "\n\n";
		} else {
			$html .= "<!-- wp:paragraph -->\n<p>" . $line . "</p>\n<!-- /wp:paragraph -->\n\n";
		}
	}
	return $html;
}

/** Create or update by slug. */
function khor_demo_save( $type, $slug, $data ) {
	$existing = get_page_by_path( $slug, OBJECT, $type );
	$data     = array_merge(
		array(
			'post_type'   => $type,
			'post_name'   => $slug,
			'post_status' => 'publish',
			'post_author' => 1,
		),
		$data
	);
	if ( $existing ) {
		$data['ID'] = $existing->ID;
	}
	return wp_insert_post( wp_slash( $data ), true );
}

/** Add a bundled picture to the media library once. */
function khor_demo_image( $name, $alt ) {
	$found = get_posts(
		array(
			'post_type'   => 'attachment',
			'name'        => 'khor-' . $name,
			'numberposts' => 1,
			'fields'      => 'ids',
		)
	);
	if ( $found ) {
		return $found[0];
	}
	$copy = wp_tempnam( $name );
	copy( __DIR__ . '/images/' . $name . '.webp', $copy );
	$id = media_handle_sideload(
		array(
			'name'     => 'khor-' . $name . '.webp',
			'tmp_name' => $copy,
		),
		0
	);
	if ( is_wp_error( $id ) ) {
		throw new RuntimeException( $id->get_error_message() );
	}
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	return $id;
}

$khor_topics = array();
foreach ( array( 'places' => 'Places', 'design' => 'Design', 'technology' => 'Technology' ) as $khor_slug => $khor_name ) {
	$khor_term                 = term_exists( $khor_slug, 'category' );
	$khor_term                 = $khor_term ? $khor_term : wp_insert_term( $khor_name, 'category', array( 'slug' => $khor_slug ) );
	$khor_topics[ $khor_slug ] = (int) $khor_term['term_id'];
}

$khor_alts   = array(
	'creek'   => 'Illustration of two abras crossing a blue creek in front of wind towers and a white sun.',
	'tower'   => 'Illustration of a tall white wind tower between two low houses, with wind blowing towards it.',
	'letters' => 'Illustration of the letter K and the Arabic letter khaa standing on the same line above water.',
	'kamal'   => 'Illustration of a card held on a string against a night sky, lined up with the horizon.',
	'mirror'  => 'Illustration of two web pages, one the mirror image of the other.',
	'dhow'    => 'Illustration of an unfinished wooden boat resting on supports, with stitched planks.',
);
$khor_images = array();
foreach ( $khor_alts as $khor_name => $khor_alt ) {
	$khor_images[ $khor_name ] = khor_demo_image( $khor_name, $khor_alt );
}

$khor_pairs = array();
foreach ( require __DIR__ . '/content/stories.php' as $khor_index => $khor_story ) {
	$khor_date = gmdate( 'Y-m-d H:i:s', strtotime( '2026-12-31 08:00:00' ) - ( $khor_index % 6 ) * DAY_IN_SECONDS * 3 - ( 'ar' === $khor_story['lang'] ? 60 : 0 ) );
	$khor_id   = khor_demo_save(
		'post',
		$khor_story['slug'],
		array(
			'post_title'    => $khor_story['title'],
			'post_excerpt'  => $khor_story['excerpt'],
			'post_content'  => khor_demo_blocks( $khor_story['body'] ),
			'post_category' => array( $khor_topics[ $khor_story['topic'] ] ),
			'post_date'     => $khor_date,
			'post_date_gmt' => $khor_date,
		)
	);
	update_post_meta( $khor_id, 'khor_lang', $khor_story['lang'] );
	set_post_thumbnail( $khor_id, $khor_images[ $khor_story['image'] ] );
	if ( $khor_story['pair'] ) {
		$khor_pairs[ $khor_story['pair'] ][] = $khor_id;
	}
}
foreach ( $khor_pairs as $khor_pair ) {
	if ( 2 === count( $khor_pair ) ) {
		update_post_meta( $khor_pair[0], 'khor_translation', $khor_pair[1] );
	}
}

$khor_ar = khor_demo_save(
	'page',
	'ar',
	array(
		'post_title'   => 'قصص من ضفتي الخور',
		'post_excerpt' => 'قصص عن المدينة بالعربية والإنجليزية.',
		'post_content' => '<!-- wp:khor/story-row {"lang":"ar","count":12,"align":"wide"} /-->',
	)
);
update_post_meta( $khor_ar, 'khor_lang', 'ar' );
update_post_meta( $khor_ar, '_wp_page_template', 'page-ar' );

$khor_redesign = __DIR__ . '/content/redesign.html';
if ( is_readable( $khor_redesign ) ) {
	$khor_content = file_get_contents( $khor_redesign ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	foreach ( array( 'before', 'after' ) as $khor_side ) {
		$khor_picture = khor_demo_image( $khor_side, '' );
		$khor_content = str_replace( '{{' . $khor_side . '}}', wp_get_attachment_url( $khor_picture ), $khor_content );
	}
	$khor_page = khor_demo_save(
		'page',
		'redesign',
		array(
			'post_title'   => 'New type, colour and pictures on the same structure',
			'post_excerpt' => 'What changed in the Khor redesign, what stayed, and how each part was checked.',
			'post_content' => $khor_content,
		)
	);
	update_post_meta( $khor_page, '_wp_page_template', 'page-wide' );
}

$GLOBALS['wp_rewrite']->init();
$GLOBALS['wp_rewrite']->set_permalink_structure( '/%postname%/' );
$GLOBALS['wp_rewrite']->set_category_base( 'topic' );
flush_rewrite_rules( false );
