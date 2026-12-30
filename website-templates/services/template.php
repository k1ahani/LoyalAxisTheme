<?php
/**
 * Website template: professional services.
 *
 * @package LoyalAxis
 */

defined( 'ABSPATH' ) || exit;

$loyalaxis_img = LOYALAXIS_URI . '/website-templates/services/';

return array(
	'name' => __( 'Professional services', 'loyalaxis' ),
	'description' => __( 'For consultants, lawyers, accountants and agencies.', 'loyalaxis' ),
	'type' => 'service',
	'for' => __( 'Law, accounting and advisory firms', 'loyalaxis' ),
	'features' => array( __( 'Services page', 'loyalaxis' ), __( 'Team', 'loyalaxis' ), __( 'Consultation button', 'loyalaxis' ) ),
	'about' => __( 'Write here what the firm specializes in, who the partners are, and which kinds of clients you work with.', 'loyalaxis' ),
	'settings' => array(
		'palette_dark' => 'neutral',
		'topbar_text' => '',
		'header_cta_text' => __( 'Request a consultation', 'loyalaxis' ),
		'header_cta_url' => '',
		'color_bg' => '#ffffff',
		'color_header_bg' => '#ffffff',
		'color_primary' => '#2f3e46',
		'color_accent' => '#b5541c',
		'color_text' => '#22292d',
		'color_muted' => '#616c72',
		'color_surface' => '#f2f0ec',
		'color_border' => '#dcd8d0',
		'color_footer_bg' => '#22292d',
		'radius' => 4,
		'btn_shape' => 'square',
		'header_layout' => 'standard',
		'footer_layout' => 'columns',
		'mobile_nav_items' => array( 'home', 'menu', 'search', 'phone' ),
		'header_cart' => false,
		'header_account' => false,
		'mobile_search' => false,
		'search_scope' => 'any',
	),
	'cta_page' => 'contact',
	'menus' => array(
		'primary' => array(
			array( 'title' => __( 'Services', 'loyalaxis' ), 'page' => 'services' ),
			array( 'title' => __( 'About us', 'loyalaxis' ), 'page' => 'about' ),
			array( 'title' => __( 'Blog', 'loyalaxis' ), 'page' => 'blog' ),
			array( 'title' => __( 'Contact us', 'loyalaxis' ), 'page' => 'contact' ),
		),
		'footer-1' => array(
			array( 'title' => __( 'Services', 'loyalaxis' ), 'page' => 'services' ),
			array( 'title' => __( 'About us', 'loyalaxis' ), 'page' => 'about' ),
		),
		'footer-2' => array(
			array( 'title' => __( 'Blog', 'loyalaxis' ), 'page' => 'blog' ),
			array( 'title' => __( 'Contact us', 'loyalaxis' ), 'page' => 'contact' ),
		),
	),
	'home' => array(
		array( 'hero', array(
			'layout' => 'split',
			'slides' => array(
				array( 'title' => __( 'Clear answers for your business questions', 'loyalaxis' ), 'text' => __( 'Contracts, tax and company matters, handled by one team.', 'loyalaxis' ), 'button' => __( 'Request a consultation', 'loyalaxis' ), 'url' => '@page:contact', 'button2' => __( 'What we do', 'loyalaxis' ), 'url2' => '@page:services', 'image' => $loyalaxis_img . 'office.svg' ),
			),
		) ),
		array( 'services', array(
			'title' => __( 'What we do', 'loyalaxis' ),
			'items' => array(
				array( 'icon' => 'scale', 'title' => __( 'Contracts', 'loyalaxis' ), 'text' => __( 'Drafting and review before you sign.', 'loyalaxis' ), 'url' => '@page:services' ),
				array( 'icon' => 'chart', 'title' => __( 'Tax and accounts', 'loyalaxis' ), 'text' => __( 'Monthly books and yearly returns.', 'loyalaxis' ), 'url' => '@page:services' ),
				array( 'icon' => 'briefcase', 'title' => __( 'Company registration', 'loyalaxis' ), 'text' => __( 'Founding, changes and dissolution.', 'loyalaxis' ), 'url' => '@page:services' ),
				array( 'icon' => 'users', 'title' => __( 'Employment', 'loyalaxis' ), 'text' => __( 'Contracts, payroll and social insurance.', 'loyalaxis' ), 'url' => '@page:services' ),
			),
		) ),
		array( 'steps', array(
			'title' => __( 'How we work', 'loyalaxis' ),
			'items' => array(
				array( 'title' => __( 'First meeting', 'loyalaxis' ), 'text' => __( 'You explain the matter; we tell you what is possible and what it costs.', 'loyalaxis' ) ),
				array( 'title' => __( 'Written offer', 'loyalaxis' ), 'text' => __( 'Scope, price and dates on one page.', 'loyalaxis' ) ),
				array( 'title' => __( 'Work and reports', 'loyalaxis' ), 'text' => __( 'One contact person keeps you informed.', 'loyalaxis' ) ),
			),
			'tint' => true,
		) ),
		array( 'team', array(
			'title' => __( 'The team', 'loyalaxis' ),
			'items' => array(
				array( 'title' => __( 'Name', 'loyalaxis' ), 'text' => __( 'Managing partner', 'loyalaxis' ) ),
				array( 'title' => __( 'Name', 'loyalaxis' ), 'text' => __( 'Tax adviser', 'loyalaxis' ) ),
				array( 'title' => __( 'Name', 'loyalaxis' ), 'text' => __( 'Lawyer', 'loyalaxis' ) ),
			),
		) ),
		array( 'posts', array( 'title' => __( 'Articles', 'loyalaxis' ), 'count' => 3 ) ),
		array( 'cta', array( 'title' => __( 'Tell us about your matter', 'loyalaxis' ), 'text' => __( 'We reply within one working day.', 'loyalaxis' ), 'button' => __( 'Contact us', 'loyalaxis' ), 'url' => '@page:contact', 'tint' => true ) ),
	),
	'pages' => array(
		'services' => array( 'title' => __( 'Services', 'loyalaxis' ), 'sections' => array(
			array( 'services', array(
				'title' => __( 'Services', 'loyalaxis' ),
				'items' => array(
					array( 'icon' => 'scale', 'title' => __( 'Contracts', 'loyalaxis' ), 'text' => __( 'Drafting and review before you sign.', 'loyalaxis' ) ),
					array( 'icon' => 'chart', 'title' => __( 'Tax and accounts', 'loyalaxis' ), 'text' => __( 'Monthly books and yearly returns.', 'loyalaxis' ) ),
					array( 'icon' => 'briefcase', 'title' => __( 'Company registration', 'loyalaxis' ), 'text' => __( 'Founding, changes and dissolution.', 'loyalaxis' ) ),
					array( 'icon' => 'users', 'title' => __( 'Employment', 'loyalaxis' ), 'text' => __( 'Contracts, payroll and social insurance.', 'loyalaxis' ) ),
				),
			) ),
			array( 'faq', array(
				'title' => __( 'Common questions', 'loyalaxis' ),
				'items' => array(
					array( 'title' => __( 'What does the first meeting cost?', 'loyalaxis' ), 'text' => __( 'Write your price here, or that it is free.', 'loyalaxis' ) ),
					array( 'title' => __( 'Do you work with companies outside this city?', 'loyalaxis' ), 'text' => __( 'Describe here how you work with clients who are further away.', 'loyalaxis' ) ),
				),
			) ),
		) ),
		'blog' => array( 'title' => __( 'Blog', 'loyalaxis' ) ),
		'contact' => array( 'title' => __( 'Contact us', 'loyalaxis' ), 'sections' => array(
			array( 'contact', array( 'title' => __( 'Contact us', 'loyalaxis' ), 'address' => __( 'Your address', 'loyalaxis' ), 'phone' => '021-00000000', 'hours' => __( "Saturday to Wednesday, 9 to 18\nThursday, 9 to 13", 'loyalaxis' ) ) ),
		) ),
	),
);
