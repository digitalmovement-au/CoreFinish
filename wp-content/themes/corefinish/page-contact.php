<?php get_header(); the_post(); ?>
<section class="quote quote-page">
	<div class="wrap quote-grid">
		<div>
			<h1><?php echo esc_html( cf_headline() ); ?></h1>
			<p class="lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<p class="big"><a href="<?php echo esc_url( cf_tel() ); ?>"><?php echo esc_html( cf_opt( 'phone' ) ); ?></a></p>
			<p><a href="mailto:<?php echo esc_attr( cf_opt( 'email' ) ); ?>"><?php echo esc_html( cf_opt( 'email' ) ); ?></a></p>
			<ul class="creds"><li>QBCC licence <?php echo esc_html( cf_opt( 'qbcc' ) ); ?></li><li><?php echo esc_html( cf_opt( 'insurance' ) ); ?></li><li>Based in <?php echo esc_html( cf_opt( 'locality' ) ); ?></li></ul>
			<?php the_content(); ?>
		</div>
		<?php cf_part( 'quote-form' ); ?>
	</div>
</section>
<?php get_footer();
