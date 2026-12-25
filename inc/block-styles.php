<?php
/**
 * Block styles. Their CSS lives in style.css.
 *
 * @package Bakehour
 * @since 0.1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'bakehour_register_block_styles' ) ) {
	/**
	 * Registers the theme's block styles.
	 *
	 * @since 0.1.0
	 */
	function bakehour_register_block_styles() {
		$styles = array(
			'core/columns'       => array(
				'bakehour-day'    => __( 'Time, name, details', 'bakehour' ),
				'bakehour-halves' => __( 'Two halves', 'bakehour' ),
				'bakehour-beside' => __( 'Text with details beside', 'bakehour' ),
			),
			'core/group'         => array(
				'bakehour-warm-long'   => __( 'Warm for a long time', 'bakehour' ),
				'bakehour-warm-medium' => __( 'Warm for a while', 'bakehour' ),
				'bakehour-warm-short'  => __( 'Warm for a short time', 'bakehour' ),
				'bakehour-warm-none'   => __( 'Not warm', 'bakehour' ),
			),
			'core/paragraph'     => array(
				'bakehour-time'    => __( 'Time', 'bakehour' ),
				'bakehour-key'     => __( 'Color key', 'bakehour' ),
				'bakehour-tagline' => __( 'Closing line', 'bakehour' ),
			),
			'core/post-template' => array(
				'bakehour-daybreak' => __( 'Night to daylight', 'bakehour' ),
				'bakehour-rows'     => __( 'Ruled rows', 'bakehour' ),
				'bakehour-list'     => __( 'Short list', 'bakehour' ),
			),
			'core/table'         => array(
				'bakehour-ruled' => __( 'Price list', 'bakehour' ),
			),
		);

		foreach ( $styles as $block => $block_styles ) {
			foreach ( $block_styles as $name => $label ) {
				register_block_style(
					$block,
					array(
						'name'  => $name,
						'label' => $label,
					)
				);
			}
		}
	}
}
add_action( 'init', 'bakehour_register_block_styles' );
