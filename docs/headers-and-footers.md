# Headers, footers and menus

## Add a header design

A design is one file in `template-parts/header/` and one choice in the setting `header_layout`.

In the child theme, create `template-parts/header/slim.php`:

```php
<?php
defined( 'ABSPATH' ) || exit;

use LoyalAxisTheme\Elements;
use LoyalAxisTheme\Settings\Options;
?>
<div class="la-container la-bar">
	<?php Elements::burger(); ?>
	<?php Elements::logo(); ?>
	<nav class="la-nav" aria-label="<?php esc_attr_e( 'Main menu', 'loyalaxis' ); ?>"><?php Elements::menu( 'primary' ); ?></nav>
	<?php if ( Options::get( 'header_search' ) ) { Elements::search_button(); } ?>
	<?php Elements::actions(); ?>
</div>
```

and add the choice in `functions.php`:

```php
add_filter( 'loyalaxis_settings_schema', function ( $sections ) {
	foreach ( $sections as &$section ) {
		if ( isset( $section['fields']['header_layout'] ) ) {
			$section['fields']['header_layout']['choices']['slim'] = __( 'Slim', 'loyalaxis-child' );
		}
	}
	return $sections;
} );
```

The design appears in the settings screen (without a drawing), in the widget **Ready-made header** and
in the templates made for Theme Builder. `Layout::header()` prints the `<header>` element with the class
`la-header-slim`.

Use the methods of `inc/Elements.php` for logo, menus, search, account, cart and phone number. They follow
the settings and open the panels `Elements::dialogs()` prints before the end of the page. The burger is
needed in every design: it is the only menu on a phone.

`template-parts/header/focus.php` is the header of the cart and checkout. It has no menu on purpose.

`floating` is a bar with space around it. An opening of a company page (`corp-hero`) that follows it
directly begins behind the bar; `--la-float` is the height it takes.

## Add a footer design

The same with `template-parts/footer/` and `footer_layout`. `Elements::contact()`, `social()`, `badges()`,
`newsletter()` and `copyright()` print the parts and nothing when the setting is empty.
`statement()` prints the tagline of the site in large type with the button of the header.

## Menu locations

`inc/Theme.php` registers five. What appears when no menu is assigned:

| Location | Without a menu |
|---|---|
| `primary` | the first six pages, without cart, checkout and panel pages |
| `categories` | the product categories |
| `mobile` | the menu of `primary` |
| `footer-1`, `footer-2` | nothing |

## Bottom bar on phones

Set in the section **Mobile navigation**. `Elements::bottom_nav()` prints it, and it leaves room for the
phone's own gesture bar.
