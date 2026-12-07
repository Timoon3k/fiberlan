<?php
/** Optional presentations of the existing experience blocks. */
defined( 'ABSPATH' ) || exit;

function fiberlan_experience_style( $value ) {
	return in_array( $value, array( 'plate', 'journal', 'classic' ), true ) ? $value : 'plate';
}

function fiberlan_experience_variant() {
	return fiberlan_experience_style( get_theme_mod( 'fiberlan_experience_style', 'plate' ) );
}

add_action( 'admin_menu', static function () {
	add_theme_page( 'Doświadczenie w terenie', 'Doświadczenie w terenie', 'edit_theme_options', 'customize.php?autofocus[section]=fiberlan_experience' );
} );

add_action( 'customize_register', static function ( $manager ) {
	$manager->add_section( 'fiberlan_experience', array(
		'title' => 'FIBERLAN · Doświadczenie w terenie', 'priority' => 17,
	) );
	$manager->add_setting( 'fiberlan_experience_style', array(
		'default' => 'plate', 'sanitize_callback' => 'fiberlan_experience_style',
	) );
	$manager->add_control( 'fiberlan_experience_style', array(
		'section' => 'fiberlan_experience', 'label' => 'Sposób prezentacji',
		'description' => 'Wybór dotyczy obu języków. Zdjęcia i przykłady pochodzą z kart realizacji na stronie głównej danego języka.',
		'type' => 'radio', 'choices' => array(
			'plate' => 'Tabliczka techniczna 3D', 'journal' => 'Dziennik terenowy', 'classic' => 'Dotychczasowy wygląd',
		),
	) );
} );

// Keep the actual example in view when the editor opens the panel or changes its radio selection.
add_action( 'customize_controls_enqueue_scripts', static function () {
	wp_add_inline_script( 'customize-controls', "wp.customize.bind('ready', function () {
		const section = wp.customize.section('fiberlan_experience');
		function showExample() {
			if (section.expanded.get()) wp.customize.previewer.send('fiberlan-focus-experience');
		}
		section.expanded.bind(showExample);
		wp.customize.previewer.bind('ready', showExample);
	});" );
} );
add_action( 'customize_preview_init', static function () {
	wp_add_inline_script( 'customize-preview', "wp.customize.bind('preview-ready', function () {
		wp.customize.preview.bind('fiberlan-focus-experience', function () {
			document.querySelector('.fl-tenure, .fl-milestone')?.scrollIntoView({block:'center', behavior:'instant'});
		});
	});", 'after' );
} );

add_action( 'wp_enqueue_scripts', static function () {
	if ( is_page() && 'classic' !== fiberlan_experience_variant() ) {
		wp_enqueue_style( 'fiberlan-experience', get_theme_file_uri( 'assets/experience.css' ), array( 'fiberlan' ), wp_get_theme( get_template() )->get( 'Version' ) );
	}
} );

function fiberlan_experience_project_grid( $blocks ) {
	foreach ( $blocks as $block ) {
		if ( in_array( 'fl-project-grid-featured', wp_parse_list( $block['attrs']['className'] ?? '' ), true ) ) {
			return $block;
		}
		if ( ! empty( $block['innerBlocks'] ) ) {
			$found = fiberlan_experience_project_grid( $block['innerBlocks'] );
			if ( $found ) {
				return $found;
			}
		}
	}
	return null;
}

/** Read the editor's actual published project cards, including replacement images and link targets. */
function fiberlan_experience_projects( $lang ) {
	static $cache = array();
	if ( isset( $cache[ $lang ] ) ) {
		return $cache[ $lang ];
	}
	$home_id = function_exists( 'fl_page_id' ) ? fl_page_id( 'home', $lang ) : get_option( 'page_on_front' );
	$home = $home_id ? get_post( $home_id ) : null;
	$cards = array();
	if ( $home && 'publish' === $home->post_status && '' === $home->post_password ) {
		$grid = fiberlan_experience_project_grid( parse_blocks( $home->post_content ) );
		foreach ( $grid['innerBlocks'] ?? array() as $card ) {
			$title = $url = $description = '';
			$image = null;
			foreach ( $card['innerBlocks'] as $child ) {
				switch ( $child['blockName'] ) {
					case 'core/heading':
						$title = trim( wp_strip_all_tags( $child['innerHTML'] ) );
						$tag = new WP_HTML_Tag_Processor( $child['innerHTML'] );
						$url = $tag->next_tag( 'a' ) ? esc_url_raw( $tag->get_attribute( 'href' ) ?? '' ) : '';
						break;
					case 'core/image':
						$image = $child;
						break;
					case 'core/paragraph':
						$description = trim( wp_strip_all_tags( $child['innerHTML'] ) );
						break;
				}
			}
			if ( '' !== $title && '' !== $url ) {
				$cards[] = compact( 'title', 'url', 'description', 'image' );
			}
		}
	}
	$cache[ $lang ] = $cards;
	return $cards;
}

function fiberlan_experience_examples( $variant, $lang ) {
	$cards = fiberlan_experience_projects( $lang );
	if ( ! $cards ) {
		return '';
	}
	$en = 'en' === $lang;
	if ( 'plate' === $variant ) {
		$links = '';
		foreach ( $cards as $card ) {
			$links .= '<li><a href="' . esc_url( $card['url'] ) . '">' . esc_html( $card['title'] ) . '</a></li>';
		}
		return '<details class="fl-tenure-index"><summary>' . ( $en ? 'Explore our fieldwork' : 'Zobacz prace w terenie' ) . '</summary><ul>' . $links . '</ul></details>';
	}

	$name = wp_unique_id( 'fl-fieldwork-' );
	$items = '';
	foreach ( $cards as $i => $card ) {
		$image = $card['image'] ? render_block( $card['image'] ) : '';
		$items .= '<details class="fl-journal-entry" name="' . esc_attr( $name ) . '"' . ( 0 === $i ? ' open' : '' ) . '>'
			. '<summary>' . esc_html( $card['title'] ) . '</summary><div class="fl-journal-page">' . $image
			. ( $card['description'] ? '<p>' . esc_html( $card['description'] ) . '</p>' : '' )
			. '<a href="' . esc_url( $card['url'] ) . '">' . ( $en ? 'View project' : 'Zobacz realizację' )
			. '<span class="screen-reader-text"> · ' . esc_html( $card['title'] ) . '</span></a></div></details>';
	}
	return '<div class="fl-journal">' . $items . '</div>';
}

add_filter( 'render_block_core/group', static function ( $html, $block ) {
	if ( ! is_page() || ! in_array( 'fl-milestone', wp_parse_list( $block['attrs']['className'] ?? '' ), true ) ) {
		return $html;
	}
	$variant = fiberlan_experience_variant();
	if ( 'classic' === $variant ) {
		return $html;
	}
	$lang = function_exists( 'fl_page_lang' ) ? fl_page_lang( get_queried_object_id() ) : substr( get_locale(), 0, 2 );
	// The wrapper holds the interaction; all original blocks and any editorial additions stay intact.
	return '<div class="fl-tenure fl-tenure-' . esc_attr( $variant ) . '">' . $html . fiberlan_experience_examples( $variant, $lang ) . '</div>';
}, 20, 2 );

function fiberlan_experience_text( $html, $block ) {
	if ( ! is_page() || 'classic' === fiberlan_experience_variant() ) {
		return $html;
	}
	$classes = wp_parse_list( $block['attrs']['className'] ?? '' );
	$fact = in_array( 'fl-fact-title', $classes, true );
	$caption = in_array( 'fl-milestone-caption', $classes, true );
	$heading = 'core/heading' === $block['blockName'];
	if ( ! ( $caption || $fact || $heading ) ) {
		// In the About story the same claim is written out in prose. Preserve links and inline formatting.
		if ( ! preg_match( '/(?:dwóch dekad|two decades)/iu', $html ) ) {
			return $html;
		}
		return preg_replace_callback( '~^(\s*<p\b[^>]*>)([^<>]+)(</p>\s*)$~isu', static function ( $match ) {
			$body = preg_replace( '/\b(od dwóch dekad|for two decades)\b/iu', '<strong class="fl-tenure-phrase">$1</strong>', $match[2], 1 );
			return $match[1] . $body . $match[3];
		}, $html );
	}
	$text = trim( wp_strip_all_tags( $html ) );
	$experience_title = preg_match( '/^(?:20\s+(?:lat\s+(?:praktyki|pracy|doświadczenia)|years\s+(?:of\s+(?:field\s+)?experience|in the field))|Dwie dekady w terenie|Two decades in the field)\b/iu', $text );
	if ( ! $caption && ! $experience_title ) {
		return $html;
	}
	$tag = new WP_HTML_Tag_Processor( $html );
	if ( ! $tag->next_tag() ) {
		return $html;
	}
	$tag->add_class( 'fl-tenure-emphasis' );
	// Only adapt stock, plain-text labels. A customised label or inline formatting belongs to the editor.
	$labels = array(
		'20 lat doświadczenia' => '20 lat pracy w terenie',
		'20 years of experience' => '20 years in the field',
		'Lat doświadczenia w 2026 roku' => 'lat doświadczenia w terenie',
		'Years of experience in 2026' => 'years of field experience',
	);
	$html = $tag->get_updated_html();
	if ( ( $fact || $caption ) && isset( $labels[ $text ] ) ) {
		$html = str_replace( '>' . $text . '</p>', '>' . esc_html( $labels[ $text ] ) . '</p>', $html );
	}
	if ( $heading && $experience_title ) {
		$html = preg_replace( '/>20(?=\s+(?:lat|years)\b)/iu', '><span class="fl-tenure-amount">20</span>', $html, 1 );
	}
	return $html;
}
add_filter( 'render_block_core/paragraph', 'fiberlan_experience_text', 20, 2 );
add_filter( 'render_block_core/heading', 'fiberlan_experience_text', 20, 2 );

add_filter( 'body_class', static function ( $classes ) {
	if ( is_page() ) {
		$classes[] = 'fl-experience-' . fiberlan_experience_variant();
	}
	return $classes;
} );
