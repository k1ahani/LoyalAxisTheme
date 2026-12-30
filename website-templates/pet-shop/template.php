<?php
/**
 * Website template: pet shop.
 *
 * @package LoyalAxis
 */

defined( 'ABSPATH' ) || exit;

$loyalaxis_img = LOYALAXIS_URI . '/website-templates/pet-shop/';

$loyalaxis_cat = static function ( $slug, $name, $icon, $children = array(), $photo = '' ) {
	$category = array( 'slug' => $slug, 'name' => $name, 'icon' => $icon, 'photo' => $photo !== '' ? 'pet-shop/' . $photo . '.webp' : '', 'children' => array() );
	foreach ( $children as $child_slug => $child_name ) {
		$category['children'][] = array( 'slug' => $child_slug, 'name' => $child_name );
	}

	return $category;
};

return array(
	'name'        => __( 'Pet shop', 'loyalaxis' ),
	'description' => __( 'Food, toys and care products, sorted by animal.', 'loyalaxis' ),
	'type'        => 'shop',
	'for'         => __( 'Pet shops and shops with several departments', 'loyalaxis' ),
	'features'    => array( __( 'Photo categories', 'loyalaxis' ), __( 'Offers with a countdown', 'loyalaxis' ), __( 'Sample products', 'loyalaxis' ) ),
	'about' => __( 'Write here who runs the shop, which animals you know best, and where customers can visit you.', 'loyalaxis' ),
	'settings'    => array(
		'palette_dark' => 'green',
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
		'shop_filters'     => array( 'categories', 'attributes', 'price', 'rating', 'stock', 'sale' ),
		'product_layout'   => 'buybox',
		'search_scope'     => 'product',
	),
	'categories'  => array(
		$loyalaxis_cat( 'dog', __( 'Dogs', 'loyalaxis' ), 'dog', array( 'dog-dry' => __( 'Dry dog food', 'loyalaxis' ), 'dog-wet' => __( 'Canned dog food', 'loyalaxis' ), 'dog-treats' => __( 'Dog treats', 'loyalaxis' ), 'dog-leash' => __( 'Collars and leashes', 'loyalaxis' ), 'dog-bed' => __( 'Dog beds', 'loyalaxis' ) ), 'puppy' ),
		$loyalaxis_cat( 'cat', __( 'Cats', 'loyalaxis' ), 'cat', array( 'cat-dry' => __( 'Dry cat food', 'loyalaxis' ), 'cat-wet' => __( 'Cat pouches and cans', 'loyalaxis' ), 'cat-litter' => __( 'Litter and trays', 'loyalaxis' ), 'cat-scratch' => __( 'Scratching posts', 'loyalaxis' ) ), 'cat' ),
		$loyalaxis_cat( 'bird', __( 'Birds', 'loyalaxis' ), 'bird', array( 'bird-food' => __( 'Seed and pellets', 'loyalaxis' ), 'bird-cage' => __( 'Cages', 'loyalaxis' ) ), 'bird' ),
		$loyalaxis_cat( 'fish', __( 'Fish and aquariums', 'loyalaxis' ), 'fish', array( 'fish-food' => __( 'Fish food', 'loyalaxis' ), 'fish-tank' => __( 'Tanks and filters', 'loyalaxis' ) ), 'fish' ),
		$loyalaxis_cat( 'small-pets', __( 'Rabbits and hamsters', 'loyalaxis' ), 'paw', array(), 'rabbit' ),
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
		array( 'hero', array( 'layout' => 'slides', 'autoplay' => 7, 'slides' => array(
			array( 'title' => __( 'Food and supplies for every pet', 'loyalaxis' ), 'text' => __( 'Choose your animal and find what it needs.', 'loyalaxis' ), 'button' => __( 'Go to the shop', 'loyalaxis' ), 'url' => '@shop', 'button2' => __( 'See dog products', 'loyalaxis' ), 'url2' => '@cat:dog', 'image' => $loyalaxis_img . 'dog-hero.webp', 'shape' => 'cutout', 'motif' => 'paw', 'color' => '#ffd98a' ),
			array( 'title' => __( 'Everything for a new kitten', 'loyalaxis' ), 'text' => __( 'Food, litter, a scratching post and the first toys.', 'loyalaxis' ), 'button' => __( 'See cat products', 'loyalaxis' ), 'url' => '@cat:cat', 'image' => $loyalaxis_img . 'cat-sitting.webp', 'shape' => 'arch', 'motif' => 'cat', 'color' => '#bfe0d3' ),
			array( 'title' => __( 'A home for your fish', 'loyalaxis' ), 'text' => __( 'Tanks, filters and food for freshwater and marine fish.', 'loyalaxis' ), 'button' => __( 'See aquarium products', 'loyalaxis' ), 'url' => '@cat:fish', 'image' => $loyalaxis_img . 'fish-reef.webp', 'shape' => 'blob', 'motif' => 'fish', 'color' => '#123f5c' ),
		) ) ),
		array( 'categories', array( 'title' => __( 'Which pet do you have?', 'loyalaxis' ), 'layout' => 'mosaic', 'ids' => array( 'dog', 'cat', 'bird', 'fish', 'small-pets', 'toys', 'bowls', 'health' ) ) ),
		array( 'products', array( 'title' => __( 'This week’s offers', 'loyalaxis' ), 'source' => 'sale', 'layout' => 'deal' ) ),
		array( 'spotlight', array( 'title' => __( 'For dogs', 'loyalaxis' ), 'text' => __( 'Food, treats, and what you need for the daily walk.', 'loyalaxis' ), 'ids' => array( 'dog' ), 'image' => $loyalaxis_img . 'dog-peek.webp', 'shape' => 'cutout', 'motif' => 'bone', 'color' => '#f7b267', 'button' => __( 'All dog products', 'loyalaxis' ), 'side' => 'start' ) ),
		array( 'spotlight', array( 'title' => __( 'For cats', 'loyalaxis' ), 'text' => __( 'Food, litter, and somewhere to scratch other than the sofa.', 'loyalaxis' ), 'ids' => array( 'cat' ), 'image' => $loyalaxis_img . 'cat.webp', 'motif' => 'cat', 'color' => '#1f5c4d', 'button' => __( 'All cat products', 'loyalaxis' ), 'side' => 'end' ) ),
		array( 'banners', array( 'items' => array(
			array( 'title' => __( 'Birds', 'loyalaxis' ), 'text' => __( 'Seed, pellets and cages', 'loyalaxis' ), 'button' => __( 'See products', 'loyalaxis' ), 'url' => '@cat:bird', 'image' => $loyalaxis_img . 'bird.webp', 'shape' => 'blob', 'motif' => 'bird', 'color' => '#dcebc9' ),
			array( 'title' => __( 'Rabbits and hamsters', 'loyalaxis' ), 'text' => __( 'Hay, bedding and small houses', 'loyalaxis' ), 'button' => __( 'See products', 'loyalaxis' ), 'url' => '@cat:small-pets', 'image' => $loyalaxis_img . 'rabbit.webp', 'shape' => 'arch', 'motif' => 'paw', 'color' => '#fbd3c4' ),
		) ) ),
		array( 'features', array( 'layout' => 'cards', 'items' => array(
			array( 'icon' => 'truck', 'title' => __( 'Delivery to your door', 'loyalaxis' ), 'text' => __( 'Heavy bags of food and litter too', 'loyalaxis' ) ),
			array( 'icon' => 'shield', 'title' => __( 'Original products', 'loyalaxis' ), 'text' => __( 'With the expiry date checked', 'loyalaxis' ) ),
			array( 'icon' => 'return', 'title' => __( 'Returns', 'loyalaxis' ), 'text' => __( 'For unopened packs', 'loyalaxis' ) ),
			array( 'icon' => 'support', 'title' => __( 'Advice before you buy', 'loyalaxis' ), 'text' => __( 'Ask us about food and size', 'loyalaxis' ) ),
		) ) ),
		array( 'posts', array( 'title' => __( 'Care guides', 'loyalaxis' ), 'count' => 3 ) ),
	),
	'pages'       => array(
		'blog'    => array( 'title' => __( 'Care guides', 'loyalaxis' ) ),
		'about'   => array( 'title' => __( 'About us', 'loyalaxis' ), 'sections' => array(
			array( 'story', array( 'kicker' => __( 'About us', 'loyalaxis' ), 'title' => __( 'Who runs this shop', 'loyalaxis' ), 'text' => __( 'Write here who runs the shop, which animals you know best, and where customers can visit you.', 'loyalaxis' ), 'button' => __( 'Go to the shop', 'loyalaxis' ), 'url' => '@shop', 'image' => $loyalaxis_img . 'walk.webp', 'image2' => $loyalaxis_img . 'cat-sitting.webp', 'image3' => $loyalaxis_img . 'puppy.webp', 'badge' => __( 'For dogs, cats, birds and fish', 'loyalaxis' ), 'icon' => 'paw', 'main' => true ) ),
			array( 'features', array( 'title' => __( 'How we choose products', 'loyalaxis' ), 'tint' => true, 'layout' => 'cards', 'items' => array(
				array( 'icon' => 'bowl', 'title' => __( 'Ingredients first', 'loyalaxis' ), 'text' => __( 'Sample text: write what you check on a food label.', 'loyalaxis' ) ),
				array( 'icon' => 'calendar', 'title' => __( 'Expiry dates', 'loyalaxis' ), 'text' => __( 'Sample text: write how you store and check food.', 'loyalaxis' ) ),
				array( 'icon' => 'support', 'title' => __( 'Advice', 'loyalaxis' ), 'text' => __( 'Sample text: write who answers questions, and when.', 'loyalaxis' ) ),
			) ) ),
			array( 'timeline', array( 'title' => __( 'How the shop grew', 'loyalaxis' ), 'text' => __( 'Sample events. Replace them with your own.', 'loyalaxis' ), 'items' => array(
				array( 'date' => __( 'Year', 'loyalaxis' ), 'title' => __( 'The shop opens', 'loyalaxis' ), 'text' => __( 'Write where and how you started.', 'loyalaxis' ) ),
				array( 'date' => __( 'Year', 'loyalaxis' ), 'title' => __( 'More animals', 'loyalaxis' ), 'text' => __( 'Write which products you added, and why.', 'loyalaxis' ) ),
				array( 'date' => __( 'Year', 'loyalaxis' ), 'title' => __( 'The online shop', 'loyalaxis' ), 'text' => __( 'Write what customers can order here.', 'loyalaxis' ) ),
			) ) ),
			array( 'cta', array( 'title' => __( 'Do you have a question?', 'loyalaxis' ), 'button' => __( 'Contact us', 'loyalaxis' ), 'url' => '@page:contact' ) ),
		) ),
		'contact' => array( 'title' => __( 'Contact us', 'loyalaxis' ), 'sections' => array(
			array( 'contact', array( 'layout' => 'panel', 'main' => true, 'motif' => 'paw', 'title' => __( 'Contact us', 'loyalaxis' ), 'text' => __( 'Tell us which animal you have and what you are looking for.', 'loyalaxis' ), 'address' => __( 'Your address', 'loyalaxis' ), 'phone' => '021-00000000', 'hours' => __( "Saturday to Wednesday, 9 to 18\nThursday, 9 to 13", 'loyalaxis' ), 'image' => $loyalaxis_img . 'puppy.webp' ) ),
			array( 'channels', array( 'title' => __( 'Other ways to reach us', 'loyalaxis' ), 'items' => array(
				array( 'icon' => 'phone', 'title' => __( 'Phone', 'loyalaxis' ), 'text' => __( 'For questions about an order', 'loyalaxis' ), 'button' => '021-00000000' ),
				array( 'icon' => 'list', 'title' => __( 'My orders', 'loyalaxis' ), 'text' => __( 'See the status of an order', 'loyalaxis' ), 'button' => __( 'Open my orders', 'loyalaxis' ), 'url' => '@account' ),
				array( 'icon' => 'book', 'title' => __( 'Care guides', 'loyalaxis' ), 'text' => __( 'Food, training and health', 'loyalaxis' ), 'button' => __( 'Read the guides', 'loyalaxis' ), 'url' => '@page:blog' ),
			) ) ),
			array( 'locations', array( 'title' => __( 'Visit us', 'loyalaxis' ), 'items' => array(
				array( 'title' => __( 'Our shop', 'loyalaxis' ), 'address' => __( 'Your address', 'loyalaxis' ), 'phone' => '021-00000000', 'hours' => __( "Saturday to Wednesday, 9 to 18\nThursday, 9 to 13", 'loyalaxis' ) ),
			) ) ),
		) ),
	),
);
