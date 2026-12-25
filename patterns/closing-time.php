<?php
/**
 * Title: Closing time and address
 * Slug: bakehour/closing-time
 * Categories: contact
 * Description: The end of the day, with the address and opening hours.
 *
 * @package Bakehour
 * @since 0.1.0
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"verticalAlignment":"top","align":"wide","className":"is-style-bakehour-day"} -->
<div class="wp-block-columns are-vertically-aligned-top alignwide is-style-bakehour-day"><!-- wp:column {"verticalAlignment":"top"} -->
<div class="wp-block-column is-vertically-aligned-top"><!-- wp:paragraph {"className":"is-style-bakehour-time"} -->
<p class="is-style-bakehour-time"><?php esc_html_e( '15:00', 'bakehour' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"top"} -->
<div class="wp-block-column is-vertically-aligned-top"><!-- wp:heading {"style":{"typography":{"fontStyle":"normal","fontWeight":"500"}},"fontSize":"heading"} -->
<h2 class="wp-block-heading has-heading-font-size" style="font-style:normal;font-weight:500"><?php esc_html_e( 'Doors close. Anything left is half price from 14:30.', 'bakehour' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"700"}}} -->
<p style="font-style:normal;font-weight:700"><a href="<?php echo esc_url( bakehour_page_url( 'visit' ) ); ?>"><?php esc_html_e( 'Plan your visit', 'bakehour' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"top"} -->
<div class="wp-block-column is-vertically-aligned-top"><!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"700"}}} -->
<p style="font-style:normal;font-weight:700"><?php esc_html_e( '14 Miller Lane', 'bakehour' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Next to the old post office', 'bakehour' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Tuesday to Saturday, 6:00 to 15:00', 'bakehour' ); ?><br><?php esc_html_e( 'Sunday, 6:00 to 13:00', 'bakehour' ); ?><br><?php esc_html_e( 'Monday, closed', 'bakehour' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
