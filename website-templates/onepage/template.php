<?php
/**
 * Website template: a small business on one page. The menu jumps to the sections.
 *
 * @package LoyalAxis
 */

defined( 'ABSPATH' ) || exit;

$loyalaxis_img = LOYALAXIS_URI . '/website-templates/corporate/';

return array(
	'name'        => __( 'One page', 'loyalaxis' ),
	'description' => __( 'The whole business on one page. The menu jumps to the sections and marks the one on the screen.', 'loyalaxis' ),
	'type'        => 'service',
	'group'       => 'creative',
	'for'         => __( 'Trades, small offices, events and campaigns', 'loyalaxis' ),
	'features'    => array( __( 'Menu that follows the scrolling', 'loyalaxis' ), __( 'Pictures in 3D layers', 'loyalaxis' ), __( 'Prices, questions and contact on one page', 'loyalaxis' ) ),
	'about'       => __( 'Write here what you do, who leads the team, and which kinds of clients you work with.', 'loyalaxis' ),
	'settings'    => array(
		'palette_light'    => 'ocean',
		'palette_dark'     => 'ocean',
		'font_latin'       => 'archivo',
		'radius'           => 16,
		'btn_shape'        => 'pill',
		'header_layout'    => 'floating',
		'header_cta_text'  => __( 'Request a quote', 'loyalaxis' ),
		'header_cta_url'   => '#contact',
		'footer_layout'    => 'simple',
		'mobile_nav_items' => array( 'home', 'menu', 'search', 'phone' ),
		'header_cart'      => false,
		'header_account'   => false,
		'mobile_search'    => false,
		'search_scope'     => 'any',
	),
	'menus'       => array(
		'primary'  => array(
			array( 'title' => __( 'Services', 'loyalaxis' ), 'link' => '#services' ),
			array( 'title' => __( 'Projects', 'loyalaxis' ), 'link' => '#projects' ),
			array( 'title' => __( 'Prices', 'loyalaxis' ), 'link' => '#prices' ),
			array( 'title' => __( 'Questions', 'loyalaxis' ), 'link' => '#questions' ),
			array( 'title' => __( 'Contact', 'loyalaxis' ), 'link' => '#contact' ),
		),
		'footer-1' => array(),
		'footer-2' => array(),
	),
	'home'        => array(
		array( 'fx-hero', array(
			'layout'  => 'layers',
			'title'   => __( 'Electrical work that is *finished on the agreed day*', 'loyalaxis' ),
			'text'    => __( 'Sample text for a trade business. Write here what you do and in which area you work.', 'loyalaxis' ),
			'button'  => __( 'Request a quote', 'loyalaxis' ),
			'url'     => '#contact',
			'button2' => __( 'See our work', 'loyalaxis' ),
			'url2'    => '#projects',
			'items'   => array(
				array( 'image' => $loyalaxis_img . 'electrician.webp' ),
				array( 'image' => $loyalaxis_img . 'plans.webp' ),
				array( 'image' => $loyalaxis_img . 'apartments.webp' ),
			),
			'tone'    => 'tint',
		) ),
		array( 'corp-services', array(
			'_anchor' => 'services',
			'layout'  => 'cards',
			'title'   => __( 'What we *do*', 'loyalaxis' ),
			'items'   => array(
				array( 'icon' => 'lamp', 'title' => __( 'New installations', 'loyalaxis' ), 'text' => __( 'Wiring, lighting and sockets for new buildings and renovations.', 'loyalaxis' ) ),
				array( 'icon' => 'gear', 'title' => __( 'Repairs', 'loyalaxis' ), 'text' => __( 'Fault finding and repair, also on short notice.', 'loyalaxis' ) ),
				array( 'icon' => 'shield', 'title' => __( 'Safety checks', 'loyalaxis' ), 'text' => __( 'Inspection with a written report.', 'loyalaxis' ) ),
			),
		) ),
		array( 'corp-projects', array(
			'_anchor' => 'projects',
			'layout'  => 'row',
			'title'   => __( 'Recent *work*', 'loyalaxis' ),
			'items'   => array(
				array( 'image' => $loyalaxis_img . 'apartments.webp', 'title' => __( 'Name of a residential project', 'loyalaxis' ), 'text' => __( 'City, year', 'loyalaxis' ) ),
				array( 'image' => $loyalaxis_img . 'docks.webp', 'title' => __( 'Name of a warehouse project', 'loyalaxis' ), 'text' => __( 'City, year', 'loyalaxis' ) ),
				array( 'image' => $loyalaxis_img . 'pyramid.webp', 'title' => __( 'Name of an office project', 'loyalaxis' ), 'text' => __( 'City, year', 'loyalaxis' ) ),
				array( 'image' => $loyalaxis_img . 'plant.webp', 'title' => __( 'Name of an industrial project', 'loyalaxis' ), 'text' => __( 'City, year', 'loyalaxis' ) ),
			),
		) ),
		array( 'corp-plans', array(
			'_anchor' => 'prices',
			'title'   => __( 'Prices you *know beforehand*', 'loyalaxis' ),
			'tone'    => 'tint',
			'items'   => array(
				array( 'title' => __( 'Visit', 'loyalaxis' ), 'text' => __( 'For a fault or a first look.', 'loyalaxis' ), 'price' => __( 'Your price', 'loyalaxis' ), 'points' => __( "Travel in the city\nFirst hour of work", 'loyalaxis' ), 'button' => __( 'Request a visit', 'loyalaxis' ), 'url' => '#contact' ),
				array( 'title' => __( 'Fixed price', 'loyalaxis' ), 'text' => __( 'For work we have seen.', 'loyalaxis' ), 'price' => __( 'By quote', 'loyalaxis' ), 'points' => __( "Material and work\nDate in the contract\nWritten warranty", 'loyalaxis' ), 'button' => __( 'Request a quote', 'loyalaxis' ), 'url' => '#contact', 'featured' => true ),
				array( 'title' => __( 'Maintenance', 'loyalaxis' ), 'text' => __( 'For offices and buildings.', 'loyalaxis' ), 'price' => __( 'Your price', 'loyalaxis' ), 'period' => __( 'per month', 'loyalaxis' ), 'points' => __( "Regular visits\nReport after every visit", 'loyalaxis' ), 'button' => __( 'Contact us', 'loyalaxis' ), 'url' => '#contact' ),
			),
		) ),
		array( 'corp-faq', array(
			'_anchor' => 'questions',
			'title'   => __( 'Common *questions*', 'loyalaxis' ),
			'items'   => array(
				array( 'title' => __( 'How soon can you come?', 'loyalaxis' ), 'text' => __( 'Write here your usual waiting time, and what you do in an emergency.', 'loyalaxis' ) ),
				array( 'title' => __( 'Which areas do you serve?', 'loyalaxis' ), 'text' => __( 'List the cities or districts.', 'loyalaxis' ) ),
				array( 'title' => __( 'What does the warranty cover?', 'loyalaxis' ), 'text' => __( 'Write here what is covered, for how long, and how customers report a fault.', 'loyalaxis' ) ),
			),
		) ),
		array( 'contact', array( '_anchor' => 'contact', 'title' => __( 'Contact us', 'loyalaxis' ), 'address' => __( 'Your address', 'loyalaxis' ), 'phone' => '021-00000000', 'hours' => __( "Saturday to Wednesday, 9 to 18\nThursday, 9 to 13", 'loyalaxis' ) ) ),
	),
	'pages'       => array(),
);
