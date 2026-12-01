<?php
/** Substitute the withdrawn patch-panel shot with the client's bench photo. */
defined( 'ABSPATH' ) || exit;

function fl_withdrawn_patch_panel( $url ) {
	$path = wp_parse_url( $url, PHP_URL_PATH );
	$name = rawurldecode( wp_basename( (string) $path ) );
	return (bool) preg_match(
		'/^(?:okablowanie-strukturalne-rack|WhatsApp Image 2026-11-24 at 11\.50\.47|WhatsApp-Image-2026-11-24-at-11\.50\.47)(?:-(?:scaled|rotated|\d+x\d+|\d+))*\.(?:webp|jpe?g|png|avif)$/iD',
		$name
	);
}

function fl_safe_cabling_photo( $class, $lang ) {
	$alt = 'en' === $lang
		? 'Fluke Networks Versiv 2 cable tester and remote unit'
		: 'Tester okablowania Fluke Networks Versiv 2 z jednostką zdalną';
	return parse_blocks( fiberlan_image_block( 'fluke-networks-versiv-2-client-photo.jpg', $alt, $class ) )[0];
}

function fl_replace_withdrawn_image( $block, $lang ) {
	if ( 'core/image' !== ( $block['blockName'] ?? '' ) || ! function_exists( 'fiberlan_image_block' ) ) {
		return $block;
	}
	$id = absint( $block['attrs']['id'] ?? 0 );
	$image = new WP_HTML_Tag_Processor( $block['innerHTML'] ?? '' );
	if ( ! ( $id && fl_withdrawn_patch_panel( (string) get_attached_file( $id ) ) ) &&
		! ( $image->next_tag( 'IMG' ) && fl_withdrawn_patch_panel( (string) $image->get_attribute( 'src' ) ) ) ) {
		return $block;
	}
	return fl_safe_cabling_photo( $block['attrs']['className'] ?? '', $lang );
}

// Covers pages that are locked for editing, and older reusable patterns and templates.
add_filter( 'render_block_data', static function ( $block ) {
	$lang = function_exists( 'fl_request_language' ) ? fl_request_language() : 'pl';
	return fl_replace_withdrawn_image( $block, $lang );
} );

function fl_refresh_cabling_photos( $blocks, $lang, &$cabling_replaced, $inside_cabling = false ) {
	foreach ( $blocks as &$block ) {
		$cabling = $inside_cabling || 'lan' === ( $block['attrs']['anchor'] ?? '' );
		// The client flagged the lead image in this section. Its URL may differ between installations.
		if ( $cabling && ! $cabling_replaced && 'core/image' === ( $block['blockName'] ?? '' )
			&& fl_media_class( $block, 'fl-section-image' ) ) {
			$block = fl_safe_cabling_photo( 'fl-section-image', $lang );
			$cabling_replaced = true;
		} else {
			$block = fl_replace_withdrawn_image( $block, $lang );
		}
		if ( ! empty( $block['innerBlocks'] ) ) {
			$block['innerBlocks'] = fl_refresh_cabling_photos( $block['innerBlocks'], $lang, $cabling_replaced, $cabling );
		}
	}
	unset( $block );
	return $blocks;
}

add_action( 'admin_init', static function () {
	if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) || get_option( 'fl_cabling_photo_414_complete' ) || ! function_exists( 'fiberlan_image_block' ) ) {
		return;
	}
	$complete = true;
	foreach ( array( 'pl', 'en' ) as $lang ) {
		foreach ( array( 'home', 'services', 'projects', 'equipment', 'about', 'frankfurt', 'bordeaux', 'marine' ) as $key ) {
			$id = fl_page_id( $key, $lang );
			if ( $id && ! fl_save_managed_page( $id, $lang, $key, '_fl_cabling_photo_414', static function ( $post, $lang, $key ) {
				$cabling_replaced = 'services' !== $key;
				return serialize_blocks( fl_refresh_cabling_photos( parse_blocks( $post->post_content ), $lang, $cabling_replaced ) );
			} ) ) {
				$complete = false;
			}
		}
	}
	if ( $complete && get_option( 'fl_stage_two_ready' ) ) {
		update_option( 'fl_cabling_photo_414_complete', true, false );
	}
}, 65 );
