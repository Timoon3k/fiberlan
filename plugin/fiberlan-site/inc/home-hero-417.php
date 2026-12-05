<?php
/** Update the managed stock hero on the home pages. */
defined( 'ABSPATH' ) || exit;

function fl_update_home_splicer_4178( &$block, $lang ) {
	if ( 'core/image' === ( $block['blockName'] ?? '' ) && fl_layout_has_class( $block, 'fl-hero-figure' ) ) {
		$markup = $block['innerHTML'] ?? '';
		$tag = new WP_HTML_Tag_Processor( $markup );
		// Replacing the default picture must not clear an editor’s linked image or caption.
		if ( ! $tag->next_tag( 'IMG' ) || ! empty( $block['attrs']['href'] ) || ! empty( $block['attrs']['lightbox']['enabled'] )
			|| 'none' !== ( $block['attrs']['linkDestination'] ?? 'none' )
			|| false !== strpos( $markup, '<a ' ) || false !== strpos( $markup, '<figcaption' ) ) {
			return;
		}
		$path = (string) wp_parse_url( (string) $tag->get_attribute( 'src' ), PHP_URL_PATH );
		$filename = wp_basename( $path );
		$legacy_plugin_asset = str_ends_with( $path, '/fiberlan-site/assets/fiberlan-hero-fujikura.webp' );
		if ( $legacy_plugin_asset || preg_match( '/^(?:fujikura-fsm-90r-(?:hero|na-blacie)(?:-(?:scaled|\d+))*\.webp|fiber-splicer-cleaver-client-photo(?:-\d+)?\.jpg)$/D', $filename ) ) {
			$alt = fl_text( $lang, 'Spawarka taśmowa Fujikura FSM-90R z zamkniętą pokrywą i akcesoriami na blacie.',
				'Fujikura FSM-90R ribbon fusion splicer with its cover closed and accessories on the workbench.' );
			$class = $block['attrs']['className'];
			$anchor = $block['attrs']['anchor'] ?? '';
			$block = parse_blocks( fiberlan_image_block( 'fiberlan-hero-fujikura.webp', $alt, $class, $anchor ) )[0];
		}
		return;
	}
	foreach ( $block['innerBlocks'] as &$child ) {
		fl_update_home_splicer_4178( $child, $lang );
	}
	unset( $child );
}

add_action( 'admin_init', static function () {
	if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) || ! function_exists( 'fiberlan_image_block' )
		|| ! is_readable( get_theme_file_path( 'assets/media/fiberlan-hero-fujikura.webp' ) ) ) {
		return;
	}
	foreach ( array( 'pl', 'en' ) as $lang ) {
		$id = fl_page_id( 'home', $lang );
		if ( $id ) {
			fl_save_managed_page( $id, $lang, 'home', '_fl_home_splicer_4178', static function ( $post, $lang ) {
				$blocks = parse_blocks( $post->post_content );
				foreach ( $blocks as &$block ) {
					fl_update_home_splicer_4178( $block, $lang );
				}
				unset( $block );
				return serialize_blocks( $blocks );
			} );
		}
	}
}, 83 );
