<?php
/**
 * Website template: general store.
 *
 * @package LoyalAxis
 */

defined( 'ABSPATH' ) || exit;

$loyalaxis_img = LOYALAXIS_URI . '/website-templates/store/';

return array(
	'name' => __( 'General store', 'loyalaxis' ),
	'description' => __( 'Many kinds of products in one shop, with offers on the front page.', 'loyalaxis' ),
	'type' => 'shop',
	'for' => __( 'Shops with many categories', 'loyalaxis' ),
	'features' => array( __( 'Large search in the header', 'loyalaxis' ), __( 'Offers and new products', 'loyalaxis' ), __( 'Trust badges in the footer', 'loyalaxis' ) ),
	'about' => __( 'Write here what the shop sells, where the products come from, and who answers when a customer calls.', 'loyalaxis' ),
	'settings' => array(
		'palette_dark' => 'blue',
		'topbar_text' => '',
		'header_cta_text' => '',
		'header_cta_url' => '',
		'color_bg' => '#ffffff',
		'color_header_bg' => '#ffffff',
		'color_primary' => '#3b3fb6',
		'color_accent' => '#d6336c',
		'color_text' => '#1d1f33',
		'color_muted' => '#61647e',
		'color_surface' => '#f1f2f9',
		'color_border' => '#dfe1ee',
		'color_footer_bg' => '#1e2050',
		'radius' => 14,
		'btn_shape' => 'rounded',
		'header_layout' => 'market',
		'footer_layout' => 'store',
		'mobile_nav_items' => array( 'home', 'categories', 'cart', 'orders', 'account' ),
		'mobile_search' => true,
		'shop_layout' => 'start',
		'card_style' => 'market',
		'shop_columns' => 5,
		'shop_ratio' => '1',
		'shop_filters' => array( 'categories', 'price', 'attributes', 'rating', 'stock', 'sale' ),
		'product_layout' => 'buybox',
		'search_scope' => 'product',
	),
	'categories' => array(
		array(
			'slug' => 'digital',
			'name' => __( 'Digital devices', 'loyalaxis' ),
			'icon' => 'device',
			'children' => array(
				array( 'slug' => 'phones', 'name' => __( 'Phones', 'loyalaxis' ) ),
				array( 'slug' => 'audio', 'name' => __( 'Headphones and speakers', 'loyalaxis' ) ),
			),
		),
		array(
			'slug' => 'home-living',
			'name' => __( 'Home and kitchen', 'loyalaxis' ),
			'icon' => 'sofa',
			'children' => array(
				array( 'slug' => 'kitchen', 'name' => __( 'Kitchenware', 'loyalaxis' ) ),
				array( 'slug' => 'lighting', 'name' => __( 'Lighting', 'loyalaxis' ) ),
			),
		),
		array(
			'slug' => 'clothing',
			'name' => __( 'Clothing', 'loyalaxis' ),
			'icon' => 'shirt',
			'children' => array(
				array( 'slug' => 'women', 'name' => __( 'Women', 'loyalaxis' ) ),
				array( 'slug' => 'men', 'name' => __( 'Men', 'loyalaxis' ) ),
			),
		),
		array( 'slug' => 'beauty', 'name' => __( 'Beauty and care', 'loyalaxis' ), 'icon' => 'beauty', 'children' => array(  ) ),
		array( 'slug' => 'kids', 'name' => __( 'Toys and children', 'loyalaxis' ), 'icon' => 'toy', 'children' => array(  ) ),
		array( 'slug' => 'stationery', 'name' => __( 'Books and stationery', 'loyalaxis' ), 'icon' => 'book', 'children' => array(  ) ),
		array( 'slug' => 'gifts', 'name' => __( 'Gifts', 'loyalaxis' ), 'icon' => 'gift', 'children' => array(  ) ),
	),
	'products' => array(
		array(
			'name' => __( 'Wireless headphones', 'loyalaxis' ),
			'category' => 'audio',
			'featured' => true,
			'options' => array(
				'slug' => 'color',
				'name' => __( 'Color', 'loyalaxis' ),
				'values' => array(
					array( 'name' => __( 'Black', 'loyalaxis' ), 'price' => array( 1890000, 59 ), 'sale' => array( 1590000, 49 ) ),
					array( 'name' => __( 'White', 'loyalaxis' ), 'price' => array( 1890000, 59 ) ),
				),
			),
		),
		array(
			'name' => __( 'Cotton T-shirt', 'loyalaxis' ),
			'category' => 'men',
			'options' => array(
				'slug' => 'size',
				'name' => __( 'Size', 'loyalaxis' ),
				'values' => array(
					array( 'name' => __( 'M', 'loyalaxis' ), 'price' => array( 390000, 18 ) ),
					array( 'name' => __( 'L', 'loyalaxis' ), 'price' => array( 390000, 18 ) ),
					array( 'name' => __( 'XL', 'loyalaxis' ), 'price' => array( 420000, 20 ) ),
				),
			),
		),
		array( 'name' => __( 'Ceramic pan, 28 cm', 'loyalaxis' ), 'category' => 'kitchen', 'price' => array( 980000, 34 ), 'sale' => array( 839000, 29 ) ),
		array( 'name' => __( 'Reading lamp', 'loyalaxis' ), 'category' => 'lighting', 'price' => array( 640000, 25 ) ),
		array( 'name' => __( 'Hand cream, 75 ml', 'loyalaxis' ), 'category' => 'beauty', 'price' => array( 145000, 7 ), 'sale' => array( 119000, 5.5 ) ),
		array( 'name' => __( 'Wooden building blocks', 'loyalaxis' ), 'category' => 'kids', 'featured' => true, 'price' => array( 520000, 22 ) ),
		array( 'name' => __( 'Hardcover notebook', 'loyalaxis' ), 'category' => 'stationery', 'price' => array( 130000, 6 ) ),
		array( 'name' => __( 'Scented candle in glass', 'loyalaxis' ), 'category' => 'gifts', 'price' => array( 210000, 12 ) ),
		array( 'name' => __( 'Portable speaker', 'loyalaxis' ), 'category' => 'audio', 'price' => array( 1250000, 42 ) ),
		array( 'name' => __( 'Linen shirt', 'loyalaxis' ), 'category' => 'women', 'price' => array( 890000, 38 ), 'sale' => array( 749000, 32 ) ),
	),
	'menus' => array(
		'primary' => array(
			array( 'title' => __( 'Shop', 'loyalaxis' ), 'link' => 'shop' ),
			array( 'title' => __( 'Offers', 'loyalaxis' ), 'link' => 'sale' ),
			array( 'title' => __( 'Blog', 'loyalaxis' ), 'page' => 'blog' ),
			array( 'title' => __( 'About us', 'loyalaxis' ), 'page' => 'about' ),
			array( 'title' => __( 'Contact us', 'loyalaxis' ), 'page' => 'contact' ),
		),
		'footer-1' => array(
			array( 'title' => __( 'Shop', 'loyalaxis' ), 'link' => 'shop' ),
			array( 'title' => __( 'Offers', 'loyalaxis' ), 'link' => 'sale' ),
			array( 'title' => __( 'Blog', 'loyalaxis' ), 'page' => 'blog' ),
		),
		'footer-2' => array(
			array( 'title' => __( 'My orders', 'loyalaxis' ), 'link' => 'account' ),
			array( 'title' => __( 'About us', 'loyalaxis' ), 'page' => 'about' ),
			array( 'title' => __( 'Contact us', 'loyalaxis' ), 'page' => 'contact' ),
		),
	),
	'home' => array(
		array( 'hero', array(
			'layout' => 'slides',
			'slides' => array(
				array( 'title' => __( 'New season, new things for your home', 'loyalaxis' ), 'text' => __( 'See what arrived this week.', 'loyalaxis' ), 'button' => __( 'See new products', 'loyalaxis' ), 'url' => '@shop', 'image' => $loyalaxis_img . 'home.svg', 'color' => '#dfe3ff' ),
				array( 'title' => __( 'Offers of the week', 'loyalaxis' ), 'text' => __( 'Prices are valid until Friday night.', 'loyalaxis' ), 'button' => __( 'See offers', 'loyalaxis' ), 'url' => '@sale', 'image' => $loyalaxis_img . 'gift.svg', 'color' => '#ffd6e4' ),
			),
		) ),
		array( 'categories', array( 'title' => __( 'Categories', 'loyalaxis' ), 'layout' => 'circles', 'ids' => array( 'digital', 'home-living', 'clothing', 'beauty', 'kids', 'stationery', 'gifts' ) ) ),
		array( 'products', array( 'title' => __( 'Offers of the week', 'loyalaxis' ), 'source' => 'sale', 'layout' => 'deal' ) ),
		array( 'products', array( 'title' => __( 'New products', 'loyalaxis' ), 'source' => 'latest', 'layout' => 'rail' ) ),
		array( 'banners', array(
			'items' => array(
				array( 'title' => __( 'For your home', 'loyalaxis' ), 'text' => __( 'Kitchen, light and textiles', 'loyalaxis' ), 'button' => __( 'See products', 'loyalaxis' ), 'url' => '@cat:home-living', 'image' => $loyalaxis_img . 'home.svg', 'color' => '#e4f0e4' ),
				array( 'title' => __( 'Gift ideas', 'loyalaxis' ), 'text' => __( 'Sorted by budget', 'loyalaxis' ), 'button' => __( 'See products', 'loyalaxis' ), 'url' => '@cat:gifts', 'image' => $loyalaxis_img . 'gift.svg', 'color' => '#3b3fb6' ),
			),
		) ),
		array( 'products', array( 'title' => __( 'Best sellers', 'loyalaxis' ), 'source' => 'popular', 'layout' => 'grid', 'count' => 10 ) ),
		array( 'features', array(
			'items' => array(
				array( 'icon' => 'truck', 'title' => __( 'Fast delivery', 'loyalaxis' ), 'text' => __( 'See the delivery options at checkout', 'loyalaxis' ) ),
				array( 'icon' => 'card', 'title' => __( 'Secure payment', 'loyalaxis' ), 'text' => __( 'Through the bank gateway', 'loyalaxis' ) ),
				array( 'icon' => 'return', 'title' => __( 'Returns', 'loyalaxis' ), 'text' => __( 'For unused products', 'loyalaxis' ) ),
				array( 'icon' => 'support', 'title' => __( 'Support', 'loyalaxis' ), 'text' => __( 'By phone and message', 'loyalaxis' ) ),
			),
		) ),
	),
	'pages' => array(
		'blog' => array( 'title' => __( 'Blog', 'loyalaxis' ) ),
		'contact' => array( 'title' => __( 'Contact us', 'loyalaxis' ), 'sections' => array(
			array( 'contact', array( 'title' => __( 'Contact us', 'loyalaxis' ), 'address' => __( 'Your address', 'loyalaxis' ), 'phone' => '021-00000000', 'hours' => __( "Saturday to Wednesday, 9 to 18\nThursday, 9 to 13", 'loyalaxis' ) ) ),
		) ),
	),
);
