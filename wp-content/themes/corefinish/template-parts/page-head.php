<?php $a = $args; ?>
<section class="head<?php echo $a['thumb'] ? ' has-arc' : ''; ?><?php echo is_front_page() ? ' head-home' : ''; ?>">
	<div class="head-text">
		<h1><?php echo esc_html( $a['h1'] ); ?></h1>
		<?php if ( $a['intro'] ) : ?><p class="lead"><?php echo esc_html( $a['intro'] ); ?></p><?php endif; ?>
		<?php if ( $a['buttons'] ) { cf_buttons(); } ?>
		<?php if ( is_front_page() ) : ?>
			<ul class="creds">
				<li>QBCC licence <?php echo esc_html( cf_opt( 'qbcc' ) ); ?></li>
				<li><?php echo esc_html( cf_opt( 'insurance' ) ); ?></li>
				<li>Licensed since <?php echo esc_html( cf_opt( 'since' ) ); ?></li>
			</ul>
		<?php endif; ?>
	</div>
	<?php if ( $a['thumb'] ) : ?>
	<div class="arc"><?php echo wp_get_attachment_image( $a['thumb'], 'full', false, array( 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(min-width: 900px) 56vw, 100vw' ) ); ?></div>
	<?php endif; ?>
</section>
