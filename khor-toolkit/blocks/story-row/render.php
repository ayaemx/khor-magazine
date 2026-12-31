<?php
/**
 * Story row.
 *
 * @package KhorToolkit
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$khor_page_lang = khor_current_lang();
$khor_lang      = khor_sanitize_lang( $attributes['lang'] );
$khor_langs     = khor_languages();

if ( 'main' === $attributes['source'] ) {
	$khor_posts = $GLOBALS['wp_query']->posts;
} else {
	$khor_posts = khor_query_stories(
		array(
			'lang'    => $khor_lang,
			'topic'   => $attributes['topic'],
			'count'   => $attributes['count'],
			'offset'  => $attributes['offset'],
			'exclude' => $attributes['excludeCurrent'] ? array( get_queried_object_id() ) : array(),
		)
	)->posts;
}
if ( ! $khor_posts ) {
	if ( 'main' === $attributes['source'] ) {
		echo '<p>' . esc_html__( 'No stories match. Try a different word, or go back to the front page.', 'khor-toolkit' ) . '</p>';
	}
	return;
}
$khor_attrs = array( 'class' => 'khor-row' );
if ( 'main' !== $attributes['source'] && $khor_lang !== $khor_page_lang ) {
	$khor_attrs['lang'] = $khor_lang;
	$khor_attrs['dir']  = $khor_langs[ $khor_lang ]['dir'];
	$khor_page_lang     = $khor_lang;
}
?>
<section <?php echo get_block_wrapper_attributes( $khor_attrs ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<?php if ( $attributes['heading'] ) : ?>
		<h2 class="khor-row__heading"><?php echo esc_html( $attributes['heading'] ); ?></h2>
	<?php elseif ( 'main' === $attributes['source'] || 'ar' === $khor_lang ) : ?>
		<h2 class="screen-reader-text"><?php echo esc_html( 'ar' === $khor_page_lang ? 'القصص' : 'Stories' ); ?></h2>
	<?php endif; ?>
	<ul class="khor-row__grid" role="list"<?php echo 2 === count( $khor_posts ) ? ' style="--khor-columns:2"' : ''; ?>>
		<?php
		foreach ( $khor_posts as $khor_post ) {
			if ( 'post' === $khor_post->post_type ) {
				echo khor_story_card( $khor_post->ID, $khor_page_lang ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside.
			}
		}
		?>
	</ul>
</section>
