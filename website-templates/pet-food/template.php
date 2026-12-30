<?php
/**
 * Website template: dog and cat food. Shares the pages, categories and sample products of the
 * pet shop template, without the other animals.
 *
 * @package LoyalAxis
 */

defined( 'ABSPATH' ) || exit;

$loyalaxis_base = include dirname( __DIR__ ) . '/pet-shop/template.php';
$loyalaxis_img  = LOYALAXIS_URI . '/website-templates/pet-food/';
$loyalaxis_keep = array( 'dog', 'cat' );
$loyalaxis_cats = array_values( array_filter( $loyalaxis_base['categories'], static function ( $category ) use ( $loyalaxis_keep ) {
	return in_array( $category['slug'], $loyalaxis_keep, true );
} ) );
$loyalaxis_slugs = $loyalaxis_keep;
foreach ( $loyalaxis_cats as $loyalaxis_cat ) {
	$loyalaxis_slugs = array_merge( $loyalaxis_slugs, array_column( $loyalaxis_cat['children'], 'slug' ) );
}
$loyalaxis_base['pages']['about']['sections'][0][1]['badge'] = __( 'For dogs and cats', 'loyalaxis' );

return array_merge( $loyalaxis_base, array(
	'name'        => __( 'Dog and cat food', 'loyalaxis' ),
	'description' => __( 'Food first, for two animals, with payment and shipping on the home page.', 'loyalaxis' ),
	'for'         => __( 'Shops for food and other supplies', 'loyalaxis' ),
	'features'    => array( __( 'Opening with photo panels', 'loyalaxis' ), __( 'Shipping and payment sections', 'loyalaxis' ), __( 'Sample products', 'loyalaxis' ) ),
	'settings'    => array_merge( $loyalaxis_base['settings'], array(
		'color_primary'   => '#1d5a4c',
		'color_accent'    => '#ffb43b',
		'color_surface'   => '#f1f5f0',
		'color_border'    => '#dde5de',
		'color_footer_bg' => '#143c33',
		'radius'          => 20,
	) ),
	'categories'  => $loyalaxis_cats,
	'products'    => array_values( array_filter( $loyalaxis_base['products'], static function ( $product ) use ( $loyalaxis_slugs ) {
		return in_array( $product['category'], $loyalaxis_slugs, true );
	} ) ),
	'home'        => array(
		array( 'duo', array( 'title' => __( 'Good food for your dog and cat', 'loyalaxis' ), 'text' => __( 'Choose by animal, then by the kind of food.', 'loyalaxis' ), 'button' => __( 'Go to the shop', 'loyalaxis' ), 'url' => '@shop', 'button2' => __( 'This week’s offers', 'loyalaxis' ), 'url2' => '@sale', 'items' => array(
			array( 'title' => __( 'Dog food', 'loyalaxis' ), 'text' => __( 'Dry food, cans and treats, for puppies and adult dogs', 'loyalaxis' ), 'url' => '@cat:dog', 'image' => $loyalaxis_img . 'dog-hero.webp', 'alt' => __( 'A light-colored dog looking at the camera', 'loyalaxis' ), 'color' => '#6b4a1f', 'link1' => __( 'Dry food', 'loyalaxis' ), 'url1' => '@cat:dog-dry', 'link2' => __( 'Cans', 'loyalaxis' ), 'url2' => '@cat:dog-wet', 'link3' => __( 'Treats', 'loyalaxis' ), 'url3' => '@cat:dog-treats' ),
			array( 'title' => __( 'Cat food', 'loyalaxis' ), 'text' => __( 'Dry food, pouches and cans, for kittens and adult cats', 'loyalaxis' ), 'url' => '@cat:cat', 'image' => $loyalaxis_img . 'cat-hero.webp', 'alt' => __( 'A white cat with blue eyes looking up', 'loyalaxis' ), 'color' => '#3d4a55', 'link1' => __( 'Dry food', 'loyalaxis' ), 'url1' => '@cat:cat-dry', 'link2' => __( 'Pouches and cans', 'loyalaxis' ), 'url2' => '@cat:cat-wet', 'link3' => __( 'Litter', 'loyalaxis' ), 'url3' => '@cat:cat-litter' ),
		) ) ),
		array( 'products', array( 'title' => __( 'This week’s offers', 'loyalaxis' ), 'source' => 'sale', 'layout' => 'deal' ) ),
		array( 'banners', array( 'title' => __( 'Shop by type of food', 'loyalaxis' ), 'layout' => 'bento', 'items' => array(
			array( 'title' => __( 'Dry dog food', 'loyalaxis' ), 'text' => __( 'Choose the pack by the size and age of your dog', 'loyalaxis' ), 'button' => __( 'See products', 'loyalaxis' ), 'url' => '@cat:dog-dry', 'image' => $loyalaxis_img . 'pug-bow.webp', 'shape' => 'cutout', 'motif' => 'bone', 'color' => '#ffd27a' ),
			array( 'title' => __( 'Dry cat food', 'loyalaxis' ), 'text' => __( 'For kittens and adult cats', 'loyalaxis' ), 'button' => __( 'See products', 'loyalaxis' ), 'url' => '@cat:cat-dry', 'image' => $loyalaxis_img . 'tabby.webp', 'shape' => '', 'motif' => '', 'color' => '#24453c' ),
			array( 'title' => __( 'Pouches and cans', 'loyalaxis' ), 'text' => __( 'Wet food for cats', 'loyalaxis' ), 'button' => __( 'See products', 'loyalaxis' ), 'url' => '@cat:cat-wet', 'image' => $loyalaxis_img . 'kitten.webp', 'shape' => '', 'motif' => '', 'color' => '#5a3a1c' ),
			array( 'title' => __( 'Dog treats', 'loyalaxis' ), 'text' => __( 'For training and between meals', 'loyalaxis' ), 'button' => __( 'See products', 'loyalaxis' ), 'url' => '@cat:dog-treats', 'image' => $loyalaxis_img . 'pug-bandana.webp', 'shape' => 'cutout', 'motif' => 'paw', 'color' => '#cfe6da' ),
			array( 'title' => __( 'Litter and trays', 'loyalaxis' ), 'text' => __( 'Heavy packs, brought to your door', 'loyalaxis' ), 'button' => __( 'See products', 'loyalaxis' ), 'url' => '@cat:cat-litter', 'image' => $loyalaxis_img . 'cat-play.webp', 'shape' => '', 'motif' => '', 'color' => '#4a4038' ),
		) ) ),
		array( 'spotlight', array( 'title' => __( 'For dogs', 'loyalaxis' ), 'text' => __( 'Food, treats, and what you need for the daily walk.', 'loyalaxis' ), 'ids' => array( 'dog' ), 'image' => $loyalaxis_img . 'dog-bowl.webp', 'motif' => 'bowl', 'color' => '#f3c98b', 'button' => __( 'All dog products', 'loyalaxis' ), 'side' => 'start' ) ),
		array( 'spotlight', array( 'title' => __( 'For cats', 'loyalaxis' ), 'text' => __( 'Food, litter, and somewhere to scratch other than the sofa.', 'loyalaxis' ), 'ids' => array( 'cat' ), 'image' => $loyalaxis_img . 'tabby.webp', 'motif' => 'cat', 'color' => '#1d5a4c', 'button' => __( 'All cat products', 'loyalaxis' ), 'side' => 'end' ) ),
		array( 'shipping', array( 'title' => __( 'How your order reaches you', 'loyalaxis' ), 'text' => __( 'The shipping cost is shown before you pay.', 'loyalaxis' ), 'source' => 'shop', 'items' => array(
			array( 'icon' => 'moto', 'title' => __( 'Your city', 'loyalaxis' ), 'text' => __( 'Courier', 'loyalaxis' ), 'note' => __( 'Sample text: write how long it takes and who pays.', 'loyalaxis' ) ),
			array( 'icon' => 'truck', 'title' => __( 'Other cities', 'loyalaxis' ), 'text' => __( 'Post or parcel service', 'loyalaxis' ), 'note' => __( 'Sample text: write how long it takes and who pays.', 'loyalaxis' ) ),
		), 'rounds_title' => __( 'Dispatch hours', 'loyalaxis' ), 'rounds' => "9-12\n13-17", 'after' => __( 'Sample hours. Write your own, and what happens to later orders.', 'loyalaxis' ), 'tint' => true ) ),
		array( 'payments', array( 'title' => __( 'Pay the way you prefer', 'loyalaxis' ), 'text' => __( 'You choose the method in the last step of the order.', 'loyalaxis' ), 'source' => 'shop', 'motif' => 'paw', 'color' => '#143c33', 'items' => array(
			array( 'icon' => 'card', 'image' => '', 'title' => __( 'Online payment', 'loyalaxis' ), 'text' => __( 'Sample text: write which cards you accept.', 'loyalaxis' ) ),
			array( 'icon' => 'transfer', 'image' => '', 'title' => __( 'Bank transfer', 'loyalaxis' ), 'text' => __( 'Sample text: write how a customer sends the receipt.', 'loyalaxis' ) ),
		) ) ),
		array( 'posts', array( 'title' => __( 'Care guides', 'loyalaxis' ), 'count' => 3 ) ),
	),
) );
