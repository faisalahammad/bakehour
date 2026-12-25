<?php
/**
 * Bakes are normal posts in the category with the slug "bakes". This file gives them their own
 * template and keeps them apart from the blog.
 *
 * @package Bakehour
 * @since 0.1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'bakehour_front_page_template' ) ) {
	/**
	 * Respects the Reading settings.
	 *
	 * The front-page template is only used when the homepage shows the latest posts.
	 * When a static page is chosen, that page and its own template are shown instead.
	 *
	 * @since 0.1.0
	 *
	 * @param string[] $templates Template file names.
	 * @return string[]
	 */
	function bakehour_front_page_template( $templates ) {
		return 'page' === get_option( 'show_on_front' ) ? array() : $templates;
	}
}
add_filter( 'frontpage_template_hierarchy', 'bakehour_front_page_template' );

if ( ! function_exists( 'bakehour_separate_bakes' ) ) {
	/**
	 * Leaves bakes out of the blog list, because they have their own section and archive.
	 *
	 * Does nothing unless the site has a category with the slug "bakes".
	 *
	 * @since 0.1.0
	 *
	 * @param WP_Query $query The query about to run.
	 */
	function bakehour_separate_bakes( $query ) {
		if ( is_admin() || ! $query->is_main_query() || ! $query->is_home() ) {
			return;
		}

		$category = get_category_by_slug( 'bakes' );
		if ( ! $category ) {
			return;
		}

		$excluded   = (array) $query->get( 'category__not_in' );
		$excluded[] = $category->term_id;
		$query->set( 'category__not_in', array_filter( $excluded ) );
	}
}
add_action( 'pre_get_posts', 'bakehour_separate_bakes' );

if ( ! function_exists( 'bakehour_exclude_bakes_from_post_navigation' ) ) {
	/**
	 * Keeps bakes out of the previous and next links on blog posts.
	 *
	 * @since 0.1.0
	 *
	 * @param int[]|string $excluded_terms Term IDs to leave out.
	 * @return int[]|string
	 */
	function bakehour_exclude_bakes_from_post_navigation( $excluded_terms ) {
		$category = get_category_by_slug( 'bakes' );
		if ( ! $category || has_category( $category->term_id ) ) {
			return $excluded_terms;
		}

		$excluded_terms   = is_array( $excluded_terms ) ? $excluded_terms : wp_parse_id_list( $excluded_terms );
		$excluded_terms[] = $category->term_id;

		return $excluded_terms;
	}
}
add_filter( 'get_previous_post_excluded_terms', 'bakehour_exclude_bakes_from_post_navigation' );
add_filter( 'get_next_post_excluded_terms', 'bakehour_exclude_bakes_from_post_navigation' );

if ( ! function_exists( 'bakehour_single_bake_template' ) ) {
	/**
	 * Uses the Bake template for posts in the "bakes" category.
	 *
	 * A template chosen in the editor still wins.
	 *
	 * @since 0.1.0
	 *
	 * @param string[] $templates Template file names.
	 * @return string[]
	 */
	function bakehour_single_bake_template( $templates ) {
		$post = get_queried_object();
		if ( $post instanceof WP_Post && 'post' === $post->post_type && ! get_page_template_slug( $post ) && has_category( 'bakes', $post ) ) {
			array_unshift( $templates, 'single-bake.php' );
		}

		return $templates;
	}
}
add_filter( 'single_template_hierarchy', 'bakehour_single_bake_template' );

if ( ! function_exists( 'bakehour_skip_current_bake' ) ) {
	/**
	 * Leaves the bake you are reading out of the list of other bakes.
	 *
	 * @since 0.1.0
	 *
	 * @param array    $query Query arguments.
	 * @param WP_Block $block Block instance.
	 * @return array
	 */
	function bakehour_skip_current_bake( $query, $block ) {
		if ( ! is_single() || ! empty( $block->context['query']['inherit'] ) || ! has_category( 'bakes', get_queried_object_id() ) ) {
			return $query;
		}

		$excluded              = isset( $query['post__not_in'] ) ? (array) $query['post__not_in'] : array();
		$excluded[]            = get_queried_object_id();
		$query['post__not_in'] = $excluded;

		return $query;
	}
}
add_filter( 'query_loop_block_query_vars', 'bakehour_skip_current_bake', 10, 2 );
