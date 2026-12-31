<?php
/**
 * Before and after. Without scripts the line rests in the middle and both halves stay visible.
 *
 * @package KhorToolkit
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

if ( ! $attributes['before'] || ! $attributes['after'] ) {
	return;
}
$khor_size = sprintf( 'width="%d" height="%d"', $attributes['width'], $attributes['height'] );
?>
<div <?php echo get_block_wrapper_attributes( array( 'dir' => 'ltr' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<figure class="khor-compare">
		<img src="<?php echo esc_url( $attributes['before'] ); ?>" alt="<?php echo esc_attr( $attributes['beforeLabel'] . ': ' . $attributes['description'] ); ?>" <?php echo $khor_size; // phpcs:ignore ?>>
		<img class="khor-compare__after" src="<?php echo esc_url( $attributes['after'] ); ?>" alt="<?php echo esc_attr( $attributes['afterLabel'] . ': ' . $attributes['description'] ); ?>" <?php echo $khor_size; // phpcs:ignore ?>>
		<span class="khor-compare__line" aria-hidden="true"></span>
	</figure>
	<input class="khor-compare-range" type="range" min="0" max="100" value="50" aria-label="<?php echo esc_attr( $attributes['beforeLabel'] . ' / ' . $attributes['afterLabel'] ); ?>" hidden>
	<div class="khor-compare-labels khor-meta"><span><?php echo esc_html( $attributes['beforeLabel'] ); ?></span><span><?php echo esc_html( $attributes['afterLabel'] ); ?></span></div>
</div>
