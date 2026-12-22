<?php
$q    = array( 'posts_per_page' => $args['limit'] ?? 100, 'meta_key' => '_thumbnail_id' );
if ( ! empty( $args['type'] ) ) {
	$q['tax_query'] = array( array( 'taxonomy' => 'cf_project_type', 'field' => 'slug', 'terms' => $args['type'] ) );
}
$items = cf_items( 'cf_project', $q );
?>
<div class="shots<?php echo ! empty( $args['limit'] ) ? ' shots-few' : ''; ?>" data-gallery>
	<?php foreach ( $items as $p ) : $t = wp_get_post_terms( $p->ID, 'cf_project_type', array( 'fields' => 'slugs' ) ); $th = get_post_thumbnail_id( $p ); ?>
	<figure data-type="<?php echo esc_attr( implode( ' ', $t ) ); ?>">
		<a href="<?php echo esc_url( wp_get_attachment_image_url( $th, 'full' ) ); ?>" data-zoom><?php echo wp_get_attachment_image( $th, 'large', false, array( 'sizes' => '(min-width: 900px) 50vw, 100vw' ) ); ?></a>
		<figcaption><strong><?php echo esc_html( get_the_title( $p ) ); ?></strong> <?php echo esc_html( $p->post_excerpt ); ?></figcaption>
	</figure>
	<?php endforeach; ?>
</div>
