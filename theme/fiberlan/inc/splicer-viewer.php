<?php
/** Photographic Fujikura viewer for the stock homepage hero. */
defined( 'ABSPATH' ) || exit;

function fiberlan_splicer_viewer() {
	$lang = function_exists( 'fl_request_language' ) ? fl_request_language() : substr( get_bloginfo( 'language' ), 0, 2 );
	$en   = 'en' === $lang;
	$id   = wp_unique_id( 'fl-fujikura-' );
	$display = get_theme_file_uri( 'assets/media/fsm90r-display.webp' );
	$title   = 'Fujikura FSM-90R';
	$zoom    = $en ? 'Enlarge the display' : 'Powiększ wyświetlacz';
	$open    = $en ? 'Open the cover' : 'Otwórz pokrywę';
	$close   = $en ? 'Close the cover' : 'Zamknij pokrywę';
	ob_start();
	?>
	<a class="fl-splicer-launch" data-splicer-launch href="<?php echo esc_url( $display ); ?>">
		<?php echo esc_html( $en ? 'Explore Fujikura in 3D' : 'Zobacz Fujikurę w 3D' ); ?>
	</a>
	<template data-splicer-template>
		<dialog id="<?php echo esc_attr( $id ); ?>" class="fl-splicer-viewer" aria-labelledby="<?php echo esc_attr( $id ); ?>-title" aria-describedby="<?php echo esc_attr( $id ); ?>-description">
			<header class="fl-splicer-header">
				<div>
					<h2 id="<?php echo esc_attr( $id ); ?>-title"><?php echo esc_html( $title ); ?></h2>
					<p id="<?php echo esc_attr( $id ); ?>-description"><?php echo esc_html( $en ? 'Ribbon fusion splicer' : 'Spawarka taśmowa do światłowodów' ); ?></p>
				</div>
				<form method="dialog">
					<button class="fl-splicer-close" type="submit" autofocus aria-label="<?php echo esc_attr( $en ? 'Close the viewer' : 'Zamknij podgląd' ); ?>">×</button>
				</form>
			</header>
			<div class="fl-splicer-overview" data-splicer-overview>
				<div class="fl-splicer-stage" id="<?php echo esc_attr( $id ); ?>-model">
					<div class="fl-splicer-model" data-splicer-model>
						<img class="fl-splicer-frame fl-splicer-frame-closed" src="<?php echo esc_url( get_theme_file_uri( 'assets/media/fujikura-fsm-90r-na-blacie.webp' ) ); ?>" width="1440" height="1080" alt="">
						<img class="fl-splicer-frame fl-splicer-frame-open" src="<?php echo esc_url( get_theme_file_uri( 'assets/media/fsm90r-open.webp' ) ); ?>" width="1440" height="1080" alt="">
						<div class="fl-splicer-lid" aria-hidden="true"></div>
						<button class="fl-splicer-hotspot" type="button" data-splicer-screen aria-controls="<?php echo esc_attr( $id ); ?>-screen" aria-label="<?php echo esc_attr( $zoom ); ?>"><span aria-hidden="true">+</span></button>
					</div>
				</div>
				<div class="fl-splicer-controls">
					<button class="fl-splicer-action" type="button" data-splicer-hinge data-label-open="<?php echo esc_attr( $open ); ?>" data-label-close="<?php echo esc_attr( $close ); ?>" aria-controls="<?php echo esc_attr( $id ); ?>-model" aria-expanded="false"><?php echo esc_html( $open ); ?></button>
					<button class="fl-splicer-action fl-splicer-primary" type="button" data-splicer-screen aria-controls="<?php echo esc_attr( $id ); ?>-screen"><?php echo esc_html( $zoom ); ?></button>
				</div>
			</div>
			<section class="fl-splicer-screen" id="<?php echo esc_attr( $id ); ?>-screen" data-splicer-detail hidden>
				<div class="fl-splicer-screen-bar">
					<h3 data-splicer-screen-title tabindex="-1"><?php echo esc_html( $en ? 'Fujikura display' : 'Wyświetlacz Fujikury' ); ?></h3>
					<button class="fl-splicer-action" type="button" data-splicer-back><?php echo esc_html( $en ? 'Back to the device' : 'Wróć do urządzenia' ); ?></button>
				</div>
				<img data-splicer-display-src="<?php echo esc_url( $display ); ?>" width="1490" height="830" alt="<?php echo esc_attr( $en ? 'Original Fujikura display showing the ready status, the active splicing and heating programs, and cleaver and stripper information.' : 'Oryginalny ekran Fujikury ze statusem GOTOWE, programami spawania i piecyka oraz informacjami o obcinarce i stripperze.' ); ?>">
				<a class="fl-splicer-fullsize" href="<?php echo esc_url( $display ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $en ? 'Open full-size photo in a new tab' : 'Otwórz pełne zdjęcie w nowej karcie' ); ?></a>
			</section>
		</dialog>
	</template>
	<?php
	return ob_get_clean();
}
