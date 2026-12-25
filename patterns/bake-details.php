<?php
/**
 * Title: Bake with details
 * Slug: bakehour/bake-details
 * Categories: services
 * Description: Text about one bake, with its time, days and prices beside it.
 * Block Types: core/post-content
 * Post Types: post
 * Viewport Width: 1100
 *
 * @package Bakehour
 * @since 0.1.0
 */

?>
<!-- wp:columns {"align":"wide","className":"is-style-bakehour-beside"} -->
<div class="wp-block-columns alignwide is-style-bakehour-beside"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><?php esc_html_e( 'We soak the rye overnight with sunflower, pumpkin and flax. By morning the seeds have drunk most of the water, which keeps the loaf soft for days.', 'bakehour' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'It bakes slowly in a tin for just over an hour. Give it until 11:00 to settle before you slice it.', 'bakehour' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Good with', 'bakehour' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Cold butter and radish. Smoked fish. The last of the plum jam, straight from the jar.', 'bakehour' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'What goes in', 'bakehour' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Rye flour, wheat flour, water, sunflower seeds, pumpkin seeds, flax, sourdough starter, sea salt.', 'bakehour' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><strong><?php esc_html_e( 'Contains rye and wheat.', 'bakehour' ); ?></strong> <?php esc_html_e( 'Made in a room with milk, eggs, nuts and sesame.', 'bakehour' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:table {"hasFixedLayout":false,"className":"is-style-bakehour-ruled"} -->
<figure class="wp-block-table is-style-bakehour-ruled"><table><tbody><tr><td><?php esc_html_e( 'Out of the oven', 'bakehour' ); ?></td><td><?php esc_html_e( '8:00', 'bakehour' ); ?></td></tr><tr><td><?php esc_html_e( 'Baked on', 'bakehour' ); ?></td><td><?php esc_html_e( 'Tue, Thu, Sat', 'bakehour' ); ?></td></tr><tr><td><?php esc_html_e( 'Whole loaf', 'bakehour' ); ?></td><td><?php esc_html_e( '$5.80', 'bakehour' ); ?></td></tr><tr><td><?php esc_html_e( 'Half loaf', 'bakehour' ); ?></td><td><?php esc_html_e( '$3.10', 'bakehour' ); ?></td></tr><tr><td><?php esc_html_e( 'Weight', 'bakehour' ); ?></td><td><?php esc_html_e( '900 g', 'bakehour' ); ?></td></tr><tr><td><?php esc_html_e( 'Keeps for', 'bakehour' ); ?></td><td><?php esc_html_e( '6 days', 'bakehour' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
