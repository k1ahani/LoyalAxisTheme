<?php
/**
 * Website template: presentation of one product with a 3D object.
 *
 * @package LoyalAxis
 */

defined( 'ABSPATH' ) || exit;

$loyalaxis_art = LOYALAXIS_URI . '/website-templates/portfolio/';

return array(
	'name'        => __( '3D product launch', 'loyalaxis' ),
	'description' => __( 'For one product, app or technology, with a 3D object that visitors can turn.', 'loyalaxis' ),
	'type'        => 'service',
	'group'       => 'creative',
	'for'         => __( 'Apps, devices, software and new products', 'loyalaxis' ),
	'features'    => array( __( '3D object drawn in the browser', 'loyalaxis' ), __( 'Cards that stack while scrolling', 'loyalaxis' ), __( '3D gallery', 'loyalaxis' ), __( 'Dark design', 'loyalaxis' ) ),
	'about'       => __( 'Write here who develops the product, how it started, and what comes next.', 'loyalaxis' ),
	'settings'    => array(
		'palette_light'    => 'purple',
		'palette_dark'     => 'purple',
		'scheme_default'   => 'dark',
		'font_latin'       => 'archivo',
		'radius'           => 20,
		'btn_shape'        => 'pill',
		'header_layout'    => 'floating',
		'header_cta_text'  => __( 'Request a demo', 'loyalaxis' ),
		'footer_layout'    => 'statement',
		'mobile_nav_items' => array( 'home', 'menu', 'search', 'phone' ),
		'header_cart'      => false,
		'header_account'   => false,
		'mobile_search'    => false,
		'search_scope'     => 'any',
	),
	'cta_page'    => 'contact',
	'menus'       => array(
		'primary'  => array(
			array( 'title' => __( 'Features', 'loyalaxis' ), 'link' => '#features' ),
			array( 'title' => __( 'Gallery', 'loyalaxis' ), 'link' => '#gallery' ),
			array( 'title' => __( 'Questions', 'loyalaxis' ), 'link' => '#questions' ),
			array( 'title' => __( 'News', 'loyalaxis' ), 'page' => 'blog' ),
			array( 'title' => __( 'Contact us', 'loyalaxis' ), 'page' => 'contact' ),
		),
		'footer-1' => array(
			array( 'title' => __( 'About us', 'loyalaxis' ), 'page' => 'about' ),
			array( 'title' => __( 'News', 'loyalaxis' ), 'page' => 'blog' ),
		),
		'footer-2' => array(
			array( 'title' => __( 'Contact us', 'loyalaxis' ), 'page' => 'contact' ),
		),
	),
	'home'        => array(
		array( 'fx-scene', array(
			'shape'   => 'knot',
			'title'   => __( 'The name of your product and *what it does*', 'loyalaxis' ),
			'text'    => __( 'One or two sentences on who needs it and what becomes easier with it.', 'loyalaxis' ),
			'button'  => __( 'Request a demo', 'loyalaxis' ),
			'url'     => '@page:contact',
			'button2' => __( 'See the features', 'loyalaxis' ),
			'url2'    => '#features',
			'tone'    => 'grid',
		) ),
		array( 'corp-benefits', array(
			'title' => __( 'Three reasons to *switch*', 'loyalaxis' ),
			'items' => array(
				array( 'icon' => 'clock', 'title' => __( 'Ready in minutes', 'loyalaxis' ), 'text' => __( 'Describe here how a new customer starts.', 'loyalaxis' ) ),
				array( 'icon' => 'shield', 'title' => __( 'Your data stays yours', 'loyalaxis' ), 'text' => __( 'Say where data is stored and who can see it.', 'loyalaxis' ) ),
				array( 'icon' => 'support', 'title' => __( 'Help from people', 'loyalaxis' ), 'text' => __( 'Give the hours and the ways to reach you.', 'loyalaxis' ) ),
			),
		) ),
		array( 'fx-stack', array(
			'_anchor' => 'features',
			'title'   => __( 'How it *works*', 'loyalaxis' ),
			'items'   => array(
				array( 'title' => __( 'Connect', 'loyalaxis' ), 'text' => __( 'Explain the first step and what the customer needs for it.', 'loyalaxis' ), 'points' => __( "Setup guide\nNo extra hardware", 'loyalaxis' ), 'image' => $loyalaxis_art . 'glass.webp' ),
				array( 'title' => __( 'Work together', 'loyalaxis' ), 'text' => __( 'Show what a team does with the product every day.', 'loyalaxis' ), 'points' => __( "Roles and permissions\nComments\nHistory", 'loyalaxis' ), 'image' => $loyalaxis_art . 'blocks.webp' ),
				array( 'title' => __( 'See the result', 'loyalaxis' ), 'text' => __( 'Name the report or number that shows the product pays off.', 'loyalaxis' ), 'points' => __( "Weekly report\nExport to Excel", 'loyalaxis' ), 'image' => $loyalaxis_art . 'ribbon.webp' ),
			),
		) ),
		array( 'fx-gallery', array(
			'_anchor' => 'gallery',
			'title'   => __( 'Look at it *from all sides*', 'loyalaxis' ),
			'text'    => __( 'Use screenshots or product photos in portrait format.', 'loyalaxis' ),
			'items'   => array(
				array( 'image' => $loyalaxis_art . 'spheres.webp', 'title' => __( 'First view', 'loyalaxis' ) ),
				array( 'image' => $loyalaxis_art . 'ribbon.webp', 'title' => __( 'Second view', 'loyalaxis' ) ),
				array( 'image' => $loyalaxis_art . 'glass.webp', 'title' => __( 'Third view', 'loyalaxis' ) ),
				array( 'image' => $loyalaxis_art . 'dunes.webp', 'title' => __( 'Fourth view', 'loyalaxis' ) ),
				array( 'image' => $loyalaxis_art . 'blocks.webp', 'title' => __( 'Fifth view', 'loyalaxis' ) ),
			),
		) ),
		array( 'corp-faq', array(
			'_anchor' => 'questions',
			'title'   => __( 'Before you *decide*', 'loyalaxis' ),
			'items'   => array(
				array( 'title' => __( 'Is there a trial?', 'loyalaxis' ), 'text' => __( 'Write here how long customers can try the product and what happens afterwards.', 'loyalaxis' ) ),
				array( 'title' => __( 'Which devices does it run on?', 'loyalaxis' ), 'text' => __( 'List the systems and versions you support.', 'loyalaxis' ) ),
				array( 'title' => __( 'Can I cancel?', 'loyalaxis' ), 'text' => __( 'Write here the notice period and how to cancel.', 'loyalaxis' ) ),
			),
		) ),
		array( 'corp-cta', array( 'title' => __( 'See it with your own data', 'loyalaxis' ), 'text' => __( 'We show you the product in a 30-minute call.', 'loyalaxis' ), 'button' => __( 'Request a demo', 'loyalaxis' ), 'url' => '@page:contact', 'tone' => 'deep' ) ),
	),
	'pages'       => array( 'blog' => array( 'title' => __( 'News', 'loyalaxis' ) ) ),
);
