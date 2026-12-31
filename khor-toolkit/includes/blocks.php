<?php
/**
 * Block registration. Every block is rendered in PHP, so pages are complete before any script runs.
 *
 * @package KhorToolkit
 */

defined( 'ABSPATH' ) || exit;

/** Register the shared editor script, then each block from its block.json. */
function khor_register_blocks() {
	wp_register_script(
		'khor-editor',
		KHOR_TOOLKIT_URL . 'assets/editor.js',
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render', 'wp-plugins', 'wp-editor', 'wp-data', 'wp-core-data' ),
		KHOR_TOOLKIT_VERSION,
		true
	);
	foreach ( array( 'cover', 'story-row', 'story-finder', 'story-meta', 'compare' ) as $block ) {
		register_block_type( KHOR_TOOLKIT_DIR . 'blocks/' . $block );
	}
}
add_action( 'init', 'khor_register_blocks' );
