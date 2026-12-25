<?php
/**
 * Title: Menu page
 * Slug: bakehour/page-menu
 * Categories: services
 * Description: A menu ordered by oven time, with a price list below. Use it with the "Night page" template.
 * Keywords: page, bakery
 * Block Types: core/post-content
 * Post Types: page, wp_template
 * Viewport Width: 1400
 *
 * @package Bakehour
 * @since 0.1.0
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"backgroundColor":"band-1","textColor":"early-text","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-early-text-color has-text-color has-band-1-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"verticalAlignment":"bottom","align":"wide","className":"is-style-bakehour-day"} -->
<div class="wp-block-columns are-vertically-aligned-bottom alignwide is-style-bakehour-day"><!-- wp:column {"verticalAlignment":"bottom"} -->
<div class="wp-block-column is-vertically-aligned-bottom"><!-- wp:paragraph {"className":"is-style-bakehour-time"} -->
<p class="is-style-bakehour-time"><?php esc_html_e( '6:00 to 15:00', 'bakehour' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"bottom"} -->
<div class="wp-block-column is-vertically-aligned-bottom"><!-- wp:heading {"level":1,"fontSize":"display"} -->
<h1 class="wp-block-heading has-display-font-size"><?php esc_html_e( 'The menu', 'bakehour' ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"bottom"} -->
<div class="wp-block-column is-vertically-aligned-bottom"><!-- wp:paragraph -->
<p><?php esc_html_e( 'Listed by the time each bake leaves the oven. Come early for the warm ones.', 'bakehour' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"bakehour/oven-timeline"} /-->

<!-- wp:pattern {"slug":"bakehour/price-list"} /-->

<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"verticalAlignment":"top","align":"wide","className":"is-style-bakehour-day"} -->
<div class="wp-block-columns are-vertically-aligned-top alignwide is-style-bakehour-day"><!-- wp:column {"verticalAlignment":"top"} -->
<div class="wp-block-column is-vertically-aligned-top"><!-- wp:paragraph {"className":"is-style-bakehour-time"} -->
<p class="is-style-bakehour-time"><?php esc_html_e( 'Allergies', 'bakehour' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"top"} -->
<div class="wp-block-column is-vertically-aligned-top"><!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><?php esc_html_e( 'Everything is made in one room with wheat, milk, eggs, nuts and sesame. Please ask before you buy.', 'bakehour' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"top"} -->
<div class="wp-block-column is-vertically-aligned-top"></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
