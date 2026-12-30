<?php
/**
 * Website template: shop for one kind of product, here coffee and tea.
 *
 * @package LoyalAxis
 */

defined( 'ABSPATH' ) || exit;

return array(
	'name' => __( 'Specialty shop', 'loyalaxis' ),
	'description' => __( 'For shops with a small range, such as coffee, cosmetics or handicrafts.', 'loyalaxis' ),
	'type' => 'shop',
	'for' => __( 'Small shops with a few selected products', 'loyalaxis' ),
	'features' => array( __( 'Categories with icons', 'loyalaxis' ), __( 'Steps from order to delivery', 'loyalaxis' ), __( 'Articles on the home page', 'loyalaxis' ) ),
	'about' => __( 'Write here how you choose or make your products, and why you limit yourself to a small range.', 'loyalaxis' ),
	'settings' => array(
		'palette_light' => 'earth',
		'palette_dark' => 'earth',
		'radius' => 10,
		'btn_shape' => 'square',
		'header_layout' => 'centered',
		'footer_layout' => 'store',
		'mobile_nav_items' => array( 'home', 'categories', 'cart', 'orders', 'account' ),
		'mobile_search' => false,
		'shop_layout' => 'drawer',
		'card_style' => 'plain',
		'shop_columns' => 3,
		'shop_ratio' => '3/4',
		'shop_filters' => array( 'attributes', 'price', 'rating', 'stock' ),
		'product_layout' => 'wide',
		'search_scope' => 'product',
		'post_layout' => 'cover',
	),
	'menus' => array(
		'primary' => array(
			array( 'title' => __( 'Shop', 'loyalaxis' ), 'link' => 'shop' ),
			array( 'title' => __( 'Our story', 'loyalaxis' ), 'page' => 'about' ),
			array( 'title' => __( 'Brewing guides', 'loyalaxis' ), 'page' => 'blog' ),
			array( 'title' => __( 'Contact us', 'loyalaxis' ), 'page' => 'contact' ),
		),
		'footer-1' => array(
			array( 'title' => __( 'Shop', 'loyalaxis' ), 'link' => 'shop' ),
			array( 'title' => __( 'Brewing guides', 'loyalaxis' ), 'page' => 'blog' ),
		),
		'footer-2' => array(
			array( 'title' => __( 'My orders', 'loyalaxis' ), 'link' => 'account' ),
			array( 'title' => __( 'Our story', 'loyalaxis' ), 'page' => 'about' ),
			array( 'title' => __( 'Contact us', 'loyalaxis' ), 'page' => 'contact' ),
		),
	),
	'categories' => array(
		array( 'slug' => 'coffee-beans', 'name' => __( 'Coffee beans', 'loyalaxis' ), 'icon' => 'bowl' ),
		array( 'slug' => 'tea', 'name' => __( 'Tea and herbs', 'loyalaxis' ), 'icon' => 'heart' ),
		array( 'slug' => 'brewing', 'name' => __( 'Brewing equipment', 'loyalaxis' ), 'icon' => 'gear' ),
		array( 'slug' => 'gift-packs', 'name' => __( 'Gift packs', 'loyalaxis' ), 'icon' => 'gift' ),
	),
	'products' => array(
		array( 'name' => __( 'Espresso blend, medium roast', 'loyalaxis' ), 'category' => 'coffee-beans', 'featured' => true, 'options' => array( 'slug' => 'pack-weight', 'name' => __( 'Weight', 'loyalaxis' ), 'values' => array(
			array( 'name' => __( '250 g', 'loyalaxis' ), 'price' => array( 420000, 12 ) ),
			array( 'name' => __( '1 kg', 'loyalaxis' ), 'price' => array( 1590000, 42 ), 'sale' => array( 1450000, 38 ) ),
		) ) ),
		array( 'name' => __( 'Filter coffee, light roast', 'loyalaxis' ), 'category' => 'coffee-beans', 'featured' => true, 'price' => array( 480000, 14 ) ),
		array( 'name' => __( 'Lahijan black tea, 500 g', 'loyalaxis' ), 'category' => 'tea', 'featured' => true, 'price' => array( 390000, 9 ) ),
		array( 'name' => __( 'Herbal infusion with lemon balm', 'loyalaxis' ), 'category' => 'tea', 'price' => array( 180000, 6 ) ),
		array( 'name' => __( 'Moka pot for three cups', 'loyalaxis' ), 'category' => 'brewing', 'featured' => true, 'price' => array( 1250000, 28 ), 'sale' => array( 1090000, 24 ) ),
		array( 'name' => __( 'Hand grinder, steel', 'loyalaxis' ), 'category' => 'brewing', 'price' => array( 1980000, 49 ) ),
		array( 'name' => __( 'Tasting box, four coffees', 'loyalaxis' ), 'category' => 'gift-packs', 'price' => array( 690000, 22 ) ),
	),
	'home' => array(
		array( 'hero', array(
			'layout' => 'center',
			'slides' => array(
				array( 'title' => __( 'Roasted this week, delivered next week', 'loyalaxis' ), 'text' => __( 'Coffee and tea in small batches.', 'loyalaxis' ), 'button' => __( 'Go to the shop', 'loyalaxis' ), 'url' => '@shop', 'button2' => __( 'Our story', 'loyalaxis' ), 'url2' => '@page:about' ),
			),
		) ),
		array( 'categories', array( 'layout' => 'tiles', 'ids' => array( 'coffee-beans', 'tea', 'brewing', 'gift-packs' ) ) ),
		array( 'products', array( 'title' => __( 'Our selection', 'loyalaxis' ), 'source' => 'featured', 'layout' => 'grid', 'count' => 6 ) ),
		array( 'steps', array(
			'title' => __( 'From order to cup', 'loyalaxis' ),
			'tint' => true,
			'items' => array(
				array( 'title' => __( 'You order', 'loyalaxis' ), 'text' => __( 'Choose the weight and the grind.', 'loyalaxis' ) ),
				array( 'title' => __( 'We roast', 'loyalaxis' ), 'text' => __( 'Twice a week, with the date on the pack.', 'loyalaxis' ) ),
				array( 'title' => __( 'We send it', 'loyalaxis' ), 'text' => __( 'With a card on how to brew it.', 'loyalaxis' ) ),
			),
		) ),
		array( 'posts', array( 'title' => __( 'Brewing guides', 'loyalaxis' ), 'count' => 3 ) ),
	),
	'pages' => array(
		'blog' => array( 'title' => __( 'Brewing guides', 'loyalaxis' ) ),
	),
);
