<?php
/**
 * Website template: portfolio with pictures on a 3D ring.
 *
 * @package LoyalAxis
 */

defined( 'ABSPATH' ) || exit;

$loyalaxis_art  = LOYALAXIS_URI . '/website-templates/portfolio/';
$loyalaxis_work = array();
foreach ( array(
	'spheres' => array( __( 'Name of the first work', 'loyalaxis' ), __( 'Illustration', 'loyalaxis' ) ),
	'arches'  => array( __( 'Name of the second work', 'loyalaxis' ), __( 'Print', 'loyalaxis' ) ),
	'ribbon'  => array( __( 'Name of the third work', 'loyalaxis' ), __( 'Digital', 'loyalaxis' ) ),
	'leaves'  => array( __( 'Name of the fourth work', 'loyalaxis' ), __( 'Illustration', 'loyalaxis' ) ),
	'moon'    => array( __( 'Name of the fifth work', 'loyalaxis' ), __( 'Print', 'loyalaxis' ) ),
	'blocks'  => array( __( 'Name of the sixth work', 'loyalaxis' ), __( 'Digital', 'loyalaxis' ) ),
	'dunes'   => array( __( 'Name of the seventh work', 'loyalaxis' ), __( 'Illustration', 'loyalaxis' ) ),
	'glass'   => array( __( 'Name of the eighth work', 'loyalaxis' ), __( 'Digital', 'loyalaxis' ) ),
) as $loyalaxis_file => list( $loyalaxis_title, $loyalaxis_group ) ) {
	$loyalaxis_work[] = array( 'image' => $loyalaxis_art . $loyalaxis_file . '.webp', 'title' => $loyalaxis_title, 'group' => $loyalaxis_group, 'text' => __( 'Year', 'loyalaxis' ) );
}
$loyalaxis_ring = array_map( static function ( $row ) {
	return array( 'image' => $row['image'], 'title' => $row['title'] );
}, $loyalaxis_work );

return array(
	'name'        => __( 'Portfolio', 'loyalaxis' ),
	'description' => __( 'Your work on a turning 3D ring, then in a grid with a filter.', 'loyalaxis' ),
	'type'        => 'service',
	'group'       => 'personal',
	'for'         => __( 'Illustrators, photographers, designers and architects', 'loyalaxis' ),
	'features'    => array( __( '3D ring that visitors can turn', 'loyalaxis' ), __( 'Works filtered by kind', 'loyalaxis' ), __( 'About page and journal', 'loyalaxis' ) ),
	'settings'    => array(
		'palette_light'    => 'minimal',
		'palette_dark'     => 'minimal',
		'font_latin'       => 'archivo',
		'radius'           => 14,
		'btn_shape'        => 'pill',
		'header_layout'    => 'minimal',
		'footer_layout'    => 'simple',
		'mobile_nav_items' => array( 'home', 'menu', 'search', 'phone' ),
		'header_cart'      => false,
		'header_account'   => false,
		'mobile_search'    => false,
		'search_scope'     => 'any',
	),
	'menus'       => array(
		'primary'  => array(
			array( 'title' => __( 'Work', 'loyalaxis' ), 'link' => '#work' ),
			array( 'title' => __( 'About me', 'loyalaxis' ), 'page' => 'about' ),
			array( 'title' => __( 'Journal', 'loyalaxis' ), 'page' => 'blog' ),
			array( 'title' => __( 'Contact', 'loyalaxis' ), 'page' => 'contact' ),
		),
		'footer-1' => array(),
		'footer-2' => array(),
	),
	'home'        => array(
		array( 'fx-hero', array(
			'layout'  => 'ring',
			'title'   => __( 'Your name draws *things that stay*', 'loyalaxis' ),
			'text'    => __( 'Sample text. Say in one sentence what you make and for whom.', 'loyalaxis' ),
			'button'  => __( 'See the work', 'loyalaxis' ),
			'url'     => '#work',
			'button2' => __( 'Write to me', 'loyalaxis' ),
			'url2'    => '@page:contact',
			'items'   => $loyalaxis_ring,
		) ),
		array( 'corp-projects', array( '_anchor' => 'work', 'title' => __( 'Work', 'loyalaxis' ), 'items' => array_slice( $loyalaxis_work, 0, 7 ) ) ),
		array( 'corp-cta', array( 'title' => __( 'Do you need a drawing?', 'loyalaxis' ), 'text' => __( 'Tell me what it is for and when you need it.', 'loyalaxis' ), 'button' => __( 'Write to me', 'loyalaxis' ), 'url' => '@page:contact' ) ),
	),
	'pages'       => array(
		'about' => array( 'title' => __( 'About me', 'loyalaxis' ), 'sections' => array(
			array( 'fx-hero', array( 'layout' => 'light', 'title' => __( 'About *me*', 'loyalaxis' ), 'text' => __( 'Write here how you work, where you studied and which clients you have worked for.', 'loyalaxis' ), 'items' => array( array( 'image' => $loyalaxis_art . 'leaves.webp' ) ) ) ),
			array( 'corp-process', array( 'title' => __( 'From the idea to the *file*', 'loyalaxis' ), 'items' => array(
				array( 'title' => __( 'Talk', 'loyalaxis' ), 'text' => __( 'We talk about the purpose, the size and the date.', 'loyalaxis' ) ),
				array( 'title' => __( 'Sketch', 'loyalaxis' ), 'text' => __( 'You get two or three sketches to choose from.', 'loyalaxis' ) ),
				array( 'title' => __( 'Final work', 'loyalaxis' ), 'text' => __( 'You receive the files for print and screen.', 'loyalaxis' ) ),
			) ) ),
		) ),
		'blog'  => array( 'title' => __( 'Journal', 'loyalaxis' ) ),
	),
);
