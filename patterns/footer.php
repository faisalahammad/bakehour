<?php
/**
 * Title: Footer
 * Slug: bakehour/footer
 * Categories: footer
 * Description: A dark band with a closing line, the copyright and a credit.
 * Block Types: core/template-part/footer
 *
 * @package Bakehour
 * @since 0.1.0
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|40"}}},"backgroundColor":"band-1","textColor":"early-text","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-early-text-color has-text-color has-band-1-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"is-style-bakehour-tagline"} -->
<p class="is-style-bakehour-tagline"><?php esc_html_e( 'Lights out. We start again at 4:00.', 'bakehour' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--60)"><!-- wp:group {"style":{"spacing":{"blockGap":"0.3rem"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p>© <?php echo esc_html( wp_date( 'Y' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:site-title {"level":0,"isLink":false,"className":"bakehour-plain-title"} /--></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php
printf(
	/* translators: %s: theme name, linked to the theme author's website. */
	esc_html__( 'Built with %s', 'bakehour' ),
	'<a href="' . esc_url( 'https://faisalahammad.com' ) . '" rel="nofollow">Bakehour</a>'
);
?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
