<?php
/** A front elevation of a high-set Queenslander. Picking a part paints it red and explains the work. */
$parts = array(
	'boards'   => array( 'Weatherboards', 'Paint cracks along the laps, where boards move with the weather. We scrape back to sound paint, prime the bare timber and seal the gaps that need sealing.' ),
	'windows'  => array( 'Windows and doors', 'Years of paint can glue a sash shut. We clean up the edges as we go, so the windows still open when the job is done.' ),
	'verandah' => array( 'Posts, rails and fretwork', 'Every baluster has four sides, and water sits on the bottom rail. That rail is where we look for soft timber first.' ),
	'stairs'   => array( 'Front stairs', 'Sun, rain and feet, all day. Treads need proper sanding and a hard-wearing coating with some grip in it.' ),
	'battens'  => array( 'Under-house battens', 'The ends closest to the ground soak up moisture. Sealing them well is slow work, and it is what stops the paint lifting.' ),
);
$r = function ( $x, $y, $w, $h, $c = 'f' ) { echo '<rect class="' . $c . '" x="' . $x . '" y="' . $y . '" width="' . $w . '" height="' . $h . '"/>'; };
?>
<section class="qld" aria-labelledby="qld-h">
	<div class="wrap">
		<h2 id="qld-h">Where a Queenslander needs the work</h2>
		<p class="lead">Pick a part of the house to see what we check before any paint goes on.</p>
		<div class="qld-grid" data-house="boards">
			<svg class="house" viewBox="0 0 900 600" aria-hidden="true" focusable="false">
				<g class="roof">
					<path class="f" d="M70 236 250 92H650L830 236Z"/>
					<?php for ( $x = 90; $x < 820; $x += 20 ) : $t = $x < 250 ? 236 - ( $x - 70 ) * .8 : ( $x > 650 ? 236 - ( 830 - $x ) * .8 : 92 ); ?><path class="l" d="M<?php echo $x; ?> 236V<?php echo round( $t, 1 ); ?>"/><?php endfor; ?>
				</g>
				<g data-part="boards"><?php $r( 120, 250, 660, 170 ); for ( $y = 264; $y < 420; $y += 14 ) { echo '<path class="l" d="M120 ' . $y . 'H780"/>'; } ?>
					<path class="f" d="M332 176 450 82 568 176Z"/><?php foreach ( array( 162 => 350, 148 => 367, 134 => 385, 120 => 402 ) as $y => $x ) { echo '<path class="l" d="M' . $x . ' ' . $y . 'H' . ( 900 - $x ) . '"/>'; } ?></g>
				<g data-part="windows">
					<?php foreach ( array( 140, 281, 539, 680 ) as $x ) { $r( $x, 282, 70, 104 ); $r( $x + 8, 290, 54, 40, 'g' ); $r( $x + 8, 338, 54, 40, 'g' ); echo '<path class="l" d="M' . ( $x + 35 ) . ' 290v88"/>'; } ?>
					<?php $r( 416, 270, 68, 150 ); $r( 424, 278, 52, 18, 'g' ); $r( 426, 308, 20, 52, 'g' ); $r( 454, 308, 20, 52, 'g' ); $r( 426, 372, 20, 38, 'g' ); $r( 454, 372, 20, 38, 'g' ); ?>
				</g>
				<g data-part="verandah">
					<?php $r( 96, 236, 708, 14 ); $r( 90, 420, 720, 14 );
					$posts = array( 100, 250, 382, 508, 640, 790 );
					foreach ( $posts as $x ) { $r( $x - 5, 250, 10, 170 ); }
					foreach ( array( array( 105, 245 ), array( 255, 377 ), array( 513, 635 ), array( 645, 785 ) ) as $b ) {
						$r( $b[0], 362, $b[1] - $b[0], 6 ); $r( $b[0], 408, $b[1] - $b[0], 5 );
						for ( $x = $b[0] + 7; $x < $b[1] - 4; $x += 11 ) { $r( $x, 368, 4, 40 ); }
					}
					foreach ( $posts as $i => $x ) {
						if ( $i < 5 ) { echo '<path class="f" d="M' . ( $x + 5 ) . ' 250h26q-4 22-26 26z"/>'; }
						if ( $i > 0 ) { echo '<path class="f" d="M' . ( $x - 5 ) . ' 250h-26q4 22 26 26z"/>'; }
					} ?>
					<path class="f" d="M326 182 450 82 574 182 566 190 450 97 334 190Z"/>
				</g>
				<g data-part="battens">
					<?php foreach ( array( array( 104, 376 ), array( 524, 796 ) ) as $b ) { for ( $x = $b[0]; $x < $b[1] - 6; $x += 17 ) { $r( $x, 440, 10, 106 ); } } ?>
				</g>
				<g data-part="stairs">
					<?php for ( $i = 0; $i < 8; $i++ ) { $r( 392 - $i * 2, 436 + $i * 14.5, 116 + $i * 4, 9 ); } ?>
					<path class="f" d="M380 434h10L374 552h-12zM510 434h10l18 118h-12z"/>
				</g>
				<path class="ground" d="M20 553H880"/>
			</svg>
			<div class="qld-parts">
				<?php $first = true; foreach ( $parts as $k => $p ) : ?>
				<div class="qld-part">
					<h3><button type="button" data-pick="<?php echo esc_attr( $k ); ?>" aria-expanded="<?php echo $first ? 'true' : 'false'; ?>" aria-controls="qp-<?php echo esc_attr( $k ); ?>"><?php echo esc_html( $p[0] ); ?></button></h3>
					<p id="qp-<?php echo esc_attr( $k ); ?>"><?php echo esc_html( $p[1] ); ?></p>
				</div>
				<?php $first = false; endforeach; ?>
			</div>
		</div>
		<?php $q = get_page_by_path( 'queenslander-painting', OBJECT, 'cf_service' ); ?>
		<?php if ( $q && ! is_single( $q->ID ) ) : ?><p><a class="more" href="<?php echo esc_url( get_permalink( $q ) ); ?>">More about Queenslander painting</a></p><?php endif; ?>
	</div>
</section>
