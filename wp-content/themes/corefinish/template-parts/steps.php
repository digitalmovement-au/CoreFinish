<?php
$p     = get_page_by_path( 'our-process' );
$steps = $p ? cf_pairs( 'cf_steps', $p->ID ) : array();
if ( $steps && cf_opt( 'warranty_on' ) ) {
	$steps[] = array( 'We stand behind it', 'Our workmanship is covered for ' . cf_opt( 'warranty_years' ) . ' years.' );
}
?>
<ol class="steps<?php echo ! empty( $args['short'] ) ? ' steps-short' : ''; ?>">
	<?php foreach ( $steps as $s ) : ?><li><h3><?php echo esc_html( $s[0] ); ?></h3><p><?php echo esc_html( $s[1] ); ?></p></li><?php endforeach; ?>
</ol>
