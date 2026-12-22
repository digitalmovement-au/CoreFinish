<?php
/**
 * Quote form: validates, stores the request privately, emails Emil and sends the visitor to /thank-you/.
 *
 * No nonce on purpose: the form is public and unauthenticated, and a cached page would carry a stale one.
 * Spam is handled with a honeypot, a minimum fill time and a per-address limit.
 */

defined( 'ABSPATH' ) || exit;

const CF_MAX_PHOTOS   = 6;
const CF_MAX_PHOTO_MB = 8;

/** Private photo folder. Files are only ever served through cf_photo below. */
function cf_photo_dir() {
	$dir = wp_upload_dir()['basedir'] . '/cf-leads';
	if ( ! is_dir( $dir ) ) {
		wp_mkdir_p( $dir );
	}
	if ( ! file_exists( "$dir/.htaccess" ) ) {
		file_put_contents( "$dir/.htaccess", "Require all denied\n" ); // phpcs:ignore
		file_put_contents( "$dir/index.php", "<?php // Silence is golden.\n" ); // phpcs:ignore
	}
	return $dir;
}

function cf_quote_errors() {
	return array(
		'name'    => 'Enter your name.',
		'contact' => 'Enter a phone number or an email address so we can reply.',
		'email'   => 'Check the email address. It should look like name@example.com.',
		'phone'   => 'Check the phone number. It should have at least 8 digits.',
		'photo'   => 'Photos need to be JPG, PNG, WebP or HEIC, up to ' . CF_MAX_PHOTO_MB . ' MB each and ' . CF_MAX_PHOTOS . ' in total.',
		'toobig'  => 'Those photos are too large to send together. Remove a few, or send the form without them.',
		'limit'   => 'You have sent several requests already. Call us and we will sort it out.',
		'save'    => 'Your request was not saved. Try again, or call us.',
	);
}

/** Error codes and previous answers after a failed submit. */
function cf_quote_state() {
	static $state = null;
	if ( null === $state ) {
		$state = array( 'errors' => array(), 'values' => array() );
		$key   = isset( $_GET['quote'] ) ? sanitize_key( $_GET['quote'] ) : '';
		if ( 'toobig' === $key ) {
			$state['errors'] = array( 'toobig' );
		} elseif ( $key && ( $saved = get_transient( 'cf_q_' . $key ) ) ) {
			$state = $saved;
		}
	}
	return $state;
}

function cf_quote_fail( $back, $errors, $values ) {
	$key = strtolower( wp_generate_password( 20, false ) );
	set_transient( 'cf_q_' . $key, array( 'errors' => $errors, 'values' => $values ), 10 * MINUTE_IN_SECONDS );
	wp_safe_redirect( add_query_arg( 'quote', $key, $back ) . '#quote' );
	exit;
}

add_action( 'admin_post_nopriv_cf_quote', 'cf_quote_submit' );
add_action( 'admin_post_cf_quote', 'cf_quote_submit' );

// When a post is over the server's size limit PHP empties $_POST, so WordPress sees no action at all.
add_action( 'admin_init', function () {
	global $pagenow;
	if ( 'admin-post.php' === $pagenow && 'POST' === ( $_SERVER['REQUEST_METHOD'] ?? '' ) && ! $_POST && (int) ( $_SERVER['CONTENT_LENGTH'] ?? 0 ) > 0 ) {
		wp_safe_redirect( add_query_arg( 'quote', 'toobig', remove_query_arg( 'quote', wp_get_referer() ?: home_url( '/contact/' ) ) ) . '#quote' );
		exit;
	}
} );

function cf_quote_submit() {
	$get = function ( $k, $long = false ) {
		$v = isset( $_POST[ $k ] ) && is_string( $_POST[ $k ] ) ? wp_unslash( $_POST[ $k ] ) : '';
		return mb_substr( $long ? sanitize_textarea_field( $v ) : sanitize_text_field( $v ), 0, $long ? 4000 : 200 );
	};

	$back = wp_validate_redirect( esc_url_raw( $get( 'cf_page' ) ), home_url( '/contact/' ) );
	$back = remove_query_arg( 'quote', $back );
	$done = home_url( '/thank-you/' );

	// Bots: hidden field filled in, or submitted within two seconds. Pretend it worked.
	if ( '' !== $get( 'cf_website' ) || ( $get( 'cf_t' ) !== '' && (int) $get( 'cf_t' ) < 2 ) ) {
		wp_safe_redirect( $done );
		exit;
	}

	$v = array();
	foreach ( array( 'name', 'phone', 'email', 'suburb', 'service', 'property' ) as $k ) {
		$v[ $k ] = $get( 'cf_' . $k );
	}
	$v['message'] = $get( 'cf_message', true );

	$errors = array();
	$digits = preg_replace( '/\D/', '', $v['phone'] );
	if ( '' === $v['name'] ) {
		$errors[] = 'name';
	}
	if ( '' === $v['phone'] && '' === $v['email'] ) {
		$errors[] = 'contact';
	}
	if ( '' !== $v['email'] && ! is_email( $v['email'] ) ) {
		$errors[] = 'email';
	}
	if ( '' !== $v['phone'] && ( strlen( $digits ) < 8 || strlen( $digits ) > 15 ) ) {
		$errors[] = 'phone';
	}

	$photos = cf_quote_photos();
	if ( false === $photos ) {
		$errors[] = 'photo';
		$photos   = array();
	}
	if ( $errors ) {
		cf_quote_fail( $back, $errors, $v );
	}

	$ip  = 'cf_ip_' . md5( ( $_SERVER['REMOTE_ADDR'] ?? '' ) . wp_salt() );
	$hit = (int) get_transient( $ip );
	if ( $hit >= 8 ) {
		cf_quote_fail( $back, array( 'limit' ), $v );
	}
	set_transient( $ip, $hit + 1, HOUR_IN_SECONDS );

	$source = array();
	foreach ( array( 'gclid', 'gbraid', 'wbraid', 'utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content' ) as $k ) {
		if ( '' !== ( $s = $get( 'cf_' . $k ) ) ) {
			$source[ $k ] = $s;
		}
	}

	$id = wp_insert_post( array(
		'post_type'   => 'cf_lead',
		'post_status' => 'private',
		'post_title'  => wp_slash( $v['name'] . ( $v['suburb'] ? ', ' . $v['suburb'] : '' ) ),
	) );
	if ( ! $id || is_wp_error( $id ) ) {
		cf_quote_fail( $back, array( 'save' ), $v );
	}

	$files = array();
	foreach ( $photos as $p ) {
		$name = $id . '-' . strtolower( wp_generate_password( 16, false ) ) . '.' . $p['ext'];
		if ( move_uploaded_file( $p['tmp'], cf_photo_dir() . '/' . $name ) ) {
			$files[] = $name;
		}
	}
	update_post_meta( $id, 'cf_lead', wp_slash( $v + array( 'page' => $back, 'source' => $source, 'photos' => $files ) ) );

	$sent = cf_quote_email( $id, $v, $back, $source, $files );
	update_post_meta( $id, 'cf_emailed', $sent ? 'yes' : 'no' );

	wp_safe_redirect( add_query_arg( 'ref', $id, $done ) );
	exit;
}

/** Checked uploads as [tmp, ext], or false if any file is not acceptable. */
function cf_quote_photos() {
	$out = array();
	$f   = $_FILES['cf_photos'] ?? null;
	if ( ! $f || ! is_array( $f['name'] ) ) {
		return $out;
	}
	foreach ( $f['error'] as $i => $err ) {
		if ( UPLOAD_ERR_NO_FILE === $err ) {
			continue;
		}
		if ( UPLOAD_ERR_OK !== $err || $f['size'][ $i ] > CF_MAX_PHOTO_MB * MB_IN_BYTES || ! is_uploaded_file( $f['tmp_name'][ $i ] ) ) {
			return false;
		}
		$ext = cf_image_ext( $f['tmp_name'][ $i ] );
		if ( ! $ext ) {
			return false;
		}
		$out[] = array( 'tmp' => $f['tmp_name'][ $i ], 'ext' => $ext );
	}
	return count( $out ) > CF_MAX_PHOTOS ? false : $out;
}

/** File type judged from the contents, never from the name the visitor's device gave it. */
function cf_image_ext( $path ) {
	$info  = @getimagesize( $path ); // phpcs:ignore
	$types = array( IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp' );
	if ( $info && isset( $types[ $info[2] ] ) ) {
		return $types[ $info[2] ];
	}
	$head = (string) file_get_contents( $path, false, null, 0, 12 ); // phpcs:ignore
	return preg_match( '/^.{4}ftyp(heic|heix|hevc|mif1|msf1)/s', $head ) ? 'heic' : '';
}

function cf_quote_email( $id, $v, $page, $source, $files ) {
	$rows = array(
		'Name'     => $v['name'],
		'Phone'    => $v['phone'],
		'Email'    => $v['email'],
		'Suburb'   => $v['suburb'],
		'Service'  => $v['service'],
		'Property' => $v['property'],
		'Page'     => $page,
		'Source'   => $source ? http_build_query( $source, '', ', ' ) : '',
	);
	$body = "New quote request from the website\n\n";
	foreach ( array_filter( $rows ) as $k => $x ) {
		$body .= "$k: $x\n";
	}
	$body .= "\nMessage\n" . ( $v['message'] ? $v['message'] : '(none)' ) . "\n\n";
	$body .= 'Photos: ' . count( $files ) . "\nView in WordPress: " . admin_url( "post.php?post=$id&action=edit" ) . "\n";

	// Attach photos up to 15 MB in total. Mail servers often refuse more, and all of them are in WordPress.
	$attach = array();
	$total  = 0;
	foreach ( $files as $f ) {
		$path   = cf_photo_dir() . '/' . $f;
		$total += filesize( $path );
		if ( $total <= 15 * MB_IN_BYTES ) {
			$attach[] = $path;
		}
	}
	$headers = $v['email'] ? array( 'Reply-To: ' . $v['email'] ) : array();
	return wp_mail( cf_opt( 'lead_to' ), 'Quote request: ' . $v['name'] . ( $v['suburb'] ? ', ' . $v['suburb'] : '' ), $body, $headers, $attach );
}

/* Admin: read a request. */
add_action( 'add_meta_boxes_cf_lead', function () {
	remove_meta_box( 'submitdiv', 'cf_lead', 'side' );
	add_meta_box( 'cf_lead', 'Request', function ( $post ) {
		$d = get_post_meta( $post->ID, 'cf_lead', true );
		if ( ! is_array( $d ) ) {
			return;
		}
		if ( 'no' === get_post_meta( $post->ID, 'cf_emailed', true ) ) {
			echo '<div class="notice notice-warning inline"><p>The email for this request was not sent. Check the site\'s mail settings.</p></div>';
		}
		echo '<table class="form-table">';
		foreach ( array( 'name' => 'Name', 'phone' => 'Phone', 'email' => 'Email', 'suburb' => 'Suburb', 'service' => 'Service', 'property' => 'Property', 'message' => 'Message', 'page' => 'Sent from' ) as $k => $label ) {
			echo '<tr><th>' . esc_html( $label ) . '</th><td>' . nl2br( esc_html( $d[ $k ] ?? '' ) ) . '</td></tr>';
		}
		foreach ( $d['source'] ?? array() as $k => $x ) {
			echo '<tr><th>' . esc_html( $k ) . '</th><td>' . esc_html( $x ) . '</td></tr>';
		}
		echo '</table>';
		foreach ( $d['photos'] ?? array() as $f ) {
			$url = wp_nonce_url( admin_url( 'admin-post.php?action=cf_photo&file=' . rawurlencode( $f ) ), 'cf_photo' );
			echo '<a href="' . esc_url( $url ) . '" target="_blank"><img src="' . esc_url( $url ) . '" alt="' . esc_attr( $f ) . '" style="height:160px;margin:0 8px 8px 0"></a>';
		}
	}, 'cf_lead', 'normal', 'high' );
} );

add_action( 'admin_post_cf_photo', function () {
	check_admin_referer( 'cf_photo' );
	$file  = isset( $_GET['file'] ) ? basename( sanitize_file_name( wp_unslash( $_GET['file'] ) ) ) : '';
	$path  = cf_photo_dir() . '/' . $file;
	$types = array( 'jpg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp', 'heic' => 'image/heic' );
	$ext   = pathinfo( $file, PATHINFO_EXTENSION );
	if ( ! current_user_can( 'manage_options' ) || ! isset( $types[ $ext ] ) || ! is_file( $path ) ) {
		wp_die( 'Photo not found.', '', 404 );
	}
	header( 'Content-Type: ' . $types[ $ext ] );
	header( 'X-Content-Type-Options: nosniff' );
	header( 'Content-Length: ' . filesize( $path ) );
	readfile( $path ); // phpcs:ignore
	exit;
} );

// Deleting a request also deletes its photos.
add_action( 'before_delete_post', function ( $id ) {
	if ( 'cf_lead' !== get_post_type( $id ) ) {
		return;
	}
	$d = get_post_meta( $id, 'cf_lead', true );
	foreach ( is_array( $d ) ? ( $d['photos'] ?? array() ) : array() as $f ) {
		wp_delete_file( cf_photo_dir() . '/' . basename( $f ) );
	}
} );
