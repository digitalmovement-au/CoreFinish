<?php
/**
 * Plugin Name: Core Finish Core
 * Description: Business details, services, projects, service areas, ad landing pages, reviews, quote requests and SEO for corefinish.com.au. Keeps content independent of the theme.
 * Version: 1.0.0
 * Requires at least: 6.2
 * Requires PHP: 7.4
 * Author: Digital Movement
 * License: GPL-2.0-or-later
 * Text Domain: corefinish
 */

defined( 'ABSPATH' ) || exit;

define( 'CF_CORE_VERSION', '1.0.0' );
define( 'CF_CORE_DIR', plugin_dir_path( __FILE__ ) );

require CF_CORE_DIR . 'inc/settings.php';
require CF_CORE_DIR . 'inc/types.php';
require CF_CORE_DIR . 'inc/meta.php';
require CF_CORE_DIR . 'inc/quote.php';
require CF_CORE_DIR . 'inc/seo.php';
require CF_CORE_DIR . 'inc/seed.php';

register_activation_hook( __FILE__, function () {
	cf_register_types();
	flush_rewrite_rules();
} );
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
