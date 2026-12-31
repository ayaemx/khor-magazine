<?php
/**
 * Story details line.
 *
 * @package KhorToolkit
 *
 * @var WP_Block $block Block instance.
 */

defined( 'ABSPATH' ) || exit;

$khor_id = isset( $block->context['postId'] ) ? (int) $block->context['postId'] : get_the_ID();
if ( ! $khor_id ) {
	return;
}
$khor_lang   = khor_get_lang( $khor_id );
$khor_other  = khor_get_translation( $khor_id );
$khor_langs  = khor_languages();
$khor_months = array( 1 => 'يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر' );
$khor_date   = 'ar' === $khor_lang
	? get_the_date( 'j', $khor_id ) . ' ' . $khor_months[ (int) get_the_date( 'n', $khor_id ) ] . ' ' . get_the_date( 'Y', $khor_id )
	: get_the_date( 'j F Y', $khor_id );
$khor_author = 'ar' === $khor_lang ? get_the_author_meta( 'khor_name_ar', get_post_field( 'post_author', $khor_id ) ) : '';
$khor_author = $khor_author ? $khor_author : get_the_author_meta( 'display_name', get_post_field( 'post_author', $khor_id ) );
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'khor-meta khor-meta__list' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<span><?php echo esc_html( $khor_author ); ?></span>
	<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $khor_id ) ); ?>"><?php echo esc_html( $khor_date ); ?></time>
	<span><?php echo esc_html( khor_minutes_label( khor_get_minutes( $khor_id ), $khor_lang ) ); ?></span>
	<?php if ( $khor_other ) : ?>
		<?php $khor_other_lang = khor_get_lang( $khor_other ); ?>
		<a href="<?php echo esc_url( get_permalink( $khor_other ) ); ?>" lang="<?php echo esc_attr( $khor_other_lang ); ?>" hreflang="<?php echo esc_attr( $khor_other_lang ); ?>" dir="<?php echo esc_attr( $khor_langs[ $khor_other_lang ]['dir'] ); ?>"><?php echo esc_html( 'ar' === $khor_other_lang ? 'اقرأ بالعربية' : 'Read in English' ); ?></a>
	<?php endif; ?>
</div>
