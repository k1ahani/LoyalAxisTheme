# WooCommerce pages

Orders, prices, stock, validation and payment stay with WooCommerce. The theme replaces markup and adds
to it through hooks, so plugins that use the standard hooks keep working. The account pages belong to the
LoyalAxis panel; do not style or replace them in the theme.

| Page | Code |
|---|---|
| Shop, category, product search | `woocommerce/archive-product.php`, `inc/Woo/Archive.php`, `Filters.php`, `CategoryStrip.php`, `assets/js/shop.js` |
| Product card | `woocommerce/content-product.php`, `inc/Woo/Card.php` |
| Product page | `inc/Woo/Product.php`, `Reviews.php`, `assets/js/product.js` |
| Cart panel and adding without a reload | `inc/Woo/Integration.php`, `assets/js/cart.js` |
| Checkout in steps, addresses, map | `woocommerce/checkout/`, `inc/Woo/Checkout.php`, `assets/js/checkout.js` |
| Installments | `inc/Woo/Installments.php`, `InstallmentsProduct.php` |
| Search | `inc/Woo/Search.php`, `inc/Rest.php` |

## Add a shop or product layout

A layout is a choice of the setting `shop_layout` or `product_layout` and CSS. The markup is the same for
all of them. `Archive::render()` prints the class `la-shop-<layout>`; product pages have the body class
`la-product-<layout>`.

```php
add_filter( 'loyalaxis_settings_schema', function ( $sections ) {
	if ( isset( $sections['product'] ) ) {
		$sections['product']['fields']['product_layout']['choices']['narrow'] = __( 'Narrow', 'loyalaxis-child' );
	}
	return $sections;
} );
```

```css
.la-product-narrow .la-product-page > div.product { grid-template-columns: 1fr; max-width: 760px; margin-inline: auto; }
```

The section `product` exists only while WooCommerce is active, hence the check. The body class is left out
when a Theme Builder template prints the product.

## Product cards

`Card::render()` prints every card: shop, related products, search and the section **Products**. It calls
the usual `woocommerce_*_shop_loop_item*` actions. Card designs differ in CSS only.

## Filters

Every option is a plain link with WooCommerce's own arguments (`filter_color`, `min_price`,
`rating_filter` …) and three of the theme: `la_cats`, `la_stock` and `la_sale`. `shop.js` loads the same
address in the background. A new filter must work as a link first.

## Checkout

The steps are one WooCommerce form that shows a part at a time. Do not split it into several requests.
Saved addresses, cities and the map come from la24core through the filters listed at the top of
`Checkout.php`. Without la24core the form still works, without those extras.

## Installments

The theme shows amounts and applies the discount of a plan. It takes no payment; the plugin of the
service does. A plan appears only while its gateway is on and the site language is Persian. Add a service:

```php
add_filter( 'loyalaxis_installment_providers', function ( $services ) {
	$services['example'] = array( 'name' => 'Example Pay', 'match' => '/examplepay/i', 'color' => '#336699' );
	return $services;
} );
```

`match` is tested against the gateway id and its class name.
