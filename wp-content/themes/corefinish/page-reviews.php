<?php get_header(); the_post(); ?>
<?php cf_page_head( cf_headline(), '', 0, false ); ?>
<?php cf_part( 'reviews', array( 'page' => true ) ); ?>
<section class="cta"><div class="wrap"><h2>See what we would do with your place</h2><?php cf_buttons( true ); ?></div></section>
<?php get_footer();
