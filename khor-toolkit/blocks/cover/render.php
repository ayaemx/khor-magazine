<?php
/**
 * Cover story: one picture, the headline in both languages.
 *
 * @package KhorToolkit
 */

defined( 'ABSPATH' ) || exit;

$khor_query = khor_query_stories( array( 'count' => 1 ) );
if ( ! $khor_query->posts ) {
	return;
}
$khor_id       = $khor_query->posts[0]->ID;
$khor_versions = array_filter( array( $khor_id, khor_get_translation( $khor_id ) ) );
$khor_langs    = khor_languages();
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'khor-cover' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<?php if ( is_front_page() ) : ?>
		<h1 class="screen-reader-text"><?php echo esc_html( get_bloginfo( 'name' ) . '. ' . get_bloginfo( 'description' ) ); ?></h1>
	<?php endif; ?>
	<?php
	echo get_the_post_thumbnail(
		$khor_id,
		'full',
		array(
			'class'         => 'khor-cover__image',
			'loading'       => 'eager',
			'fetchpriority' => 'high',
			'sizes'         => '100vw',
		)
	);
	?>
	<div class="khor-cover__titles">
		<?php foreach ( $khor_versions as $khor_version ) : ?>
			<?php $khor_lang = khor_get_lang( $khor_version ); ?>
			<div lang="<?php echo esc_attr( $khor_lang ); ?>" dir="<?php echo esc_attr( $khor_langs[ $khor_lang ]['dir'] ); ?>">
				<h2><a href="<?php echo esc_url( get_permalink( $khor_version ) ); ?>"><?php echo esc_html( get_the_title( $khor_version ) ); ?></a></h2>
				<p><?php echo esc_html( get_the_excerpt( $khor_version ) ); ?></p>
				<p class="khor-meta"><?php echo esc_html( khor_minutes_label( khor_get_minutes( $khor_version ), $khor_lang ) ); ?></p>
			</div>
		<?php endforeach; ?>
	</div>
</section>
