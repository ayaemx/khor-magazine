<?php
/**
 * Title: Header
 * Slug: khor/header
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

<!-- wp:navigation {"ariaLabel":"Main","overlayMenu":"mobile","overlayBackgroundColor":"page","overlayTextColor":"ink","layout":{"type":"flex","justifyContent":"right"}} -->
<!-- wp:navigation-link {"label":"Places","url":"<?php echo esc_url( home_url( '/topic/places/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
<!-- wp:navigation-link {"label":"Design","url":"<?php echo esc_url( home_url( '/topic/design/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
<!-- wp:navigation-link {"label":"Technology","url":"<?php echo esc_url( home_url( '/topic/technology/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
<!-- wp:navigation-link {"label":"The redesign","url":"<?php echo esc_url( home_url( '/redesign/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
<!-- wp:navigation-link {"label":"العربية","url":"<?php echo esc_url( home_url( '/ar/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
<!-- /wp:navigation --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
