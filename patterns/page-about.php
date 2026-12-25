<?php
/**
 * Title: About page
 * Slug: bakehour/page-about
 * Categories: about
 * Description: The story of the bakery and its morning. Use it with the "Night page" template.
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
<p class="is-style-bakehour-time"><?php esc_html_e( '3:00', 'bakehour' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"bottom"} -->
<div class="wp-block-column is-vertically-aligned-bottom"><!-- wp:heading {"level":1,"fontSize":"display"} -->
<h1 class="wp-block-heading has-display-font-size"><?php esc_html_e( 'Faisal is up before the birds', 'bakehour' ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"bottom"} -->
<div class="wp-block-column is-vertically-aligned-bottom"><!-- wp:paragraph -->
<p><?php esc_html_e( 'One baker, one oven and a street that smells of toast.', 'bakehour' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"verticalAlignment":"top","align":"wide","className":"is-style-bakehour-day"} -->
<div class="wp-block-columns are-vertically-aligned-top alignwide is-style-bakehour-day"><!-- wp:column {"verticalAlignment":"top"} -->
<div class="wp-block-column is-vertically-aligned-top"><!-- wp:paragraph {"className":"is-style-bakehour-time"} -->
<p class="is-style-bakehour-time"><?php esc_html_e( 'The story', 'bakehour' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"top"} -->
<div class="wp-block-column is-vertically-aligned-top"><!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><?php esc_html_e( 'Faisal Ahammad learned to bake in his aunt\'s kitchen, where the recipe was always the same: a bit more water than you think.', 'bakehour' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'He opened on Miller Lane with a second-hand oven and a list of four breads. The oven is still here. The list is longer, but not by much, because everything on it has to be good enough to eat plain.', 'bakehour' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'The starter is called Gladys. She is older than the shop and has her own shelf.', 'bakehour' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"top"} -->
<div class="wp-block-column is-vertically-aligned-top"></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"band-2","textColor":"early-text","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-early-text-color has-text-color has-band-2-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"verticalAlignment":"top","align":"wide","className":"is-style-bakehour-day"} -->
<div class="wp-block-columns are-vertically-aligned-top alignwide is-style-bakehour-day"><!-- wp:column {"verticalAlignment":"top"} -->
<div class="wp-block-column is-vertically-aligned-top"></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"top"} -->
<div class="wp-block-column is-vertically-aligned-top"><!-- wp:heading {"fontSize":"heading"} -->
<h2 class="wp-block-heading has-heading-font-size"><?php esc_html_e( 'Before the door opens', 'bakehour' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:table {"hasFixedLayout":false,"className":"is-style-bakehour-ruled"} -->
<figure class="wp-block-table is-style-bakehour-ruled"><table><tbody><tr><td><?php esc_html_e( 'Mix the first dough', 'bakehour' ); ?></td><td><?php esc_html_e( '3:00', 'bakehour' ); ?></td></tr><tr><td><?php esc_html_e( 'Light the oven', 'bakehour' ); ?></td><td><?php esc_html_e( '4:00', 'bakehour' ); ?></td></tr><tr><td><?php esc_html_e( 'Shape and score', 'bakehour' ); ?></td><td><?php esc_html_e( '4:45', 'bakehour' ); ?></td></tr><tr><td><?php esc_html_e( 'First loaves in', 'bakehour' ); ?></td><td><?php esc_html_e( '5:10', 'bakehour' ); ?></td></tr><tr><td><?php esc_html_e( 'Unlock the green door', 'bakehour' ); ?></td><td><?php esc_html_e( '6:00', 'bakehour' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"top"} -->
<div class="wp-block-column is-vertically-aligned-top"></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"band-5","textColor":"late-text","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-late-text-color has-text-color has-band-5-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"verticalAlignment":"top","align":"wide","className":"is-style-bakehour-day"} -->
<div class="wp-block-columns are-vertically-aligned-top alignwide is-style-bakehour-day"><!-- wp:column {"verticalAlignment":"top"} -->
<div class="wp-block-column is-vertically-aligned-top"><!-- wp:paragraph {"className":"is-style-bakehour-time"} -->
<p class="is-style-bakehour-time"><?php esc_html_e( 'Our flour', 'bakehour' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"top"} -->
<div class="wp-block-column is-vertically-aligned-top"><!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"500"}},"fontSize":"heading"} -->
<p class="has-heading-font-size" style="font-style:normal;font-weight:500"><?php esc_html_e( 'It comes from a mill eleven miles up the river. We know the miller, and he knows when we are cross.', 'bakehour' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"top"} -->
<div class="wp-block-column is-vertically-aligned-top"></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
