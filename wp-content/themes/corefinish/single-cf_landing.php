<?php
/** Google Ads landing page: no menu, one goal, form visible straight away. */
get_header(); the_post(); ?>
<section class="lp-hero"><div class="wrap lp-grid">
	<div class="lp-text">
		<h1><?php echo esc_html( cf_headline() ); ?></h1>
		<p class="lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<ul class="ticks"><?php foreach ( cf_lines( 'cf_points' ) as $x ) : ?><li><?php echo esc_html( $x ); ?></li><?php endforeach; ?></ul>
		<p class="big"><a href="<?php echo esc_url( cf_tel() ); ?>"><?php echo esc_html( cf_opt( 'phone' ) ); ?></a></p>
		<?php if ( has_post_thumbnail() ) : ?><div class="arc"><?php the_post_thumbnail( 'large', array( 'loading' => 'eager' ) ); ?></div><?php endif; ?>
	</div>
	<?php cf_part( 'quote-form', array( 'short' => true, 'title' => 'Get a free quote', 'service' => cf_meta( 'cf_service' ) ) ); ?>
</div></section>
<?php if ( trim( get_the_content() ) ) : ?><section class="band"><div class="wrap prose"><?php the_content(); ?></div></section><?php endif; ?>
<section class="band band-tight"><div class="wrap"><h2>Project gallery</h2><?php cf_part( 'projects', array( 'limit' => 3 ) ); ?></div></section>
<?php cf_part( 'reviews', array( 'limit' => 3 ) ); ?>
<?php cf_part( 'why' ); ?>
<section class="band band-mist"><div class="wrap split"><h2>What happens next</h2><?php cf_part( 'steps', array( 'short' => true ) ); ?></div></section>
<?php cf_part( 'faq' ); ?>
<section class="cta"><div class="wrap"><h2>Ready for a price?</h2><?php cf_buttons( true ); ?></div></section>
<?php get_footer();
