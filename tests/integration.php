<?php
/**
 * Integration checks against a real WordPress install with the demo content loaded.
 * Run from the WordPress folder: php /path/to/tests/integration.php
 */
require getcwd() . '/wp-load.php';
wp_set_current_user( 1 );
$pass = 0; $fail = 0;
function check( $name, $ok ) { global $pass, $fail; $ok ? $pass++ : $fail++; echo ( $ok ? 'PASS  ' : 'FAIL  ' ) . $name . "\n"; }
function api( $params ) { $r = new WP_REST_Request( 'GET', '/khor/v1/stories' ); $r->set_query_params( $params ); return rest_do_request( $r ); }
function make( $title, $meta = array(), $status = 'publish', $content = '<p>one two three</p>' ) { $id = wp_insert_post( array( 'post_title' => $title, 'post_status' => $status, 'post_content' => $content ) ); foreach ( $meta as $k => $v ) { update_post_meta( $id, $k, $v ); } return $id; }

// Word counting.
check( 'counts English words', 4 === khor_count_words( '<p>Don’t stop the boat</p>' ) );
check( 'counts Arabic words, vowel marks included', 3 === khor_count_words( '<p>كَتَبَ الولدُ الدرسَ</p>' ) );
check( 'ignores markup, block comments and punctuation', 2 === khor_count_words( '<!-- wp:paragraph --><p class="a b">Hello &amp; goodbye!</p><!-- /wp:paragraph -->' ) );
check( 'reading time is never zero', 1 === khor_calculate_minutes( '' ) );
check( 'Arabic uses its own reading speed', 2 === khor_calculate_minutes( str_repeat( 'كلمة ', 200 ), 'ar' ) && 1 === khor_calculate_minutes( str_repeat( 'word ', 200 ), 'en' ) );
check( 'Arabic minutes follow Arabic grammar', 'قراءة في دقيقتين' === khor_minutes_label( 2, 'ar' ) && 'قراءة في 3 دقائق' === khor_minutes_label( 3, 'ar' ) && 'قراءة في 11 دقيقة' === khor_minutes_label( 11, 'ar' ) );

// Language and translations.
$a = make( 'Test A' ); $b = make( 'Test B', array( 'khor_lang' => 'ar' ) ); $c = make( 'Test C', array( 'khor_lang' => 'ar' ) );
check( 'no language set means English', 'en' === khor_get_lang( $a ) );
update_post_meta( $a, 'khor_translation', $b );
check( 'translation link works both ways', khor_get_translation( $a ) === $b && khor_get_translation( $b ) === $a );
update_post_meta( $a, 'khor_translation', $c );
check( 'changing the translation releases the old one', 0 === khor_get_translation( $b ) && khor_get_translation( $c ) === $a );
wp_update_post( array( 'ID' => $c, 'post_status' => 'draft' ) );
check( 'a draft translation is not linked', 0 === khor_get_translation( $a ) );
update_post_meta( $a, 'khor_lang', 'xx<script>' );
check( 'an unknown language falls back to English', 'en' === get_post_meta( $a, 'khor_lang', true ) );

// REST endpoint.
$all = api( array( 'count' => 24 ) )->get_data();
check( 'returns English stories only by default', $all && array( 'en' ) === array_values( array_unique( wp_list_pluck( $all, 'lang' ) ) ) );
check( 'returns Arabic when asked', array( 'ar' ) === array_values( array_unique( wp_list_pluck( api( array( 'lang' => 'ar' ) )->get_data(), 'lang' ) ) ) );
$short = api( array( 'length' => 'short', 'count' => 24 ) )->get_data(); $long = api( array( 'length' => 'long', 'count' => 24 ) )->get_data();
check( 'short and long split every story once', count( $short ) + count( $long ) === count( $all ) && 1 === max( wp_list_pluck( $short, 'minutes' ) ) && 1 < min( wp_list_pluck( $long, 'minutes' ) ) );
$tech = api( array( 'topic' => 'technology' ) )->get_data();
check( 'filters by topic', 2 === count( $tech ) && in_array( 'technology', $tech[0]['topics'], true ) );
check( 'an unknown topic gives an empty list, not an error', array() === api( array( 'topic' => 'no-such-topic' ) )->get_data() );
check( 'rejects a bad language', 400 === api( array( 'lang' => 'fr' ) )->get_status() );
check( 'rejects a count above the limit', 400 === api( array( 'count' => 500 ) )->get_status() );
$draft = make( 'Secret draft', array(), 'draft' );
$locked = wp_insert_post( array( 'post_title' => 'Locked', 'post_status' => 'publish', 'post_password' => 'x', 'post_content' => 'x' ) );
$ids = wp_list_pluck( api( array( 'count' => 24 ) )->get_data(), 'id' );
check( 'drafts and password-protected stories stay out', ! in_array( $draft, $ids, true ) && ! in_array( $locked, $ids, true ) );

// Permissions on the editable fields.
$put = new WP_REST_Request( 'POST', '/wp/v2/posts/' . $a ); $put->set_body_params( array( 'meta' => array( 'khor_lang' => 'ar' ) ) );
wp_set_current_user( 0 );
check( 'visitors cannot change a story language', in_array( rest_do_request( $put )->get_status(), array( 401, 403 ), true ) );
wp_set_current_user( 1 );
check( 'editors can', 200 === rest_do_request( $put )->get_status() && 'ar' === khor_get_lang( $a ) );

// Escaping.
$x = make( 'Tricky', array(), 'publish' );
$GLOBALS['wpdb']->update( $GLOBALS['wpdb']->posts, array( 'post_title' => '<script>alert(1)</script>"Quote"' ), array( 'ID' => $x ) ); clean_post_cache( $x );
check( 'a hostile title is escaped in cards', false === strpos( khor_story_card( $x ), '<script' ) );

foreach ( array( $a, $b, $c, $draft, $locked, $x ) as $id ) { wp_delete_post( $id, true ); }
echo "\n$pass passed, $fail failed\n"; exit( $fail ? 1 : 0 );
