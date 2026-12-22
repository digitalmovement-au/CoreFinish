<?php get_header(); the_post(); ?>
<?php cf_page_head( cf_headline(), '', get_post_thumbnail_id() ); ?>
<section class="band"><div class="wrap split">
	<h2>Who we are</h2>
	<div class="prose"><?php the_content(); ?>
	<?php cf_note( 'Emil\'s own story goes here: where he trained, how long he has been painting, when he came to Brisbane, who is on the team. Add a photo of him on a job as the page\'s featured image.' ); ?></div>
</div></section>
<section class="band band-mist"><div class="wrap split">
	<h2>Licence and insurance</h2>
	<dl class="facts">
		<div><dt>Company</dt><dd><?php echo esc_html( cf_opt( 'name' ) ); ?></dd></div>
		<div><dt>ABN</dt><dd><?php echo esc_html( cf_opt( 'abn' ) ); ?></dd></div>
		<div><dt>QBCC licence</dt><dd><?php echo esc_html( cf_opt( 'qbcc' ) ); ?> (painting), held since <?php echo esc_html( cf_opt( 'since' ) ); ?>. In Queensland, painting work worth more than $3,300 needs a QBCC licence. Check ours on the <a href="https://www.qbcc.qld.gov.au/" rel="noopener">QBCC website</a>.</dd></div>
		<div><dt>Insurance</dt><dd><?php echo esc_html( cf_opt( 'insurance' ) ); ?>. We can send the certificate with your quote.<?php cf_note( 'Add the insurer and the public liability amount once Emil sends his certificate.' ); ?></dd></div>
	</dl>
</div></section>
<section class="cta"><div class="wrap"><h2>Talk to Emil about your place</h2><?php cf_buttons( true ); ?></div></section>
<?php get_footer();
