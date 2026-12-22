<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#FFFFFF">
<?php wp_head(); ?>
</head>
<?php $lp = is_singular( 'cf_landing' ); ?>
<body <?php body_class( $lp ? 'is-lp' : '' ); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main">Skip to content</a>
<header class="top">
	<div class="wrap top-in">
		<?php $logo = '<img src="' . esc_url( get_theme_file_uri( 'assets/img/logo-horizontal.svg' ) ) . '" width="183" height="53" alt="Core Finish">'; ?>
		<?php if ( $lp ) : ?>
			<span class="logo"><?php echo $logo; // phpcs:ignore ?></span>
			<p class="lp-lic">QBCC licence <?php echo esc_html( cf_opt( 'qbcc' ) ); ?></p>
			<a class="btn" href="<?php echo esc_url( cf_tel() ); ?>">Call <?php echo esc_html( cf_opt( 'phone' ) ); ?></a>
		<?php else : ?>
			<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo $logo; // phpcs:ignore ?></a>
			<nav class="nav" id="nav" aria-label="Main">
				<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_class' => 'menu', 'depth' => 2, 'fallback_cb' => false ) ); ?>
			</nav>
			<a class="top-tel" href="<?php echo esc_url( cf_tel() ); ?>"><?php echo esc_html( cf_opt( 'phone' ) ); ?></a>
			<a class="btn top-cta" href="<?php echo esc_url( home_url( '/contact/#quote' ) ); ?>">Get a free quote</a>
			<button class="burger" type="button" aria-expanded="false" aria-controls="nav">Menu</button>
		<?php endif; ?>
	</div>
</header>
<main id="main">
<?php
$crumbs = cf_crumbs();
if ( count( $crumbs ) > 2 ) : ?>
<nav class="crumbs wrap" aria-label="Breadcrumb"><ol>
	<?php foreach ( $crumbs as $i => $c ) : ?>
		<li><?php echo $i === count( $crumbs ) - 1 ? '<span aria-current="page">' . esc_html( $c[0] ) . '</span>' : '<a href="' . esc_url( $c[1] ) . '">' . esc_html( $c[0] ) . '</a>'; ?></li>
	<?php endforeach; ?>
</ol></nav>
<?php endif; ?>
