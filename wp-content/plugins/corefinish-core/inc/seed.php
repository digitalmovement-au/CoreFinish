<?php
/** Creates the starter content. Safe to run twice: existing items (matched by address) are never changed. */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_post_cf_seed', function () {
	check_admin_referer( 'cf_seed' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Only an administrator can do this.' );
	}
	$n = cf_seed();
	wp_safe_redirect( admin_url( 'admin.php?page=corefinish&seeded=' . $n ) );
	exit;
} );
add_action( 'admin_notices', function () {
	if ( isset( $_GET['page'], $_GET['seeded'] ) && 'corefinish' === $_GET['page'] ) {
		echo '<div class="notice notice-success"><p>' . (int) $_GET['seeded'] . ' items added.</p></div>';
	}
} );
if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command( 'corefinish seed', function () { WP_CLI::success( cf_seed() . ' items added.' ); } );
}

/** Lines to block markup. "## " starts a heading. */
function cf_seed_blocks( $lines ) {
	$out = '';
	foreach ( $lines as $l ) {
		$out .= 0 === strpos( $l, '## ' )
			? "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . esc_html( substr( $l, 3 ) ) . "</h2>\n<!-- /wp:heading -->\n\n"
			: "<!-- wp:paragraph -->\n<p>" . esc_html( $l ) . "</p>\n<!-- /wp:paragraph -->\n\n";
	}
	return $out;
}

/** Copy a bundled photo into the media library once. */
function cf_seed_image( $name, $alt = '' ) {
	$have = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'meta_key' => 'cf_seed', 'meta_value' => $name, 'fields' => 'ids', 'posts_per_page' => 1 ) );
	if ( $have ) {
		return $have[0];
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$up = wp_upload_bits( "$name.webp", null, file_get_contents( CF_CORE_DIR . "seed/$name.webp" ) ); // phpcs:ignore
	if ( ! empty( $up['error'] ) ) {
		return 0;
	}
	$id = wp_insert_attachment( array( 'post_title' => $alt, 'post_mime_type' => 'image/webp', 'post_status' => 'inherit' ), $up['file'] );
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $up['file'] ) );
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	update_post_meta( $id, 'cf_seed', $name );
	return $id;
}

function cf_seed() {
	$data  = require CF_CORE_DIR . 'inc/seed-content.php';
	$count = 0;
	$alts  = array(
		'weatherboard-verandah' => 'White weatherboard house with a panelled front door, timber verandah and charcoal front stairs',
		'kitchen-island'        => 'Open-plan kitchen with white walls, a long island bench and dark timber cabinets',
		'battens-garden-wall'   => 'Back garden with a charcoal rendered wall, painted battens and a lit covered deck',
		'split-level-living'    => 'Living room with white walls and ceiling, a cream sofa and framed prints',
		'dining-to-kitchen'     => 'View from a deck table into a white kitchen and living area with an open timber stair',
	);

	$add = function ( $type, $slug, $d, $parent = 0, $order = 0 ) use ( &$count, $alts ) {
		$path = $parent ? get_page_uri( $parent ) . '/' . $slug : $slug;
		$have = get_page_by_path( $path, OBJECT, $type );
		if ( $have ) {
			return $have->ID;
		}
		$meta = array();
		foreach ( array( 'h1', 'desc', 'includes', 'faq', 'homes', 'nearby', 'points', 'steps', 'noindex' ) as $k ) {
			if ( ! empty( $d[ $k ] ) ) {
				$meta[ 'cf_' . $k ] = $d[ $k ];
			}
		}
		$id = wp_insert_post( wp_slash( array(
			'post_type'    => $type,
			'post_status'  => $d['status'] ?? 'publish',
			'post_name'    => $slug,
			'post_title'   => $d['title'],
			'post_excerpt' => $d['excerpt'] ?? '',
			'post_content' => cf_seed_blocks( $d['body'] ?? array() ),
			'post_parent'  => $parent,
			'menu_order'   => $order,
			'meta_input'   => $meta,
		) ) );
		if ( ! empty( $d['image'] ) ) {
			set_post_thumbnail( $id, cf_seed_image( $d['image'], $alts[ $d['image'] ] ) );
		}
		$count++;
		return $id;
	};

	$ids = array();
	foreach ( $data['pages'] as $slug => $d ) {
		$ids[ $slug ] = $add( 'page', $slug, $d );
	}
	$i = 0;
	foreach ( $data['services'] as $slug => $d ) {
		$ids[ $slug ] = $add( 'cf_service', $slug, $d, 0, $i++ );
	}
	$i = 0;
	foreach ( $data['regions'] as $slug => $d ) {
		$ids[ $slug ] = $add( 'cf_location', $slug, $d, 0, $i++ );
	}
	$add( 'cf_location', $data['suburb']['slug'], $data['suburb'] + array( 'noindex' => '1' ), $ids['brisbane'] );
	$add( 'cf_landing', $data['landing']['slug'], $data['landing'] );

	foreach ( array( 'interior', 'exterior', 'commercial' ) as $t ) {
		if ( ! term_exists( $t, 'cf_project_type' ) ) {
			wp_insert_term( ucfirst( $t ), 'cf_project_type', array( 'slug' => $t ) );
		}
	}
	foreach ( $data['projects'] as $n => $p ) {
		$slug = sanitize_title( $p[0] );
		$new  = ! get_page_by_path( $slug, OBJECT, 'cf_project' );
		$pid  = $add( 'cf_project', $slug, array( 'title' => $p[0], 'excerpt' => $p[1], 'image' => $p[3] ), 0, $n );
		if ( $new ) {
			wp_set_object_terms( $pid, $p[2], 'cf_project_type' );
		}
	}

	if ( 'page' !== get_option( 'show_on_front' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['home'] );
	}
	if ( ! get_option( 'wp_page_for_privacy_policy' ) || 'publish' !== get_post_status( get_option( 'wp_page_for_privacy_policy' ) ) ) {
		update_option( 'wp_page_for_privacy_policy', $ids['privacy'] );
	}
	if ( ! get_option( 'permalink_structure' ) ) {
		global $wp_rewrite;
		$wp_rewrite->set_permalink_structure( '/%postname%/' );
	}
	cf_register_types(); // Again, because WordPress skips address rules while permalinks are off.
	cf_seed_menus( $ids, $data );
	flush_rewrite_rules();
	return $count;
}

function cf_seed_menus( $ids, $data ) {
	if ( wp_get_nav_menu_object( 'Main menu' ) ) {
		return;
	}
	$menu = wp_create_nav_menu( 'Main menu' );
	$item = function ( $title, $type, $id, $parent = 0 ) use ( $menu ) {
		static $pos = 0;
		$a = array( 'menu-item-title' => $title, 'menu-item-status' => 'publish', 'menu-item-parent-id' => $parent, 'menu-item-position' => ++$pos );
		$a += 'archive' === $type
			? array( 'menu-item-type' => 'post_type_archive', 'menu-item-object' => $id )
			: array( 'menu-item-type' => 'post_type', 'menu-item-object' => $type, 'menu-item-object-id' => $id );
		return wp_update_nav_menu_item( $menu, 0, $a );
	};
	$s = $item( 'Services', 'archive', 'cf_service' );
	foreach ( $data['services'] as $slug => $d ) {
		$item( $d['title'], 'cf_service', $ids[ $slug ], $s );
	}
	$item( 'Projects', 'page', $ids['projects'] );
	$a = $item( 'Service areas', 'archive', 'cf_location' );
	foreach ( $data['regions'] as $slug => $d ) {
		$item( $d['title'], 'cf_location', $ids[ $slug ], $a );
	}
	$b = $item( 'About', 'page', $ids['about'] );
	$item( 'Our process', 'page', $ids['our-process'], $b );
	$item( 'Warranty', 'page', $ids['warranty'], $b );
	$item( 'Reviews', 'page', $ids['reviews'] );
	$item( 'Contact', 'page', $ids['contact'] );
	set_theme_mod( 'nav_menu_locations', array_merge( (array) get_theme_mod( 'nav_menu_locations', array() ), array( 'primary' => $menu ) ) );
}
