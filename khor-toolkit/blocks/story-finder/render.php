<?php
/**
 * Story finder. A plain GET form that works without scripts; finder.js makes it instant.
 *
 * @package KhorToolkit
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.Security.NonceVerification.Recommended -- public, read-only filters.
$khor_topic  = isset( $_GET['topic'] ) ? sanitize_title( wp_unslash( $_GET['topic'] ) ) : '';
$khor_length = isset( $_GET['length'] ) ? sanitize_key( wp_unslash( $_GET['length'] ) ) : '';
// phpcs:enable
$khor_query  = khor_query_stories(
	array(
		'topic'  => $khor_topic,
		'length' => $khor_length,
	)
);
$khor_total  = count( $khor_query->posts );
$khor_topics = get_categories( array( 'hide_empty' => true ) );
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'khor-finder', 'id' => 'find' ) ); // phpcs:ignore ?> data-endpoint="<?php echo esc_url( rest_url( 'khor/v1/stories' ) ); ?>">
	<div class="khor-finder__inner">
		<h2><?php esc_html_e( 'Find a story', 'khor-toolkit' ); ?></h2>
		<form method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>#find">
			<label><?php esc_html_e( 'Topic', 'khor-toolkit' ); ?>
				<select name="topic">
					<option value=""><?php esc_html_e( 'All topics', 'khor-toolkit' ); ?></option>
					<?php foreach ( $khor_topics as $khor_term ) : ?>
						<option value="<?php echo esc_attr( $khor_term->slug ); ?>" <?php selected( $khor_topic, $khor_term->slug ); ?>><?php echo esc_html( $khor_term->name ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
			<label><?php esc_html_e( 'Length', 'khor-toolkit' ); ?>
				<select name="length">
					<option value=""><?php esc_html_e( 'Any length', 'khor-toolkit' ); ?></option>
					<option value="short" <?php selected( $khor_length, 'short' ); ?>><?php esc_html_e( 'One minute', 'khor-toolkit' ); ?></option>
					<option value="long" <?php selected( $khor_length, 'long' ); ?>><?php esc_html_e( 'More than a minute', 'khor-toolkit' ); ?></option>
				</select>
			</label>
			<button type="submit"><?php esc_html_e( 'Find stories', 'khor-toolkit' ); ?></button>
		</form>
		<p class="khor-meta" role="status" data-count><?php echo esc_html( khor_count_label( $khor_total ) ); ?></p>
		<ul class="khor-row__grid" role="list" data-results>
			<?php
			foreach ( $khor_query->posts as $khor_post ) {
				echo khor_story_card( $khor_post->ID, 'en' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside.
			}
			?>
		</ul>
	</div>
</section>
