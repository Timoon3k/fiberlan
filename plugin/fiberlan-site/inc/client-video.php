<?php
/** Add a short workshop recording to the fibre-splicing service. */
defined( 'ABSPATH' ) || exit;

function fl_workshop_video_section( $lang ) {
	$title = fl_text( $lang, 'Przygotowanie włókien do spawania', 'Preparing fibres for splicing' );
	$description = fl_text( $lang,
		'Przed spawaniem technik usuwa powłokę ochronną, oczyszcza włókna i przycina ich końce specjalistyczną obcinarką. Na nagraniu z warsztatu FIBERLAN widać te czynności z bliska.',
		'Before splicing, the technician strips the protective coating, cleans the fibres and trims their ends with a precision cleaver. This recording from the FIBERLAN workshop shows those steps in close-up.' );
	$caption = fl_text( $lang, 'Nagranie bez dźwięku.', 'Silent video.' );
	$asset = 'assets/video/przygotowanie-wlokien';
	$entry = FL_SITE_DIR . '/fiberlan-site.php';
	$video = sprintf( '<!-- wp:video {"className":"fl-workshop-video"} -->'
		. '<figure class="wp-block-video fl-workshop-video"><video controls playsinline poster="%1$s" preload="none" src="%2$s"></video>'
		. '<figcaption class="wp-element-caption">%3$s</figcaption></figure><!-- /wp:video -->',
		esc_url( plugins_url( $asset . '.webp', $entry ) ), esc_url( plugins_url( $asset . '.mp4', $entry ) ), esc_html( $caption ) );
	return fl_section( fl_group( 'fl-workshop-copy', fl_heading( $title ) . fl_paragraph( $description ) ) . $video,
		'fl-workshop-layout', 'fl-workshop-section' );
}

function fl_insert_workshop_video( $content, $lang ) {
	$blocks = parse_blocks( $content );
	if ( fl_layout_find_photo( $blocks, 'fl-workshop-section' ) ) {
		return $content;
	}
	$markup = fl_workshop_video_section( $lang );
	foreach ( $blocks as $index => $section ) {
		if ( 'spawanie' === ( $section['attrs']['anchor'] ?? '' ) ) {
			array_splice( $blocks, $index + 1, 0, parse_blocks( $markup ) );
			return serialize_blocks( $blocks );
		}
	}
	return $content . "\n" . $markup;
}

// Load both scoped layout fixes on the public page and inside Gutenberg.
// The repair row also works when an editor removes the workshop video.
add_action( 'enqueue_block_assets', static function () {
	wp_enqueue_style( 'fl-workshop-video',
		plugins_url( 'assets/workshop-video.css', FL_SITE_DIR . '/fiberlan-site.php' ),
		array(), FL_SITE_VERSION );
}, 30 );

add_action( 'admin_init', static function () {
	if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	foreach ( array( 'pl', 'en' ) as $lang ) {
		$id = fl_page_id( 'services', $lang );
		if ( $id ) {
			fl_save_managed_page( $id, $lang, 'services', '_fl_workshop_video_417', static function ( $post, $lang ) {
				return fl_insert_workshop_video( $post->post_content, $lang );
			} );
		}
	}
}, 88 );
