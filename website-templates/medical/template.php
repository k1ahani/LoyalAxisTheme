<?php
/**
 * Website template: clinic or medical practice.
 *
 * @package LoyalAxis
 */

defined( 'ABSPATH' ) || exit;

$loyalaxis_img = LOYALAXIS_URI . '/website-templates/medical/';

return array(
	'name' => __( 'Clinic', 'loyalaxis' ),
	'description' => __( 'For a clinic, practice or dentist, with doctors, services and working hours.', 'loyalaxis' ),
	'type' => 'service',
	'for' => __( 'Clinics, dentists and doctors', 'loyalaxis' ),
	'features' => array( __( 'Services with icons', 'loyalaxis' ), __( 'Opening hours and address', 'loyalaxis' ), __( 'Questions and answers', 'loyalaxis' ) ),
	'about' => __( 'Write here when the clinic opened, who leads it, and which licenses and equipment it has.', 'loyalaxis' ),
	'settings' => array(
		'palette_dark' => 'ocean',
		'topbar_text' => '',
		'header_cta_text' => __( 'Book an appointment', 'loyalaxis' ),
		'header_cta_url' => '',
		'color_bg' => '#ffffff',
		'color_header_bg' => '#ffffff',
		'color_primary' => '#0b6e8a',
		'color_accent' => '#d9480f',
		'color_text' => '#17303a',
		'color_muted' => '#54707b',
		'color_surface' => '#eaf4f6',
		'color_border' => '#d3e4e8',
		'color_footer_bg' => '#0d3846',
		'radius' => 16,
		'btn_shape' => 'rounded',
		'header_layout' => 'stacked',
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
			array( 'title' => __( 'Medical services', 'loyalaxis' ), 'page' => 'services' ),
			array( 'title' => __( 'About us', 'loyalaxis' ), 'page' => 'about' ),
			array( 'title' => __( 'Blog', 'loyalaxis' ), 'page' => 'blog' ),
			array( 'title' => __( 'Contact us', 'loyalaxis' ), 'page' => 'contact' ),
		),
		'footer-1' => array(
			array( 'title' => __( 'Medical services', 'loyalaxis' ), 'page' => 'services' ),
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
				array( 'title' => __( 'Care for you and your family, near home', 'loyalaxis' ), 'text' => __( 'Doctors, laboratory and dentistry in one building.', 'loyalaxis' ), 'button' => __( 'Book an appointment', 'loyalaxis' ), 'url' => '@page:contact', 'button2' => __( 'See our services', 'loyalaxis' ), 'url2' => '@page:services', 'image' => $loyalaxis_img . 'clinic.svg' ),
			),
			'points' => __( "Appointments by phone and online\nLaboratory on site\nInsurance accepted at reception", 'loyalaxis' ),
		) ),
		array( 'services', array(
			'title' => __( 'Services', 'loyalaxis' ),
			'items' => array(
				array( 'icon' => 'stethoscope', 'title' => __( 'General medicine', 'loyalaxis' ), 'text' => __( 'Examination, prescription and referral.', 'loyalaxis' ), 'url' => '@page:services' ),
				array( 'icon' => 'heart', 'title' => __( 'Heart and blood pressure', 'loyalaxis' ), 'text' => __( 'ECG and regular follow-up.', 'loyalaxis' ), 'url' => '@page:services' ),
				array( 'icon' => 'tooth', 'title' => __( 'Dentistry', 'loyalaxis' ), 'text' => __( 'Check-ups, fillings and restorations.', 'loyalaxis' ), 'url' => '@page:services' ),
				array( 'icon' => 'pulse', 'title' => __( 'Laboratory', 'loyalaxis' ), 'text' => __( 'Blood and urine tests with online results.', 'loyalaxis' ), 'url' => '@page:services' ),
				array( 'icon' => 'users', 'title' => __( 'Child health', 'loyalaxis' ), 'text' => __( 'Growth checks and vaccination.', 'loyalaxis' ), 'url' => '@page:services' ),
				array( 'icon' => 'calendar', 'title' => __( 'Yearly check-up', 'loyalaxis' ), 'text' => __( 'A complete package by age.', 'loyalaxis' ), 'url' => '@page:services' ),
			),
			'tint' => true,
		) ),
		array( 'team', array(
			'title' => __( 'Our doctors', 'loyalaxis' ),
			'items' => array(
				array( 'title' => __( 'Doctor’s name', 'loyalaxis' ), 'text' => __( 'General practitioner', 'loyalaxis' ) ),
				array( 'title' => __( 'Doctor’s name', 'loyalaxis' ), 'text' => __( 'Cardiologist', 'loyalaxis' ) ),
				array( 'title' => __( 'Doctor’s name', 'loyalaxis' ), 'text' => __( 'Dentist', 'loyalaxis' ) ),
				array( 'title' => __( 'Doctor’s name', 'loyalaxis' ), 'text' => __( 'Pediatrician', 'loyalaxis' ) ),
			),
		) ),
		array( 'steps', array(
			'title' => __( 'Your visit', 'loyalaxis' ),
			'items' => array(
				array( 'title' => __( 'Book a time', 'loyalaxis' ), 'text' => __( 'Call us or send the form.', 'loyalaxis' ) ),
				array( 'title' => __( 'Bring your records', 'loyalaxis' ), 'text' => __( 'Insurance booklet, earlier tests and your list of medicines.', 'loyalaxis' ) ),
				array( 'title' => __( 'Come ten minutes early', 'loyalaxis' ), 'text' => __( 'Reception opens your file.', 'loyalaxis' ) ),
			),
			'tint' => true,
		) ),
		array( 'faq', array(
			'title' => __( 'Before you come', 'loyalaxis' ),
			'items' => array(
				array( 'title' => __( 'Do I need an appointment?', 'loyalaxis' ), 'text' => __( 'Yes, except in an emergency. Call reception for a time on the same day.', 'loyalaxis' ) ),
				array( 'title' => __( 'Which insurance do you accept?', 'loyalaxis' ), 'text' => __( 'List the insurers you work with here.', 'loyalaxis' ) ),
				array( 'title' => __( 'How do I get my test results?', 'loyalaxis' ), 'text' => __( 'Describe here how patients receive their results.', 'loyalaxis' ) ),
			),
		) ),
		array( 'contact', array( 'title' => __( 'Address and hours', 'loyalaxis' ), 'address' => __( 'Your address', 'loyalaxis' ), 'phone' => '021-00000000', 'hours' => __( "Saturday to Wednesday, 8 to 20\nThursday, 8 to 14", 'loyalaxis' ), 'tint' => true ) ),
	),
	'pages' => array(
		'services' => array( 'title' => __( 'Medical services', 'loyalaxis' ), 'sections' => array(
			array( 'services', array(
				'title' => __( 'Medical services', 'loyalaxis' ),
				'items' => array(
					array( 'icon' => 'stethoscope', 'title' => __( 'General medicine', 'loyalaxis' ), 'text' => __( 'Examination, prescription and referral.', 'loyalaxis' ) ),
					array( 'icon' => 'heart', 'title' => __( 'Heart and blood pressure', 'loyalaxis' ), 'text' => __( 'ECG and regular follow-up.', 'loyalaxis' ) ),
					array( 'icon' => 'tooth', 'title' => __( 'Dentistry', 'loyalaxis' ), 'text' => __( 'Check-ups, fillings and restorations.', 'loyalaxis' ) ),
					array( 'icon' => 'pulse', 'title' => __( 'Laboratory', 'loyalaxis' ), 'text' => __( 'Blood and urine tests with online results.', 'loyalaxis' ) ),
					array( 'icon' => 'users', 'title' => __( 'Child health', 'loyalaxis' ), 'text' => __( 'Growth checks and vaccination.', 'loyalaxis' ) ),
					array( 'icon' => 'calendar', 'title' => __( 'Yearly check-up', 'loyalaxis' ), 'text' => __( 'A complete package by age.', 'loyalaxis' ) ),
				),
			) ),
			array( 'cta', array( 'title' => __( 'Book an appointment', 'loyalaxis' ), 'text' => __( 'Tell us the service and the days that suit you.', 'loyalaxis' ), 'button' => __( 'Contact us', 'loyalaxis' ), 'url' => '@page:contact' ) ),
		) ),
		'blog' => array( 'title' => __( 'Blog', 'loyalaxis' ) ),
		'contact' => array( 'title' => __( 'Contact us', 'loyalaxis' ), 'sections' => array(
			array( 'contact', array( 'title' => __( 'Contact us', 'loyalaxis' ), 'address' => __( 'Your address', 'loyalaxis' ), 'phone' => '021-00000000', 'hours' => __( "Saturday to Wednesday, 9 to 18\nThursday, 9 to 13", 'loyalaxis' ) ) ),
		) ),
	),
);
