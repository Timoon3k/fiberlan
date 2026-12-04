<?php
defined( 'ABSPATH' ) || exit;

add_action( 'init', static function () {
	add_post_type_support( 'page', 'excerpt' );
	foreach ( array( 'fl_sector' => 'Kategorie realizacji', 'fl_industry' => 'Branże' ) as $key => $label ) {
		register_taxonomy( $key, 'page', array( 'label' => $label, 'public' => false, 'show_ui' => true, 'show_in_rest' => true, 'hierarchical' => true, 'rewrite' => false ) );
	}
} );

function fl_project_is_text_only( $key ) {
	return in_array( $key, array( 'frankfurt', 'bordeaux' ), true );
}

function fl_projects_render( $attrs ) {
	$parent = get_queried_object_id();
	$lang = fl_page_lang( $parent );
	$attrs = fl_block_values( 'projects', $attrs, $lang );
	$terms = get_terms( array( 'taxonomy' => 'fl_sector', 'hide_empty' => false ) );
	$filter = isset( $_GET['sector'] ) && is_string( $_GET['sector'] ) ? sanitize_title( wp_unslash( $_GET['sector'] ) ) : '';
	$url = get_permalink( $parent );
	$html = '<nav class="fl-filters" aria-label="' . esc_attr( $attrs['label'] ) . '">';
	$html .= '<a href="' . esc_url( $url . '#portfolio' ) . '"' . ( '' === $filter ? ' aria-current="true"' : '' ) . '>' . esc_html( $attrs['all'] ) . '</a>';
	foreach ( $terms as $term ) {
		if ( 0 !== strpos( $term->slug, $lang . '-' ) ) {
			continue;
		}
		$html .= '<a href="' . esc_url( add_query_arg( 'sector', $term->slug, $url ) . '#portfolio' ) . '"' . ( $filter === $term->slug ? ' aria-current="true"' : '' ) . '>' . esc_html( $term->name ) . '</a>';
	}
	$args = array( 'post_type' => 'page', 'post_parent' => $parent, 'post_status' => 'publish', 'posts_per_page' => -1, 'orderby' => array( 'menu_order' => 'ASC', 'ID' => 'ASC' ) );
	if ( $filter ) {
		$args['tax_query'] = array( array( 'taxonomy' => 'fl_sector', 'field' => 'slug', 'terms' => $filter ) );
	}
	$projects = get_posts( $args );
	$has_text_archive = false !== strpos( get_post_field( 'post_content', $parent ), 'fl-project-text-archive' );
	$html .= '</nav><div class="fl-case-grid">';
	$photographic_cases = '';
	$text_cases = '';
	foreach ( $projects as $project ) {
		$key = get_post_meta( $project->ID, '_fl_page_key', true );
		$text_only = fl_project_is_text_only( $key );
		if ( $text_only && $has_text_archive && '' === $filter ) {
			continue;
		}
		$image = '';
		if ( ! $text_only ) {
			$image = 'marine' === $key ? '' : get_the_post_thumbnail( $project, 'medium_large' );
			if ( ! $image ) {
				$fallback = '';
				$image = fl_project_image( parse_blocks( $project->post_content ), $fallback ) ?: $fallback;
			}
		}
		$card = '<article' . ( $text_only ? ' class="fl-case-text"' : '' ) . '><a href="' . esc_url( get_permalink( $project ) ) . '">' . $image
			. '<h3>' . esc_html( get_the_title( $project ) ) . '</h3></a><p>' . esc_html( $project->post_excerpt ) . '</p></article>';
		if ( $text_only ) {
			$text_cases .= $card;
		} else {
			$photographic_cases .= $card;
		}
	}
	$html .= $photographic_cases;
	if ( $photographic_cases && $text_cases ) {
		$html .= '<h3 class="fl-case-text-heading">' . esc_html( fl_text( $lang, 'Pozostałe realizacje', 'Other projects' ) ) . '</h3>';
	}
	$html .= $text_cases;
	if ( ! $photographic_cases && ! $text_cases ) {
		$html .= '<p>' . esc_html( $attrs['empty'] ) . '</p>';
	}
	return '<div id="portfolio">' . $html . '</div></div>';
}

function fl_projects_text_archive( $lang ) {
	$cards = '';
	$examples = fl_project_examples();
	foreach ( array( 'frankfurt', 'bordeaux' ) as $key ) {
		$id = fl_page_id( $key, $lang );
		if ( ! $id || ( 'publish' !== get_post_status( $id ) && empty( $GLOBALS['fl_building_site'] ) ) ) {
			continue;
		}
		$url = fl_url( $key, $lang );
		$title = esc_html( get_the_title( $id ) );
		$place = get_post_field( 'post_excerpt', $id ) ?: fl_text( $lang, $examples[ $key ][4], $examples[ $key ][5] );
		$heading = '<!-- wp:heading {"level":3} --><h3 class="wp-block-heading"><a href="' . esc_url( $url ) . '">' . $title . '</a></h3><!-- /wp:heading -->';
		$cards .= fl_group( 'fl-case-text', $heading . fl_paragraph( $place ), 'article' );
	}
	if ( ! $cards ) {
		return '';
	}
	return fl_section( fl_heading( fl_text( $lang, 'Pozostałe realizacje', 'Other projects' ) )
		. fl_group( 'fl-case-grid', $cards ), 'fl-wide', 'fl-project-text-archive' );
}

// Read the first real image even when the editor moves it into a Group or Gallery.
function fl_project_image( $blocks, &$fallback = '', &$representative = false ) {
	foreach ( $blocks as $block ) {
		if ( 'core/image' === $block['blockName'] ) {
			$tag = new WP_HTML_Tag_Processor( $block['innerHTML'] );
			if ( $tag->next_tag( 'img' ) && $tag->get_attribute( 'src' ) ) {
				$alt = (string) $tag->get_attribute( 'alt' );
				$id = absint( $block['attrs']['id'] ?? 0 );
				$image = $id ? wp_get_attachment_image( $id, 'medium_large', false, array( 'alt' => $alt ) ) : '';
				$image = $image ?: sprintf( '<img src="%s" alt="%s" loading="lazy">', esc_url( $tag->get_attribute( 'src' ) ), esc_attr( $alt ) );
				$src = $tag->get_attribute( 'src' );
				if ( function_exists( 'fiberlan_scene_url' ) ) {
					$src = fiberlan_scene_url( $src );
				}
				if ( $src !== get_theme_file_uri( 'assets/diagrams/photo-placeholder.svg' ) ) {
					$representative = in_array( 'fl-representative-photo', preg_split( '/\s+/', $block['attrs']['className'] ?? '' ), true );
					return $image;
				}
				$fallback = $image;
			}
		}
		if ( $block['innerBlocks'] ) {
			$image = fl_project_image( $block['innerBlocks'], $fallback, $representative );
			if ( $image ) {
				return $image;
			}
		}
	}
	return '';
}

/** Use the saved headings to locate the two general areas on existing sites. */
function fl_project_feature_anchor( $block ) {
	$heading = fl_media_first_heading( $block );
	if ( preg_match( '/^(centra danych|data centres)/iu', $heading ) ) {
		return 'centra-danych';
	}
	if ( preg_match( '/^(magistrale operatorskie|carrier backbone networks)/iu', $heading ) ) {
		return 'telekomunikacja';
	}
	return '';
}

function fl_update_project_feature_anchors( &$blocks ) {
	foreach ( $blocks as &$block ) {
		if ( fl_layout_has_class( $block, 'fl-project-feature' ) && empty( $block['attrs']['anchor'] ) ) {
			$anchor = fl_project_feature_anchor( $block );
			if ( $anchor && is_string( $block['innerContent'][0] ?? null ) ) {
				$tag = new WP_HTML_Tag_Processor( $block['innerContent'][0] );
				if ( $tag->next_tag() && ! $tag->get_attribute( 'id' ) ) {
					$tag->set_attribute( 'id', $anchor );
					$block['attrs']['anchor']   = $anchor;
					$block['innerContent'][0] = $tag->get_updated_html();
				}
			}
		}
		if ( ! empty( $block['innerBlocks'] ) ) {
			fl_update_project_feature_anchors( $block['innerBlocks'] );
		}
	}
}

function fl_project_feature_anchors( $blocks ) {
	$anchors = array();
	foreach ( $blocks as $block ) {
		if ( fl_layout_has_class( $block, 'fl-project-feature' ) ) {
			$default = fl_project_feature_anchor( $block );
			if ( $default ) {
				$anchors[ $default ] = $block['attrs']['anchor'] ?? $default;
			}
		} elseif ( ! empty( $block['innerBlocks'] ) ) {
			$anchors += fl_project_feature_anchors( $block['innerBlocks'] );
		}
	}
	return $anchors;
}

function fl_home_project_links( $lang ) {
	$archive_id = fl_page_id( 'projects', $lang );
	$archive = fl_url( 'projects', $lang );
	$home_links = array( 'marine' => fl_url( 'marine', $lang ) );
	if ( $archive_id && $archive ) {
		$content = (string) get_post_field( 'post_content', $archive_id );
		$anchors = $content ? fl_project_feature_anchors( parse_blocks( $content ) ) : array( 'centra-danych' => 'centra-danych', 'telekomunikacja' => 'telekomunikacja' );
		$home_links['datacenter'] = $archive . '#' . rawurlencode( $anchors['centra-danych'] ?? 'portfolio' );
		$home_links['telecom']    = $archive . '#' . rawurlencode( $anchors['telekomunikacja'] ?? 'portfolio' );
	}
	return $home_links;
}

function fl_update_home_project_grid( &$blocks, $lang, $build = false ) {
	foreach ( $blocks as &$block ) {
		if ( fl_layout_has_class( $block, 'fl-project-grid' ) ) {
			if ( ! $build && fl_layout_has_class( $block, 'fl-project-grid-featured' ) ) {
				return false;
			}
			$replacement = parse_blocks( fiberlan_home_projects_grid( $lang, fl_home_project_links( $lang ) ) )[0];
			foreach ( $block['innerBlocks'] as $card ) {
				if ( ! fl_layout_has_class( $card, 'fl-project-card' ) || ! fl_media_home_project( $card ) ) {
					fl_layout_insert_last( $replacement, $card );
				}
			}
			$block = $replacement;
			return true;
		}
		if ( ! empty( $block['innerBlocks'] ) && fl_update_home_project_grid( $block['innerBlocks'], $lang, $build ) ) {
			return true;
		}
	}
	return false;
}

function fl_home_projects_localize( $content, $lang, $build = false ) {
	if ( ! function_exists( 'fiberlan_home_projects_grid' ) ) {
		return $content;
	}
	$blocks = parse_blocks( $content );
	return fl_update_home_project_grid( $blocks, $lang, $build ) ? serialize_blocks( $blocks ) : $content;
}

add_action( 'admin_init', static function () {
	if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) || get_option( 'fl_projects_417_complete' )
		|| ! function_exists( 'fiberlan_home_projects_grid' )
		|| version_compare( wp_get_theme( get_template() )->get( 'Version' ), '4.17.0', '<' ) ) {
		return;
	}
	$complete = true;
	foreach ( array( 'pl', 'en' ) as $lang ) {
		$home = fl_page_id( 'home', $lang );
		$archive = fl_page_id( 'projects', $lang );
		if ( ! $home || ! $archive ) {
			$complete = false;
			continue;
		}
		if ( ! fl_save_managed_page( $archive, $lang, 'projects', '_fl_projects_417', static function ( $post ) {
			$blocks = parse_blocks( $post->post_content );
			fl_update_project_feature_anchors( $blocks );
			return serialize_blocks( $blocks );
		} ) ) {
			$complete = false;
			continue;
		}
		if ( ! fl_save_managed_page( $home, $lang, 'home', '_fl_projects_417', static function ( $post, $lang ) {
			return fl_home_projects_localize( $post->post_content, $lang );
		} ) ) {
			$complete = false;
		}
	}
	if ( $complete ) {
		update_option( 'fl_projects_417_complete', true, false );
	}
}, 85 );

add_action( 'admin_init', static function () {
	if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	foreach ( array( 'pl', 'en' ) as $lang ) {
		$id = fl_page_id( 'projects', $lang );
		if ( $id ) {
			fl_save_managed_page( $id, $lang, 'projects', '_fl_projects_text_archive_417', static function ( $post, $lang ) {
				return fl_layout_find_photo( parse_blocks( $post->post_content ), 'fl-project-text-archive' )
					? $post->post_content : $post->post_content . "\n" . fl_projects_text_archive( $lang );
			} );
		}
	}
}, 96 );

add_action( 'admin_post_fl_create_project', static function () {
	check_admin_referer( 'fl_create_project' );
	$parent = absint( $_POST['parent'] ?? 0 );
	if ( ! $parent || ! in_array( $parent, array( fl_page_id( 'projects', 'pl' ), fl_page_id( 'projects', 'en' ) ), true )
		|| ! current_user_can( get_post_type_object( 'page' )->cap->create_posts ) || ! current_user_can( 'edit_post', $parent ) ) {
		wp_die( 'Brak uprawnień do dodania realizacji w tym katalogu.', '', array( 'response' => 403 ) );
	}
	$lang = fl_page_lang( $parent );
	$templates = wp_get_theme()->get_page_templates( null, 'page' );
	$template = 'en' === $lang ? 'page-en' : 'page-fiberlan';
	$report = 'project-' . $lang;
	// Dedicated project templates and other themes supply the page title themselves.
	$inline_title = ! isset( $templates[ $report ] ) && isset( $templates[ $template ] );
	$body = ( $inline_title ? '<!-- wp:post-title {"level":1} /-->' : '' )
		. '<!-- wp:image --><figure class="wp-block-image"><img alt=""/></figure><!-- /wp:image -->'
		. '<!-- wp:paragraph ' . serialize_block_attributes( array( 'placeholder' => fl_text( $lang, 'Opisz zakres prac…', 'Describe the scope of work…' ) ) ) . ' --><p></p><!-- /wp:paragraph -->';
	$id = wp_insert_post( wp_slash( array(
		'post_type' => 'page', 'post_status' => 'draft', 'post_parent' => $parent,
		'post_content' => ( $inline_title ? fl_section( $body ) : $body ) . fl_report_gallery( $lang ),
		'page_template' => isset( $templates[ $report ] ) ? $report : ( $inline_title ? $template : 'default' ),
	) ), true );
	if ( is_wp_error( $id ) ) {
		wp_die( esc_html( $id->get_error_message() ), '', array( 'back_link' => true ) );
	}
	wp_safe_redirect( admin_url( 'post.php?post=' . $id . '&action=edit' ), 303 );
	exit;
} );
