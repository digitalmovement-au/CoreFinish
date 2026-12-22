<?php get_header(); the_post(); ?>
<?php cf_page_head( cf_headline(), 'Emil will look at the details and get back to you. If it is urgent, call ' . cf_opt( 'phone' ) . '.', 0, false ); ?>
<section class="band band-first"><div class="wrap split"><h2>What happens next</h2><?php cf_part( 'steps', array( 'short' => true ) ); ?></div></section>
<?php get_footer();
