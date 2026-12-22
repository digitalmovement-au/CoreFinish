<ul class="areas">
	<?php foreach ( cf_items( 'cf_location', array( 'post_parent' => 0 ) ) as $l ) : ?>
	<li><a href="<?php echo esc_url( get_permalink( $l ) ); ?>"><strong><?php echo esc_html( $l->post_title ); ?></strong><span><?php echo esc_html( $l->post_excerpt ); ?></span></a></li>
	<?php endforeach; ?>
</ul>
