# Settings, palettes and fonts

## Add a setting

`inc/Settings/Schema.php` lists every setting. The settings screen is drawn from it, so a setting needs
an entry and code that reads it. From a child theme:

```php
add_filter( 'loyalaxis_settings_schema', function ( $sections ) {
	$sections['blog']['fields']['blog_note'] = array(
		'type'    => 'text',
		'label'   => __( 'Note under the article list', 'loyalaxis-child' ),
		'default' => '',
		'target'  => '.la-posts',
	);
	return $sections;
} );

$note = loyalaxis_option( 'blog_note' );
```

The field types and keys are described at the top of `Schema.php`. `Options` checks each value by its
type when it is saved and stores only what differs from the default.

- `css` with a custom property name applies the value in the preview without a reload.
- `target` is the selector the preview outlines while the field is in use.
- The section labels, field labels and descriptions are translated by the theme, not by la24core.

### Settings WordPress keeps

A field with `option` stores its value in that option instead of the theme settings. The site title,
tagline and site icon in **Site Identity** are the values of WordPress itself, so the Customizer and
this screen always show the same. `CoreOptions` reads and writes them. Resetting the theme settings or
undoing a website template does not touch them.

A site icon that is not square is cropped around the middle and saved in the sizes WordPress uses.

## Logos

| Setting | Used in | When it is empty |
|---|---|---|
| `logo` | header, light mode | the site title |
| `logo_dark` | header, dark mode | `logo` |
| `logo_footer` | footer, light mode | `logo` |
| `logo_footer_dark` | footer, dark mode | `logo_footer`, then `logo_dark`, then `logo` |

`Elements::logo()` prints both images when they differ, and `data-la-scheme` decides which one is
visible. The hidden one is loaded when a visitor switches.

## Custom JavaScript

`Scripts` prints the scripts in `wp_head`, `wp_body_open` or `wp_footer`. Code that begins with `<` is
printed as it is, everything else gets a `<script>` tag.

- Only users with `manage_options` and `unfiltered_html` see the section and can save it. The filter
  `loyalaxis_can_edit_scripts` changes that.
- The same file or inline code is printed once per page, and not at all when a plugin has queued the
  same file.
- Nothing is printed in the preview, the Elementor editor, the Customizer, embeds and the pages of the
  management panel.
- Code with an unclosed `script`, `noscript` or `style` tag is refused.

`php tools/test-settings.php` tests these three parts. It keeps options in memory and removes its two
test images.

## Add a palette

Palettes are in `inc/Settings/palette-colors.php`, or on the filter:

```php
add_filter( 'loyalaxis_palettes', function ( $palettes ) {
	$palettes['mint'] = array(
		'name'  => __( 'Mint', 'loyalaxis-child' ),
		'light' => array( 'primary' => '#0b6b57', 'button' => '#0b6b57', 'link' => '#0b6b57' ),
		'dark'  => array( 'primary' => '#6fd6bd', 'button' => '#6fd6bd', 'link' => '#6fd6bd' ),
	);
	return $palettes;
} );
```

Tokens left out come from the default palette. The tokens are `primary`, `secondary`, `accent`, `bg`,
`surface`, `card`, `text`, `muted`, `border`, `button`, `link`, `success`, `warning`, `error`,
`header_bg` and `footer_bg`.

Run `php tools/check-palettes.php` after changing a built-in palette. It fails when a text or button
color is too close to its background (WCAG AA).

A palette saved by the site owner is kept in the settings, not in a file.

## Colors in CSS

| Token | Property | Text on it |
|---|---|---|
| `primary`, `secondary`, `accent` | `--la-primary` … | `--la-primary-ink` … |
| `button` | `--la-btn` | `--la-btn-ink` |
| `success`, `warning`, `error` | `--la-success` … | `--la-success-ink` … |
| `header_bg`, `footer_bg` | `--la-header-bg`, `--la-footer-bg` | `--la-header-bg-ink`, `--la-footer-bg-ink` |
| `bg`, `surface`, `card` | `--la-bg`, `--la-surface`, `--la-card` | `--la-text`, `--la-muted` |
| `border`, `link` | `--la-line`, `--la-link` | |

Never write a fixed color for text or a background. The `-ink` properties are calculated: white while
that is readable, near-black otherwise. Dark mode changes the values of the same properties, so there
is no second style sheet. `<html data-la-scheme="dark">` marks the mode for the rare rule that needs it.

## Fonts

`inc/Settings/Css.php` prints the `@font-face` rules of the chosen fonts only. Font files are in
`assets/fonts/`. Localized digits come from small fonts that contain nothing but digits, so prices and
quantities keep their Latin digits in the page and in form fields. `tools/make-digit-fonts.mjs` makes
those files. `archivo` is a Latin font (SIL Open Font License); Persian and Arabic text on the same page
uses the font chosen for those languages.
