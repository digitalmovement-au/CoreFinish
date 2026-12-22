<?php get_header(); the_post(); ?>
<?php cf_page_head( cf_headline(), get_the_excerpt(), 0, false ); ?>
<section class="band band-first"><div class="wrap">
	<div class="filters" role="group" aria-label="Filter projects">
		<button type="button" data-filter="" aria-pressed="true">All</button>
		<?php foreach ( array( 'interior' => 'Interior', 'exterior' => 'Exterior', 'commercial' => 'Commercial' ) as $k => $l ) : ?><button type="button" data-filter="<?php echo esc_attr( $k ); ?>" aria-pressed="false"><?php echo esc_html( $l ); ?></button><?php endforeach; ?>
	</div>
	<?php cf_part( 'projects' ); ?>
	<p class="empty" hidden>No photos in this group yet. <a href="<?php echo esc_url( cf_tel() ); ?>">Call us</a> and we can talk through similar work.</p>
</div></section>
<section class="cta"><div class="wrap"><h2>Want yours to be next?</h2><?php cf_buttons( true ); ?></div></section>
<?php get_footer();
