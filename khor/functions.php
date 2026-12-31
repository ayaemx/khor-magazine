<?php
/**
 * Khor theme setup.
 *
 * @package Khor
 */

defined( 'ABSPATH' ) || exit;

/** Theme supports and editor styles. */
function khor_setup() {
	load_theme_textdomain( 'khor', get_template_directory() . '/languages' );
	add_editor_style( 'assets/css/khor.css' );
}
add_action( 'after_setup_theme', 'khor_setup' );

/** Front-end stylesheet. Written with logical properties, so one file serves both directions. */
function khor_enqueue_styles() {
	wp_enqueue_style( 'khor', get_theme_file_uri( 'assets/css/khor.css' ), array(), wp_get_theme()->get( 'Version' ) );
}
add_action( 'wp_enqueue_scripts', 'khor_enqueue_styles' );

/** Preload the headline font for the language being read, and only that one. */
function khor_preload_fonts() {
	$file = 'rtl' === apply_filters( 'khor_direction', 'ltr' ) ? 'alexandria-arabic-wght-normal.woff2' : 'alexandria-latin-wght-normal.woff2';
	if ( apply_filters( 'khor_is_classic', false ) ) {
		return;
	}
	printf(
		'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
		esc_url( get_theme_file_uri( 'assets/fonts/' . $file ) )
	);
}
add_action( 'wp_head', 'khor_preload_fonts', 1 );

/** Pattern category used by the header and footer patterns. */
function khor_pattern_category() {
	register_block_pattern_category( 'khor', array( 'label' => __( 'Khor', 'khor' ) ) );
}
add_action( 'init', 'khor_pattern_category' );

/** Mark Arabic menu items as Arabic, so screen readers switch voice. */
function khor_menu_item_language( $html, $block ) {
	if ( preg_match( '/\p{Arabic}/u', $block['attrs']['label'] ?? '' ) ) {
		$tags = new WP_HTML_Tag_Processor( $html );
		if ( $tags->next_tag( 'a' ) ) {
			$tags->set_attribute( 'lang', 'ar' );
			return $tags->get_updated_html();
		}
	}
	return $html;
}
add_filter( 'render_block_core/navigation-link', 'khor_menu_item_language', 10, 2 );
