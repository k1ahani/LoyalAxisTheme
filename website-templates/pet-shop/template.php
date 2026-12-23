<?php
/**
 * Website template: pet shop.
 *
 * @package LoyalAxis
 */

defined( 'ABSPATH' ) || exit;

$loyalaxis_img = LOYALAXIS_URI . '/website-templates/pet-shop/';

$loyalaxis_cat = static function ( $slug, $name, $icon, $children = array() ) {
	$category = array( 'slug' => $slug, 'name' => $name, 'icon' => $icon, 'children' => array() );
	foreach ( $children as $child_slug => $child_name ) {
		$category['children'][] = array( 'slug' => $child_slug, 'name' => $child_name );
	}

	return $category;
};

return array(
	'name'        => __( 'Pet shop', 'loyalaxis' ),
	'description' => __( 'Food, toys and care products, sorted by animal.', 'loyalaxis' ),
	'type'        => 'shop',
	'settings'    => array(
		'color_primary'    => '#1f5c4d',
		'color_accent'     => '#f2704b',
		'color_text'       => '#20302b',
		'color_muted'      => '#5f6f69',
		'color_bg'         => '#ffffff',
		'color_surface'    => '#f4f1e8',
		'color_border'     => '#e3e0d4',
		'color_header_bg'  => '#ffffff',
		'color_footer_bg'  => '#1b3a32',
		'radius'           => 18,
		'btn_shape'        => 'pill',
		'header_layout'    => 'market',
		'header_cta_text'  => '',
		'topbar_text'      => '',
		'footer_layout'    => 'store',
		'mobile_nav_items' => array( 'home', 'categories', 'cart', 'orders', 'account' ),
		'mobile_search'    => true,
		'shop_layout'      => 'start',
		'card_style'       => 'market',
		'shop_columns'     => 4,
		'shop_ratio'       => '1',
		'shop_filters'     => array( 'categories', 'attributes', 'price', 'stock', 'sale' ),
		'product_layout'   => 'buybox',
		'search_scope'     => 'product',
	),
	'categories'  => array(
		$loyalaxis_cat( 'dog', __( 'Dogs', 'loyalaxis' ), 'dog', array( 'dog-dry' => __( 'Dry dog food', 'loyalaxis' ), 'dog-wet' => __( 'Canned dog food', 'loyalaxis' ), 'dog-treats' => __( 'Dog treats', 'loyalaxis' ), 'dog-leash' => __( 'Collars and leashes', 'loyalaxis' ), 'dog-bed' => __( 'Dog beds', 'loyalaxis' ) ) ),
		$loyalaxis_cat( 'cat', __( 'Cats', 'loyalaxis' ), 'cat', array( 'cat-dry' => __( 'Dry cat food', 'loyalaxis' ), 'cat-wet' => __( 'Cat pouches and cans', 'loyalaxis' ), 'cat-litter' => __( 'Litter and trays', 'loyalaxis' ), 'cat-scratch' => __( 'Scratching posts', 'loyalaxis' ) ) ),
		$loyalaxis_cat( 'bird', __( 'Birds', 'loyalaxis' ), 'bird', array( 'bird-food' => __( 'Seed and pellets', 'loyalaxis' ), 'bird-cage' => __( 'Cages', 'loyalaxis' ) ) ),
		$loyalaxis_cat( 'fish', __( 'Fish and aquariums', 'loyalaxis' ), 'fish', array( 'fish-food' => __( 'Fish food', 'loyalaxis' ), 'fish-tank' => __( 'Tanks and filters', 'loyalaxis' ) ) ),
		$loyalaxis_cat( 'small-pets', __( 'Rabbits and hamsters', 'loyalaxis' ), 'paw' ),
		$loyalaxis_cat( 'toys', __( 'Toys', 'loyalaxis' ), 'bone' ),
		$loyalaxis_cat( 'bowls', __( 'Bowls and feeders', 'loyalaxis' ), 'bowl' ),
		$loyalaxis_cat( 'health', __( 'Health and grooming', 'loyalaxis' ), 'pulse', array( 'supplements' => __( 'Vitamins and supplements', 'loyalaxis' ), 'grooming' => __( 'Shampoo and brushes', 'loyalaxis' ) ) ),
	),
	'products'    => array(
		array( 'name' => __( 'Dry food for adult dogs, chicken', 'loyalaxis' ), 'category' => 'dog-dry', 'featured' => true, 'options' => array( 'slug' => 'pack-size', 'name' => __( 'Pack size', 'loyalaxis' ), 'values' => array(
			array( 'name' => __( '3 kg', 'loyalaxis' ), 'price' => array( 890000, 24 ), 'sale' => array( 790000, 21 ) ),
			array( 'name' => __( '10 kg', 'loyalaxis' ), 'price' => array( 2650000, 69 ) ),
		) ) ),
		array( 'name' => __( 'Dry food for kittens, salmon', 'loyalaxis' ), 'category' => 'cat-dry', 'featured' => true, 'options' => array( 'slug' => 'pack-size', 'name' => __( 'Pack size', 'loyalaxis' ), 'values' => array(
			array( 'name' => __( '1.5 kg', 'loyalaxis' ), 'price' => array( 640000, 18 ) ),
			array( 'name' => __( '3 kg', 'loyalaxis' ), 'price' => array( 1180000, 32 ) ),
		) ) ),
		array( 'name' => __( 'Clumping cat litter, 10 kg', 'loyalaxis' ), 'category' => 'cat-litter', 'price' => array( 320000, 14 ), 'sale' => array( 268000, 11 ) ),
		array( 'name' => __( 'Cat pouch, tuna in jelly, 85 g', 'loyalaxis' ), 'category' => 'cat-wet', 'price' => array( 48000, 1.5 ) ),
		array( 'name' => __( 'Beef jerky strips for dogs', 'loyalaxis' ), 'category' => 'dog-treats', 'price' => array( 165000, 6 ), 'sale' => array( 139000, 5 ) ),
		array( 'name' => __( 'Nylon collar with leash', 'loyalaxis' ), 'category' => 'dog-leash', 'options' => array( 'slug' => 'pet-size', 'name' => __( 'Animal size', 'loyalaxis' ), 'values' => array(
			array( 'name' => __( 'Small', 'loyalaxis' ), 'price' => array( 210000, 9 ) ),
			array( 'name' => __( 'Medium', 'loyalaxis' ), 'price' => array( 240000, 10 ) ),
			array( 'name' => __( 'Large', 'loyalaxis' ), 'price' => array( 280000, 12 ) ),
		) ) ),
		array( 'name' => __( 'Two-level scratching post', 'loyalaxis' ), 'category' => 'cat-scratch', 'featured' => true, 'price' => array( 1450000, 45 ) ),
		array( 'name' => __( 'Rubber chew ball', 'loyalaxis' ), 'category' => 'toys', 'price' => array( 95000, 4 ), 'sale' => array( 76000, 3 ) ),
		array( 'name' => __( 'Steel bowl with non-slip base', 'loyalaxis' ), 'category' => 'bowls', 'price' => array( 180000, 8 ) ),
		array( 'name' => __( 'Seed mix for budgies, 1 kg', 'loyalaxis' ), 'category' => 'bird-food', 'price' => array( 120000, 5 ) ),
		array( 'name' => __( 'Flakes for tropical fish', 'loyalaxis' ), 'category' => 'fish-food', 'price' => array( 98000, 4 ) ),
		array( 'name' => __( 'Multivitamin paste for cats', 'loyalaxis' ), 'category' => 'supplements', 'price' => array( 290000, 11 ), 'sale' => array( 245000, 9 ) ),
	),
	'menus'       => array(
		'primary'  => array(
			array( 'title' => __( 'Shop', 'loyalaxis' ), 'link' => 'shop' ),
			array( 'title' => __( 'Offers', 'loyalaxis' ), 'link' => 'sale' ),
			array( 'title' => __( 'Care guides', 'loyalaxis' ), 'page' => 'blog' ),
			array( 'title' => __( 'About us', 'loyalaxis' ), 'page' => 'about' ),
			array( 'title' => __( 'Contact us', 'loyalaxis' ), 'page' => 'contact' ),
		),
		'footer-1' => array(
			array( 'title' => __( 'Shop', 'loyalaxis' ), 'link' => 'shop' ),
			array( 'title' => __( 'Offers', 'loyalaxis' ), 'link' => 'sale' ),
			array( 'title' => __( 'Care guides', 'loyalaxis' ), 'page' => 'blog' ),
		),
		'footer-2' => array(
			array( 'title' => __( 'My orders', 'loyalaxis' ), 'link' => 'account' ),
			array( 'title' => __( 'About us', 'loyalaxis' ), 'page' => 'about' ),
			array( 'title' => __( 'Contact us', 'loyalaxis' ), 'page' => 'contact' ),
		),
	),
	'home'        => array(
		array( 'hero', array( 'layout' => 'slides', 'slides' => array(
			array( 'title' => __( 'Food and supplies for every pet', 'loyalaxis' ), 'text' => __( 'Choose your animal and find what it needs.', 'loyalaxis' ), 'button' => __( 'Go to the shop', 'loyalaxis' ), 'url' => '@shop', 'image' => $loyalaxis_img . 'dog.svg', 'color' => '#ffd98a' ),
			array( 'title' => __( 'Everything for a new kitten', 'loyalaxis' ), 'text' => __( 'Food, litter, a scratching post and the first toys.', 'loyalaxis' ), 'button' => __( 'See cat products', 'loyalaxis' ), 'url' => '@cat:cat', 'image' => $loyalaxis_img . 'cat.svg', 'color' => '#bfe0d3' ),
		) ) ),
		array( 'categories', array( 'title' => __( 'Which pet do you have?', 'loyalaxis' ), 'layout' => 'circles', 'ids' => array( 'dog', 'cat', 'bird', 'fish', 'small-pets', 'toys', 'bowls', 'health' ) ) ),
		array( 'products', array( 'title' => __( 'This week’s offers', 'loyalaxis' ), 'source' => 'sale', 'layout' => 'deal' ) ),
		array( 'products', array( 'title' => __( 'For cats', 'loyalaxis' ), 'ids' => array( 'cat' ), 'source' => 'latest', 'layout' => 'rail' ) ),
		array( 'banners', array( 'items' => array(
			array( 'title' => __( 'Dry food in large packs', 'loyalaxis' ), 'text' => __( 'A lower price per kilo', 'loyalaxis' ), 'button' => __( 'See products', 'loyalaxis' ), 'url' => '@cat:dog', 'image' => $loyalaxis_img . 'food.svg', 'color' => '#1f5c4d' ),
			array( 'title' => __( 'Toys and treats', 'loyalaxis' ), 'text' => __( 'For days at home', 'loyalaxis' ), 'button' => __( 'See products', 'loyalaxis' ), 'url' => '@cat:toys', 'image' => $loyalaxis_img . 'toys.svg', 'color' => '#fbd3c4' ),
		) ) ),
		array( 'products', array( 'title' => __( 'For dogs', 'loyalaxis' ), 'ids' => array( 'dog' ), 'source' => 'latest', 'layout' => 'rail' ) ),
		array( 'features', array( 'items' => array(
			array( 'icon' => 'truck', 'title' => __( 'Delivery to your door', 'loyalaxis' ), 'text' => __( 'Heavy bags of food and litter too', 'loyalaxis' ) ),
			array( 'icon' => 'shield', 'title' => __( 'Original products', 'loyalaxis' ), 'text' => __( 'With the expiry date checked', 'loyalaxis' ) ),
			array( 'icon' => 'return', 'title' => __( 'Returns', 'loyalaxis' ), 'text' => __( 'For unopened packs', 'loyalaxis' ) ),
			array( 'icon' => 'support', 'title' => __( 'Advice before you buy', 'loyalaxis' ), 'text' => __( 'Ask us about food and size', 'loyalaxis' ) ),
		) ) ),
		array( 'posts', array( 'title' => __( 'Care guides', 'loyalaxis' ), 'count' => 3 ) ),
	),
	'pages'       => array(
		'blog'    => array( 'title' => __( 'Care guides', 'loyalaxis' ) ),
		'about'   => array( 'title' => __( 'About us', 'loyalaxis' ), 'content' => '<!-- wp:paragraph --><p>' . esc_html__( 'Write here who runs the shop, which animals you know best, and where customers can visit you.', 'loyalaxis' ) . '</p><!-- /wp:paragraph -->' ),
		'contact' => array( 'title' => __( 'Contact us', 'loyalaxis' ), 'sections' => array( array( 'contact', array( 'title' => __( 'Contact us', 'loyalaxis' ), 'address' => __( 'Your address', 'loyalaxis' ), 'phone' => '021-00000000', 'hours' => __( "Saturday to Wednesday, 9 to 18\nThursday, 9 to 13", 'loyalaxis' ) ) ) ) ),
	),
);
