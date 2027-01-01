# WooCommerce pages

Orders, prices, stock, validation and payment stay with WooCommerce. The theme replaces markup and adds
to it through hooks, so plugins that use the standard hooks keep working. The account pages belong to the
LoyalAxis panel; do not style or replace them in the theme.

| Page | Code |
|---|---|
| Shop, category, product search | `woocommerce/archive-product.php`, `inc/Woo/Archive.php`, `Filters.php`, `CategoryStrip.php`, `assets/js/shop.js` |
| Product card | `woocommerce/content-product.php`, `inc/Woo/Card.php` |
| Product page | `inc/Woo/Product.php`, `Reviews.php`, `assets/js/product.js` |
| Returns, shipping and support windows | `inc/Woo/ProductInfo.php` |
| Time of the last price or stock change | `inc/Woo/Updated.php`, `inc/Dates.php` |
| Cart panel and adding without a reload | `inc/Woo/Integration.php`, `assets/js/cart.js` |
| Cart page, saved amount, bar with the total on phones | `inc/Woo/CartPage.php`, `woocommerce/cart/cart-empty.php`, `assets/css/checkout.css` |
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

A sample product without an image shows the photo of its website template (post meta `_loyalaxis_photo`), then
the icon of its category.

A product with a course from the LMS has a page of its own. See [courses.md](courses.md).

## Filters

Every option is a plain link with WooCommerce's own arguments (`filter_color`, `min_price`,
`rating_filter` …) and three of the theme: `la_cats`, `la_stock` and `la_sale`. `shop.js` loads the same
address in the background. A new filter must work as a link first.

## Cart

The cart keeps WooCommerce's own table; `checkout.css` turns the rows into a grid that follows the width of
the card, not of the window. `CartPage.php` adds the rest through hooks. WooCommerce replaces the form and
the totals after every change, so scripts must find their elements again on `updated_wc_div` and
`updated_cart_totals`.

The new layout needs the "Checkout in steps" setting. With it off, pages with the cart and checkout blocks
show those blocks unchanged.

## Checkout

The steps are one WooCommerce form that shows a part at a time. Do not split it into several requests.
Saved addresses, cities and the map come from la24core through the filters listed at the top of
`Checkout.php`. Without la24core the form still works, without those extras.

`checkout.js` checks each step before it opens the next one. The form carries `data-la-required`: fields a plugin
makes required although the country settings say optional, which WooCommerce's address script would unmark.
Errors of the server with a `data-id` move from the notice to their field and its step.

The discount code field is outside WooCommerce's form logic: `checkout.js` sends the code to
`apply_coupon` and then asks for new totals. Without JavaScript the original coupon form stays visible.
Below 900px the order summary is above the form and folded.

## Installments

The theme shows amounts and applies the discount of a plan. It takes no payment; the plugin of the
service does. The plans come from three places:

- The services in **Settings → Website Theme Management → Installments**: logo, calculation, number of
  installments, fee, price limits. Status **On** shows a service without a gateway; the other choice waits
  for its gateway.
- The product: the tab **Installments** and the fields of each variation change the number, the amount
  and the discount. They are stored in `Installments::META`.
- The installment module of la24core, through the filter `loyalaxis_native_installments`
  (`$native, $product, $price`).

Torob Pay, DigiPay and SnappPay exist only while the site language is Persian. In another language
their rows are left out of the settings and the shop, and stay stored. Add a service:

```php
add_filter( 'loyalaxis_installment_providers', function ( $services ) {
	$services['example'] = array( 'name' => 'Example Pay', 'match' => '/examplepay/i', 'color' => '#336699', 'logo' => 'https://example.com/logo.svg', 'language' => '' );
	return $services;
} );
```

`match` is tested against the gateway id and its class name. `language` is `fa` when it is left out, so set
it to an empty string for a service of every language.

`loyalaxis_installment_plans` (`$plans, $product`) changes the plans of one product.

## Information windows

`ProductInfo` prints a button for returns, shipping and support. The text comes from the product settings.
Without a text, returns use the refund page of WooCommerce, shipping lists the methods of the shipping
zones, and support lists the phone numbers and links of the header and footer. A button without content
is not printed.

## Last updated

`Updated` stores the time in `_loyalaxis_price_stock_time` when a price or the stock changes, also after
an order. Products that have not changed since the theme was updated show no date. Print dates with
`Dates::format()`: Jalali on Persian pages, Gregorian on others.
