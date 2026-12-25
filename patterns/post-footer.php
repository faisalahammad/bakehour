<?php
/**
 * Title: Post tags
 * Slug: bakehour/post-footer
 * Inserter: no
 *
 * @package Bakehour
 * @since 0.1.0
 */

?>
<!-- wp:group {"align":"full","className":"bakehour-offset","style":{"spacing":{"padding":{"bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","justifyContent":"left"}} -->
<div class="wp-block-group alignfull bakehour-offset" style="padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:post-terms {"term":"post_tag","prefix":"<?php esc_attr_e( 'Tagged ', 'bakehour' ); ?>"} /--></div>
<!-- /wp:group -->
