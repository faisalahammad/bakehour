<?php
/**
 * Title: Quote on a colored band
 * Slug: bakehour/band-quote
 * Categories: text
 * Description: One large line on a full width band, for the middle of a post.
 *
 * @package Bakehour
 * @since 0.1.0
 */

?>
<!-- wp:group {"align":"full","className":"bakehour-offset","style":{"spacing":{"margin":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"band-5","textColor":"late-text","layout":{"type":"constrained","justifyContent":"left"}} -->
<div class="wp-block-group alignfull bakehour-offset has-late-text-color has-text-color has-band-5-background-color has-background" style="margin-top:var(--wp--preset--spacing--60);margin-bottom:var(--wp--preset--spacing--60);padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:paragraph {"fontSize":"heading"} -->
<p class="has-heading-font-size"><?php esc_html_e( 'Bread does not have a rush hour. Buses do.', 'bakehour' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
