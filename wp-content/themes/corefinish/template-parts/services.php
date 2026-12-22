<?php $skip = $args['skip'] ?? 0; ?>
<ul class="boards">
	<?php foreach ( cf_items( 'cf_service' ) as $s ) : if ( $s->ID === $skip ) { continue; } ?>
	<li><a href="<?php echo esc_url( get_permalink( $s ) ); ?>"><strong><?php echo esc_html( get_the_title( $s ) ); ?></strong><span><?php echo esc_html( $s->post_excerpt ); ?></span></a></li>
	<?php endforeach; ?>
</ul>
