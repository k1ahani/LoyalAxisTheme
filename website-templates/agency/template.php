<?php
/**
 * Website template: creative agency with very large type.
 *
 * @package LoyalAxis
 */

defined( 'ABSPATH' ) || exit;

$loyalaxis_art = LOYALAXIS_URI . '/website-templates/portfolio/';

$loyalaxis_work = array(
	array( 'image' => $loyalaxis_art . 'spheres.webp', 'title' => __( 'Name of a brand project', 'loyalaxis' ), 'group' => __( 'Brand', 'loyalaxis' ), 'text' => __( 'Client, year', 'loyalaxis' ), 'url' => '@page:work' ),
	array( 'image' => $loyalaxis_art . 'dunes.webp', 'title' => __( 'Name of a film project', 'loyalaxis' ), 'group' => __( 'Film', 'loyalaxis' ), 'text' => __( 'Client, year', 'loyalaxis' ), 'url' => '@page:work' ),
	array( 'image' => $loyalaxis_art . 'blocks.webp', 'title' => __( 'Name of a website project', 'loyalaxis' ), 'group' => __( 'Web', 'loyalaxis' ), 'text' => __( 'Client, year', 'loyalaxis' ), 'url' => '@page:work' ),
	array( 'image' => $loyalaxis_art . 'arches.webp', 'title' => __( 'Name of a poster series', 'loyalaxis' ), 'group' => __( 'Brand', 'loyalaxis' ), 'text' => __( 'Client, year', 'loyalaxis' ), 'url' => '@page:work' ),
);

$loyalaxis_cta = array( 'corp-cta', array( 'title' => __( 'What are you planning?', 'loyalaxis' ), 'text' => __( 'Send a short description, the date and a budget range.', 'loyalaxis' ), 'button' => __( 'Tell us about it', 'loyalaxis' ), 'url' => '@page:contact', 'tone' => 'deep' ) );

return array(
	'name'        => __( 'Creative agency', 'loyalaxis' ),
	'description' => __( 'Very large type, a picture inside the title and big project photos.', 'loyalaxis' ),
	'type'        => 'service',
	'group'       => 'creative',
	'for'         => __( 'Design, advertising, film and event agencies', 'loyalaxis' ),
	'features'    => array( __( 'Title filled with a picture', 'loyalaxis' ), __( 'Words that move while scrolling', 'loyalaxis' ), __( 'Projects with a filter', 'loyalaxis' ) ),
	'about'       => __( 'Write here who works in the agency and what kind of projects you look for.', 'loyalaxis' ),
	'settings'    => array(
		'palette_light'    => 'vibrant',
		'palette_dark'     => 'vibrant',
		'font_latin'       => 'archivo',
		'radius'           => 6,
		'btn_shape'        => 'square',
		'header_layout'    => 'minimal',
		'header_cta_text'  => __( 'Start a project', 'loyalaxis' ),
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
			array( 'title' => __( 'Our work', 'loyalaxis' ), 'page' => 'work' ),
			array( 'title' => __( 'About us', 'loyalaxis' ), 'page' => 'about' ),
			array( 'title' => __( 'Journal', 'loyalaxis' ), 'page' => 'blog' ),
			array( 'title' => __( 'Contact us', 'loyalaxis' ), 'page' => 'contact' ),
		),
		'footer-1' => array(
			array( 'title' => __( 'Our work', 'loyalaxis' ), 'page' => 'work' ),
			array( 'title' => __( 'Journal', 'loyalaxis' ), 'page' => 'blog' ),
		),
		'footer-2' => array(
			array( 'title' => __( 'Contact us', 'loyalaxis' ), 'page' => 'contact' ),
		),
	),
	'home'        => array(
		array( 'fx-hero', array(
			'layout'  => 'type',
			'title'   => __( 'Brands with a voice', 'loyalaxis' ),
			'text'    => __( 'Sample text for an agency. We design brands, websites and films for companies that have something to say.', 'loyalaxis' ),
			'button'  => __( 'See our work', 'loyalaxis' ),
			'url'     => '@page:work',
			'items'   => array( array( 'image' => $loyalaxis_art . 'ribbon.webp' ) ),
		) ),
		array( 'fx-marquee', array( 'words' => __( "Brand\nWeb\nFilm\nCampaign", 'loyalaxis' ), 'tone' => 'plain' ) ),
		array( 'corp-projects', array( 'title' => __( 'Selected *work*', 'loyalaxis' ), 'items' => $loyalaxis_work, 'button' => __( 'All projects', 'loyalaxis' ), 'url' => '@page:work' ) ),
		array( 'fx-stack', array(
			'title' => __( 'What we *take on*', 'loyalaxis' ),
			'items' => array(
				array( 'title' => __( 'Brand', 'loyalaxis' ), 'text' => __( 'Name, logo, colors and the rules for using them.', 'loyalaxis' ), 'points' => __( "Naming\nLogo\nGuidelines", 'loyalaxis' ), 'image' => $loyalaxis_art . 'moon.webp' ),
				array( 'title' => __( 'Website', 'loyalaxis' ), 'text' => __( 'Design, text and development from one team.', 'loyalaxis' ), 'points' => __( "Concept\nWordPress\nShop", 'loyalaxis' ), 'image' => $loyalaxis_art . 'glass.webp' ),
				array( 'title' => __( 'Film', 'loyalaxis' ), 'text' => __( 'Short films for products, events and social networks.', 'loyalaxis' ), 'points' => __( "Script\nShooting\nEditing", 'loyalaxis' ), 'image' => $loyalaxis_art . 'dunes.webp' ),
			),
		) ),
		array( 'corp-quotes', array(
			'title' => __( 'What clients *say*', 'loyalaxis' ),
			'items' => array(
				array( 'text' => __( 'Put a real comment from a client here, with their permission.', 'loyalaxis' ), 'title' => __( 'Client name', 'loyalaxis' ), 'role' => __( 'Role and company', 'loyalaxis' ) ),
				array( 'text' => __( 'A second comment on another kind of project works well here.', 'loyalaxis' ), 'title' => __( 'Client name', 'loyalaxis' ), 'role' => __( 'Role and company', 'loyalaxis' ) ),
			),
		) ),
		$loyalaxis_cta,
	),
	'pages'       => array(
		'work' => array( 'title' => __( 'Our work', 'loyalaxis' ), 'sections' => array(
			array( 'corp-hero', array( 'layout' => 'page', 'title' => __( 'Our *work*', 'loyalaxis' ), 'text' => __( 'Replace these pictures with your own projects.', 'loyalaxis' ) ) ),
			array( 'corp-projects', array( 'layout' => 'grid', 'items' => array_merge( $loyalaxis_work, array(
				array( 'image' => $loyalaxis_art . 'leaves.webp', 'title' => __( 'Name of a packaging project', 'loyalaxis' ), 'group' => __( 'Brand', 'loyalaxis' ), 'text' => __( 'Client, year', 'loyalaxis' ) ),
				array( 'image' => $loyalaxis_art . 'moon.webp', 'title' => __( 'Name of a book cover', 'loyalaxis' ), 'group' => __( 'Brand', 'loyalaxis' ), 'text' => __( 'Client, year', 'loyalaxis' ) ),
			) ) ) ),
			$loyalaxis_cta,
		) ),
		'blog' => array( 'title' => __( 'Journal', 'loyalaxis' ) ),
	),
);
