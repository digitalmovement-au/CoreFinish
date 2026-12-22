<?php get_header(); the_post(); $title = get_the_title(); $qld = 'queenslander-painting' === get_post_field( 'post_name' ); ?>
<?php cf_page_head( cf_headline(), get_the_excerpt(), get_post_thumbnail_id() ); ?>
<section class="band"><div class="wrap two">
	<div class="prose"><?php the_content(); ?></div>
	<?php $inc = cf_lines( 'cf_includes' ); if ( $inc ) : ?>
	<aside class="incl"><h2>What we can include</h2><ul><?php foreach ( $inc as $x ) : ?><li><?php echo esc_html( $x ); ?></li><?php endforeach; ?></ul></aside>
	<?php endif; ?>
</div></section>
<?php
if ( $qld ) {
	cf_part( 'queenslander' );
}
$type = array( 'interior-painting' => 'interior', 'exterior-painting' => 'exterior', 'queenslander-painting' => 'exterior', 'commercial-painting' => 'commercial' )[ get_post_field( 'post_name' ) ] ?? '';
if ( $type && cf_items( 'cf_project', array( 'tax_query' => array( array( 'taxonomy' => 'cf_project_type', 'field' => 'slug', 'terms' => $type ) ), 'fields' => 'ids' ) ) ) : ?>
<section class="band band-tight"><div class="wrap"><h2>Recent <?php echo esc_html( $type ); ?> work</h2><?php cf_part( 'projects', array( 'limit' => 3, 'type' => $type ) ); ?></div></section>
<?php endif; ?>
<?php cf_part( 'faq' ); ?>
<?php cf_part( 'quote', array( 'service' => $title ) ); ?>
<section class="band"><div class="wrap split"><h2>Other services</h2><?php cf_part( 'services', array( 'skip' => get_the_ID() ) ); ?></div></section>
<?php get_footer();
