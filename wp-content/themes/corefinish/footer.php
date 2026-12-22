</main>
<footer class="foot">
	<div class="wrap">
		<?php if ( ! is_singular( 'cf_landing' ) ) : ?>
		<div class="foot-grid">
			<div class="foot-brand">
				<img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/logo-horizontal-reversed.svg' ) ); ?>" width="220" height="64" alt="Core Finish" loading="lazy">
				<p><a class="foot-tel" href="<?php echo esc_url( cf_tel() ); ?>"><?php echo esc_html( cf_opt( 'phone' ) ); ?></a><br>
				<a href="mailto:<?php echo esc_attr( cf_opt( 'email' ) ); ?>"><?php echo esc_html( cf_opt( 'email' ) ); ?></a></p>
			</div>
			<div><h2>Services</h2><ul>
				<?php foreach ( cf_items( 'cf_service' ) as $s ) : ?><li><a href="<?php echo esc_url( get_permalink( $s ) ); ?>"><?php echo esc_html( get_the_title( $s ) ); ?></a></li><?php endforeach; ?>
			</ul></div>
			<div><h2>Service areas</h2><ul>
				<?php foreach ( cf_items( 'cf_location', array( 'post_parent' => 0 ) ) as $s ) : ?><li><a href="<?php echo esc_url( get_permalink( $s ) ); ?>"><?php echo esc_html( get_the_title( $s ) ); ?></a></li><?php endforeach; ?>
			</ul></div>
			<div><h2>Core Finish</h2><ul>
				<?php
				$links = array( 'about', 'our-process', 'warranty', 'projects', 'reviews', 'contact' );
				foreach ( $links as $slug ) :
					$p = get_page_by_path( $slug );
					if ( $p && 'publish' === $p->post_status && ( 'warranty' !== $slug || cf_opt( 'warranty_on' ) ) ) : ?>
						<li><a href="<?php echo esc_url( get_permalink( $p ) ); ?>"><?php echo esc_html( $p->post_title ); ?></a></li>
					<?php endif;
				endforeach; ?>
			</ul></div>
		</div>
		<?php endif; ?>
		<p class="legal">
			<span><?php echo esc_html( cf_opt( 'name' ) ); ?></span>
			<span>ABN <?php echo esc_html( cf_opt( 'abn' ) ); ?></span>
			<span>QBCC licence <?php echo esc_html( cf_opt( 'qbcc' ) ); ?></span>
			<span><?php echo esc_html( cf_opt( 'locality' ) . ' QLD ' . cf_opt( 'postcode' ) ); ?></span>
			<?php the_privacy_policy_link( '<span>', '</span>' ); ?>
		</p>
	</div>
</footer>
<div class="stick">
	<a href="<?php echo esc_url( cf_tel() ); ?>">Call now</a>
	<a href="<?php echo esc_url( cf_quote_link() ); ?>">Get a free quote</a>
</div>
<?php wp_footer(); ?>
</body>
</html>
