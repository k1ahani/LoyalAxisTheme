# Website templates

Each folder here is one website template. The folder name is its id, and `template.php` returns
an array that describes it. The settings screen, the preview and the importer read that array, so
a new template needs no other code.

A child theme can add templates in its own `website-templates/` folder. A plugin can add a folder:

```php
add_filter( 'loyalaxis_template_dirs', function ( $dirs ) {
	$dirs[] = __DIR__ . '/website-templates';
	return $dirs;
} );
```

## The array

| Key | Content |
|---|---|
| `name`, `description` | Shown in the settings screen |
| `type` | `service` or `shop`. A `shop` template needs WooCommerce |
| `about` | First paragraph of the About us page, when `pages` has no `about` of its own |
| `settings` | Theme settings, by the keys in `inc/Settings/Schema.php`. Missing keys go back to their defaults |
| `home` | Sections of the home page |
| `pages` | Page key => `title` with `sections` or `content`. The key `blog` becomes the posts page |
| `menus` | Menu location => items: `title` with `page` (a page key) or `link` (`shop`, `sale`, `account`) |
| `categories` | Product categories: `slug`, `name`, `icon`, `children` |
| `products` | Sample products: `name`, `category`, `price`, `sale`, `featured`, `options`, `photo` (`<template>/<file>.webp`), `text`, `virtual` |
| `cta_page` | Page key that the header button opens |

A section is `array( id, settings )`. The ids and their fields are in `inc/Sections/`. The same
sections are Elementor widgets, so an applied page can be edited in Elementor.

A price is `array( price in toman, price in other currencies )`.

## Links in sections

| Value | Opens |
|---|---|
| `@page:contact` | The page with that key |
| `@cat:dog` | The product category with that slug |
| `@shop`, `@sale`, `@account` | The shop, its products on sale, My Account |

## Try it

Open **Settings → Website Theme Management → Website templates** and select the template. The
preview shows it with its sample content. Nothing is saved until you apply it.

## Pages every template has

`inc/Templates/CommonPages.php` adds About us, Contact us, Terms and conditions and Privacy policy
to a template that does not define them (keys `about`, `contact`, `terms`, `privacy`), and links the
last two in the menu `footer-2`. A template that defines one of these keys keeps its own page.
