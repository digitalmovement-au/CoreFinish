<?php
/** Content types. */

defined( 'ABSPATH' ) || exit;

function cf_register_types() {
	$t = function ( $one, $many ) {
		return array(
			'name'          => $many,
			'singular_name' => $one,
			'add_new_item'  => "Add $one",
			'edit_item'     => "Edit $one",
			'new_item'      => "New $one",
			'view_item'     => "View $one",
			'all_items'     => $many,
			'search_items'  => "Search $many",
			'not_found'     => "No $many yet",
		);
	};

	register_post_type( 'cf_service', array(
		'labels'       => $t( 'Service', 'Services' ),
		'public'       => true,
		'has_archive'  => 'services',
		'rewrite'      => array( 'slug' => 'services', 'with_front' => false ),
		'show_in_rest' => true,
		'menu_icon'    => 'dashicons-admin-customizer',
		'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ),
	) );

	// Region hubs are top level; suburb pages are their children: /service-areas/brisbane/paddington/
	register_post_type( 'cf_location', array(
		'labels'       => $t( 'Service area', 'Service areas' ),
		'public'       => true,
		'hierarchical' => true,
		'has_archive'  => 'service-areas',
		'rewrite'      => array( 'slug' => 'service-areas', 'with_front' => false ),
		'show_in_rest' => true,
		'menu_icon'    => 'dashicons-location-alt',
		'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ),
	) );

	// Google Ads landing pages: noindex, no site navigation.
	register_post_type( 'cf_landing', array(
		'labels'              => $t( 'Ad landing page', 'Ad landing pages' ),
		'public'              => true,
		'exclude_from_search' => true,
		'show_in_nav_menus'   => false,
		'rewrite'             => array( 'slug' => 'lp', 'with_front' => false ),
		'show_in_rest'        => true,
		'menu_icon'           => 'dashicons-megaphone',
		'supports'            => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
	) );

	// Projects have no pages of their own, so a small gallery does not create thin pages.
	register_post_type( 'cf_project', array(
		'labels'             => $t( 'Project', 'Projects' ),
		'public'             => false,
		'show_ui'            => true,
		'show_in_rest'       => true,
		'menu_icon'          => 'dashicons-format-gallery',
		'supports'           => array( 'title', 'excerpt', 'thumbnail', 'page-attributes' ),
	) );
	register_taxonomy( 'cf_project_type', 'cf_project', array(
		'labels'            => array( 'name' => 'Project types', 'singular_name' => 'Project type' ),
		'public'            => false,
		'show_ui'           => true,
		'show_in_rest'      => true,
		'show_admin_column' => true,
		'hierarchical'      => true,
	) );

	register_post_type( 'cf_review', array(
		'labels'    => $t( 'Review', 'Reviews' ),
		'public'    => false,
		'show_ui'   => true,
		'menu_icon' => 'dashicons-star-filled',
		'supports'  => array( 'title', 'editor', 'page-attributes' ),
	) );

	// Leads hold customers' personal details, so only administrators can open them.
	$admin = 'manage_options';
	register_post_type( 'cf_lead', array(
		'labels'       => $t( 'Quote request', 'Quote requests' ),
		'public'       => false,
		'show_ui'      => true,
		'menu_icon'    => 'dashicons-email-alt',
		'supports'     => array( 'title' ),
		'can_export'   => false,
		'map_meta_cap' => false,
		'capabilities' => array(
			'edit_post' => $admin, 'read_post' => $admin, 'delete_post' => $admin, 'edit_posts' => $admin,
			'edit_others_posts' => $admin, 'publish_posts' => $admin, 'read_private_posts' => $admin,
			'delete_posts' => $admin, 'delete_others_posts' => $admin, 'create_posts' => 'do_not_allow',
		),
	) );
}
add_action( 'init', 'cf_register_types' );

add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() || ! $q->is_main_query() ) {
		return;
	}
	if ( $q->is_post_type_archive( array( 'cf_service', 'cf_location' ) ) ) {
		$q->set( 'orderby', array( 'menu_order' => 'ASC', 'title' => 'ASC' ) );
		$q->set( 'posts_per_page', 100 );
		if ( $q->is_post_type_archive( 'cf_location' ) ) {
			$q->set( 'post_parent', 0 );
		}
	}
} );

/** Ordered list of published items of a type. */
function cf_items( $type, $args = array() ) {
	return get_posts( array_merge( array(
		'post_type'      => $type,
		'posts_per_page' => 100,
		'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
	), $args ) );
}
