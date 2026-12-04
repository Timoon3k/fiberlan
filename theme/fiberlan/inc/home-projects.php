<?php
/** Native Gutenberg markup for the homepage's three featured project areas. */
defined( 'ABSPATH' ) || exit;

function fiberlan_home_projects_grid( $lang = 'pl', $links = array() ) {
	$cards = array(
		'datacenter' => array(
			'realizacje-datacenter.webp',
			array( 'Data Center', 'Data Centres' ),
			array( 'Połączenia MPO/MTP i spawanie Ribbon', 'MPO/MTP connections and ribbon splicing' ),
			array( 'Rzędy czarnych szaf RACK i trasy kablowe pod sufitem centrum danych', 'Rows of black server racks and overhead cable trays in a data centre' ),
		),
		'telecom' => array(
			'realizacje-telekomunikacja.webp',
			array( 'Telekomunikacja', 'Telecommunications' ),
			array( 'Sieci i trasy światłowodowe operatorów', 'Carrier networks and fibre routes' ),
			array( 'Technicy pracują przy bębnie z kablem w wygrodzonej strefie robót na chodniku', 'Technicians work beside a cable reel in a fenced pavement work area' ),
		),
		'marine' => array(
			'realizacje-stocznie.webp',
			array( 'Stocznie', 'Shipyards' ),
			array( 'Instalacje na statkach wycieczkowych', 'Installations on cruise ships' ),
			array( 'Spawarka światłowodowa FIBERLAN przy burcie na tle dziobu statku', 'FIBERLAN fibre fusion splicer by the rail with the ship’s bow in the background' ),
		),
	);
	$language = 'en' === $lang ? 1 : 0;
	$grid = '<!-- wp:group {"className":"fl-project-grid fl-project-grid-featured","layout":{"type":"default"}} -->'
		. '<div class="wp-block-group fl-project-grid fl-project-grid-featured">';
	foreach ( $cards as $key => list( $file, $title, $description, $alt ) ) {
		$class = 'fl-project-card fl-project-card-' . $key;
		$heading = esc_html( $title[ $language ] );
		if ( ! empty( $links[ $key ] ) ) {
			$heading = '<a href="' . esc_url( $links[ $key ] ) . '">' . $heading . '</a>';
		}
		$grid .= '<!-- wp:group ' . serialize_block_attributes( array( 'tagName' => 'article', 'className' => $class, 'layout' => array( 'type' => 'default' ) ) ) . ' -->'
			. '<article class="wp-block-group ' . esc_attr( $class ) . '">'
			. fiberlan_image_block( $file, $alt[ $language ], 'fl-project-image' )
			. '<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">' . $heading . '</h3><!-- /wp:heading -->'
			. '<!-- wp:paragraph --><p>' . esc_html( $description[ $language ] ) . '</p><!-- /wp:paragraph -->'
			. '</article><!-- /wp:group -->';
	}
	return $grid . '</div><!-- /wp:group -->';
}
