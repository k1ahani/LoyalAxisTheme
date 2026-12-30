<?php
/**
 * Website template: resume of one person on one page.
 *
 * @package LoyalAxis
 */

defined( 'ABSPATH' ) || exit;

$loyalaxis_art = LOYALAXIS_URI . '/website-templates/portfolio/';

return array(
	'name'        => __( 'Resume', 'loyalaxis' ),
	'description' => __( 'Profile, work experience, skills and projects of one person on one page.', 'loyalaxis' ),
	'type'        => 'service',
	'group'       => 'personal',
	'for'         => __( 'Job seekers, freelancers, teachers and researchers', 'loyalaxis' ),
	'features'    => array( __( 'Experience and education by year', 'loyalaxis' ), __( 'Skills and languages', 'loyalaxis' ), __( 'Can be printed', 'loyalaxis' ) ),
	'settings'    => array(
		'palette_light'    => 'green',
		'palette_dark'     => 'green',
		'radius'           => 12,
		'btn_shape'        => 'rounded',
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
			array( 'title' => __( 'Resume', 'loyalaxis' ), 'link' => '#resume' ),
			array( 'title' => __( 'Projects', 'loyalaxis' ), 'link' => '#projects' ),
			array( 'title' => __( 'Contact', 'loyalaxis' ), 'link' => '#contact' ),
		),
		'footer-1' => array(),
		'footer-2' => array(),
	),
	'home'        => array(
		array( 'fx-profile', array(
			'image'   => LOYALAXIS_URI . '/website-templates/academy/teacher.webp',
			'status'  => __( 'Available from May', 'loyalaxis' ),
			'kicker'  => __( 'Product designer', 'loyalaxis' ),
			'title'   => __( 'Your first and last name', 'loyalaxis' ),
			'text'    => __( 'Sample text. Two or three sentences on what you do, for how long, and what you are looking for now.', 'loyalaxis' ),
			'items'   => array(
				array( 'icon' => 'pin', 'title' => __( 'City', 'loyalaxis' ) ),
				array( 'icon' => 'mail', 'title' => 'name@example.com', 'url' => 'mailto:name@example.com' ),
				array( 'icon' => 'linkedin', 'title' => 'LinkedIn', 'url' => '#' ),
			),
			'button'  => __( 'Write to me', 'loyalaxis' ),
			'url'     => '#contact',
			'button2' => __( 'See my projects', 'loyalaxis' ),
			'url2'    => '#projects',
			'tone'    => 'tint',
		) ),
		array( 'fx-resume', array(
			'_anchor'      => 'resume',
			'title'        => __( 'Resume', 'loyalaxis' ),
			'items'        => array(
				array( 'group' => __( 'Experience', 'loyalaxis' ), 'when' => __( '2022 to today', 'loyalaxis' ), 'title' => __( 'Lead product designer', 'loyalaxis' ), 'place' => __( 'Company name, city', 'loyalaxis' ), 'text' => __( 'Name one result you are proud of, with a number if you have one.', 'loyalaxis' ) ),
				array( 'group' => __( 'Experience', 'loyalaxis' ), 'when' => __( '2018 to 2022', 'loyalaxis' ), 'title' => __( 'Product designer', 'loyalaxis' ), 'place' => __( 'Company name, city', 'loyalaxis' ), 'text' => __( 'Describe the team and your part in it.', 'loyalaxis' ) ),
				array( 'group' => __( 'Education', 'loyalaxis' ), 'when' => __( '2014 to 2018', 'loyalaxis' ), 'title' => __( 'Bachelor of Design', 'loyalaxis' ), 'place' => __( 'University name, city', 'loyalaxis' ) ),
			),
			'skills_title' => __( 'Skills', 'loyalaxis' ),
			'skills'       => __( "User research\nInterface design\nPrototypes\nDesign systems\nHTML and CSS", 'loyalaxis' ),
			'more_title'   => __( 'Languages', 'loyalaxis' ),
			'more'         => __( "Persian | Native\nEnglish | Fluent\nGerman | Basic", 'loyalaxis' ),
		) ),
		array( 'fx-gallery', array(
			'_anchor' => 'projects',
			'title'   => __( 'Projects', 'loyalaxis' ),
			'items'   => array(
				array( 'image' => $loyalaxis_art . 'glass.webp', 'title' => __( 'Banking app', 'loyalaxis' ), 'text' => __( 'Client, year', 'loyalaxis' ) ),
				array( 'image' => $loyalaxis_art . 'blocks.webp', 'title' => __( 'Icon set', 'loyalaxis' ), 'text' => __( 'Client, year', 'loyalaxis' ) ),
				array( 'image' => $loyalaxis_art . 'arches.webp', 'title' => __( 'Museum signs', 'loyalaxis' ), 'text' => __( 'Client, year', 'loyalaxis' ) ),
				array( 'image' => $loyalaxis_art . 'dunes.webp', 'title' => __( 'Travel guide', 'loyalaxis' ), 'text' => __( 'Client, year', 'loyalaxis' ) ),
			),
			'tone'    => 'tint',
		) ),
		array( 'contact', array( '_anchor' => 'contact', 'title' => __( 'Contact', 'loyalaxis' ), 'text' => __( 'I answer within two working days.', 'loyalaxis' ), 'phone' => '021-00000000', 'email' => 'name@example.com' ) ),
	),
	'pages'       => array(),
);
