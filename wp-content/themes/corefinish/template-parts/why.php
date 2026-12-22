<?php $q = get_page_by_path( 'queenslander-painting', OBJECT, 'cf_service' ); ?>
<section class="band">
	<div class="wrap split">
		<h2>Why people choose Core Finish</h2>
		<dl class="facts">
			<div><dt>Licensed</dt><dd>QBCC painting licence <?php echo esc_html( cf_opt( 'qbcc' ) ); ?>, held since <?php echo esc_html( cf_opt( 'since' ) ); ?>. You can check it on the <a href="https://www.qbcc.qld.gov.au/" rel="noopener">QBCC website</a>.</dd></div>
			<div><dt>Insured</dt><dd><?php echo esc_html( cf_opt( 'insurance' ) ); ?>. Ask for our certificate with your quote.</dd></div>
			<div><dt>At home with old houses</dt><dd>Queenslanders and older timber homes are our specialty, from VJ walls to verandah fretwork.</dd></div>
			<div><dt>European standards</dt><dd>Precise preparation, straight lines and an efficient, tidy site, at a fair price.</dd></div>
			<div><dt>One team for the lot</dt><dd>Inside, outside, decks and power washing, so you only organise one trade.</dd></div>
			<?php if ( cf_opt( 'warranty_on' ) ) : ?>
			<div><dt>Backed by a warranty</dt><dd>Our workmanship is covered for <?php echo esc_html( cf_opt( 'warranty_years' ) ); ?> years. <a href="<?php echo esc_url( home_url( '/warranty/' ) ); ?>">See what is covered</a>.</dd></div>
			<?php endif; ?>
		</dl>
	</div>
</section>
