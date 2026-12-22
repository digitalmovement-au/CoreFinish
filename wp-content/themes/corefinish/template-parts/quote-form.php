<?php
/** Quote form. Args: short (fewer fields), service and suburb (prefilled). */
$st   = cf_quote_state();
$err  = $st['errors'];
$val  = $st['values'] + array( 'service' => $args['service'] ?? '', 'suburb' => $args['suburb'] ?? '' );
$v    = function ( $k ) use ( $val ) { return esc_attr( $val[ $k ] ?? '' ); };
$bad  = function ( ...$codes ) use ( $err ) { return array_intersect( $codes, $err ) ? ' aria-invalid="true" aria-describedby="q-errors"' : ''; };
$short = ! empty( $args['short'] );
$msgs = cf_quote_errors();
$here = is_singular() ? get_permalink() : home_url( '/contact/' );
?>
<form class="form" id="quote" method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-quote>
	<?php if ( ! empty( $args['title'] ) ) : ?><h2><?php echo esc_html( $args['title'] ); ?></h2><?php endif; ?>
	<div class="errors" id="q-errors" role="alert"<?php echo $err ? '' : ' hidden'; ?>><?php foreach ( $err as $e ) { echo '<p>' . esc_html( $msgs[ $e ] ?? '' ) . '</p>'; } ?></div>
	<input type="hidden" name="action" value="cf_quote">
	<input type="hidden" name="cf_page" value="<?php echo esc_url( $here ); ?>">
	<input type="hidden" name="cf_t" value="">
	<?php foreach ( array( 'gclid', 'gbraid', 'wbraid', 'utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content' ) as $k ) : ?><input type="hidden" name="cf_<?php echo esc_attr( $k ); ?>" data-src="<?php echo esc_attr( $k ); ?>"><?php endforeach; ?>
	<p class="hp" aria-hidden="true"><label>Leave this empty <input type="text" name="cf_website" tabindex="-1" autocomplete="off"></label></p>

	<div class="field"><label for="q-name">Your name</label><input id="q-name" name="cf_name" autocomplete="name" required maxlength="100" value="<?php echo $v( 'name' ); ?>"<?php echo $bad( 'name' ); ?>></div>
	<div class="field"><label for="q-phone">Phone</label><input id="q-phone" name="cf_phone" type="tel" autocomplete="tel" maxlength="30" value="<?php echo $v( 'phone' ); ?>"<?php echo $bad( 'phone', 'contact' ); ?>></div>
	<div class="field"><label for="q-email">Email</label><input id="q-email" name="cf_email" type="email" autocomplete="email" maxlength="150" value="<?php echo $v( 'email' ); ?>"<?php echo $bad( 'email', 'contact' ); ?>></div>
	<div class="field"><label for="q-suburb">Suburb</label><input id="q-suburb" name="cf_suburb" autocomplete="address-level2" maxlength="80" value="<?php echo $v( 'suburb' ); ?>"></div>
	<?php if ( ! $short ) : ?>
	<div class="field"><label for="q-service">What needs painting?</label><select id="q-service" name="cf_service">
		<option value="">Choose a service</option>
		<?php foreach ( cf_items( 'cf_service' ) as $s ) : ?><option<?php selected( $val['service'], $s->post_title ); ?>><?php echo esc_html( $s->post_title ); ?></option><?php endforeach; ?>
		<option<?php selected( $val['service'], 'Not sure yet' ); ?>>Not sure yet</option>
	</select></div>
	<div class="field"><label for="q-property">Type of property</label><select id="q-property" name="cf_property">
		<option value="">Choose one</option>
		<?php foreach ( array( 'Queenslander or older timber home', 'Brick or rendered home', 'Unit or townhouse', 'New build', 'Business premises' ) as $o ) : ?><option<?php selected( $val['property'] ?? '', $o ); ?>><?php echo esc_html( $o ); ?></option><?php endforeach; ?>
	</select></div>
	<?php elseif ( $val['service'] ) : ?><input type="hidden" name="cf_service" value="<?php echo $v( 'service' ); ?>"><?php endif; ?>
	<div class="field full"><label for="q-msg">About the job</label><textarea id="q-msg" name="cf_message" rows="<?php echo $short ? 2 : 4; ?>" maxlength="4000"><?php echo esc_textarea( $val['message'] ?? '' ); ?></textarea></div>
	<div class="field full"><label for="q-photos">Photos (optional)</label>
		<input id="q-photos" name="cf_photos[]" type="file" multiple accept="image/jpeg,image/png,image/webp,image/heic,.heic" data-max="<?php echo (int) CF_MAX_PHOTOS; ?>" data-mb="<?php echo (int) CF_MAX_PHOTO_MB; ?>" data-total="<?php echo (int) wp_convert_hr_to_bytes( ini_get( 'post_max_size' ) ); ?>"<?php echo $bad( 'photo', 'toobig' ); ?>>
		<small>Up to <?php echo (int) CF_MAX_PHOTOS; ?> photos, <?php echo (int) CF_MAX_PHOTO_MB; ?> MB each.</small>
		<ul class="thumbs" hidden></ul></div>
	<div class="full"><button class="btn" type="submit">Get a free quote</button>
	<p class="small">We only use your details to reply about your job.<?php the_privacy_policy_link( ' ', '' ); ?></p></div>
</form>
