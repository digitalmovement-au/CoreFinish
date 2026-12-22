<?php
/** Core Finish theme. Presentation only: content types, forms and SEO live in the Core Finish Core plugin. */

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );
	add_theme_support( 'editor-color-palette', array(
		array( 'name' => 'Red', 'slug' => 'red', 'color' => '#D81312' ),
		array( 'name' => 'Charcoal', 'slug' => 'charcoal', 'color' => '#43484C' ),
		array( 'name' => 'White', 'slug' => 'white', 'color' => '#FFFFFF' ),
	) );
	register_nav_menus( array( 'primary' => 'Main menu' ) );
} );

add_action( 'wp_enqueue_scripts', function () {
	foreach ( array( 'css' => 'site.css', 'js' => 'site.js' ) as $dir => $f ) {
		$ver = filemtime( get_theme_file_path( "assets/$dir/$f" ) );
		if ( 'css' === $dir ) {
			wp_enqueue_style( 'corefinish', get_theme_file_uri( "assets/css/$f" ), array(), $ver );
		} else {
			wp_enqueue_script( 'corefinish', get_theme_file_uri( "assets/js/$f" ), array(), $ver, array( 'strategy' => 'defer', 'in_footer' => true ) );
		}
	}
	wp_dequeue_style( 'classic-theme-styles' );
} );

add_action( 'wp_head', function () {
	echo '<link rel="preload" href="' . esc_url( get_theme_file_uri( 'assets/fonts/archivo.woff2' ) ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" href="' . esc_url( get_theme_file_uri( 'assets/img/icon-square.svg' ) ) . '" type="image/svg+xml">' . "\n";
		echo '<link rel="apple-touch-icon" href="' . esc_url( get_theme_file_uri( 'assets/img/touch-icon.png' ) ) . '">' . "\n";
	}
}, 2 );

remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );

/* The theme cannot run without its plugin, so say so instead of failing. */
add_action( 'template_redirect', function () {
	if ( ! function_exists( 'cf_opt' ) ) {
		wp_die( 'Activate the "Core Finish Core" plugin to show this site.', 'Plugin needed', array( 'response' => 503 ) );
	}
}, 0 );
add_action( 'admin_notices', function () {
	if ( ! function_exists( 'cf_opt' ) ) {
		echo '<div class="notice notice-error"><p>The Core Finish theme needs the <strong>Core Finish Core</strong> plugin. Activate it under Plugins.</p></div>';
	}
} );

/** A note only people who can edit the site will see. Used where real content is still to come. */
function cf_note( $text ) {
	if ( current_user_can( 'edit_posts' ) ) {
		echo '<p class="note"><strong>To do, hidden from visitors:</strong> ' . esc_html( $text ) . '</p>';
	}
}

/** The form on this page if it has one, otherwise the contact page. */
function cf_quote_link() {
	$here = is_front_page() || is_page( 'contact' ) || is_singular( array( 'cf_service', 'cf_location', 'cf_landing' ) );
	return $here ? '#quote' : home_url( '/contact/#quote' );
}

/** Get a free quote + call buttons. */
function cf_buttons( $light = false ) {
	echo '<div class="btns"><a class="btn" href="' . esc_url( cf_quote_link() ) . '">Get a free quote</a>';
	echo '<a class="btn btn-line' . ( $light ? ' on-dark' : '' ) . '" href="' . esc_url( cf_tel() ) . '">Call ' . esc_html( cf_opt( 'phone' ) ) . '</a></div>';
}

/** Page opening: headline, intro, buttons and, when there is one, a photo in the logo's C shape. */
function cf_page_head( $h1, $intro = '', $thumb = 0, $buttons = true ) {
	get_template_part( 'template-parts/page-head', null, compact( 'h1', 'intro', 'thumb', 'buttons' ) );
}

function cf_part( $name, $args = array() ) {
	get_template_part( "template-parts/$name", null, $args );
}
