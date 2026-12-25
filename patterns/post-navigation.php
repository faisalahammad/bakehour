<?php
/**
 * Title: Post navigation
 * Slug: bakehour/post-navigation
 * Inserter: no
 *
 * @package Bakehour
 * @since 0.1.0
 */

?>
<!-- wp:group {"tagName":"nav","align":"full","className":"bakehour-post-nav","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"blockGap":"0"}},"layout":{"type":"default"},"ariaLabel":"<?php esc_attr_e( 'Post navigation', 'bakehour' ); ?>"} -->
<nav aria-label="<?php esc_attr_e( 'Post navigation', 'bakehour' ); ?>" class="wp-block-group alignfull bakehour-post-nav" style="margin-top:0;margin-bottom:0"><!-- wp:post-navigation-link {"label":"<?php esc_attr_e( 'Next', 'bakehour' ); ?>","showTitle":true} /-->

<!-- wp:post-navigation-link {"type":"previous","label":"<?php esc_attr_e( 'Before that', 'bakehour' ); ?>","showTitle":true} /--></nav>
<!-- /wp:group -->
