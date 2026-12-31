<?php
/**
 * Title: Arabic header
 * Slug: khor/header-ar
 * Categories: khor
 * Block Types: core/template-part/header
 * Inserter: no
 */
?>
<!-- wp:group {"align":"full","className":"khor-masthead","style":{"spacing":{"padding":{"top":"1.25rem","bottom":"1.75rem","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-group alignfull khor-masthead" style="padding-top:1.25rem;padding-right:var(--wp--preset--spacing--40);padding-bottom:1.75rem;padding-left:var(--wp--preset--spacing--40)"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"khor-wordmark"} -->
<p class="khor-wordmark"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">Khor <span lang="ar">خور</span></a></p>
<!-- /wp:paragraph -->

<!-- wp:navigation {"ariaLabel":"القائمة الرئيسية","overlayMenu":"mobile","overlayBackgroundColor":"page","overlayTextColor":"ink","layout":{"type":"flex","justifyContent":"right"}} -->
<!-- wp:navigation-link {"label":"كل القصص","url":"<?php echo esc_url( home_url( '/ar/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
<!-- wp:navigation-link {"label":"English","url":"<?php echo esc_url( home_url( '/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
<!-- /wp:navigation --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
