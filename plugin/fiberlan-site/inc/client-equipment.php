<?php
/** Client equipment photographs and anonymised measurement report examples. */
defined( 'ABSPATH' ) || exit;

function fl_equipment_client_assets() {
	return array(
		'hero'     => array(
			'spawarka-fiberlan-na-burcie.webp',
			'Spawarka światłowodowa FIBERLAN ustawiona przy burcie, z dziobem statku i morzem w tle.',
			'FIBERLAN fibre fusion splicer resting by the rail with the ship’s bow and sea in the background.',
		),
		'fujikura' => array(
			'fujikura-fsm-90r-przygotowanie.webp',
			'Spawarka taśmowa Fujikura FSM-90R z otwartą komorą i przygotowanym włóknem.',
			'Fujikura FSM-90R ribbon fusion splicer with its chamber open and a fibre ready for splicing.',
		),
		'viavi'    => array(
			'viavi-cztery-mierniki.webp',
			'Cztery przyrządy pomiarowe VIAVI SmartClass Fiber MPOLx ustawione obok siebie z przewodami MPO.',
			'Four VIAVI SmartClass Fiber MPOLx instruments side by side with their MPO leads.',
		),
	);
}

function fl_equipment_client_image( $asset, $lang, $class ) {
	list( $file, $alt_pl, $alt_en ) = $asset;
	if ( 'fl-subhero-visual' === $class ) {
		$class .= ' fl-equipment-scene';
	}
	return fiberlan_image_block( $file, fl_text( $lang, $alt_pl, $alt_en ), $class . ' is-style-fiberlan-full' );
}

function fl_test_report_examples( $lang ) {
	$reports = array(
		array( 'eth', 'Certyfikacja okablowania miedzianego', 'Copper cabling certification',
			'Mapa połączeń par i wykresy tłumienia oraz przesłuchu NEXT.',
			'Wire map and graphs of insertion loss and near-end crosstalk (NEXT).' ),
		array( 'fi', 'Inspekcja czoła złącza MPO', 'MPO end-face inspection',
			'Obraz z mikroskopu z zaznaczonymi pozycjami 12 włókien.',
			'Microscope image showing the positions of 12 fibres.' ),
		array( 'fo', 'Pomiar tłumienia toru optycznego', 'Optical link loss testing',
			'Tabela długości i tłumienia na falach 1310 i 1550 nm.',
			'Table of length and insertion loss at 1310 and 1550 nm.' ),
		array( 'otdr', 'Diagnostyka OTDR', 'OTDR diagnostics',
			'Reflektogram z oznaczonymi zdarzeniami na trasie i końcem włókna.',
			'OTDR trace with events marked along the link and at the end of the fibre.' ),
		array( 'viavi', 'Pomiary łączy MPO', 'MPO link testing',
			'Wyniki tłumienia poszczególnych włókien w odniesieniu do limitów testu.',
			'Insertion-loss results for individual fibres against their test limits.' ),
	);
	$cards = '';
	foreach ( $reports as list( $key, $title_pl, $title_en, $description_pl, $description_en ) ) {
		$description = fl_text( $lang, $description_pl, $description_en );
		$photo = parse_blocks( fiberlan_image_block( 'raport-' . $key . '.webp', $description, 'fl-test-report-image' ) )[0];
		$photo['attrs']['lightbox'] = array( 'enabled' => true );
		$copy = fl_heading( fl_text( $lang, $title_pl, $title_en ), 3 ) . fl_paragraph( $description );
		$cards .= fl_group( 'fl-test-report-card', serialize_block( $photo ) . fl_group( 'fl-test-report-copy', $copy ), 'article' );
	}
	$title = fl_heading( fl_text( $lang, 'Przykładowe raporty pomiarowe', 'Sample test reports' ) );
	$intro = fl_paragraph( fl_text( $lang, 'Fragmenty raportów przedstawiają wyniki pomiarów miedzi i światłowodów oraz inspekcję złączy.',
		'These report excerpts show copper and fibre measurements and connector inspection.' ) );
	return fl_section( $title . $intro . fl_group( 'fl-test-report-grid', $cards, 'div', 'raporty-pomiarowe' ), 'fl-wide', 'fl-test-reports' );
}

function fl_refresh_client_equipment( &$block, $lang, $assets, $role = '' ) {
	if ( fl_layout_has_class( $block, 'fl-equipment-hero' ) ) {
		$role = 'hero';
	} elseif ( fl_layout_has_class( $block, 'fl-equipment-item' ) ) {
		$heading = fl_media_first_heading( $block );
		$role = '';
		foreach ( array( 'fujikura', 'viavi' ) as $brand ) {
			if ( false !== stripos( $heading, $brand ) ) {
				$role = $brand;
				break;
			}
		}
	}
	$type = $block['blockName'];
	$wanted_class = 'hero' === $role ? 'fl-subhero-visual' : 'fl-section-image';
	if ( isset( $assets[ $role ] ) && 'core/image' === $type && fl_layout_has_class( $block, $wanted_class ) ) {
		if ( 'hero' === $role && ! fl_media_is_placeholder( $block ) ) {
			$tag = new WP_HTML_Tag_Processor( $block['innerHTML'] );
			$src = $tag->next_tag( 'img' ) ? (string) $tag->get_attribute( 'src' ) : '';
			$file = wp_basename( (string) wp_parse_url( $src, PHP_URL_PATH ) );
			if ( ! preg_match( '/^(?:fujikura-fsm-90r-komora|spawarka-fiberlan-(?:wyciecie|transparent))(?:-(?:scaled|\d+))*\.webp$/D', $file ) ) {
				return;
			}
			if ( 'none' !== ( $block['attrs']['linkDestination'] ?? 'none' ) || ! empty( $block['attrs']['href'] )
				|| false !== strpos( $block['innerHTML'], '<figcaption' ) ) {
				return;
			}
		}
		$block = parse_blocks( fl_equipment_client_image( $assets[ $role ], $lang, $wanted_class ) )[0];
		return;
	}
	if ( 'viavi' === $role && isset( $assets['viavi'] ) && 'core/paragraph' === $type ) {
		$corrections = array(
			'Dwa przyrządy VIAVI pozwalają nam testować' => 'Dwa zestawy VIAVI SmartClass Fiber MPOLx pozwalają nam testować',
			'Our two VIAVI instruments test' => 'Our two VIAVI SmartClass Fiber MPOLx sets test',
		);
		$block['innerContent'] = array_map( static function ( $fragment ) use ( $corrections ) {
			return strtr( $fragment, $corrections );
		}, $block['innerContent'] );
	}
	foreach ( $block['innerBlocks'] as &$child ) {
		fl_refresh_client_equipment( $child, $lang, $assets, $role );
	}
	unset( $child );
}

add_action( 'admin_init', static function () {
	if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) || ! function_exists( 'fiberlan_image_block' )
		|| version_compare( wp_get_theme( get_template() )->get( 'Version' ), '4.17.1', '<' ) ) {
		return;
	}
	foreach ( array( 'pl', 'en' ) as $lang ) {
		foreach ( array( 'services', 'equipment' ) as $page ) {
			$id = fl_page_id( $page, $lang );
			if ( $id ) {
				fl_save_managed_page( $id, $lang, $page, '_fl_client_equipment_417', static function ( $post, $lang, $page ) {
					$blocks = parse_blocks( $post->post_content );
					if ( 'services' === $page ) {
						return fl_layout_find_photo( $blocks, 'fl-test-reports' ) ? $post->post_content
							: $post->post_content . "\n" . fl_test_report_examples( $lang );
					}
					$assets = fl_equipment_client_assets();
					foreach ( $blocks as &$block ) {
						fl_refresh_client_equipment( $block, $lang, $assets );
					}
					unset( $block );
					return serialize_blocks( $blocks );
				} );
			}
		}
	}
}, 95 );

add_action( 'admin_init', static function () {
	if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) || ! function_exists( 'fiberlan_image_block' )
		|| ! is_readable( get_theme_file_path( 'assets/media/spawarka-fiberlan-na-burcie.webp' ) ) ) {
		return;
	}
	foreach ( array( 'pl', 'en' ) as $lang ) {
		$id = fl_page_id( 'equipment', $lang );
		if ( $id ) {
			fl_save_managed_page( $id, $lang, 'equipment', '_fl_equipment_photo_4171', static function ( $post, $lang ) {
				$blocks = parse_blocks( $post->post_content );
				$assets = array( 'hero' => fl_equipment_client_assets()['hero'] );
				foreach ( $blocks as &$block ) {
					fl_refresh_client_equipment( $block, $lang, $assets );
				}
				unset( $block );
				return serialize_blocks( $blocks );
			} );
		}
	}
}, 96 );

add_action( 'enqueue_block_assets', static function () {
	if ( is_admin() ) {
		$screen = get_current_screen();
		if ( ! $screen || ! $screen->is_block_editor() ) {
			return;
		}
	} elseif ( ! is_page( array( fl_page_id( 'services', 'pl' ), fl_page_id( 'services', 'en' ) ) ) ) {
		return;
	}
	wp_enqueue_style( 'fiberlan-test-reports', plugins_url( 'assets/test-reports.css', FL_SITE_DIR . '/fiberlan-site.php' ), array(), FL_SITE_VERSION );
} );
