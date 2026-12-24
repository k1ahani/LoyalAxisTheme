<?php
/**
 * Website template: company website.
 *
 * @package LoyalAxis
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name' => __( 'Company', 'loyalaxis' ),
	'description' => __( 'For manufacturers, contractors and larger companies.', 'loyalaxis' ),
	'type' => 'service',
	'about' => __( 'Write here what the company makes or builds, when it was founded, and in which markets it works.', 'loyalaxis' ),
	'settings' => array(
		'palette_light' => 'corporate',
		'palette_dark' => 'corporate',
		'radius' => 8,
		'btn_shape' => 'rounded',
		'header_layout' => 'stacked',
		'header_cta_text' => __( 'Request a quote', 'loyalaxis' ),
		'footer_layout' => 'columns',
		'mobile_nav_items' => array( 'home', 'menu', 'search', 'phone' ),
		'header_cart' => false,
		'header_account' => false,
		'mobile_search' => false,
		'search_scope' => 'any',
		'post_layout' => 'cover',
	),
	'cta_page' => 'contact',
	'menus' => array(
		'primary' => array(
			array( 'title' => __( 'What we do', 'loyalaxis' ), 'page' => 'services' ),
			array( 'title' => __( 'About us', 'loyalaxis' ), 'page' => 'about' ),
			array( 'title' => __( 'News', 'loyalaxis' ), 'page' => 'blog' ),
			array( 'title' => __( 'Contact us', 'loyalaxis' ), 'page' => 'contact' ),
		),
		'footer-1' => array(
			array( 'title' => __( 'What we do', 'loyalaxis' ), 'page' => 'services' ),
			array( 'title' => __( 'News', 'loyalaxis' ), 'page' => 'blog' ),
		),
		'footer-2' => array(
			array( 'title' => __( 'About us', 'loyalaxis' ), 'page' => 'about' ),
			array( 'title' => __( 'Contact us', 'loyalaxis' ), 'page' => 'contact' ),
		),
	),
	'home' => array(
		array( 'hero', array(
			'layout' => 'center',
			'slides' => array(
				array( 'title' => __( 'From design to handover, with one contractor', 'loyalaxis' ), 'text' => __( 'We plan, build and maintain industrial projects.', 'loyalaxis' ), 'button' => __( 'Request a quote', 'loyalaxis' ), 'url' => '@page:contact', 'button2' => __( 'What we do', 'loyalaxis' ), 'url2' => '@page:services' ),
			),
			'points' => __( "Fixed schedule\nWritten warranty\nService after handover", 'loyalaxis' ),
		) ),
		array( 'services', array(
			'title' => __( 'What we do', 'loyalaxis' ),
			'items' => array(
				array( 'icon' => 'gear', 'title' => __( 'Design and engineering', 'loyalaxis' ), 'text' => __( 'Drawings, calculations and technical files.', 'loyalaxis' ), 'url' => '@page:services' ),
				array( 'icon' => 'truck', 'title' => __( 'Supply and installation', 'loyalaxis' ), 'text' => __( 'Equipment bought, delivered and installed.', 'loyalaxis' ), 'url' => '@page:services' ),
				array( 'icon' => 'shield', 'title' => __( 'Maintenance', 'loyalaxis' ), 'text' => __( 'Regular visits and repairs.', 'loyalaxis' ), 'url' => '@page:services' ),
			),
		) ),
		array( 'stats', array(
			'tint' => true,
			'items' => array(
				array( 'value' => '—', 'title' => __( 'Years in business', 'loyalaxis' ) ),
				array( 'value' => '—', 'title' => __( 'Finished projects', 'loyalaxis' ) ),
				array( 'value' => '—', 'title' => __( 'Cities', 'loyalaxis' ) ),
				array( 'value' => '—', 'title' => __( 'People on the team', 'loyalaxis' ) ),
			),
		) ),
		array( 'steps', array(
			'title' => __( 'How a project runs', 'loyalaxis' ),
			'items' => array(
				array( 'title' => __( 'Site visit', 'loyalaxis' ), 'text' => __( 'We measure and record what is there.', 'loyalaxis' ) ),
				array( 'title' => __( 'Offer and contract', 'loyalaxis' ), 'text' => __( 'You receive the price, schedule and list of materials.', 'loyalaxis' ) ),
				array( 'title' => __( 'Work and handover', 'loyalaxis' ), 'text' => __( 'You get a weekly report until the project is handed over.', 'loyalaxis' ) ),
			),
		) ),
		array( 'posts', array( 'title' => __( 'News', 'loyalaxis' ), 'count' => 3 ) ),
		array( 'cta', array( 'title' => __( 'Tell us about your project', 'loyalaxis' ), 'text' => __( 'Send the location, size and planned date.', 'loyalaxis' ), 'button' => __( 'Request a quote', 'loyalaxis' ), 'url' => '@page:contact', 'tint' => true ) ),
	),
	'pages' => array(
		'services' => array( 'title' => __( 'What we do', 'loyalaxis' ), 'sections' => array(
			array( 'text', array( 'title' => __( 'What we do', 'loyalaxis' ), 'main' => true, 'body' => __( 'Describe each field of work with one or two finished projects.', 'loyalaxis' ) ) ),
			array( 'features', array( 'items' => array(
				array( 'icon' => 'gear', 'title' => __( 'Design and engineering', 'loyalaxis' ), 'text' => __( 'Drawings, calculations and technical files.', 'loyalaxis' ) ),
				array( 'icon' => 'truck', 'title' => __( 'Supply and installation', 'loyalaxis' ), 'text' => __( 'Equipment bought, delivered and installed.', 'loyalaxis' ) ),
				array( 'icon' => 'shield', 'title' => __( 'Maintenance', 'loyalaxis' ), 'text' => __( 'Regular visits and repairs.', 'loyalaxis' ) ),
			) ) ),
		) ),
		'blog' => array( 'title' => __( 'News', 'loyalaxis' ) ),
	),
);
