<?php get_header(); the_post(); ?>
<?php cf_page_head( cf_headline(), get_the_excerpt(), get_post_thumbnail_id() ); ?>
<section class="band">
	<div class="wrap split">
		<div>
			<h2>What we paint</h2>
			<p>One licensed team for the whole house, or just the room that bothers you.</p>
			<?php
			$in = cf_items( 'cf_project', array( 'posts_per_page' => 1, 'offset' => 1, 'meta_key' => '_thumbnail_id', 'tax_query' => array( array( 'taxonomy' => 'cf_project_type', 'field' => 'slug', 'terms' => 'interior' ) ) ) );
			if ( $in ) { echo get_the_post_thumbnail( $in[0], 'large', array( 'class' => 'side-pic', 'sizes' => '(min-width: 901px) 30vw, 100vw' ) ); } ?>
		</div>
		<?php cf_part( 'services' ); ?>
	</div>
</section>
<?php cf_part( 'queenslander' ); ?>
<?php cf_part( 'why' ); ?>
<section class="band band-tight">
	<div class="wrap">
		<h2>Project gallery</h2>
		<?php cf_part( 'projects', array( 'limit' => 3 ) ); ?>
		<p><a class="more" href="<?php echo esc_url( home_url( '/projects/' ) ); ?>">See all projects</a></p>
	</div>
</section>
<?php cf_part( 'reviews', array( 'limit' => 3 ) ); ?>
<section class="band"><div class="wrap split"><div><h2>Where we work</h2><p>Based in <?php echo esc_html( cf_opt( 'locality' ) ); ?>, painting across South East Queensland.</p></div><?php cf_part( 'areas' ); ?></div></section>
<?php cf_part( 'quote' ); ?>
<?php get_footer();
