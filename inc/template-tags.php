<?php
/**
 * Helpers used by the patterns.
 *
 * @package Bakehour
 * @since 0.1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'bakehour_page_url' ) ) {
	/**
	 * Finds the address of a page by its slug, so sample links never lead to a missing page.
	 *
	 * @since 0.1.0
	 *
	 * @param string $slug Page slug.
	 * @return string Address of the published page, or of the homepage when there is none.
	 */
	function bakehour_page_url( $slug ) {
		$page = get_page_by_path( $slug );

		return $page && 'publish' === $page->post_status ? get_permalink( $page ) : home_url( '/' );
	}
}
