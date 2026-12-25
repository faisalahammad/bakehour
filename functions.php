<?php
/**
 * Bakehour functions and definitions.
 *
 * @package Bakehour
 * @since 0.1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require get_template_directory() . '/inc/block-styles.php';
require get_template_directory() . '/inc/bakes.php';
require get_template_directory() . '/inc/template-tags.php';

if ( ! function_exists( 'bakehour_setup' ) ) {
	/**
	 * Loads the stylesheet in the editor, so it matches the front end.
	 *
	 * @since 0.1.0
	 */
	function bakehour_setup() {
		add_editor_style( 'style.css' );
	}
}
add_action( 'after_setup_theme', 'bakehour_setup' );

if ( ! function_exists( 'bakehour_enqueue_styles' ) ) {
	/**
	 * Enqueues the theme stylesheet on the front end.
	 *
	 * @since 0.1.0
	 */
	function bakehour_enqueue_styles() {
		wp_enqueue_style(
			'bakehour-style',
			get_stylesheet_uri(),
			array(),
			wp_get_theme()->get( 'Version' )
		);
	}
}
add_action( 'wp_enqueue_scripts', 'bakehour_enqueue_styles' );

if ( ! function_exists( 'bakehour_comment_form_heading' ) ) {
	/**
	 * Uses a second level heading for the comment form, so no heading level is skipped.
	 *
	 * @since 0.1.0
	 *
	 * @param array $defaults Default comment form arguments.
	 * @return array
	 */
	function bakehour_comment_form_heading( $defaults ) {
		$defaults['title_reply_before'] = '<h2 id="reply-title" class="comment-reply-title">';
		$defaults['title_reply_after']  = '</h2>';

		return $defaults;
	}
}
add_filter( 'comment_form_defaults', 'bakehour_comment_form_heading' );

if ( ! function_exists( 'bakehour_focusable_code' ) ) {
	/**
	 * Lets keyboard users scroll long lines in the Code block.
	 *
	 * @since 0.1.0
	 *
	 * @param string $block_content Rendered block.
	 * @return string
	 */
	function bakehour_focusable_code( $block_content ) {
		$processor = new WP_HTML_Tag_Processor( $block_content );
		if ( $processor->next_tag( 'pre' ) ) {
			$processor->set_attribute( 'tabindex', '0' );
		}

		return $processor->get_updated_html();
	}
}
add_filter( 'render_block_core/code', 'bakehour_focusable_code' );
