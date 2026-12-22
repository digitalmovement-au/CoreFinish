<?php
/** Real reviews only. With none added, visitors see nothing and editors see the layout with a reminder. */
$items = cf_items( 'cf_review', array( 'posts_per_page' => $args['limit'] ?? 100 ) );
$edit  = current_user_can( 'edit_posts' );
if ( ! $items && ! $edit && empty( $args['page'] ) ) {
	return;
}
$url = cf_opt( 'google_url' );
?>
<section class="band revs">
	<div class="wrap">
		<?php if ( empty( $args['page'] ) ) : ?><h2>What our customers say</h2><?php endif; ?>
		<?php if ( $url && cf_opt( 'google_rating' ) && cf_opt( 'google_count' ) ) : ?>
			<p class="lead"><?php echo esc_html( cf_opt( 'google_rating' ) . ' out of 5 from ' . cf_opt( 'google_count' ) ); ?> <a href="<?php echo esc_url( $url ); ?>" rel="noopener">Google reviews</a></p>
		<?php endif; ?>
		<?php if ( $items ) : ?>
		<div class="rev-grid">
			<?php foreach ( $items as $r ) : $n = max( 0, min( 5, (int) cf_meta( 'cf_stars', $r->ID ) ) ); ?>
			<blockquote class="rev">
				<?php if ( $n ) : ?><p class="stars" role="img" aria-label="<?php echo (int) $n; ?> out of 5 stars"><?php echo str_repeat( '★', $n ); ?></p><?php endif; ?>
				<?php echo wp_kses_post( wpautop( $r->post_content ) ); ?>
				<footer><strong><?php echo esc_html( $r->post_title ); ?></strong> <?php echo esc_html( implode( ', ', array_filter( array( cf_meta( 'cf_suburb', $r->ID ), cf_meta( 'cf_source', $r->ID ) ) ) ) ); ?></footer>
			</blockquote>
			<?php endforeach; ?>
		</div>
		<?php else : ?>
			<?php if ( ! empty( $args['page'] ) ) : ?><p class="lead">We are gathering reviews from recent customers. In the meantime, ask us for the details of someone we have painted for.</p><?php endif; ?>
			<?php if ( $edit ) : cf_note( 'No reviews added yet. Add real ones under Reviews and they replace these boxes.' ); ?>
			<div class="rev-grid" aria-hidden="true">
				<?php for ( $i = 0; $i < 3; $i++ ) : ?><div class="rev rev-empty"><p class="stars">★★★★★</p><p>Customer review goes here.</p><footer><strong>Name</strong> Suburb, Google</footer></div><?php endfor; ?>
			</div>
			<?php endif; ?>
		<?php endif; ?>
		<?php if ( $url ) : ?><p><a class="more" href="<?php echo esc_url( $url ); ?>" rel="noopener">Read all our Google reviews</a></p><?php endif; ?>
	</div>
</section>
