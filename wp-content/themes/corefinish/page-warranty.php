<?php get_header(); the_post(); ?>
<?php cf_page_head( cf_headline(), 'Our workmanship is covered for ' . cf_opt( 'warranty_years' ) . ' years from the day we finish.', 0, false ); ?>
<section class="band band-first"><div class="wrap prose">
	<?php if ( ! cf_opt( 'warranty_on' ) ) { cf_note( 'Visitors cannot see this page. Switch the warranty on under Core Finish once Emil confirms the terms.' ); } ?>
	<?php the_content(); ?>
</div></section>
<section class="cta"><div class="wrap"><h2>Need to make a claim, or start a job?</h2><?php cf_buttons( true ); ?></div></section>
<?php get_footer();
