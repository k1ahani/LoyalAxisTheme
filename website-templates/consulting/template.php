<?php
/**
 * Website template: consulting and coaching.
 *
 * @package LoyalAxis
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name' => __( 'Consulting', 'loyalaxis' ),
	'description' => __( 'For consultants, coaches and trainers who sell sessions or packages.', 'loyalaxis' ),
	'type' => 'service',
	'for' => __( 'Consultants, coaches and trainers', 'loyalaxis' ),
	'features' => array( __( 'Packages with prices', 'loyalaxis' ), __( 'Appointment button in the header', 'loyalaxis' ), __( 'Questions and answers', 'loyalaxis' ) ),
	'about' => __( 'Write here what you have worked on, whom you help, and what a client can expect from you.', 'loyalaxis' ),
	'settings' => array(
		'palette_light' => 'purple',
		'palette_dark' => 'purple',
		'radius' => 18,
		'btn_shape' => 'pill',
		'header_layout' => 'standard',
		'header_cta_text' => __( 'Book a session', 'loyalaxis' ),
		'footer_layout' => 'centered',
		'mobile_nav_items' => array( 'home', 'menu', 'search', 'phone' ),
		'header_cart' => false,
		'header_account' => false,
		'mobile_search' => false,
		'search_scope' => 'any',
	),
	'cta_page' => 'contact',
	'menus' => array(
		'primary' => array(
			array( 'title' => __( 'Packages', 'loyalaxis' ), 'page' => 'packages' ),
			array( 'title' => __( 'About me', 'loyalaxis' ), 'page' => 'about' ),
			array( 'title' => __( 'Articles', 'loyalaxis' ), 'page' => 'blog' ),
			array( 'title' => __( 'Contact us', 'loyalaxis' ), 'page' => 'contact' ),
		),
		'footer-1' => array(
			array( 'title' => __( 'Packages', 'loyalaxis' ), 'page' => 'packages' ),
			array( 'title' => __( 'Articles', 'loyalaxis' ), 'page' => 'blog' ),
			array( 'title' => __( 'Contact us', 'loyalaxis' ), 'page' => 'contact' ),
		),
		'footer-2' => array(),
	),
	'home' => array(
		array( 'hero', array(
			'layout' => 'center',
			'slides' => array(
				array( 'title' => __( 'Make the next decision with someone who has done it before', 'loyalaxis' ), 'text' => __( 'One-to-one sessions on sales, hiring and growth for small businesses.', 'loyalaxis' ), 'button' => __( 'Book a session', 'loyalaxis' ), 'url' => '@page:contact', 'button2' => __( 'See packages', 'loyalaxis' ), 'url2' => '@page:packages' ),
			),
		) ),
		array( 'features', array(
			'title' => __( 'What we can work on', 'loyalaxis' ),
			'items' => array(
				array( 'icon' => 'chart', 'title' => __( 'Sales', 'loyalaxis' ), 'text' => __( 'Prices, offers and follow-up.', 'loyalaxis' ) ),
				array( 'icon' => 'users', 'title' => __( 'Team', 'loyalaxis' ), 'text' => __( 'Hiring, roles and meetings.', 'loyalaxis' ) ),
				array( 'icon' => 'calendar', 'title' => __( 'Planning', 'loyalaxis' ), 'text' => __( 'Goals for a quarter and a weekly review.', 'loyalaxis' ) ),
			),
		) ),
		array( 'pricing', array(
			'title' => __( 'Packages', 'loyalaxis' ),
			'tint' => true,
			'items' => array(
				array( 'title' => __( 'Single session', 'loyalaxis' ), 'price' => __( 'Your price', 'loyalaxis' ), 'period' => __( 'per hour', 'loyalaxis' ), 'text' => __( "One question, one hour\nSummary by email", 'loyalaxis' ), 'button' => __( 'Book a session', 'loyalaxis' ), 'url' => '@page:contact' ),
				array( 'title' => __( 'One month', 'loyalaxis' ), 'price' => __( 'Your price', 'loyalaxis' ), 'period' => __( 'per month', 'loyalaxis' ), 'text' => __( "Four sessions\nReview of your documents\nQuestions by message", 'loyalaxis' ), 'button' => __( 'Book a session', 'loyalaxis' ), 'url' => '@page:contact', 'featured' => true ),
				array( 'title' => __( 'For teams', 'loyalaxis' ), 'price' => __( 'By agreement', 'loyalaxis' ), 'period' => '', 'text' => __( "Workshop at your office\nUp to twelve people", 'loyalaxis' ), 'button' => __( 'Contact us', 'loyalaxis' ), 'url' => '@page:contact' ),
			),
		) ),
		array( 'faq', array(
			'title' => __( 'Common questions', 'loyalaxis' ),
			'items' => array(
				array( 'title' => __( 'Are the sessions online?', 'loyalaxis' ), 'text' => __( 'Write here whether you meet online, in person or both.', 'loyalaxis' ) ),
				array( 'title' => __( 'Can I move a session?', 'loyalaxis' ), 'text' => __( 'Write here how long in advance a client must tell you.', 'loyalaxis' ) ),
			),
		) ),
		array( 'posts', array( 'title' => __( 'Articles', 'loyalaxis' ), 'count' => 3 ) ),
	),
	'pages' => array(
		'packages' => array( 'title' => __( 'Packages', 'loyalaxis' ), 'sections' => array(
			array( 'text', array( 'title' => __( 'Packages', 'loyalaxis' ), 'main' => true, 'body' => __( 'Explain here how the first call works and how to choose a package.', 'loyalaxis' ) ) ),
			array( 'pricing', array( 'items' => array(
				array( 'title' => __( 'Single session', 'loyalaxis' ), 'price' => __( 'Your price', 'loyalaxis' ), 'period' => __( 'per hour', 'loyalaxis' ), 'text' => __( "One question, one hour\nSummary by email", 'loyalaxis' ), 'button' => __( 'Book a session', 'loyalaxis' ), 'url' => '@page:contact' ),
				array( 'title' => __( 'One month', 'loyalaxis' ), 'price' => __( 'Your price', 'loyalaxis' ), 'period' => __( 'per month', 'loyalaxis' ), 'text' => __( "Four sessions\nReview of your documents\nQuestions by message", 'loyalaxis' ), 'button' => __( 'Book a session', 'loyalaxis' ), 'url' => '@page:contact', 'featured' => true ),
			) ) ),
		) ),
		'blog' => array( 'title' => __( 'Articles', 'loyalaxis' ) ),
	),
);
