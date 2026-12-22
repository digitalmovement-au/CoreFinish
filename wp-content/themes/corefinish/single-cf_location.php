<?php
/** Region hubs and suburb pages. A page with a parent is a suburb. */
get_header(); the_post();
$place  = get_the_title();
$region = wp_get_post_parent_id();
$subs   = cf_items( 'cf_location', array( 'post_parent' => get_the_ID() ) );
$thumb  = get_post_thumbnail_id();
if ( ! $thumb && $region ) {
	$thumb = get_post_thumbnail_id( $region );
}
cf_page_head( cf_headline(), get_the_excerpt(), $thumb );
?>
<section class="band<?php echo $thumb ? '' : ' band-first'; ?>"><div class="wrap split">
	<h2>Homes in <?php echo esc_html( $place ); ?></h2>
	<div class="prose"><?php the_content(); ?><?php echo wp_kses_post( wpautop( esc_html( cf_meta( 'cf_homes' ) ) ) ); ?>
	<?php if ( '1' === cf_meta( 'cf_noindex' ) ) { cf_note( 'Sample page. It is hidden from Google until you untick "Hide from Google".' ); } ?></div>
</div></section>
<section class="band band-mist"><div class="wrap split">
	<h2>Painting services in <?php echo esc_html( $place ); ?></h2>
	<?php cf_part( 'services' ); ?>
</div></section>
<?php if ( cf_items( 'cf_project', array( 'fields' => 'ids', 'posts_per_page' => 1 ) ) ) : ?>
<section class="band band-tight"><div class="wrap"><h2>Our work</h2><?php cf_part( 'projects', array( 'limit' => 3 ) ); ?></div></section>
<?php endif; ?>
<section class="band"><div class="wrap split"><h2>How it works</h2><?php cf_part( 'steps', array( 'short' => true ) ); ?></div></section>
<?php cf_part( 'reviews', array( 'limit' => 3 ) ); ?>
<?php cf_part( 'faq' ); ?>
<?php cf_part( 'quote', array( 'title' => "Get a free quote in $place", 'suburb' => $region ? $place : '' ) ); ?>
<?php
$near = array_filter( array_map( 'trim', explode( ',', cf_meta( 'cf_nearby' ) ) ) );
if ( $subs || $near ) : ?>
<section class="band"><div class="wrap split">
	<h2><?php echo $region ? 'Nearby suburbs' : 'Suburbs we work in'; ?></h2>
	<ul class="near">
		<?php foreach ( $subs as $s ) : ?><li><a href="<?php echo esc_url( get_permalink( $s ) ); ?>"><?php echo esc_html( $s->post_title ); ?></a></li><?php endforeach; ?>
		<?php foreach ( $near as $n ) : $m = get_posts( array( 'post_type' => 'cf_location', 'title' => $n, 'posts_per_page' => 1 ) ); ?>
			<li><?php echo $m ? '<a href="' . esc_url( get_permalink( $m[0] ) ) . '">' . esc_html( $n ) . '</a>' : esc_html( $n ); ?></li>
		<?php endforeach; ?>
	</ul>
</div></section>
<?php endif; ?>
<?php get_footer();
