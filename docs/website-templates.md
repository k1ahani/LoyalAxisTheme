# Website templates and pages

The format of a template is in `website-templates/README.md`. This page shows the steps.

## A new template

1. Create `website-templates/<id>/template.php` in the theme, the child theme or a folder added with
   `loyalaxis_template_dirs`. The id uses lowercase letters, digits and hyphens.
2. Return the array:

```php
<?php
defined( 'ABSPATH' ) || exit;

return array(
	'name'        => __( 'Bakery', 'loyalaxis' ),
	'description' => __( 'For bakeries and cafes.', 'loyalaxis' ),
	'type'        => 'service',
	'about'       => __( 'Write here who bakes and since when.', 'loyalaxis' ),
	'settings'    => array(
		'palette'       => 'earth',
		'palette_dark'  => 'earth',
		'header_layout' => 'centered',
		'footer_layout' => 'simple',
	),
	'home'        => array(
		array( 'hero', array( 'title' => __( 'Fresh bread at seven', 'loyalaxis' ), 'button' => __( 'Contact us', 'loyalaxis' ), 'url' => '@page:contact' ) ),
		array( 'features', array( 'items' => array(
			array( 'icon' => 'check', 'title' => __( 'Baked here', 'loyalaxis' ), 'text' => __( 'Every morning.', 'loyalaxis' ) ),
		) ) ),
	),
	'pages'       => array(),
	'menus'       => array(
		'primary' => array(
			array( 'title' => __( 'About us', 'loyalaxis' ), 'page' => 'about' ),
			array( 'title' => __( 'Contact us', 'loyalaxis' ), 'page' => 'contact' ),
		),
	),
);
```

3. Open **Theme Settings → Website templates** and select it. The preview draws it without saving anything.
4. Run `npm run previews` to make the pictures for the settings screen and the section library.

`services` is a complete example for a small company, `corporate` for one with the company sections, and
`store` for a shop. A template with `type` `shop` can be
applied only while WooCommerce is active.

Sample texts must not claim something about the business that uses them. Write "Write here how long
delivery takes", not "Delivery in 24 hours". Do not include invented customer quotes or numbers.

## Section library

Every section of every template appears in the section library and in the Elementor tab **LoyalAxis sections** by itself.
`inc/Templates/SectionLibrary.php` puts it in a category by the id of its section. Ids that are not in
`SectionLibrary::CATEGORIES` are listed under Content, so add the id of a new section there.

Sections do not depend on the template they come from: they take colors, fonts and corners from the settings of the site.
`launch`, `agency`, `portfolio`, `resume` and `onepage` use the creative sections in `inc/Sections/Fx/`, which any other page can
use as well.

## A new page in a template

Add a key under `pages`:

```php
'pages' => array(
	'prices' => array(
		'title'    => __( 'Prices', 'loyalaxis' ),
		'sections' => array(
			array( 'text', array( 'title' => __( 'Prices', 'loyalaxis' ), 'main' => true ) ),
			array( 'pricing', array( 'items' => array( array( 'title' => __( 'Small', 'loyalaxis' ), 'price' => '10' ) ) ) ),
		),
	),
),
```

Use `content` with HTML instead of `sections` for a plain page. The first section carries the `<h1>`:
`hero` or `corp-hero`, or `text` with `main`. Link to the page with `@page:prices` in a section or
`'page' => 'prices'` in a menu.

A page that every template should have goes into `inc/Templates/CommonPages.php`.

## What the import does

The WordPress.org edition imports only `settings`, `header`, `footer` and `blog`.

`Importer::import( $id, $parts, $pages )` works on the chosen parts only: `settings`, `header`,
`footer`, `blog`, `pages`, `menus`, `categories`, `products`. `$pages` sets the menu of each page:
`primary`, `footer`, `both` or `none`.

- A page is recognized by the meta `_loyalaxis_template_page` and is not created twice.
- With Elementor active, sections are saved as Elementor data, one widget per section. Without it they
  are saved in the meta `_loyalaxis_sections`, and `template-parts/sections-page.php` prints them.
- What was created and replaced is recorded, so **Undo** can put it back. Pages and products that were
  edited since then are kept.

Because existing pages are not created twice, a site that already applied a template keeps its pages when
the template gets a new design in an update. To get the new pages, use **Undo** and apply the template
again. **Undo** goes back to the time before the first template, so it also removes the unchanged pages and
samples of every template applied since. Pages that were edited stay; rename or delete those first, because
a page with the same title is used again.

## Copy a design from Elementor

Build the page in Elementor with the theme's widgets, then write their values into a template. The
control names of a widget are the field keys of its section. Export files of Elementor are not read by
the importer.
