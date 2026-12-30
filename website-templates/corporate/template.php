<?php
/**
 * Website template: company website. The opening shows a drawing that gives way to the finished
 * building, and the other sections keep the look of a set of drawings.
 *
 * @package LoyalAxis
 */

defined( 'ABSPATH' ) || exit;

$loyalaxis_img   = LOYALAXIS_URI . '/website-templates/corporate/';
$loyalaxis_quote = array( 'button' => __( 'Request a quote', 'loyalaxis' ), 'url' => '@page:contact' );

$loyalaxis_projects = array(
	array( 'image' => $loyalaxis_img . 'apartments.webp', 'title' => __( 'Name of a residential project', 'loyalaxis' ), 'group' => __( 'Residential', 'loyalaxis' ), 'text' => __( 'City, year', 'loyalaxis' ), 'url' => '@page:projects' ),
	array( 'image' => $loyalaxis_img . 'plant.webp', 'title' => __( 'Name of an industrial project', 'loyalaxis' ), 'group' => __( 'Industry', 'loyalaxis' ), 'text' => __( 'City, year', 'loyalaxis' ), 'url' => '@page:projects' ),
	array( 'image' => $loyalaxis_img . 'bridge.webp', 'title' => __( 'Name of a bridge or road project', 'loyalaxis' ), 'group' => __( 'Infrastructure', 'loyalaxis' ), 'text' => __( 'City, year', 'loyalaxis' ), 'url' => '@page:projects' ),
	array( 'image' => $loyalaxis_img . 'docks.webp', 'title' => __( 'Name of a warehouse project', 'loyalaxis' ), 'group' => __( 'Industry', 'loyalaxis' ), 'text' => __( 'City, year', 'loyalaxis' ), 'url' => '@page:projects' ),
);

$loyalaxis_process = array(
	array( 'title' => __( 'Site visit', 'loyalaxis' ), 'text' => __( 'We measure and record what is there.', 'loyalaxis' ) ),
	array( 'title' => __( 'Offer and contract', 'loyalaxis' ), 'text' => __( 'You receive the price, schedule and list of materials.', 'loyalaxis' ) ),
	array( 'title' => __( 'Drawings and permits', 'loyalaxis' ), 'text' => __( 'We draw the details and prepare the files for the authorities.', 'loyalaxis' ) ),
	array( 'title' => __( 'Work and handover', 'loyalaxis' ), 'text' => __( 'You get a weekly report until the project is handed over.', 'loyalaxis' ) ),
);

$loyalaxis_faq = array(
	'title'     => __( 'Before you ask for a quote', 'loyalaxis' ),
	'items'     => array(
		array( 'title' => __( 'What do you need for a first price?', 'loyalaxis' ), 'text' => __( 'The location, the size, the planned date and any drawings you have. We visit the site before the final offer.', 'loyalaxis' ) ),
		array( 'title' => __( 'Can you take over a project that has started?', 'loyalaxis' ), 'text' => __( 'Write here when you do this, and which papers you need from the previous contractor.', 'loyalaxis' ) ),
		array( 'title' => __( 'Who is my contact during the work?', 'loyalaxis' ), 'text' => __( 'Write here who runs a project and how often customers get a report.', 'loyalaxis' ) ),
		array( 'title' => __( 'What does the warranty cover?', 'loyalaxis' ), 'text' => __( 'Write here what is covered, for how long, and how customers report a fault.', 'loyalaxis' ) ),
	),
	'help'      => __( 'Do you have drawings already?', 'loyalaxis' ),
	'help_text' => __( 'Send them with your request. The first price is then more accurate.', 'loyalaxis' ),
) + $loyalaxis_quote;

$loyalaxis_cta = array( 'corp-cta', array(
	'title'   => __( 'Tell us about your project', 'loyalaxis' ),
	'text'    => __( 'Send the location, size and planned date.', 'loyalaxis' ),
	'image'   => $loyalaxis_img . 'cranes-sky.webp',
	'button2' => __( 'See our projects', 'loyalaxis' ),
	'url2'    => '@page:projects',
) + $loyalaxis_quote );

return array(
	'name' => __( 'Company', 'loyalaxis' ),
	'description' => __( 'For manufacturers, contractors and larger companies.', 'loyalaxis' ),
	'type' => 'service',
	'for' => __( 'Manufacturers, contractors and engineering companies', 'loyalaxis' ),
	'features' => array( __( 'Before and after comparison', 'loyalaxis' ), __( 'Projects with a filter', 'loyalaxis' ), __( 'Plans and team', 'loyalaxis' ) ),
	'about' => __( 'Write here what the company makes or builds, when it was founded, and in which markets it works.', 'loyalaxis' ),
	'settings' => array(
		'palette_light' => 'blueprint',
		'palette_dark' => 'blueprint',
		'font_latin' => 'archivo',
		'radius' => 12,
		'btn_shape' => 'rounded',
		'header_layout' => 'floating',
		'header_cta_text' => __( 'Request a quote', 'loyalaxis' ),
		'footer_layout' => 'statement',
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
			array( 'title' => __( 'Projects', 'loyalaxis' ), 'page' => 'projects' ),
			array( 'title' => __( 'About us', 'loyalaxis' ), 'page' => 'about' ),
			array( 'title' => __( 'News', 'loyalaxis' ), 'page' => 'blog' ),
			array( 'title' => __( 'Contact us', 'loyalaxis' ), 'page' => 'contact' ),
		),
		'footer-1' => array(
			array( 'title' => __( 'What we do', 'loyalaxis' ), 'page' => 'services' ),
			array( 'title' => __( 'Projects', 'loyalaxis' ), 'page' => 'projects' ),
			array( 'title' => __( 'News', 'loyalaxis' ), 'page' => 'blog' ),
		),
		'footer-2' => array(
			array( 'title' => __( 'About us', 'loyalaxis' ), 'page' => 'about' ),
			array( 'title' => __( 'Contact us', 'loyalaxis' ), 'page' => 'contact' ),
		),
	),
	'home' => array(
		array( 'corp-hero', array(
			'title'        => __( 'From *design* to handover, with one contractor', 'loyalaxis' ),
			'text'         => __( 'We plan, build and maintain industrial projects.', 'loyalaxis' ),
			'button2'      => __( 'See our projects', 'loyalaxis' ),
			'url2'         => '@page:projects',
			'points'       => __( "Fixed schedule\nWritten warranty\nService after handover", 'loyalaxis' ),
			'before'       => $loyalaxis_img . 'facade-drawing.webp',
			'before_label' => __( 'Drawing', 'loyalaxis' ),
			'image'        => $loyalaxis_img . 'facade.webp',
			'after_label'  => __( 'Building site', 'loyalaxis' ),
			'tone'         => 'grid',
		) + $loyalaxis_quote ),
		array( 'corp-clients', array(
			'title' => __( 'Companies we work for', 'loyalaxis' ),
			'items' => array_fill( 0, 6, array( 'title' => __( 'Client name', 'loyalaxis' ) ) ),
		) ),
		array( 'corp-services', array(
			'title'  => __( 'One team for *every stage*', 'loyalaxis' ),
			'text'   => __( 'Take the whole project, or only the part you need.', 'loyalaxis' ),
			'button' => __( 'All services', 'loyalaxis' ),
			'url'    => '@page:services',
			'items'  => array(
				array( 'icon' => 'building', 'image' => $loyalaxis_img . 'crane.webp', 'title' => __( 'Construction', 'loyalaxis' ), 'text' => __( 'Structure, facade and finishing work with our own site managers.', 'loyalaxis' ), 'url' => '@page:services' ),
				array( 'icon' => 'ruler', 'title' => __( 'Design and engineering', 'loyalaxis' ), 'text' => __( 'Drawings, calculations and technical files.', 'loyalaxis' ), 'url' => '@page:services' ),
				array( 'icon' => 'truck', 'title' => __( 'Supply and installation', 'loyalaxis' ), 'text' => __( 'Equipment bought, delivered and installed.', 'loyalaxis' ), 'url' => '@page:services' ),
				array( 'icon' => 'gear', 'image' => $loyalaxis_img . 'electrician.webp', 'title' => __( 'Electrical and mechanical work', 'loyalaxis' ), 'text' => __( 'Power, ventilation and piping, tested before handover.', 'loyalaxis' ), 'url' => '@page:services' ),
				array( 'icon' => 'shield', 'title' => __( 'Maintenance', 'loyalaxis' ), 'text' => __( 'Regular visits and repairs.', 'loyalaxis' ), 'url' => '@page:services' ),
			),
		) ),
		array( 'corp-explorer', array(
			'title' => __( 'What does your *building* need to do?', 'loyalaxis' ),
			'tone'  => 'deep',
			'items' => array(
				array( 'icon' => 'gear', 'title' => __( 'Make products', 'loyalaxis' ), 'text' => __( 'Production halls planned around the machines and the flow of material.', 'loyalaxis' ), 'points' => __( "Machine foundations\nPower and compressed air\nWork while production continues", 'loyalaxis' ), 'image' => $loyalaxis_img . 'plant.webp', 'button' => __( 'See our projects', 'loyalaxis' ), 'url' => '@page:projects' ),
				array( 'icon' => 'truck', 'title' => __( 'Store and ship goods', 'loyalaxis' ), 'text' => __( 'Warehouses with room for racks, trucks and later growth.', 'loyalaxis' ), 'points' => __( "Loading docks\nFloors for heavy loads\nSmoke and fire protection", 'loyalaxis' ), 'image' => $loyalaxis_img . 'docks.webp', 'button' => __( 'See our projects', 'loyalaxis' ), 'url' => '@page:projects' ),
				array( 'icon' => 'building', 'title' => __( 'Give people a place to work', 'loyalaxis' ), 'text' => __( 'Offices with daylight, quiet rooms and low energy use.', 'loyalaxis' ), 'points' => __( "Facades and glazing\nHeating and cooling\nInterior work", 'loyalaxis' ), 'image' => $loyalaxis_img . 'glass-tower.webp', 'button' => __( 'See our projects', 'loyalaxis' ), 'url' => '@page:projects' ),
				array( 'icon' => 'home', 'title' => __( 'Be a home', 'loyalaxis' ), 'text' => __( 'Apartment buildings, from the foundation to the keys.', 'loyalaxis' ), 'points' => __( "Permits and inspections\nSound insulation\nHandover of each apartment", 'loyalaxis' ), 'image' => $loyalaxis_img . 'apartments.webp', 'button' => __( 'See our projects', 'loyalaxis' ), 'url' => '@page:projects' ),
			),
		) ),
		array( 'corp-projects', array(
			'title'  => __( 'Finished *projects*', 'loyalaxis' ),
			'text'   => __( 'Replace these photos with your own projects.', 'loyalaxis' ),
			'button' => __( 'All projects', 'loyalaxis' ),
			'url'    => '@page:projects',
			'items'  => $loyalaxis_projects,
		) ),
		array( 'corp-figures', array(
			'title' => __( 'The company in *figures*', 'loyalaxis' ),
			'items' => array(
				array( 'value' => '00', 'title' => __( 'Years in business', 'loyalaxis' ) ),
				array( 'value' => '00', 'title' => __( 'Finished projects', 'loyalaxis' ) ),
				array( 'value' => '00', 'title' => __( 'Cities', 'loyalaxis' ) ),
				array( 'value' => '00', 'title' => __( 'People on the team', 'loyalaxis' ) ),
			),
		) ),
		array( 'corp-process', array( 'title' => __( 'How a project *runs*', 'loyalaxis' ), 'items' => $loyalaxis_process, 'tone' => 'tint' ) ),
		array( 'corp-quotes', array(
			'title' => __( 'What *clients* say', 'loyalaxis' ),
			'items' => array(
				array( 'text' => __( 'Put the words of a client here. Ask first whether you may publish them with name and company.', 'loyalaxis' ), 'title' => __( 'Client name', 'loyalaxis' ), 'role' => __( 'Role, company', 'loyalaxis' ) ),
				array( 'text' => __( 'A second comment, for example about the schedule or the handover.', 'loyalaxis' ), 'title' => __( 'Client name', 'loyalaxis' ), 'role' => __( 'Role, company', 'loyalaxis' ) ),
				array( 'text' => __( 'A third comment, for example about the service after the handover.', 'loyalaxis' ), 'title' => __( 'Client name', 'loyalaxis' ), 'role' => __( 'Role, company', 'loyalaxis' ) ),
			),
		) ),
		array( 'corp-faq', $loyalaxis_faq + array( 'tone' => 'tint' ) ),
		array( 'posts', array( 'title' => __( 'News', 'loyalaxis' ), 'count' => 3 ) ),
		$loyalaxis_cta,
	),
	'pages' => array(
		'services' => array( 'title' => __( 'What we do', 'loyalaxis' ), 'sections' => array(
			array( 'corp-hero', array( 'layout' => 'page', 'title' => __( 'What we *do*', 'loyalaxis' ), 'text' => __( 'Describe each field of work with one or two finished projects.', 'loyalaxis' ), 'tone' => 'grid' ) ),
			array( 'corp-services', array( 'layout' => 'rows', 'items' => array(
				array( 'icon' => 'ruler', 'image' => $loyalaxis_img . 'plans.webp', 'title' => __( 'Design and engineering', 'loyalaxis' ), 'text' => __( 'Drawings, calculations and technical files.', 'loyalaxis' ) ),
				array( 'icon' => 'building', 'image' => $loyalaxis_img . 'crane.webp', 'title' => __( 'Construction', 'loyalaxis' ), 'text' => __( 'Structure, facade and finishing work with our own site managers.', 'loyalaxis' ) ),
				array( 'icon' => 'gear', 'image' => $loyalaxis_img . 'electrician.webp', 'title' => __( 'Electrical and mechanical work', 'loyalaxis' ), 'text' => __( 'Power, ventilation and piping, tested before handover.', 'loyalaxis' ) ),
				array( 'icon' => 'truck', 'image' => $loyalaxis_img . 'docks.webp', 'title' => __( 'Supply and installation', 'loyalaxis' ), 'text' => __( 'Equipment bought, delivered and installed.', 'loyalaxis' ) ),
				array( 'icon' => 'shield', 'image' => $loyalaxis_img . 'plant.webp', 'title' => __( 'Maintenance', 'loyalaxis' ), 'text' => __( 'Regular visits and repairs.', 'loyalaxis' ) ),
			) ) ),
			array( 'corp-plans', array(
				'title' => __( 'Three ways to *work with us*', 'loyalaxis' ),
				'tone'  => 'tint',
				'items' => array(
					array( 'title' => __( 'Design only', 'loyalaxis' ), 'text' => __( 'You build with your own contractor.', 'loyalaxis' ), 'price' => __( 'By quote', 'loyalaxis' ), 'points' => __( "Drawings and calculations\nFiles for the permit\nList of materials\n- Work on site\n- Maintenance", 'loyalaxis' ) ) + $loyalaxis_quote,
					array( 'title' => __( 'Design and build', 'loyalaxis' ), 'text' => __( 'One contract for the whole project.', 'loyalaxis' ), 'price' => __( 'By quote', 'loyalaxis' ), 'points' => __( "Drawings and calculations\nFiles for the permit\nSupply and work on site\nWeekly report\n- Maintenance", 'loyalaxis' ), 'featured' => true ) + $loyalaxis_quote,
					array( 'title' => __( 'Maintenance', 'loyalaxis' ), 'text' => __( 'For buildings by us or by others.', 'loyalaxis' ), 'price' => __( 'By quote', 'loyalaxis' ), 'points' => __( "Regular visits\nRepairs\nReport after each visit", 'loyalaxis' ) ) + $loyalaxis_quote,
				),
			) ),
			array( 'corp-faq', $loyalaxis_faq ),
			$loyalaxis_cta,
		) ),
		'projects' => array( 'title' => __( 'Projects', 'loyalaxis' ), 'sections' => array(
			array( 'corp-hero', array( 'layout' => 'page', 'title' => __( 'Finished *projects*', 'loyalaxis' ), 'text' => __( 'Replace these photos with your own projects.', 'loyalaxis' ), 'tone' => 'grid' ) ),
			array( 'corp-projects', array( 'items' => array_merge( $loyalaxis_projects, array(
				array( 'image' => $loyalaxis_img . 'pyramid.webp', 'title' => __( 'Name of an office project', 'loyalaxis' ), 'group' => __( 'Offices', 'loyalaxis' ), 'text' => __( 'City, year', 'loyalaxis' ) ),
			) ) ) ),
			array( 'corp-compare', array(
				'title'        => __( 'From the drawing to the *building*', 'loyalaxis' ),
				'text'         => __( 'Move the handle to compare the two pictures. Use a photo of the site before and after the work.', 'loyalaxis' ),
				'before'       => $loyalaxis_img . 'glass-tower-drawing.webp',
				'before_label' => __( 'Drawing', 'loyalaxis' ),
				'image'        => $loyalaxis_img . 'glass-tower.webp',
				'after_label'  => __( 'Finished building', 'loyalaxis' ),
				'tone'         => 'deep',
			) ),
			$loyalaxis_cta,
		) ),
		'about' => array( 'title' => __( 'About us', 'loyalaxis' ), 'sections' => array(
			array( 'corp-hero', array( 'layout' => 'photo', 'title' => __( 'We build what we *draw*', 'loyalaxis' ), 'text' => __( 'Write here what the company makes or builds, when it was founded, and in which markets it works.', 'loyalaxis' ), 'image' => $loyalaxis_img . 'meeting.webp', 'tone' => 'grid' ) ),
			array( 'corp-benefits', array(
				'title'  => __( 'How we *work*', 'loyalaxis' ),
				'layout' => 'side',
				'image'  => $loyalaxis_img . 'compass.webp',
				'items'  => array(
					array( 'icon' => 'calendar', 'title' => __( 'A schedule you can check', 'loyalaxis' ), 'text' => __( 'Every stage has a date in the contract.', 'loyalaxis' ) ),
					array( 'icon' => 'user', 'title' => __( 'One contact person', 'loyalaxis' ), 'text' => __( 'The project manager stays the same until the handover.', 'loyalaxis' ) ),
					array( 'icon' => 'shield', 'title' => __( 'Written warranty', 'loyalaxis' ), 'text' => __( 'You receive the terms before the work begins.', 'loyalaxis' ) ),
					array( 'icon' => 'support', 'title' => __( 'Service after handover', 'loyalaxis' ), 'text' => __( 'We know the building and repair what we built.', 'loyalaxis' ) ),
				),
			) ),
			array( 'corp-team', array(
				'title' => __( 'The people who *run* your project', 'loyalaxis' ),
				'tone'  => 'tint',
				'items' => array(
					array( 'title' => __( 'Name', 'loyalaxis' ), 'role' => __( 'Managing director', 'loyalaxis' ) ),
					array( 'title' => __( 'Name', 'loyalaxis' ), 'role' => __( 'Head of engineering', 'loyalaxis' ) ),
					array( 'title' => __( 'Name', 'loyalaxis' ), 'role' => __( 'Site manager', 'loyalaxis' ) ),
					array( 'title' => __( 'Name', 'loyalaxis' ), 'role' => __( 'Customer service', 'loyalaxis' ) ),
				),
			) ),
			$loyalaxis_cta,
		) ),
		'blog' => array( 'title' => __( 'News', 'loyalaxis' ) ),
	),
);
