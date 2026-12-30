<?php
/**
 * Website template: auto parts.
 *
 * @package LoyalAxis
 */

defined( 'ABSPATH' ) || exit;

$loyalaxis_img = LOYALAXIS_URI . '/website-templates/auto-parts/';

return array(
	'name' => __( 'Auto parts', 'loyalaxis' ),
	'description' => __( 'A parts shop where customers search by car, part name or part number.', 'loyalaxis' ),
	'type' => 'shop',
	'for' => __( 'Spare parts and accessories for cars', 'loyalaxis' ),
	'features' => array( __( 'Large search in the header', 'loyalaxis' ), __( 'Category icons', 'loyalaxis' ), __( 'Sample products', 'loyalaxis' ) ),
	'about' => __( 'Write here which car makes you cover, which brands you supply, and how long you have been in the trade.', 'loyalaxis' ),
	'settings' => array(
		'palette_dark' => 'corporate',
		'topbar_text' => '',
		'header_cta_text' => '',
		'header_cta_url' => '',
		'color_bg' => '#ffffff',
		'color_header_bg' => '#ffffff',
		'color_primary' => '#1e3a5f',
		'color_accent' => '#e8590c',
		'color_text' => '#1b2430',
		'color_muted' => '#5a6675',
		'color_surface' => '#eef1f5',
		'color_border' => '#d8dee6',
		'color_footer_bg' => '#14253b',
		'radius' => 6,
		'btn_shape' => 'rounded',
		'header_layout' => 'market',
		'footer_layout' => 'store',
		'mobile_nav_items' => array( 'home', 'categories', 'search', 'cart', 'account' ),
		'mobile_search' => true,
		'shop_layout' => 'start',
		'card_style' => 'classic',
		'shop_columns' => 4,
		'shop_ratio' => '4/3',
		'shop_filters' => array( 'categories', 'attributes', 'price', 'rating', 'stock' ),
		'product_layout' => 'split',
		'search_scope' => 'product',
	),
	'categories' => array(
		array(
			'slug' => 'engine',
			'name' => __( 'Engine', 'loyalaxis' ),
			'icon' => 'engine',
			'children' => array(
				array( 'slug' => 'spark-plug', 'name' => __( 'Spark plugs and coils', 'loyalaxis' ) ),
				array( 'slug' => 'filters', 'name' => __( 'Oil, air and fuel filters', 'loyalaxis' ) ),
				array( 'slug' => 'belts', 'name' => __( 'Belts and tensioners', 'loyalaxis' ) ),
			),
		),
		array(
			'slug' => 'brakes',
			'name' => __( 'Brakes', 'loyalaxis' ),
			'icon' => 'brake',
			'children' => array(
				array( 'slug' => 'brake-pads', 'name' => __( 'Brake pads', 'loyalaxis' ) ),
				array( 'slug' => 'brake-discs', 'name' => __( 'Discs and drums', 'loyalaxis' ) ),
			),
		),
		array(
			'slug' => 'electrical',
			'name' => __( 'Electrical', 'loyalaxis' ),
			'icon' => 'battery',
			'children' => array(
				array( 'slug' => 'batteries', 'name' => __( 'Batteries', 'loyalaxis' ) ),
				array( 'slug' => 'sensors', 'name' => __( 'Sensors', 'loyalaxis' ) ),
			),
		),
		array( 'slug' => 'lights', 'name' => __( 'Lights', 'loyalaxis' ), 'icon' => 'lamp', 'children' => array(  ) ),
		array( 'slug' => 'oils', 'name' => __( 'Oils and fluids', 'loyalaxis' ), 'icon' => 'oil', 'children' => array(  ) ),
		array( 'slug' => 'tires', 'name' => __( 'Tires and wheels', 'loyalaxis' ), 'icon' => 'tire', 'children' => array(  ) ),
		array( 'slug' => 'body', 'name' => __( 'Body and mirrors', 'loyalaxis' ), 'icon' => 'car', 'children' => array(  ) ),
		array( 'slug' => 'tools', 'name' => __( 'Tools', 'loyalaxis' ), 'icon' => 'gear', 'children' => array(  ) ),
	),
	'products' => array(
		array(
			'name' => __( 'Front brake pads, ceramic', 'loyalaxis' ),
			'category' => 'brake-pads',
			'featured' => true,
			'options' => array(
				'slug' => 'car-model',
				'name' => __( 'Car model', 'loyalaxis' ),
				'values' => array(
					array( 'name' => __( 'Peugeot 206', 'loyalaxis' ), 'price' => array( 680000, 28 ), 'sale' => array( 598000, 24 ) ),
					array( 'name' => __( 'Peugeot Pars', 'loyalaxis' ), 'price' => array( 720000, 30 ) ),
					array( 'name' => __( 'Dena', 'loyalaxis' ), 'price' => array( 790000, 33 ) ),
				),
			),
		),
		array(
			'name' => __( 'Oil filter', 'loyalaxis' ),
			'category' => 'filters',
			'options' => array(
				'slug' => 'car-model',
				'name' => __( 'Car model', 'loyalaxis' ),
				'values' => array(
					array( 'name' => __( 'Peugeot 206', 'loyalaxis' ), 'price' => array( 120000, 6 ) ),
					array( 'name' => __( 'Dena', 'loyalaxis' ), 'price' => array( 135000, 7 ) ),
					array( 'name' => __( 'Tiba', 'loyalaxis' ), 'price' => array( 98000, 5 ) ),
				),
			),
		),
		array( 'name' => __( 'Engine oil 10W-40, 4 liters', 'loyalaxis' ), 'category' => 'oils', 'featured' => true, 'price' => array( 890000, 32 ), 'sale' => array( 815000, 29 ) ),
		array( 'name' => __( 'Battery, 60 Ah', 'loyalaxis' ), 'category' => 'batteries', 'price' => array( 3450000, 95 ) ),
		array( 'name' => __( 'Iridium spark plugs, set of 4', 'loyalaxis' ), 'category' => 'spark-plug', 'price' => array( 1150000, 38 ) ),
		array( 'name' => __( 'LED headlight bulb H7, pair', 'loyalaxis' ), 'category' => 'lights', 'price' => array( 640000, 25 ), 'sale' => array( 549000, 21 ) ),
		array( 'name' => __( 'Timing belt kit', 'loyalaxis' ), 'category' => 'belts', 'price' => array( 1980000, 64 ) ),
		array( 'name' => __( 'Oxygen sensor', 'loyalaxis' ), 'category' => 'sensors', 'price' => array( 1250000, 42 ) ),
		array( 'name' => __( 'Tire 185/65 R15', 'loyalaxis' ), 'category' => 'tires', 'price' => array( 3900000, 72 ) ),
		array( 'name' => __( 'Combination wrench set, 12 pieces', 'loyalaxis' ), 'category' => 'tools', 'price' => array( 1350000, 40 ), 'sale' => array( 1190000, 35 ) ),
	),
	'menus' => array(
		'primary' => array(
			array( 'title' => __( 'Shop', 'loyalaxis' ), 'link' => 'shop' ),
			array( 'title' => __( 'Offers', 'loyalaxis' ), 'link' => 'sale' ),
			array( 'title' => __( 'Repair guides', 'loyalaxis' ), 'page' => 'blog' ),
			array( 'title' => __( 'About us', 'loyalaxis' ), 'page' => 'about' ),
			array( 'title' => __( 'Contact us', 'loyalaxis' ), 'page' => 'contact' ),
		),
		'footer-1' => array(
			array( 'title' => __( 'Shop', 'loyalaxis' ), 'link' => 'shop' ),
			array( 'title' => __( 'Offers', 'loyalaxis' ), 'link' => 'sale' ),
			array( 'title' => __( 'Repair guides', 'loyalaxis' ), 'page' => 'blog' ),
		),
		'footer-2' => array(
			array( 'title' => __( 'My orders', 'loyalaxis' ), 'link' => 'account' ),
			array( 'title' => __( 'About us', 'loyalaxis' ), 'page' => 'about' ),
			array( 'title' => __( 'Contact us', 'loyalaxis' ), 'page' => 'contact' ),
		),
	),
	'home' => array(
		array( 'hero', array(
			'layout' => 'split',
			'slides' => array(
				array( 'title' => __( 'Find the right part for your car', 'loyalaxis' ), 'text' => __( 'Search by car model, part name or part number.', 'loyalaxis' ), 'button' => __( 'See all parts', 'loyalaxis' ), 'url' => '@shop', 'button2' => __( 'Ask an expert', 'loyalaxis' ), 'url2' => '@page:contact', 'image' => $loyalaxis_img . 'car.svg' ),
			),
			'points' => __( "Part number shown on every product\nGenuine and aftermarket parts, clearly labeled", 'loyalaxis' ),
		) ),
		array( 'categories', array( 'title' => __( 'Shop by system', 'loyalaxis' ), 'layout' => 'tiles', 'ids' => array( 'engine', 'brakes', 'electrical', 'lights', 'oils', 'tires', 'body', 'tools' ) ) ),
		array( 'products', array( 'title' => __( 'Offers', 'loyalaxis' ), 'source' => 'sale', 'layout' => 'deal' ) ),
		array( 'products', array( 'title' => __( 'New parts', 'loyalaxis' ), 'source' => 'latest', 'layout' => 'grid', 'count' => 8 ) ),
		array( 'steps', array(
			'title' => __( 'Not sure which part fits?', 'loyalaxis' ),
			'items' => array(
				array( 'title' => __( 'Send us the car details', 'loyalaxis' ), 'text' => __( 'Model, year and engine, or the chassis number.', 'loyalaxis' ) ),
				array( 'title' => __( 'We check the part number', 'loyalaxis' ), 'text' => __( 'You get the exact part and its price.', 'loyalaxis' ) ),
				array( 'title' => __( 'Order it online', 'loyalaxis' ), 'text' => __( 'Or pick it up at the shop.', 'loyalaxis' ) ),
			),
			'tint' => true,
		) ),
		array( 'features', array(
			'items' => array(
				array( 'icon' => 'check', 'title' => __( 'Fit checked before shipping', 'loyalaxis' ), 'text' => __( 'When you send us the car details', 'loyalaxis' ) ),
				array( 'icon' => 'truck', 'title' => __( 'Delivery across the country', 'loyalaxis' ), 'text' => __( 'Heavy parts by freight', 'loyalaxis' ) ),
				array( 'icon' => 'return', 'title' => __( 'Returns', 'loyalaxis' ), 'text' => __( 'For parts that were not installed', 'loyalaxis' ) ),
				array( 'icon' => 'support', 'title' => __( 'Phone advice', 'loyalaxis' ), 'text' => __( 'During working hours', 'loyalaxis' ) ),
			),
		) ),
	),
	'pages' => array(
		'blog' => array( 'title' => __( 'Repair guides', 'loyalaxis' ) ),
		'contact' => array( 'title' => __( 'Contact us', 'loyalaxis' ), 'sections' => array(
			array( 'contact', array( 'title' => __( 'Contact us', 'loyalaxis' ), 'address' => __( 'Your address', 'loyalaxis' ), 'phone' => '021-00000000', 'hours' => __( "Saturday to Wednesday, 9 to 18\nThursday, 9 to 13", 'loyalaxis' ) ) ),
		) ),
	),
);
