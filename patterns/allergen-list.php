<?php
/**
 * Title: Allergen list
 * Slug: bakehour/allergen-list
 * Categories: text
 * Description: A table of bakes and what they contain.
 * Post Types: page
 *
 * @package Bakehour
 * @since 0.1.0
 */

?>
<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><?php esc_html_e( 'We bake everything in one room, so we cannot promise that any item is free from traces.', 'bakehour' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'If you have a serious allergy, please talk to us before you buy.', 'bakehour' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:table {"hasFixedLayout":false,"align":"wide","className":"is-style-bakehour-ruled"} -->
<figure class="wp-block-table alignwide is-style-bakehour-ruled"><table><thead><tr><th><?php esc_html_e( 'Bake', 'bakehour' ); ?></th><th><?php esc_html_e( 'Contains', 'bakehour' ); ?></th></tr></thead><tbody><tr><td><?php esc_html_e( 'Country sourdough', 'bakehour' ); ?></td><td><?php esc_html_e( 'Wheat', 'bakehour' ); ?></td></tr><tr><td><?php esc_html_e( 'Butter croissants', 'bakehour' ); ?></td><td><?php esc_html_e( 'Wheat, milk, egg', 'bakehour' ); ?></td></tr><tr><td><?php esc_html_e( 'Cinnamon buns', 'bakehour' ); ?></td><td><?php esc_html_e( 'Wheat, milk, egg', 'bakehour' ); ?></td></tr><tr><td><?php esc_html_e( 'Seeded rye', 'bakehour' ); ?></td><td><?php esc_html_e( 'Rye, wheat', 'bakehour' ); ?></td></tr><tr><td><?php esc_html_e( 'Potato focaccia', 'bakehour' ); ?></td><td><?php esc_html_e( 'Wheat', 'bakehour' ); ?></td></tr><tr><td><?php esc_html_e( 'Baguettes', 'bakehour' ); ?></td><td><?php esc_html_e( 'Wheat', 'bakehour' ); ?></td></tr><tr><td><?php esc_html_e( 'Oat cookies', 'bakehour' ); ?></td><td><?php esc_html_e( 'Oats, wheat, milk', 'bakehour' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table -->
