<?php
/** Update the client photographs and keep confidential project reports text-only. */
defined( 'ABSPATH' ) || exit;

function fl_update_client_photos( $blocks, $page, $lang, $inside = '' ) {
	$updated = array();
	foreach ( $blocks as $block ) {
		$kind = $inside;
		$type = $block['blockName'];
		if ( fl_project_is_text_only( $page ) ) {
			if ( in_array( $type, array( 'core/image', 'core/gallery' ), true ) || fl_layout_has_class( $block, 'fl-report-gallery' ) ) {
				continue;
			}
			if ( fl_layout_has_class( $block, 'fl-subhero' ) ) {
				fl_layout_add_class( $block, 'fl-text-project' );
			}
		} elseif ( 'home' === $page && fl_layout_has_class( $block, 'fl-project-card' ) ) {
			$kind = fl_media_home_project( $block );
			if ( 'marine' === $kind && ! fl_layout_has_class( $block, 'fl-project-card-marine' ) ) {
				$kind = 'marine-legacy';
			}
			if ( fl_project_is_text_only( $kind ) ) {
				fl_layout_add_class( $block, 'fl-project-card-text' );
			}
		} elseif ( 'services' === $page && 'serwis' === ( $block['attrs']['anchor'] ?? '' ) ) {
			$kind = 'repair';
		}

		if ( 'core/image' === $type ) {
			if ( fl_project_is_text_only( $kind ) && fl_layout_has_class( $block, 'fl-project-image' ) ) {
				continue;
			}
			if ( 'marine' === $page && fl_layout_has_class( $block, 'fl-case-illustration' ) ) {
				$block = parse_blocks( fl_marine_photo( $lang, 'fl-case-illustration fl-marine-cover' ) )[0];
			} elseif ( 'marine-legacy' === $kind && fl_layout_has_class( $block, 'fl-project-image' ) ) {
				$block = parse_blocks( fl_marine_photo( $lang, 'fl-project-image' ) )[0];
			} elseif ( 'repair' === $kind && fl_layout_has_class( $block, 'fl-section-image' )
				&& ( fl_layout_has_class( $block, 'fl-repair-photo' ) || fl_media_is_placeholder( $block )
					|| false !== strpos( $block['innerHTML'], 'studnia-kablowa-zapas' ) ) ) {
				$block = parse_blocks( fl_repair_photo( $lang, 'fl-section-image fl-repair-photo is-style-fiberlan-full' ) )[0];
			}
		}

		// Each null in innerContent belongs to the corresponding Gutenberg child.
		$children = array();
		$content = array();
		$child_index = 0;
		foreach ( $block['innerContent'] as $fragment ) {
			if ( null !== $fragment ) {
				$content[] = $fragment;
				continue;
			}
			$child = fl_update_client_photos( array( $block['innerBlocks'][ $child_index++ ] ), $page, $lang, $kind );
			if ( $child ) {
				$children[] = $child[0];
				$content[] = null;
			}
		}
		$block['innerContent'] = $content;
		$block['innerBlocks'] = $children;
		if ( 'repair' === $kind && fl_layout_has_class( $block, 'fl-repair-row' )
			&& ! fl_layout_find_photo( $children, 'fl-section-image' ) ) {
			fl_layout_insert_last( $block, parse_blocks( fl_repair_photo( $lang, 'fl-section-image fl-repair-photo is-style-fiberlan-full' ) )[0] );
		}
		if ( 'home' === $page && 'marine-legacy' === $kind && fl_layout_has_class( $block, 'fl-project-card' )
			&& ! fl_layout_find_photo( $children, 'fl-project-image' ) ) {
			fl_layout_insert_first( $block, parse_blocks( fl_marine_photo( $lang, 'fl-project-image' ) )[0] );
		}
		$updated[] = $block;
	}
	return $updated;
}

add_action( 'admin_init', static function () {
	if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) || get_option( 'fl_client_4163_complete' )
		|| ! fl_page_id( 'home', 'pl' ) || ! function_exists( 'fiberlan_image_block' )
		|| version_compare( wp_get_theme( get_template() )->get( 'Version' ), '4.16.3', '<' ) ) {
		return;
	}
	$complete = true;
	foreach ( array( 'pl', 'en' ) as $lang ) {
		foreach ( array( 'home', 'services', 'frankfurt', 'bordeaux', 'marine' ) as $page ) {
			$id = fl_page_id( $page, $lang );
			if ( $id && ! fl_save_managed_page( $id, $lang, $page, '_fl_client_4163', static function ( $post, $lang, $page ) {
				$blocks = fl_update_client_photos( parse_blocks( $post->post_content ), $page, $lang );
				if ( 'marine' === $page && ! fl_layout_find_photo( $blocks, 'fl-marine-cover' ) ) {
					return fl_marine_photo( $lang, 'fl-case-illustration fl-marine-cover' ) . serialize_blocks( $blocks );
				}
				return serialize_blocks( $blocks );
			} ) ) {
				$complete = false;
			}
		}
	}
	if ( $complete ) {
		update_option( 'fl_client_4163_complete', true, false );
	}
}, 80 );


/** 4.17.2: replace the old service photo in already installed PL/EN pages. */
add_action( 'admin_init', static function () {
	if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) || ! function_exists( 'fiberlan_image_block' )
		|| version_compare( wp_get_theme( get_template() )->get( 'Version' ), '4.17.1', '<' ) ) {
		return;
	}
	foreach ( array( 'pl', 'en' ) as $lang ) {
		$id = fl_page_id( 'services', $lang );
		if ( $id ) {
			fl_save_managed_page( $id, $lang, 'services', '_fl_repair_photo_4172', static function ( $post, $lang ) {
				return serialize_blocks( fl_update_client_photos( parse_blocks( $post->post_content ), 'services', $lang ) );
			} );
		}
	}
}, 95 );
