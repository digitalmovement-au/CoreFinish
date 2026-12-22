<?php get_header(); ?>
<?php cf_page_head( is_search() ? 'Search results' : ( is_archive() ? wp_strip_all_tags( get_the_archive_title() ) : ( single_post_title( '', false ) ?: 'Articles' ) ), '', 0, false ); ?>
<section class="band band-first"><div class="wrap">
	<?php if ( is_singular() ) : the_post(); ?><div class="prose"><?php the_content(); ?></div>
	<?php elseif ( have_posts() ) : ?><ul class="boards"><?php while ( have_posts() ) : the_post(); ?><li><a href="<?php the_permalink(); ?>"><strong><?php the_title(); ?></strong><span><?php echo esc_html( get_the_excerpt() ); ?></span></a></li><?php endwhile; ?></ul><?php the_posts_pagination(); ?>
	<?php else : ?><p>Nothing here yet. <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Go to the home page</a>.</p><?php endif; ?>
</div></section>
<?php get_footer();
