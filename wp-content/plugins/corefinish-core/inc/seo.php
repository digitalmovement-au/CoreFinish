<?php
/** Titles, descriptions, noindex rules, tag manager and schema. Titles and descriptions step aside for an SEO plugin. */

defined( 'ABSPATH' ) || exit;

function cf_has_seo_plugin() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' );
}

add_filter( 'document_title_parts', function ( $p ) {
	if ( cf_has_seo_plugin() ) {
		return $p;
	}
	if ( is_front_page() ) {
		return array( 'title' => 'House Painters Brisbane and Queenslander Specialists', 'site' => 'Core Finish' );
	}
	if ( is_post_type_archive( 'cf_service' ) ) {
		$p['title'] = 'Painting Services in Brisbane';
	} elseif ( is_post_type_archive( 'cf_location' ) ) {
		$p['title'] = 'Painters in Brisbane, Logan, Gold Coast and Sunshine Coast';
	} elseif ( is_singular( array( 'cf_service', 'cf_location', 'cf_landing' ) ) ) {
		$p['title'] = cf_headline( get_queried_object_id() );
	}
	$p['site'] = 'Core Finish';
	unset( $p['tagline'] );
	return $p;
} );
add_filter( 'document_title_separator', function () { return '|'; } );

function cf_description() {
	if ( is_post_type_archive( 'cf_service' ) ) {
		return 'Interior, exterior, commercial, deck and Queenslander painting plus house washing from a QBCC licensed Brisbane painter. Get a free quote.';
	}
	if ( is_post_type_archive( 'cf_location' ) ) {
		return 'Core Finish paints homes and businesses across Brisbane, Logan, the Gold Coast and the Sunshine Coast. Find your area and get a free quote.';
	}
	if ( is_singular() ) {
		$id = get_queried_object_id();
		return cf_meta( 'cf_desc', $id ) ?: wp_strip_all_tags( get_post_field( 'post_excerpt', $id ) );
	}
	return '';
}

add_action( 'wp_head', function () {
	if ( ! cf_has_seo_plugin() ) {
		$d = cf_description();
		if ( $d ) {
			echo '<meta name="description" content="' . esc_attr( $d ) . "\">\n";
			echo '<meta property="og:description" content="' . esc_attr( $d ) . "\">\n";
		}
		echo '<meta property="og:title" content="' . esc_attr( wp_get_document_title() ) . "\">\n";
		echo '<meta property="og:type" content="website">' . "\n" . '<meta property="og:locale" content="en_AU">' . "\n";
		$img = is_singular() ? get_the_post_thumbnail_url( null, 'large' ) : '';
		if ( $img ) {
			echo '<meta property="og:image" content="' . esc_url( $img ) . "\">\n";
		}
	}
	foreach ( cf_schema() as $s ) {
		echo '<script type="application/ld+json">' . wp_json_encode( $s, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . "</script>\n";
	}
}, 5 );

/** Ad landing pages, the thank-you page and flagged samples stay out of Google. */
function cf_is_noindex() {
	return is_singular( 'cf_landing' ) || is_page( 'thank-you' ) || ( is_singular() && '1' === cf_meta( 'cf_noindex', get_queried_object_id() ) );
}
add_filter( 'wp_robots', function ( $r ) {
	if ( cf_is_noindex() ) {
		$r['noindex'] = true;
	}
	return $r;
}, 99 );
add_filter( 'wpseo_robots', function ( $r ) { return cf_is_noindex() ? 'noindex, follow' : $r; } );
add_filter( 'rank_math/frontend/robots', function ( $r ) {
	if ( cf_is_noindex() ) {
		$r['index'] = 'noindex';
	}
	return $r;
} );
add_filter( 'wp_sitemaps_post_types', function ( $t ) {
	unset( $t['cf_landing'] );
	return $t;
} );
add_filter( 'wp_sitemaps_posts_query_args', function ( $a ) {
	$a['meta_query'] = array( array( 'key' => 'cf_noindex', 'compare' => 'NOT EXISTS' ) );
	$ty              = get_page_by_path( 'thank-you' );
	$wa              = cf_opt( 'warranty_on' ) ? null : get_page_by_path( 'warranty' );
	foreach ( array_filter( array( $ty, $wa ) ) as $hide ) {
		$a['post__not_in'][] = $hide->ID;
	}
	return $a;
} );
add_filter( 'wp_sitemaps_add_provider', function ( $p, $name ) { return 'users' === $name ? false : $p; }, 10, 2 );

/* Google Tag Manager */
add_action( 'wp_head', function () {
	$id = cf_opt( 'gtm' );
	if ( $id ) {
		echo "<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s);j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer'," . wp_json_encode( $id ) . ");</script>\n";
	}
}, 1 );
add_action( 'wp_body_open', function () {
	$id = cf_opt( 'gtm' );
	if ( $id ) {
		echo '<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=' . esc_attr( $id ) . '" height="0" width="0" style="display:none;visibility:hidden" title="Tag manager"></iframe></noscript>';
	}
} );

/** Breadcrumb trail as [name, url] pairs, used on the page and in schema. */
function cf_crumbs() {
	$t = array( array( 'Home', home_url( '/' ) ) );
	if ( is_front_page() || is_404() || is_singular( 'cf_landing' ) ) {
		return array();
	}
	if ( is_post_type_archive( 'cf_service' ) || is_singular( 'cf_service' ) ) {
		$t[] = array( 'Services', get_post_type_archive_link( 'cf_service' ) );
	}
	if ( is_post_type_archive( 'cf_location' ) || is_singular( 'cf_location' ) ) {
		$t[] = array( 'Service areas', get_post_type_archive_link( 'cf_location' ) );
	}
	if ( is_singular() ) {
		$id = get_queried_object_id();
		foreach ( array_reverse( get_post_ancestors( $id ) ) as $a ) {
			$t[] = array( get_the_title( $a ), get_permalink( $a ) );
		}
		$t[] = array( get_the_title( $id ), get_permalink( $id ) );
	}
	return $t;
}

function cf_schema() {
	$biz = array(
		'@type'        => 'HousePainter',
		'@id'          => home_url( '/#business' ),
		'name'         => 'Core Finish',
		'legalName'    => cf_opt( 'name' ),
		'url'          => home_url( '/' ),
		'telephone'    => substr( cf_tel(), 4 ),
		'email'        => cf_opt( 'email' ),
		'logo'         => get_theme_file_uri( 'assets/img/logo-stacked.png' ),
		'image'        => get_theme_file_uri( 'assets/img/logo-stacked.png' ),
		'taxID'        => cf_opt( 'abn' ),
		'address'      => array( '@type' => 'PostalAddress', 'addressLocality' => cf_opt( 'locality' ), 'postalCode' => cf_opt( 'postcode' ), 'addressRegion' => 'QLD', 'addressCountry' => 'AU' ),
		'areaServed'   => array_map( function ( $p ) { return $p->post_title; }, cf_items( 'cf_location', array( 'post_parent' => 0 ) ) ),
		'hasCredential' => array( '@type' => 'EducationalOccupationalCredential', 'credentialCategory' => 'license', 'name' => 'QBCC painting licence ' . cf_opt( 'qbcc' ) ),
	);
	$out = array();
	if ( is_front_page() || is_page( array( 'about', 'contact' ) ) ) {
		$out[] = array( '@context' => 'https://schema.org' ) + $biz;
	}
	if ( is_singular( array( 'cf_service', 'cf_location' ) ) ) {
		$id    = get_queried_object_id();
		$area  = is_singular( 'cf_location' ) ? get_the_title( $id ) : $biz['areaServed'];
		$out[] = array(
			'@context'    => 'https://schema.org',
			'@type'       => 'Service',
			'name'        => cf_headline( $id ),
			'serviceType' => is_singular( 'cf_service' ) ? get_the_title( $id ) : 'House painting',
			'description' => cf_description(),
			'areaServed'  => $area,
			'provider'    => $biz,
		);
	}
	$crumbs = cf_crumbs();
	if ( count( $crumbs ) > 1 ) {
		$items = array();
		foreach ( $crumbs as $i => $c ) {
			$items[] = array( '@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $c[1] );
		}
		$out[] = array( '@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $items );
	}
	if ( is_singular() && ( $faqs = cf_faqs( get_queried_object_id() ) ) ) {
		$out[] = array(
			'@context'   => 'https://schema.org',
			'@type'      => 'FAQPage',
			'mainEntity' => array_map( function ( $f ) {
				return array( '@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $f[1] ) );
			}, $faqs ),
		);
	}
	return $out;
}

/** With the warranty switched off, its page and menu link disappear. */
add_action( 'template_redirect', function () {
	if ( is_page( 'warranty' ) && ! cf_opt( 'warranty_on' ) && ! current_user_can( 'edit_pages' ) ) {
		wp_safe_redirect( home_url( '/our-process/' ), 302 );
		exit;
	}
} );
add_filter( 'wp_nav_menu_objects', function ( $items ) {
	return array_filter( $items, function ( $i ) {
		if ( 'post_type' !== $i->type ) {
			return true;
		}
		return 'publish' === get_post_status( $i->object_id ) && ( cf_opt( 'warranty_on' ) || 'warranty' !== get_post_field( 'post_name', $i->object_id ) );
	} );
} );
