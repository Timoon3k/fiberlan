<?php
/** Apply the client's updated copy and photo placements to existing bilingual pages. */
defined( 'ABSPATH' ) || exit;

function fl_field_experience_copy() {
	return array(
		'20 lat praktyki w terenie.',
		'20 years of field experience.',
		'Działamy nieprzerwanie od 2006 roku. Zrealizowaliśmy setki projektów od lokalnych sieci biurowych po rozległe magistrale światłowodowe i zaawansowane wdrożenia w serwerowniach oraz Data Center dla klientów HyperScale.',
		'We have been operating continuously since 2006. We have completed hundreds of projects, from local office networks to extensive fibre backbones and advanced deployments in server rooms and data centres for hyperscale clients.',
	);
}

function fl_update_field_experience( &$block, $replacement, $use_ribbon ) {
	if ( fl_layout_has_class( $block, 'fl-scope-card' ) && in_array( fl_media_first_heading( $block ), array( 'Dwie dekady w terenie', 'Two decades in the field' ), true ) ) {
		// Change the original experience copy in place and preserve any added blocks.
		$stock = array(
			'Zrealizowaliśmy setki projektów, od sieci biurowych po magistrale światłowodowe, serwerownie i centra danych klientów hiperskalowych.',
			'Our hundreds of projects range from office networks and fibre backbones to server rooms and data centres for hyperscale clients.',
		);
		foreach ( $block['innerBlocks'] as $index => $child ) {
			if ( 'core/paragraph' === $child['blockName'] && in_array( trim( wp_strip_all_tags( $child['innerHTML'] ) ), $stock, true ) ) {
				$block['innerBlocks'][ $index ] = $replacement['innerBlocks'][1];
				$block['innerBlocks'][0] = $replacement['innerBlocks'][0];
				return true;
			}
		}
	}
	if ( $use_ribbon && fl_layout_has_class( $block, 'fl-ribbon-copy' ) && fl_layout_section_has_heading( $block,
		array( 'Bezpośredni kontakt z ekspertami', 'Direct contact with the experts' ) ) ) {
		fl_layout_insert_last( $block, $replacement );
		return true;
	}
	foreach ( $block['innerBlocks'] as &$child ) {
		if ( fl_update_field_experience( $child, $replacement, $use_ribbon ) ) {
			return true;
		}
	}
	return false;
}

function fl_update_about_416( $post, $lang ) {
	list( $pl, $en, $copy_pl, $copy_en ) = fl_field_experience_copy();
	if ( false !== strpos( $post->post_content, fl_text( $lang, $copy_pl, $copy_en ) ) ) {
		return $post->post_content;
	}
	$text = fl_heading( fl_text( $lang, $pl, $en ), 3 ) . fl_paragraph( fl_text( $lang, $copy_pl, $copy_en ) );
	$replacement = parse_blocks( fl_group( 'fl-open-info', $text ) )[0];
	$blocks = parse_blocks( $post->post_content );
	foreach ( array( false, true ) as $use_ribbon ) {
		foreach ( $blocks as &$block ) {
			if ( fl_update_field_experience( $block, $replacement, $use_ribbon ) ) {
				return serialize_blocks( $blocks );
			}
		}
		unset( $block );
	}
	$standalone = fl_heading( fl_text( $lang, $pl, $en ) ) . fl_paragraph( fl_text( $lang, $copy_pl, $copy_en ) );
	return $post->post_content . "\n" . fl_section( $standalone );
}

function fl_update_service_order_416( $post ) {
	$blocks = parse_blocks( $post->post_content );
	$anchors = array();
	foreach ( $blocks as $index => $block ) {
		if ( ! empty( $block['attrs']['anchor'] ) ) {
			$anchors[ $block['attrs']['anchor'] ] = $index;
		}
	}
	$position = array_search( 'spawanie', array_keys( $anchors ), true );
	if ( false === $position || ! isset( $anchors['data-center'] ) || 'data-center' === ( array_keys( $anchors )[ $position + 1 ] ?? '' ) ) {
		return $post->post_content;
	}

	$ribbon = array_splice( $blocks, $anchors['data-center'], 1 );
	$after_splicing = $anchors['spawanie'] + ( $anchors['data-center'] > $anchors['spawanie'] ? 1 : 0 );
	array_splice( $blocks, $after_splicing, 0, $ribbon );
	return serialize_blocks( $blocks );
}

function fl_update_project_photos_416( &$block, $lang, $page, $placeholder = '' ) {
	if ( 'home' === $page && fl_media_class( $block, 'fl-project-card' )
		&& in_array( fl_media_home_project( $block ), array( 'frankfurt', 'bordeaux' ), true ) ) {
		$placeholder = 'fl-project-image';
	}
	if ( in_array( $page, array( 'frankfurt', 'bordeaux' ), true ) ) {
		if ( fl_media_class( $block, 'fl-case-illustration' ) ) {
			$placeholder = 'fl-case-illustration';
		} elseif ( fl_media_class( $block, 'fl-project-gallery' ) ) {
			$placeholder = 'fl-gallery-placeholder';
		}
	}

	if ( 'core/image' === $block['blockName'] ) {
		if ( $placeholder && ! fl_media_is_placeholder( $block ) ) {
			$block = fl_layout_placeholder_block( $lang, $placeholder, fl_text( $lang, 'fotografia realizacji', 'project photograph' ) );
		} elseif ( 'home' === $page && fl_media_class( $block, 'fl-hero-figure' ) ) {
			$tag = new WP_HTML_Tag_Processor( $block['innerHTML'] );
			if ( $tag->next_tag( 'IMG' ) && preg_match( '/^fiber-splicer-cleaver-client-photo(?:-\\d+)?\\.jpg$/D',
				wp_basename( (string) wp_parse_url( (string) $tag->get_attribute( 'src' ), PHP_URL_PATH ) ) ) ) {
				$alt = fl_text( $lang, 'Spawarka taśmowa Fujikura FSM-90R z obcinarką CT50 i stripperem RS03.',
					'Fujikura FSM-90R ribbon fusion splicer with a CT50 cleaver and RS03 ribbon stripper.' );
				$block = parse_blocks( fiberlan_image_block( 'fujikura-fsm-90r-hero.webp', $alt, 'fl-hero-figure', $block['attrs']['anchor'] ?? '' ) )[0];
			}
		}
	}
	foreach ( $block['innerBlocks'] as &$child ) {
		fl_update_project_photos_416( $child, $lang, $page, $placeholder );
	}
}

function fl_apply_client_update_416() {
	if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) || get_option( 'fl_client_416_complete' )
		|| ! fl_page_id( 'home', 'pl' ) || ! function_exists( 'fiberlan_image_block' )
		|| version_compare( wp_get_theme( get_template() )->get( 'Version' ), '4.16.0', '<' ) ) {
		return;
	}
	$complete = true;
	$assignments = get_option( 'fl_media_assignments', array() );
	$supported = array_intersect_key( $assignments, array_flip( fl_media_slots() ) );
	if ( $assignments !== $supported ) {
		update_option( 'fl_media_assignments', $supported, false );
	}
	foreach ( array( 'pl', 'en' ) as $lang ) {
		foreach ( array( 'home', 'about', 'services', 'frankfurt', 'bordeaux' ) as $page ) {
			$id = fl_page_id( $page, $lang );
			if ( ! $id ) {
				continue;
			}
			$saved = fl_save_managed_page( $id, $lang, $page, '_fl_client_416', static function ( $post, $lang, $page ) {
				if ( 'about' === $page ) {
					return fl_update_about_416( $post, $lang );
				}
				if ( 'services' === $page ) {
					return fl_update_service_order_416( $post );
				}
				$blocks = parse_blocks( $post->post_content );
				foreach ( $blocks as &$block ) {
					fl_update_project_photos_416( $block, $lang, $page );
				}
				return serialize_blocks( $blocks );
			} );
			if ( ! $saved ) {
				$complete = false;
				continue;
			}
			if ( in_array( $page, array( 'frankfurt', 'bordeaux' ), true ) && has_post_thumbnail( $id ) ) {
				// Keep the attachment in the Media Library without presenting it as this project.
				delete_post_thumbnail( $id );
			}
		}
	}
	if ( $complete ) {
		update_option( 'fl_client_416_complete', true, false );
	}
}
add_action( 'admin_init', 'fl_apply_client_update_416', 70 );
