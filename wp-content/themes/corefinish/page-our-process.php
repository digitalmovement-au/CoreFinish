<?php get_header(); the_post(); ?>
<?php cf_page_head( cf_headline(), get_the_excerpt() ); ?>
<section class="band band-first"><div class="wrap"><?php cf_part( 'steps' ); ?><div class="prose"><?php the_content(); ?></div></div></section>
<section class="cta"><div class="wrap"><h2>Start with a free quote</h2><?php cf_buttons( true ); ?></div></section>
<?php get_footer();
