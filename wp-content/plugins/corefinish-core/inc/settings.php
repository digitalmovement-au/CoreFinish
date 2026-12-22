<?php
/** Business details: one place to edit, used by the theme, emails and schema. */

defined( 'ABSPATH' ) || exit;

function cf_fields() {
	return array(
		'Business' => array(
			'name'      => array( 'Legal name', 'Core Finish Pty Ltd' ),
			'phone'     => array( 'Phone', '0401 836 379' ),
			'email'     => array( 'Public email', 'martonemil86@gmail.com' ),
			'lead_to'   => array( 'Send quote requests to', 'martonemil86@gmail.com' ),
			'abn'       => array( 'ABN', '83 622 850 006' ),
			'qbcc'      => array( 'QBCC licence number', '15225601' ),
			'since'     => array( 'Licensed since (year)', '2017' ),
			'locality'  => array( 'Base suburb', 'Waterford West' ),
			'postcode'  => array( 'Base postcode', '4133' ),
		),
		'Insurance and warranty' => array(
			'insurance'      => array( 'Insurance wording', 'Fully insured' ),
			'warranty_on'    => array( 'Show the workmanship warranty', '', 'checkbox', 'Tick once Emil confirms he still offers it. Until then no page mentions a warranty.' ),
			'warranty_years' => array( 'Warranty length (years)', '5' ),
		),
		'Reviews' => array(
			'google_url'    => array( 'Google reviews link', '', 'url' ),
			'google_rating' => array( 'Google rating', '', 'text', 'For example 4.9. Shown only when rating, count and link are all filled in.' ),
			'google_count'  => array( 'Number of Google reviews', '' ),
		),
		'Tracking' => array(
			'gtm' => array( 'Google Tag Manager ID', '', 'text', 'For example GTM-XXXXXXX. Events sent: phone_click, email_click, generate_lead.' ),
		),
	);
}

/** Read one business detail, falling back to its default. */
function cf_opt( $key ) {
	static $defaults = null;
	if ( null === $defaults ) {
		$defaults = array();
		foreach ( cf_fields() as $group ) {
			foreach ( $group as $k => $f ) {
				$defaults[ $k ] = $f[1];
			}
		}
	}
	$saved = get_option( 'cf_business', array() );
	return isset( $saved[ $key ] ) ? $saved[ $key ] : ( $defaults[ $key ] ?? '' );
}

/** Phone number as a tel: link in international format. */
function cf_tel() {
	$digits = preg_replace( '/\D/', '', cf_opt( 'phone' ) );
	return 'tel:' . ( '0' === substr( $digits, 0, 1 ) ? '+61' . substr( $digits, 1 ) : '+' . $digits );
}

add_action( 'admin_menu', function () {
	add_menu_page( 'Core Finish', 'Core Finish', 'manage_options', 'corefinish', 'cf_settings_page', 'dashicons-admin-home', 3 );
} );

add_action( 'admin_init', function () {
	register_setting( 'corefinish', 'cf_business', array(
		'type'              => 'array',
		'sanitize_callback' => function ( $in ) {
			$out = array();
			foreach ( cf_fields() as $group ) {
				foreach ( $group as $k => $f ) {
					$v    = is_array( $in ) && isset( $in[ $k ] ) ? $in[ $k ] : '';
					$type = $f[2] ?? 'text';
					if ( 'checkbox' === $type ) {
						$out[ $k ] = $v ? '1' : '';
					} elseif ( 'url' === $type ) {
						$out[ $k ] = esc_url_raw( $v );
					} elseif ( in_array( $k, array( 'email', 'lead_to' ), true ) ) {
						$out[ $k ] = sanitize_email( $v );
					} elseif ( 'gtm' === $k ) {
						$out[ $k ] = preg_match( '/^GTM-[A-Z0-9]+$/', trim( $v ) ) ? trim( $v ) : '';
					} else {
						$out[ $k ] = sanitize_text_field( $v );
					}
				}
			}
			return $out;
		},
	) );
} );

function cf_settings_page() {
	?>
	<div class="wrap">
		<h1>Core Finish</h1>
		<p>These details appear across the site, in quote emails and in the data Google reads.</p>
		<?php settings_errors(); ?>
		<form method="post" action="options.php">
			<?php settings_fields( 'corefinish' ); ?>
			<?php foreach ( cf_fields() as $title => $group ) : ?>
				<h2><?php echo esc_html( $title ); ?></h2>
				<table class="form-table" role="presentation">
				<?php foreach ( $group as $k => $f ) : $type = $f[2] ?? 'text'; ?>
					<tr>
						<th scope="row"><label for="cf-<?php echo esc_attr( $k ); ?>"><?php echo esc_html( $f[0] ); ?></label></th>
						<td>
							<?php if ( 'checkbox' === $type ) : ?>
								<input type="checkbox" id="cf-<?php echo esc_attr( $k ); ?>" name="cf_business[<?php echo esc_attr( $k ); ?>]" value="1" <?php checked( cf_opt( $k ), '1' ); ?>>
							<?php else : ?>
								<input class="regular-text" type="<?php echo esc_attr( $type ); ?>" id="cf-<?php echo esc_attr( $k ); ?>" name="cf_business[<?php echo esc_attr( $k ); ?>]" value="<?php echo esc_attr( cf_opt( $k ) ); ?>">
							<?php endif; ?>
							<?php if ( ! empty( $f[3] ) ) : ?><p class="description"><?php echo esc_html( $f[3] ); ?></p><?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
				</table>
			<?php endforeach; ?>
			<?php submit_button(); ?>
		</form>
		<hr>
		<h2>Starter content</h2>
		<p>Creates the pages, services, region hubs, sample suburb page, ad landing page, projects and menus. Anything that already exists is left alone.</p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="cf_seed">
			<?php wp_nonce_field( 'cf_seed' ); ?>
			<?php submit_button( 'Add starter content', 'secondary' ); ?>
		</form>
	</div>
	<?php
}
