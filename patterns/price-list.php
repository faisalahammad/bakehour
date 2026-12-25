<?php
/**
 * Title: Price list
 * Slug: bakehour/price-list
 * Categories: services
 * Description: Two short price lists on a pale band.
 *
 * @package Bakehour
 * @since 0.1.0
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"band-8","textColor":"late-text","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-late-text-color has-text-color has-band-8-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"align":"wide","className":"is-style-bakehour-day"} -->
<div class="wp-block-columns alignwide is-style-bakehour-day"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"is-style-bakehour-time"} -->
<p class="is-style-bakehour-time"><?php esc_html_e( 'All day', 'bakehour' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:columns {"className":"is-style-bakehour-halves"} -->
<div class="wp-block-columns is-style-bakehour-halves"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'To drink', 'bakehour' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:table {"hasFixedLayout":false,"className":"is-style-bakehour-ruled"} -->
<figure class="wp-block-table is-style-bakehour-ruled"><table><tbody><tr><td><?php esc_html_e( 'Filter coffee', 'bakehour' ); ?></td><td><?php esc_html_e( '$2.60', 'bakehour' ); ?></td></tr><tr><td><?php esc_html_e( 'Flat white', 'bakehour' ); ?></td><td><?php esc_html_e( '$3.20', 'bakehour' ); ?></td></tr><tr><td><?php esc_html_e( 'Pot of tea', 'bakehour' ); ?></td><td><?php esc_html_e( '$2.40', 'bakehour' ); ?></td></tr><tr><td><?php esc_html_e( 'Fresh orange juice', 'bakehour' ); ?></td><td><?php esc_html_e( '$3.50', 'bakehour' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'To take home', 'bakehour' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:table {"hasFixedLayout":false,"className":"is-style-bakehour-ruled"} -->
<figure class="wp-block-table is-style-bakehour-ruled"><table><tbody><tr><td><?php esc_html_e( 'Plum jam from Miller Lane', 'bakehour' ); ?></td><td><?php esc_html_e( '$5.50', 'bakehour' ); ?></td></tr><tr><td><?php esc_html_e( 'Sourdough starter in a jar', 'bakehour' ); ?></td><td><?php esc_html_e( '$4.00', 'bakehour' ); ?></td></tr><tr><td><?php esc_html_e( 'Stoneground flour, 1 kg', 'bakehour' ); ?></td><td><?php esc_html_e( '$3.80', 'bakehour' ); ?></td></tr><tr><td><?php esc_html_e( 'Linen bread bag', 'bakehour' ); ?></td><td><?php esc_html_e( '$9.00', 'bakehour' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
