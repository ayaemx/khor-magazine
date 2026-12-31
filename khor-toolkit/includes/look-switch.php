<?php
/**
 * Preview the old look on the live structure.
 *
 * Off by default. When the khor_look_switch option is on, visitors can swap between the refreshed design and
 * the "Classic" style variation. Templates and content are identical in both, which is the point of the preview.
 *
 * @package KhorToolkit
 */

defined( 'ABSPATH' ) || exit;

/** Is this visitor looking at the old design? */
function khor_is_classic() {
	if ( is_admin() || ! get_option( 'khor_look_switch' ) ) {
		return false;
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display choice only.
	$look = isset( $_GET['look'] ) ? sanitize_key( wp_unslash( $_GET['look'] ) ) : sanitize_key( wp_unslash( $_COOKIE['khor_look'] ?? '' ) );
	return 'classic' === $look;
}
add_filter( 'khor_is_classic', 'khor_is_classic' );

/** Remember the choice while the visitor browses. */
function khor_remember_look() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( isset( $_GET['look'] ) && get_option( 'khor_look_switch' ) && ! headers_sent() ) {
		setcookie( 'khor_look', khor_is_classic() ? 'classic' : 'new', 0, COOKIEPATH ? COOKIEPATH : '/', COOKIE_DOMAIN, is_ssl(), true );
	}
}
add_action( 'template_redirect', 'khor_remember_look' );

/** Lay the variation over the theme's own settings, exactly as the Styles panel would. */
function khor_apply_look( $theme_json ) {
	$file = get_theme_file_path( 'styles/classic.json' );
	if ( khor_is_classic() && is_readable( $file ) ) {
		$variation = wp_json_file_decode( $file, array( 'associative' => true ) );
		unset( $variation['title'], $variation['$schema'] );
		return $theme_json->update_with( $variation );
	}
	return $theme_json;
}
add_filter( 'wp_theme_json_data_theme', 'khor_apply_look' );

/** The bar at the top of the page. */
function khor_look_bar() {
	if ( ! get_option( 'khor_look_switch' ) ) {
		return;
	}
	$classic = khor_is_classic();
	$arabic  = 'ar' === khor_current_lang();
	if ( $arabic ) {
		$text = $classic ? 'هذا التصميم القديم. البنية والمحتوى كما هما.' : 'هذا التصميم الجديد. البنية والمحتوى كما هما.';
		$link = $classic ? 'اعرض التصميم الجديد' : 'اعرض التصميم القديم';
	} else {
		$text = $classic ? 'This is the old design, on the same structure and content.' : 'This is the new design, on the same structure and content.';
		$link = $classic ? 'Show the new design' : 'Show the old design';
	}
	printf(
		'<aside class="khor-look" aria-label="%s"><span>%s</span> <a href="%s" rel="nofollow">%s</a></aside>',
		esc_attr( $arabic ? 'مقارنة التصميم' : 'Design preview' ),
		esc_html( $text ),
		esc_url( add_query_arg( 'look', $classic ? 'new' : 'classic' ) ),
		esc_html( $link )
	);
}
add_action( 'wp_body_open', 'khor_look_bar', 20 );
