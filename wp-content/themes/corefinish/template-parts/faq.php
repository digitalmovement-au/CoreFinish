<?php $f = cf_faqs( $args['id'] ?? 0 ); if ( ! $f ) { return; } ?>
<section class="band">
	<div class="wrap split">
		<h2>Common questions</h2>
		<div class="faq">
			<?php foreach ( $f as $i => $x ) : ?>
			<details<?php echo 0 === $i ? ' open' : ''; ?>><summary><?php echo esc_html( $x[0] ); ?></summary><p><?php echo nl2br( esc_html( $x[1] ) ); ?></p></details>
			<?php endforeach; ?>
		</div>
	</div>
</section>
