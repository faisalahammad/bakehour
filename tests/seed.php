<?php
/**
 * Sample content for local development and tests.
 *
 * @package Bakehour
 */

$GLOBALS['wp_rewrite']->set_permalink_structure( '/%postname%/' );
$GLOBALS['wp_rewrite']->flush_rules();
update_option( 'blogname', 'Ahammad Bakery' );
wp_update_user(
	array(
		'ID'           => 1,
		'display_name' => 'Faisal Ahammad',
	)
);
wp_delete_post( 1, true );
wp_delete_post( 2, true );

$bakehour_bakes    = wp_insert_term( 'Bakes', 'category', array( 'slug' => 'bakes' ) );
$bakehour_bakes    = (int) $bakehour_bakes['term_id'];
$bakehour_bread    = wp_insert_term(
	'Bread',
	'category',
	array(
		'slug'        => 'bread',
		'description' => 'Loaves, flour and everything Gladys has opinions about.',
	)
);
$bakehour_bread    = (int) $bakehour_bread['term_id'];
$bakehour_registry = WP_Block_Patterns_Registry::get_instance();

$bakehour_items = array(
	'Baguettes'         => 'The second bake, timed for lunch.',
	'Potato focaccia'   => 'Rosemary and sea salt. Cut to order.',
	'Country sourdough' => 'Dark crust, open crumb, two days in the making.',
	'Seeded rye'        => 'Dense, a little sour and better on day two.',
);
$bakehour_index = 0;
foreach ( $bakehour_items as $bakehour_name => $bakehour_text ) {
	++$bakehour_index;
	wp_insert_post(
		array(
			'post_author'   => 1,
			'post_title'    => $bakehour_name,
			'post_excerpt'  => $bakehour_text,
			'post_content'  => $bakehour_registry->get_registered( 'bakehour/bake-details' )['content'],
			'post_status'   => 'publish',
			'post_date'     => sprintf( '2026-01-%02d 09:00:00', $bakehour_index ),
			'post_category' => array( $bakehour_bakes ),
		)
	);
}

$bakehour_quote = $bakehour_registry->get_registered( 'bakehour/band-quote' )['content'];
$bakehour_posts = array(
	'What to do with half a baguette'             => 'Four ideas, and only one of them is croutons.',
	'A short defense of the burnt edge'           => 'Dark is not burnt. Mostly.',
	'The morning the oven would not light'        => 'We sold cold sandwiches and learned who our friends are.',
	'New flour from the mill up the river'        => 'A darker, thirstier flour, and a week of flat bread while we learned it.',
	'How to keep a loaf good until Friday'        => 'Cut side down, no fridge, and one trick with a wet hand.',
	'Why the rye sells out before the croissants' => 'It is not the flavor. It is the number nine bus.',
);
$bakehour_index = 0;
foreach ( $bakehour_posts as $bakehour_name => $bakehour_text ) {
	++$bakehour_index;
	$bakehour_id = wp_insert_post(
		array(
			'post_author'   => 1,
			'post_title'    => $bakehour_name,
			'post_excerpt'  => $bakehour_text,
			'post_content'  => '<!-- wp:paragraph {"fontSize":"large"} --><p class="has-large-font-size">For two years I blamed the croissants. Then I started writing down who came in, and when.</p><!-- /wp:paragraph --><!-- wp:heading --><h2 class="wp-block-heading">What the notebook said</h2><!-- /wp:heading --><!-- wp:paragraph --><p>On rye days we sell thirty loaves in the first half hour.</p><!-- /wp:paragraph -->' . $bakehour_quote . '<!-- wp:paragraph --><p>I thought about baking more. The oven holds what it holds, and a rushed rye is a brick.</p><!-- /wp:paragraph --><!-- wp:code --><pre class="wp-block-code"><code>' . str_repeat( 'flour water salt ', 14 ) . '</code></pre><!-- /wp:code -->',
			'post_status'   => 'publish',
			'post_date'     => sprintf( '2026-%02d-12 09:00:00', $bakehour_index + 1 ),
			'post_category' => array( $bakehour_bread ),
			'tags_input'    => array( 'rye', 'the shop' ),
		)
	);
}

$bakehour_comment = wp_insert_comment(
	array(
		'comment_post_ID'  => $bakehour_id,
		'comment_author'   => 'Nadia Karim',
		'comment_content'  => 'I am on that bus. I would like to say sorry to everyone behind me.',
		'comment_approved' => 1,
	)
);
wp_insert_comment(
	array(
		'comment_post_ID'  => $bakehour_id,
		'comment_author'   => 'Faisal Ahammad',
		'comment_content'  => 'Your loaf is on the hook by the till, Nadia.',
		'comment_approved' => 1,
		'comment_parent'   => $bakehour_comment,
	)
);

$bakehour_pages = array(
	'Menu'          => array( 'page-menu', 'page-night' ),
	'Visit'         => array( 'page-visit', 'page-sunrise' ),
	'About'         => array( 'page-about', 'page-night' ),
	'Allergen list' => array( 'allergen-list', '' ),
);
$bakehour_index = 0;
foreach ( $bakehour_pages as $bakehour_name => $bakehour_page ) {
	++$bakehour_index;
	wp_insert_post(
		array(
			'post_author'    => 1,
			'post_type'      => 'page',
			'post_title'     => $bakehour_name,
			'post_content'   => $bakehour_registry->get_registered( 'bakehour/' . $bakehour_page[0] )['content'],
			'post_status'    => 'publish',
			'menu_order'     => $bakehour_index,
			'page_template'  => $bakehour_page[1],
			'comment_status' => 'closed',
		)
	);
}
