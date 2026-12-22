<?php get_header(); the_post(); ?>
<?php cf_page_head( cf_headline(), has_excerpt() ? get_the_excerpt() : '', get_post_thumbnail_id(), false ); ?>
<section class="band band-first"><div class="wrap prose"><?php the_content(); ?></div></section>
<?php cf_part( 'faq' ); ?>
<?php get_footer();
