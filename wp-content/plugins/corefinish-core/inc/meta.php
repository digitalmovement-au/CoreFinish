<?php
/** Extra fields on each content type, using core only (no ACF needed). */

defined( 'ABSPATH' ) || exit;

function cf_meta_fields( $type ) {
	$faq  = array( 'textarea', 'Questions and answers', 'Question on one line, answer on the next. Leave a blank line between questions.' );
	$desc = array( 'textarea', 'Google description', 'About 150 characters. Ignored if an SEO plugin is active.' );
	$h1   = array( 'text', 'Page headline', 'Leave empty to use the title.' );
	$all  = array(
		'cf_service'  => array(
			'cf_h1'       => $h1,
			'cf_includes' => array( 'textarea', 'What is included', 'One item per line.' ),
			'cf_faq'      => $faq,
			'cf_desc'     => $desc,
		),
		'cf_location' => array(
			'cf_h1'      => $h1,
			'cf_homes'   => array( 'textarea', 'Homes in this area', 'What the housing is like and what that means for painting. Write this fresh for every suburb.' ),
			'cf_nearby'  => array( 'text', 'Nearby suburbs', 'Separate with commas. Suburbs that have their own page become links.' ),
			'cf_faq'     => $faq,
			'cf_desc'    => $desc,
			'cf_noindex' => array( 'checkbox', 'Hide from Google', 'Tick while the page is a draft or a sample.' ),
		),
		'cf_landing'  => array(
			'cf_h1'      => array( 'text', 'Headline', 'Match the ad group, for example "House painters in Brisbane".' ),
			'cf_points'  => array( 'textarea', 'Selling points', 'One per line. Three or four is enough.' ),
			'cf_service' => array( 'text', 'Service preselected in the form', 'Must match a service name exactly.' ),
			'cf_faq'     => $faq,
		),
		'cf_review'   => array(
			'cf_suburb' => array( 'text', 'Suburb', '' ),
			'cf_stars'  => array( 'number', 'Stars (1 to 5)', '' ),
			'cf_source' => array( 'text', 'Where it was posted', 'For example Google.' ),
		),
		'page'        => array(
			'cf_h1'    => $h1,
			'cf_steps' => array( 'textarea', 'Process steps', 'Our process page only. Step name on one line, what happens on the next. Leave a blank line between steps.' ),
			'cf_faq'   => $faq,
			'cf_desc'  => $desc,
		),
	);
	return $all[ $type ] ?? array();
}

add_action( 'add_meta_boxes', function ( $type ) {
	if ( cf_meta_fields( $type ) ) {
		add_meta_box( 'cf_meta', 'Core Finish fields', 'cf_meta_box', $type, 'normal', 'high' );
	}
} );

function cf_meta_box( $post ) {
	wp_nonce_field( 'cf_meta', 'cf_meta_nonce' );
	foreach ( cf_meta_fields( $post->post_type ) as $key => list( $kind, $label, $help ) ) {
		$v = get_post_meta( $post->ID, $key, true );
		echo '<p><label for="' . esc_attr( $key ) . '"><strong>' . esc_html( $label ) . '</strong></label><br>';
		if ( 'textarea' === $kind ) {
			echo '<textarea class="widefat" rows="6" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '">' . esc_textarea( $v ) . '</textarea>';
		} elseif ( 'checkbox' === $kind ) {
			echo '<input type="checkbox" value="1" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" ' . checked( $v, '1', false ) . '>';
		} else {
			$range = 'number' === $kind ? ' min="1" max="5"' : '';
			echo '<input class="widefat" type="' . esc_attr( $kind ) . '"' . $range . ' id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $v ) . '">';
		}
		echo $help ? '<br><span class="description">' . esc_html( $help ) . '</span>' : '';
		echo '</p>';
	}
}

add_action( 'save_post', function ( $id, $post ) {
	if ( ! isset( $_POST['cf_meta_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['cf_meta_nonce'] ), 'cf_meta' )
		|| ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $id ) || ! current_user_can( 'edit_post', $id ) ) {
		return;
	}
	foreach ( cf_meta_fields( $post->post_type ) as $key => $f ) {
		$v = isset( $_POST[ $key ] ) ? sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) ) : '';
		if ( '' === $v ) {
			delete_post_meta( $id, $key );
		} else {
			update_post_meta( $id, $key, wp_slash( $v ) );
		}
	}
}, 10, 2 );

function cf_meta( $key, $id = 0 ) {
	return (string) get_post_meta( $id ? $id : get_the_ID(), $key, true );
}

/** Headline: the custom one if set, else the title. */
function cf_headline( $id = 0 ) {
	$h = cf_meta( 'cf_h1', $id );
	return $h ? $h : get_the_title( $id );
}

/** One-per-line field as an array. */
function cf_lines( $key, $id = 0 ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\R/', cf_meta( $key, $id ) ) ) ) );
}

/** Field written as "heading, newline, text, blank line" returned as [heading, text] pairs. */
function cf_pairs( $key, $id = 0 ) {
	$out = array();
	foreach ( preg_split( '/\R\s*\R/', trim( cf_meta( $key, $id ) ) ) as $block ) {
		$parts = preg_split( '/\R/', trim( $block ), 2 );
		if ( 2 === count( $parts ) ) {
			$out[] = array( trim( $parts[0] ), trim( $parts[1] ) );
		}
	}
	return $out;
}

function cf_faqs( $id = 0 ) {
	return cf_pairs( 'cf_faq', $id );
}
