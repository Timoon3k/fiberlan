<?php
/**
 * Explicit, repeatable media import for the photographic FIBERLAN site.
 * Original uploads and custom page images are not overwritten.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'init', static function () {
	foreach ( array( '_fl_alt_pl', '_fl_alt_en' ) as $key ) {
		register_post_meta( 'attachment', $key, array(
			'type' => 'string', 'single' => true, 'show_in_rest' => true,
			'sanitize_callback' => 'sanitize_text_field',
			'auth_callback' => static function ( $allowed, $key, $id ) {
				return current_user_can( 'edit_post', $id );
			},
		) );
	}
} );

function fl_media_gallery_limit( $page ) {
	return 'projects' === $page ? 36 : 8;
}

function fl_media_slots() {
	$slots = array(
		'about:team', 'services:spawanie', 'services:instalacje', 'services:pomiary',
		'services:lan', 'services:data-center', 'services:serwis',
		'home:hero', 'home:spawanie', 'home:instalacje', 'home:pomiary', 'home:lan', 'equipment:hero',
		'services:hero', 'equipment:fujikura', 'equipment:fluke', 'equipment:viavi', 'equipment:exfo', 'equipment:intro', 'projects:hero',
		'home:project:datacenter', 'home:project:telecom', 'home:project:marine', 'report:marine:cover',
	);
	foreach ( array( 'projects', 'report:marine' ) as $page ) {
		for ( $index = 0; $index < fl_media_gallery_limit( $page ); $index++ ) {
			$slots[] = $page . ':gallery:' . $index;
		}
	}
	return $slots;
}

add_action( 'admin_menu', static function () {
	add_menu_page( 'FIBERLAN — zarządzanie', 'FIBERLAN', 'edit_pages', 'fiberlan-manager', 'fl_media_admin', 'dashicons-admin-site-alt3', 30 );
} );

// Only the central dashboard remains visible with Core active.
add_action( 'admin_menu', static function () {
	remove_submenu_page( 'themes.php', 'fiberlan-starter' );
	remove_submenu_page( 'themes.php', 'fiberlan-site' );
}, 99 );

function fl_media_admin() {
	if ( ! current_user_can( 'edit_pages' ) ) {
		return;
	}
	echo '<div class="wrap"><h1>FIBERLAN — zarządzanie witryną</h1><p>Wybierz stronę i język. Treść nadal zapisuje się w natywnych blokach Gutenberga.</p>';
	echo '<table class="widefat striped" style="max-width:850px"><thead><tr><th>Strona</th><th>Polski</th><th>English</th></tr></thead><tbody>';
	foreach ( array( 'home' => 'Strona główna', 'about' => 'O nas', 'services' => 'Usługi', 'equipment' => 'Sprzęt', 'projects' => 'Realizacje', 'contact' => 'Kontakt', 'privacy' => 'Prywatność', 'cookies' => 'Cookies' ) as $key => $name ) {
		echo '<tr><th>' . esc_html( $name ) . '</th>';
		foreach ( array( 'pl', 'en' ) as $lang ) {
			$id = fl_page_id( $key, $lang );
			echo '<td>';
			if ( $id && current_user_can( 'edit_post', $id ) ) {
				printf( '<a href="%s">Edytuj</a> · <a href="%s" target="_blank" rel="noopener">Podgląd</a>', esc_url( get_edit_post_link( $id, 'raw' ) ), esc_url( get_permalink( $id ) ) );
			} else {
				echo '—';
			}
			echo '</td>';
		}
		echo '</tr>';
	}
	echo '</tbody></table><h2>Dane i multimedia</h2><p>';
	$contact_id = absint( get_option( 'fiberlan_contact_block_id' ) );
	if ( $contact_id && current_user_can( 'edit_post', $contact_id ) ) {
		printf( '<a class="button" href="%s">Dane kontaktowe — wspólny wzorzec</a> ', esc_url( get_edit_post_link( $contact_id, 'raw' ) ) );
	}
	printf( '<a class="button" href="%s">Biblioteka mediów</a> <a class="button" href="%s">Realizacje i podstrony</a></p>', esc_url( admin_url( 'upload.php' ) ), esc_url( admin_url( 'edit.php?post_type=page' ) ) );
	if ( ! current_user_can( 'manage_options' ) || ! current_user_can( 'upload_files' ) ) {
		echo '</div>';
		return;
	}
	printf( '<p><a class="button" href="%s">Odbiorca formularza kontaktowego</a></p>', esc_url( admin_url( 'admin.php?page=fiberlan-contact' ) ) );
	if ( ! get_option( 'fl_stage_two_ready' ) ) {
		echo '<h2>Konfiguracja PL/EN</h2><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="fl_install_stage_two">';
		wp_nonce_field( 'fl_install_stage_two' );
		submit_button( 'Przygotuj strony PL/EN', 'secondary' );
		echo '</form>';
	}
	$report = get_transient( 'fl_media_report_' . get_current_user_id() );
	if ( is_array( $report ) ) {
		delete_transient( 'fl_media_report_' . get_current_user_id() );
		echo '<div class="notice notice-info"><p><strong>Wynik operacji:</strong></p><ul>';
		foreach ( $report as $message ) {
			echo '<li>' . esc_html( $message ) . '</li>';
		}
		echo '</ul></div>';
	}
	echo '<h2>Import fotografii FIBERLAN</h2><p>Wgraj przygotowaną paczkę ZIP z manifest.json. Import tworzy zdjęcia w bibliotece mediów, zapisuje opisy PL/EN i opcjonalnie uzupełnia miejsca oraz wymienia poprzednio przypisane przez importer fotografie. Ręczne obrazy, podpisy i linki pozostają. Przed publikacją sprawdź prawa do publikacji, wizerunki oraz oznaczenia infrastruktury.</p>';
	echo '<form method="post" enctype="multipart/form-data" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	wp_nonce_field( 'fl_media_import' );
	echo '<input type="hidden" name="action" value="fl_media_import"><p><input required type="file" name="bundle" accept=".zip,application/zip"></p><p><label><input type="checkbox" name="apply_slots" value="1"> Dopasuj zdjęcia PL/EN i wymień poprzednie przypisania importera</label></p>';
	echo '<p>Limit PHP: ' . esc_html( size_format( wp_max_upload_size() ) ) . '. W razie potrzeby zwiększ upload_max_filesize i post_max_size w hostingu.</p>';
	submit_button( 'Importuj paczkę' );
	echo '</form><h3>Ponowne dopasowanie</h3><p>Jeżeli strona była otwarta w edytorze podczas importu, zamknij ją i użyj poniższego przycisku. Nie trzeba ponownie wgrywać ZIP.</p>';
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="fl_media_apply">';
	wp_nonce_field( 'fl_media_apply' );
	submit_button( 'Zastosuj aktualne przypisania', 'secondary' );
	echo '</form></div>';
}

function fl_media_redirect( $report ) {
	set_transient( 'fl_media_report_' . get_current_user_id(), $report, 300 );
	wp_safe_redirect( admin_url( 'admin.php?page=fiberlan-manager' ), 303 );
	exit;
}

function fl_media_guard( $action ) {
	if ( ! current_user_can( 'manage_options' ) || ! current_user_can( 'upload_files' ) ) {
		wp_die( 'Brak uprawnień.', '', array( 'response' => 403 ) );
	}
	check_admin_referer( $action );
}

add_action( 'admin_post_fl_media_import', static function () {
	fl_media_guard( 'fl_media_import' );
	if ( ! class_exists( 'ZipArchive' ) ) {
		fl_media_redirect( array( 'Brak rozszerzenia PHP ZipArchive.' ) );
	}
	$file = $_FILES['bundle'] ?? array();
	if ( UPLOAD_ERR_OK !== (int) ( $file['error'] ?? -1 ) || empty( $file['tmp_name'] ) || ! is_uploaded_file( $file['tmp_name'] ) || (int) $file['size'] > 40 * MB_IN_BYTES ) {
		fl_media_redirect( array( 'Nieprawidłowy plik ZIP lub przekroczony limit 40 MB.' ) );
	}
	$zip = new ZipArchive();
	if ( true !== $zip->open( $file['tmp_name'] ) ) {
		fl_media_redirect( array( 'Nie można otworzyć archiwum.' ) );
	}
	$stat = $zip->statName( 'manifest.json' );
	$manifest = $stat && $stat['size'] <= 100000 ? json_decode( $zip->getFromName( 'manifest.json' ), true ) : null;
	if ( ! is_array( $manifest ) || 1 !== ( $manifest['version'] ?? 0 ) || ! is_array( $manifest['assets'] ?? null ) || count( $manifest['assets'] ) > 150 ) {
		$zip->close();
		fl_media_redirect( array( 'Nieprawidłowy manifest paczki.' ) );
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$report = array();
	$slots = get_option( 'fl_media_assignments', array() );
	$history = get_option( 'fl_media_previous_assignments', array() );
	foreach ( $slots as $slot => $asset ) {
		$history[ $slot ] = array_values( array_unique( array_merge( (array) ( $history[ $slot ] ?? array() ), array( absint( $asset['id'] ?? 0 ) ) ) ) );
	}
	update_option( 'fl_media_previous_assignments', $history, false );
	$count = 0;
	$bytes = 0;
	foreach ( $manifest['assets'] as $asset ) {
		$name = $asset['file'] ?? '';
		if ( ! is_string( $name ) || ! preg_match( '/^[a-z0-9][a-z0-9-]{1,100}\.webp$/D', $name ) ) {
			$report[] = 'Pominięto nieprawidłową nazwę.';
			continue;
		}
		if ( fl_withdrawn_patch_panel( $name ) ) {
			$report[] = 'Pominięto wycofane zdjęcie: ' . $name;
			continue;
		}
		$stat = $zip->statName( $name );
		if ( ! $stat || $stat['size'] > 5 * MB_IN_BYTES || $stat['size'] < 12 || $bytes + $stat['size'] > 80 * MB_IN_BYTES ) {
			$report[] = 'Pominięto: ' . $name;
			continue;
		}
		$bytes += $stat['size'];
		$binary = $zip->getFromName( $name );
		$size = $binary ? @getimagesizefromstring( $binary ) : false;
		if ( ! $size || 'image/webp' !== ( $size['mime'] ?? '' ) || $size[0] > 2500 || $size[1] > 2500 ) {
			$report[] = 'Nieprawidłowy obraz: ' . $name;
			continue;
		}
		$hash = hash( 'sha256', $binary );
		$matches = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => '_fl_media_hash', 'meta_value' => $hash ) );
		$id = $matches ? (int) $matches[0] : 0;
		if ( ! $id ) {
			$tmp = wp_tempnam( $name );
			if ( ! $tmp || false === file_put_contents( $tmp, $binary ) ) {
				$report[] = 'Nie zapisano: ' . $name;
				continue;
			}
			$id = media_handle_sideload( array( 'name' => $name, 'tmp_name' => $tmp ), 0, null, array( 'post_title' => sanitize_text_field( pathinfo( $name, PATHINFO_FILENAME ) ) ) );
			if ( file_exists( $tmp ) ) {
				unlink( $tmp );
			}
			if ( is_wp_error( $id ) ) {
				$report[] = $name . ': ' . $id->get_error_message();
				continue;
			}
			update_post_meta( $id, '_fl_media_hash', $hash );
		}
		$pl = sanitize_text_field( $asset['alt_pl'] ?? '' );
		$en = sanitize_text_field( $asset['alt_en'] ?? '' );
		if ( ! get_post_meta( $id, '_fl_alt_pl', true ) ) {
			update_post_meta( $id, '_fl_alt_pl', $pl );
		}
		if ( ! get_post_meta( $id, '_fl_alt_en', true ) ) {
			update_post_meta( $id, '_fl_alt_en', $en );
		}
		if ( ! get_post_meta( $id, '_wp_attachment_image_alt', true ) ) {
			update_post_meta( $id, '_wp_attachment_image_alt', $pl );
		}
		foreach ( (array) ( $asset['slots'] ?? array() ) as $slot ) {
			if ( in_array( $slot, fl_media_slots(), true ) ) {
				$slots[ $slot ] = array(
					'id' => (int) $id,
					'transparent' => ! empty( $asset['transparent'] ),
					'full_frame' => ! empty( $asset['full_frame'] ),
				);
			}
		}
		$count++;
		unset( $binary );
	}
	$zip->close();
	update_option( 'fl_media_assignments', $slots, false );
	array_unshift( $report, 'Zdjęcia gotowe w bibliotece (nowe i już istniejące): ' . $count );
	if ( ! empty( $_POST['apply_slots'] ) ) {
		$report = array_merge( $report, fl_media_apply_all( $slots ) );
	}
	fl_media_redirect( $report );
} );

add_action( 'admin_post_fl_media_apply', static function () {
	fl_media_guard( 'fl_media_apply' );
	fl_media_redirect( fl_media_apply_all( get_option( 'fl_media_assignments', array() ) ) );
} );

function fl_media_class( $block, $name ) {
	return in_array( $name, preg_split( '/\s+/', $block['attrs']['className'] ?? '' ), true );
}

function fl_media_is_placeholder( $block ) {
	return 'core/image' === ( $block['blockName'] ?? '' ) &&
		false !== strpos( $block['innerHTML'] ?? '', '/assets/diagrams/photo-placeholder.svg' );
}

/** Standard Gutenberg image markup, including page-language alt and attachment ID. */
function fl_media_image( $asset, $lang, $class, $anchor = '' ) {
	$id = absint( $asset['id'] ?? 0 );
	$url = wp_get_attachment_url( $id );
	if ( $url && ( fl_withdrawn_patch_panel( $url ) || fl_withdrawn_patch_panel( (string) get_attached_file( $id ) ) ) ) {
		return null;
	}
	if ( ! $url || ! wp_attachment_is_image( $id ) ) {
		return null;
	}
	$alt = get_post_meta( $id, '_fl_alt_' . $lang, true );
	$classes = array_diff( preg_split( '/\s+/', trim( $class ) ), array( '', 'fl-photo-placeholder', 'fl-client-cutout', 'fl-representative-photo' ) );
	if ( ! empty( $asset['transparent'] ) ) {
		$classes[] = 'fl-client-cutout';
	}
	if ( ! empty( $asset['full_frame'] ) && ! preg_grep( '/^is-style-/', $classes ) ) {
		$classes[] = 'is-style-fiberlan-full';
	}
	$class = implode( ' ', array_unique( $classes ) );
	$attrs = array( 'id' => $id, 'sizeSlug' => 'full', 'linkDestination' => 'none', 'className' => $class );
	if ( $anchor ) {
		$attrs['anchor'] = $anchor;
	}
	$markup = '<!-- wp:image ' . serialize_block_attributes( $attrs ) . ' -->'
		. '<figure' . ( $anchor ? ' id="' . esc_attr( $anchor ) . '"' : '' ) . ' class="wp-block-image size-full ' . esc_attr( $class ) . '">'
		. '<img src="' . esc_url( $url ) . '" alt="' . esc_attr( $alt ) . '" class="wp-image-' . $id . '"/>'
		. '</figure><!-- /wp:image -->';
	return parse_blocks( $markup )[0];
}

function fl_media_first_heading( $block ) {
	if ( 'core/heading' === ( $block['blockName'] ?? '' ) ) {
		return html_entity_decode( wp_strip_all_tags( $block['innerHTML'] ?? '' ), ENT_QUOTES, 'UTF-8' );
	}
	foreach ( $block['innerBlocks'] ?? array() as $child ) {
		$text = fl_media_first_heading( $child );
		if ( '' !== $text ) {
			return $text;
		}
	}
	return '';
}

function fl_media_home_project( $block ) {
	foreach ( array( 'datacenter', 'telecom', 'marine' ) as $topic ) {
		if ( fl_media_class( $block, 'fl-project-card-' . $topic ) ) {
			return $topic;
		}
	}
	$heading = fl_media_first_heading( $block );
	foreach ( array(
		'frankfurt' => '/centrum danych|data cent(?:re|er)/iu',
		'bordeaux'  => '/fabryka szkła|glass factory/iu',
		'marine'    => '/statki|cruise ships|shipyards/iu',
	) as $key => $pattern ) {
		if ( preg_match( $pattern, $heading ) ) {
			return $key;
		}
	}
	return '';
}

function fl_media_home_service( $block ) {
	$heading = fl_media_first_heading( $block );
	foreach ( array(
		'spawanie' => '/spawanie|splicing|zastosowan|applications/iu',
		'pomiary' => '/pomiary|testing|certyfikacja|certification/iu',
		'instalacje' => '/instalacj[ae]|installations?/iu',
		'lan' => '/komputerowe|miedziane|copper|computer networks/iu',
	) as $name => $pattern ) {
		if ( preg_match( $pattern, $heading ) ) {
			return 'home:' . $name;
		}
	}
	return '';
}


function fl_media_can_replace( $block, $context, $asset ) {
	if ( 'core/image' !== ( $block['blockName'] ?? '' ) ) {
		return false;
	}
	$id = absint( $block['attrs']['id'] ?? 0 );
	$html = $block['innerHTML'] ?? '';
	if ( ! empty( $block['attrs']['href'] ) || ! in_array( $block['attrs']['linkDestination'] ?? 'none', array( 'none', '' ), true )
		|| false !== strpos( $html, '<a ' ) || ( false !== strpos( $html, '<figcaption' ) && ! fl_media_class( $block, 'fl-representative-photo' ) ) ) {
		return false;
	}
	if ( $id && $id === absint( $asset['id'] ?? 0 ) ) {
		return fl_media_class( $block, 'fl-representative-photo' ) ||
			( ! empty( $asset['full_frame'] ) && false === strpos( $block['attrs']['className'] ?? '', 'is-style-' ) );
	}
	if ( 'equipment:hero' === $context && fl_media_class( $block, 'fl-equipment-scene' ) ) {
		$incoming = wp_basename( (string) get_attached_file( absint( $asset['id'] ?? 0 ) ) );
		if ( preg_match( '/^fujikura-fsm-90r-komora(?:-\d+)?\.webp$/D', $incoming ) ) {
			return false;
		}
	}
	$history = get_option( 'fl_media_previous_assignments', array() );
	$attached = (string) get_attached_file( $id );
	if ( 'services:lan' === $context && ( fl_withdrawn_patch_panel( $attached ) ||
		wp_basename( $attached ) === 'fluke-networks-versiv-2-client-photo.jpg' ) ) {
		return true;
	}
	if ( fl_media_is_placeholder( $block ) || ( $id && in_array( $id, array_map( 'absint', (array) ( $history[ $context ] ?? array() ) ), true ) ) ) {
		return true;
	}
	$tag = new WP_HTML_Tag_Processor( $html );
	if ( ! $tag->next_tag( 'img' ) || ! $tag->get_attribute( 'src' ) ) {
		return true;
	}
	$src = (string) $tag->get_attribute( 'src' );
	// A 4.12 archive may have been uploaded using the 4.11 importer without
	// replacing the visible old image. Recognize those exact earlier imports.
	$legacy = array(
		'services:spawanie' => 'spawanie-wlokien-mufa.webp',
		'services:instalacje' => 'centrum-danych-szafy-rack.webp',
		'home:instalacje' => 'centrum-danych-szafy-rack.webp',
		'home:pomiary' => 'pomiary-sieci-szafa-rack.webp',
		'home:lan' => 'okablowanie-strukturalne-rack.webp',
		'services:pomiary' => 'pomiary-sieci-szafa-rack.webp',
		'equipment:hero' => 'spawarka-fiberlan-transparent.webp',
		'projects:gallery:0' => 'przelacznica-optyczna-porty.webp',
		'projects:gallery:1' => 'infrastruktura-przemyslowa-wykop.webp',
		'projects:gallery:2' => 'szafy-teleinformatyczne-montaz.webp',
		'projects:gallery:3' => 'mufa-swiatlowodowa-wlokna.webp',
		'projects:gallery:4' => 'spawarka-fiberlan-na-statku.webp',
		'projects:gallery:5' => 'miernik-przy-panelach.webp',
	);
	if ( $id && isset( $legacy[ $context ] ) && get_post_meta( $id, '_fl_media_hash', true )
		&& wp_basename( (string) get_attached_file( $id ) ) === $legacy[ $context ] ) {
		return true;
	}
	if ( function_exists( 'fiberlan_scene_url' ) && false !== strpos( fiberlan_scene_url( $src ), '/assets/diagrams/photo-placeholder.svg' ) ) {
		return true;
	}
	$starter = get_option( 'fiberlan_starter_media', array() );
	// Bundled release photographs are replaced only by the matching library copy.
	$bundled = array(
		'home:hero' => 'fujikura-fsm-90r-na-blacie.webp',
		'home:project:datacenter' => 'realizacje-datacenter.webp',
		'home:project:telecom' => 'realizacje-telekomunikacja.webp',
		'home:project:marine' => 'realizacje-stocznie.webp',
		'equipment:hero' => 'spawarka-fiberlan-na-burcie.webp',
		'equipment:fujikura' => 'fujikura-fsm-90r-przygotowanie.webp',
		'equipment:viavi' => 'viavi-cztery-mierniki.webp',
	);
	if ( isset( $bundled[ $context ] ) && $src === get_theme_file_uri( 'assets/media/' . $bundled[ $context ] ) ) {
		$name = wp_basename( (string) get_attached_file( absint( $asset['id'] ?? 0 ) ) );
		return preg_match( '/^' . preg_quote( pathinfo( $bundled[ $context ], PATHINFO_FILENAME ), '/' ) . '(?:-\d+)?\.webp$/D', $name );
	}
	$allowed = array(
		'home:hero' => 'fujikura-fsm-90r-hero.webp',
		'equipment:fujikura' => 'fiber-splicer-cleaver-client-photo.jpg',
		'equipment:fluke' => 'fluke-networks-versiv-2-client-photo.jpg',
		'equipment:viavi' => 'viavi-mpolx-client-photo.jpg',
		'home:instalacje' => 'fluke-networks-versiv-2-client-photo.jpg',
		'home:pomiary' => 'viavi-mpolx-client-photo.jpg',
		'services:lan' => 'fluke-networks-versiv-2-client-photo.jpg',
	);
	$file = $allowed[ $context ] ?? '';
	return $file && ( ( $id && $id === absint( $starter[ $file ] ?? 0 ) ) || $src === get_theme_file_uri( 'assets/media/' . $file ) );
}

function fl_media_expand_gallery( &$block, $lang, $limit ) {
	if ( fl_media_class( $block, 'fl-project-gallery' ) ) {
		$count = 0;
		foreach ( $block['innerBlocks'] as $child ) {
			if ( 'core/image' === ( $child['blockName'] ?? '' ) ) {
				$count++;
			}
		}
		while ( $count < $limit ) {
			fl_layout_insert_last( $block, fl_layout_placeholder_block( $lang, 'fl-gallery-placeholder', fl_text( $lang, 'fotografia realizacji', 'project photograph' ) ) );
			$count++;
		}
		return;
	}
	foreach ( $block['innerBlocks'] as &$child ) {
		fl_media_expand_gallery( $child, $lang, $limit );
	}
	unset( $child );
}

function fl_media_prepare_page( $blocks, $lang, $page ) {
	if ( 'projects' === $page ) {
		foreach ( $blocks as &$section ) {
			if ( fl_layout_has_class( $section, 'fl-subhero' ) ) {
				fl_layout_add_class( $section, 'fl-projects-hero' );
				foreach ( $section['innerBlocks'] as &$shell ) {
					if ( fl_layout_has_class( $shell, 'fl-reading' ) || fl_layout_has_class( $shell, 'fl-split' ) ) {
						if ( ! fl_layout_find_photo( $shell['innerBlocks'], 'fl-subhero-visual' ) ) {
							fl_layout_insert_last( $shell, fl_layout_placeholder_block( $lang, 'fl-subhero-visual', fl_text( $lang, 'infrastruktura centrum danych', 'data centre infrastructure' ) ) );
						}
						break;
					}
				}
				unset( $shell );
			}
			if ( fl_layout_has_class( $section, 'fl-project-operators' ) && fl_layout_find_photo( $section['innerBlocks'], 'fl-operator-badges' ) ) {
				$section = parse_blocks( fl_operator_section( $lang ) )[0];
			}
		}
		unset( $section );
	}
	if ( 'equipment' === $page ) {
		foreach ( $blocks as &$section ) {
			if ( ! fl_layout_has_class( $section, 'fl-equipment-intro' ) ) {
				continue;
			}
			foreach ( $section['innerBlocks'] as &$shell ) {
				if ( fl_layout_has_class( $shell, 'fl-reading' ) && ! fl_layout_find_photo( $shell['innerBlocks'], 'fl-equipment-intro-photo' ) ) {
					fl_layout_insert_last( $shell, fl_layout_placeholder_block( $lang, 'fl-section-image fl-equipment-intro-photo', fl_text( $lang, 'zaplecze techniczne FIBERLAN', 'FIBERLAN technical workspace' ) ) );
				}
			}
			unset( $shell );
		}
		unset( $section );
	}
	if ( 'services' === $page ) {
		$labels = array( 'Testery okablowania Fluke Networks', 'Fluke Networks cable testers', 'Fluke Networks cabling testers' );
		$blocks = array_values( array_filter( $blocks, static function ( $block ) use ( $labels ) {
			return ! fl_layout_has_class( $block, 'fl-fluke-service' ) && ! ( fl_layout_has_class( $block, 'fl-section' ) && empty( $block['attrs']['anchor'] ) && fl_layout_section_has_heading( $block, $labels ) );
		} ) );
		foreach ( $blocks as &$block ) {
			if ( ! fl_layout_has_class( $block, 'fl-subhero' ) ) {
				continue;
			}
			fl_layout_add_class( $block, 'fl-services-hero' );
			foreach ( $block['innerBlocks'] as &$shell ) {
				if ( ! fl_layout_has_class( $shell, 'fl-reading' ) && ! fl_layout_has_class( $shell, 'fl-split' ) ) {
					continue;
				}
				if ( ! fl_layout_find_photo( $shell['innerBlocks'], 'fl-subhero-visual' ) ) {
					fl_layout_insert_last( $shell, fl_layout_placeholder_block( $lang, 'fl-subhero-visual fl-service-hero-photo', fl_text( $lang, 'infrastruktura telekomunikacyjna', 'telecommunications infrastructure' ) ) );
				}
				break;
			}
			unset( $shell );
			break;
		}
		unset( $block );
	}
	if ( 'projects' === $page || 0 === strpos( $page, 'report:' ) ) {
		$limit = fl_media_gallery_limit( $page );
		if ( ! fl_layout_find_photo( $blocks, 'fl-project-gallery' ) ) {
			if ( 'projects' === $page ) {
				$gallery = '';
				for ( $i = 0; $i < $limit; $i++ ) {
					$gallery .= fl_photo_placeholder( $lang, 'fl-gallery-placeholder', fl_text( $lang, 'fotografia realizacji', 'project photograph' ) );
				}
				$blocks[] = parse_blocks( fl_section( fl_heading( fl_text( $lang, 'Galeria realizacji', 'Project gallery' ) )
					. fl_group( 'fl-project-gallery', $gallery ), 'fl-wide', 'fl-project-photos' ) )[0];
			} else {
				$blocks[] = parse_blocks( fl_report_gallery( $lang ) )[0];
			}
		}
		foreach ( $blocks as &$block ) {
			fl_media_expand_gallery( $block, $lang, $limit );
		}
		unset( $block );
	}
	return $blocks;
}

function fl_media_upgrade_layouts() {
	if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) || ! get_option( 'fl_copy_491_complete' )
		|| get_option( 'fl_media_413_layout_complete' ) || ! function_exists( 'fl_save_managed_page' )
		|| version_compare( wp_get_theme( get_template() )->get( 'Version' ), '4.13.0', '<' ) ) {
		return;
	}
	$complete = true;
	foreach ( array( 'pl', 'en' ) as $lang ) {
		foreach ( array( 'services', 'equipment', 'projects' ) as $page ) {
			$id = fl_page_id( $page, $lang );
			if ( $id && ! fl_save_managed_page( $id, $lang, $page, '_fl_media_413_layout', static function ( $post, $lang, $page ) {
				$blocks = fl_media_prepare_page( parse_blocks( $post->post_content ), $lang, $page );
				$slots = get_option( 'fl_media_assignments', array() );
				if ( empty( $slots['projects:hero'] ) && ! empty( $slots['projects:gallery:1'] ) ) {
					$slots['projects:hero'] = $slots['projects:gallery:1'];
				}
				$counts = array( 'placed' => 0 );
				foreach ( $blocks as &$block ) {
					fl_media_walk( $block, $page, $lang, $slots, $counts );
				}
				unset( $block );
				return serialize_blocks( $blocks );
			} ) ) {
				$complete = false;
			}
		}
	}
	if ( $complete ) {
		update_option( 'fl_media_413_layout_complete', true, false );
	}
}
add_action( 'admin_init', 'fl_media_upgrade_layouts', 45 );

function fl_media_walk( &$block, $page, $lang, $slots, &$counts, $context = '' ) {
	if ( 'services' === $page && in_array( $block['attrs']['anchor'] ?? '', array( 'spawanie', 'instalacje', 'pomiary', 'lan', 'data-center', 'serwis' ), true ) ) {
		$context = 'services:' . $block['attrs']['anchor'];
	}
	if ( 'home' === $page && fl_media_class( $block, 'fl-service-card' ) ) {
		$context = fl_media_home_service( $block );
	}
	if ( 'services' === $page && fl_media_class( $block, 'fl-services-hero' ) ) {
		$context = 'services:hero';
	}
	if ( 'home' === $page && fl_media_class( $block, 'fl-hero-figure' ) ) {
		$context = 'home:hero';
	}
	if ( 'home' === $page && fl_media_class( $block, 'fl-project-card' ) ) {
		$context = 'home:project:' . fl_media_home_project( $block );
	}
	if ( 'equipment' === $page && fl_media_class( $block, 'fl-equipment-item' ) ) {
		$heading = fl_media_first_heading( $block );
		$context = '';
		foreach ( array( 'Fujikura', 'Fluke', 'VIAVI', 'EXFO' ) as $brand ) {
			if ( false !== stripos( $heading, $brand ) ) {
				$context = 'equipment:' . strtolower( $brand );
				break;
			}
		}
	}
	if ( 0 === strpos( $page, 'report:' ) && fl_media_class( $block, 'fl-case-illustration' ) ) {
		$context = $page . ':cover';
	}
	if ( 'about' === $page && fl_media_class( $block, 'fl-team-photo' ) ) {
		$context = 'about:team';
	}
	if ( 'equipment' === $page && fl_media_class( $block, 'fl-equipment-intro-photo' ) ) {
		$context = 'equipment:intro';
	}
	if ( 'projects' === $page && fl_media_class( $block, 'fl-projects-hero' ) ) {
		$context = 'projects:hero';
	}
	if ( 'equipment' === $page && fl_media_class( $block, 'fl-equipment-hero' ) ) {
		$context = 'equipment:hero';
	}
	if ( ( 'projects' === $page || 0 === strpos( $page, 'report:' ) ) && fl_media_class( $block, 'fl-project-gallery' ) ) {
		$i = 0;
		foreach ( $block['innerBlocks'] as &$child ) {
			if ( 'core/image' === ( $child['blockName'] ?? '' ) ) {
				fl_media_walk( $child, $page, $lang, $slots, $counts, $page . ':gallery:' . $i++ );
			}
		}
		unset( $child );
		return;
	}
	if ( isset( $slots[ $context ] ) && fl_media_can_replace( $block, $context, $slots[ $context ] ) ) {
		$replacement = fl_media_image( $slots[ $context ], $lang, $block['attrs']['className'] ?? '', $block['attrs']['anchor'] ?? '' );
		if ( $replacement ) {
			$block = $replacement;
			$counts['placed']++;
			return;
		}
	}
	if ( ! empty( $block['innerBlocks'] ) ) {
		foreach ( $block['innerBlocks'] as &$child ) {
			fl_media_walk( $child, $page, $lang, $slots, $counts, $context );
		}
		unset( $child );
	}
	// The workshop image shows a 90R. Clarify the stock heading without touching editorial copy.
	if ( 'equipment:fujikura' === $context && fl_media_class( $block, 'fl-equipment-item' )
		&& 'Fujikura FSM-62S' === fl_media_first_heading( $block ) && ! empty( $slots[ $context ]['id'] ) ) {
		$photo_id = absint( $slots[ $context ]['id'] );
		$markup = serialize_block( $block );
		if ( false !== strpos( get_post_meta( $photo_id, '_fl_alt_' . $lang, true ), 'FSM-90R' )
			&& false !== strpos( $markup, 'wp-image-' . $photo_id . '"' ) ) {
			$title = fl_text( $lang, 'Spawarki Fujikura FSM-90R i serii S', 'Fujikura FSM-90R and S-series splicers' );
			$block = parse_blocks( str_replace( '>Fujikura FSM-62S</h2>', '>' . esc_html( $title ) . '</h2>', $markup ) )[0];
		}
	}
	// Only change the old screen description in the Fluke catalogue item,
	// not when the new image appears exclusively in the equipment hero.
	if ( 'equipment:fluke' === $context && fl_media_class( $block, 'fl-equipment-item' ) && ! empty( $slots[ $context ]['id'] ) ) {
		$original = serialize_block( $block );
		if ( false !== strpos( $original, 'wp-image-' . absint( $slots[ $context ]['id'] ) . '"' ) ) {
			$updated = strtr( $original, array(
				'a zdjęcie przedstawia platformę Versiv 2 z ekranem FiberInspector Pro.' => 'a zdjęcie przedstawia platformę Versiv 2 z modułami optycznymi CertiFiber Pro.',
				'The photo shows the Versiv 2 platform displaying FiberInspector Pro.' => 'The photo shows the Versiv 2 platform with CertiFiber Pro optical test modules.',
				'The photograph shows the Versiv 2 main and remote units with the FiberInspector Pro inspection screen.' => 'The photograph shows the Versiv 2 main and remote units with CertiFiber Pro optical test modules.',
			) );
			if ( $updated !== $original ) {
				$block = parse_blocks( $updated )[0];
			}
		}
	}
	// The current 24/7 service is text-only. Add the image once, to its inner shell.
	if ( 'services:serwis' === $context && fl_media_class( $block, 'fl-repair-row' ) && isset( $slots[ $context ] ) ) {
		foreach ( $block['innerBlocks'] ?? array() as $child ) {
			if ( 'core/image' === ( $child['blockName'] ?? '' ) ) {
				return;
			}
		}
		$image = fl_media_image( $slots[ $context ], $lang, 'fl-section-image fl-repair-photo' );
		if ( $image && ! empty( $block['innerContent'] ) && function_exists( 'fl_layout_insert_last' ) ) {
			fl_layout_insert_last( $block, $image );
			$counts['placed']++;
		}
	}
}

function fl_media_apply_all( $slots ) {
	$report = array();
	if ( ! is_array( $slots ) || ! $slots ) {
		return array( 'Najpierw zaimportuj paczkę fotografii.' );
	}
	foreach ( array( 'pl', 'en' ) as $lang ) {
		foreach ( array( 'home', 'about', 'services', 'equipment', 'projects', 'report:marine' ) as $key ) {
			$id = fl_page_id( 0 === strpos( $key, 'report:' ) ? substr( $key, 7 ) : $key, $lang );
			$post = $id ? get_post( $id ) : null;
			if ( ! $post || ! current_user_can( 'edit_post', $id ) ) {
				$report[] = strtoupper( $lang ) . ' / ' . $key . ': brak dostępnej strony.';
				continue;
			}
			if ( wp_check_post_lock( $id ) ) {
				$report[] = strtoupper( $lang ) . ' / ' . $key . ': edytowana, pominięto.';
				continue;
			}
			$blocks = fl_media_prepare_page( parse_blocks( $post->post_content ), $lang, $key );
			$counts = array( 'placed' => 0 );
			foreach ( $blocks as &$block ) {
				fl_media_walk( $block, $key, $lang, $slots, $counts );
			}
			unset( $block );
			$updated_content = serialize_blocks( $blocks );
			if ( $updated_content === $post->post_content ) {
				$report[] = strtoupper( $lang ) . ' / ' . $key . ': brak pasujących pustych miejsc; własne zdjęcia pozostają.';
				continue;
			}
			if ( get_post_field( 'post_content', $id ) !== $post->post_content ) {
				$report[] = strtoupper( $lang ) . ' / ' . $key . ': treść zmieniła się podczas operacji, pominięto.';
				continue;
			}
			$saved = wp_update_post( wp_slash( array( 'ID' => $id, 'post_content' => $updated_content ) ), true );
			$report[] = strtoupper( $lang ) . ' / ' . $key . ': ' . ( is_wp_error( $saved ) ? $saved->get_error_message() : 'uzupełniono ' . $counts['placed'] . ' zdjęć.' );
		}
	}
	return $report;
}

add_action( 'admin_init', static function () {
	if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) || get_option( 'fl_media_417_galleries' )
		|| ! fl_page_id( 'projects', 'pl' ) || version_compare( wp_get_theme( get_template() )->get( 'Version' ), '4.17.0', '<' ) ) {
		return;
	}
	$complete = true;
	foreach ( array( 'pl', 'en' ) as $lang ) {
		foreach ( array( 'projects' => 'projects', 'marine' => 'report:marine' ) as $key => $page ) {
			$id = fl_page_id( $key, $lang );
			if ( $id && ! fl_save_managed_page( $id, $lang, $page, '_fl_media_417_gallery', static function ( $post, $lang, $page ) {
				return serialize_blocks( fl_media_prepare_page( parse_blocks( $post->post_content ), $lang, $page ) );
			} ) ) {
				$complete = false;
			}
		}
	}
	if ( $complete ) {
		update_option( 'fl_media_417_galleries', true, false );
	}
}, 90 );


/* Manage translations directly on an attachment, independently of the page copy. */
add_filter( 'attachment_fields_to_edit', static function ( $fields, $post ) {
	if ( ! wp_attachment_is_image( $post->ID ) ) {
		return $fields;
	}
	foreach ( array( 'pl' => 'ALT — Polski', 'en' => 'ALT — English' ) as $lang => $label ) {
		$fields['fl_alt_' . $lang] = array(
			'label' => $label,
			'input' => 'text',
			'value' => get_post_meta( $post->ID, '_fl_alt_' . $lang, true ),
			'helps' => 'Opis rzeczywiście widocznego obrazu; nie powtarzaj słów kluczowych.',
		);
	}
	return $fields;
}, 10, 2 );

add_filter( 'attachment_fields_to_save', static function ( $post, $attachment ) {
	$id = absint( $post['ID'] ?? 0 );
	if ( ! $id || ! current_user_can( 'edit_post', $id ) ) {
		return $post;
	}
	foreach ( array( 'pl', 'en' ) as $lang ) {
		$key = 'fl_alt_' . $lang;
		if ( isset( $attachment[ $key ] ) && is_string( $attachment[ $key ] ) ) {
			update_post_meta( $id, '_' . $key, sanitize_text_field( $attachment[ $key ] ) );
		}
	}
	return $post;
}, 10, 2 );


/** Update only the old default logo, not other logos or user-supplied images. */
function fl_update_cdpr_logo( &$blocks ) {
	foreach ( $blocks as &$block ) {
		if ( 'core/image' === ( $block['blockName'] ?? '' ) && fl_media_class( $block, 'fl-operator-logo' ) ) {
			$old = 'https://upload.wikimedia.org/wikipedia/commons/4/46/CDProjekt-logo.svg';
			$new = 'https://www.cdprojekt.com/pl/wp-content/themes/cdprojekt/assets/images/cd_projekt_red_logo_red.svg';
			$search = array( $old, 'alt="CD PROJEKT"' );
			$replace = array( $new, 'alt="CD PROJEKT RED"' );
			if ( false !== strpos( $block['innerHTML'] ?? '', $old ) && empty( $block['attrs']['id'] ) ) {
				$block['innerHTML'] = str_replace( $search, $replace, $block['innerHTML'] );
				foreach ( $block['innerContent'] as &$fragment ) {
					if ( is_string( $fragment ) ) {
						$fragment = str_replace( $search, $replace, $fragment );
					}
				}
				unset( $fragment );
			}
		}
		if ( ! empty( $block['innerBlocks'] ) ) {
			fl_update_cdpr_logo( $block['innerBlocks'] );
		}
	}
	unset( $block );
}
add_action( 'admin_init', static function () {
	if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) || ! function_exists( 'fl_save_managed_page' ) || ! get_option( 'fl_stage_two_ready' ) ) {
		return;
	}
	foreach ( array( 'pl', 'en' ) as $lang ) {
		$id = fl_page_id( 'projects', $lang );
		if ( $id ) {
			fl_save_managed_page( $id, $lang, 'projects', '_fl_cdpr_logo_4131', static function ( $post ) {
				$blocks = parse_blocks( $post->post_content );
				fl_update_cdpr_logo( $blocks );
				return serialize_blocks( $blocks );
			} );
		}
	}
}, 60 );
