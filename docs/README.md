# LoyalAxis theme: developer guide

| Task | Read |
|---|---|
| Add a website template or a page to one | [website-templates.md](website-templates.md) |
| Add a page section or an Elementor widget | [sections-and-widgets.md](sections-and-widgets.md) |
| Add a setting, a color palette or a font | [settings-and-palettes.md](settings-and-palettes.md) |
| Add a header, a footer or a menu location | [headers-and-footers.md](headers-and-footers.md) |
| Change shop, product, cart or checkout pages | [woocommerce.md](woocommerce.md) |
| Course pages and the LMS | [courses.md](courses.md) |
| Code rules, translations, release | [standards-and-release.md](standards-and-release.md) |
| Submit the theme to WordPress.org | [wordpress-org-listing.md](wordpress-org-listing.md) |

This folder and `tools/` are not part of the package. How la24core installs the theme and shows its
settings screen in the panel is described in `la24core/docs/development/WEBSITE_THEME.md`.

## Folders

| Folder | Content |
|---|---|
| `inc/` | PHP classes, namespace `LoyalAxisTheme`, loaded by path: `LoyalAxisTheme\Woo\Card` is `inc/Woo/Card.php` |
| `inc/Admin/` | Settings page, REST routes, installation of Elementor and WooCommerce |
| `inc/Settings/` | List of settings, their values, palettes and the CSS custom properties made from them |
| `inc/Sections/` | Page sections; each is also an Elementor widget |
| `inc/Elementor/` | Theme Builder locations, widgets, tab in the template library |
| `inc/Templates/` | Website templates: list, import, undo, home page editor, section library |
| `inc/Edition.php`, `inc/Updates.php` | Which package this is, and updates from la24crm.com |
| `src/settings/` | React source of the settings screen; `composer build` writes `assets/settings/` |
| `inc/Woo/` | Everything that needs WooCommerce |
| `template-parts/` | Markup of headers, footers, article list and article |
| `woocommerce/` | WooCommerce templates the theme replaces |
| `website-templates/` | One folder per website template |
| `child-theme/` | Copied to `themes/loyalaxis-child` once, on activation |
| `assets/` | Style sheets, scripts, fonts and images. Only `assets/settings/` is built |

## Settings screen

`inc/Admin/Screen.php` adds **Theme Settings** to the admin menu, or **Appearance → Theme Settings** in the WordPress.org
edition. The React application talks to the REST routes `loyalaxis/v1/settings/*` in `inc/Admin/Api.php`.

While la24core is active it answers two filters: `loyalaxis_core_active` (true) and `loyalaxis_settings_url` (address of the
panel page). The menu item then redirects to the panel, and the panel prints the same screen with
`loyalaxis_settings_screen()`. A user who may not open the panel page keeps the one in the WordPress admin.

The LoyalAxis ERP banner is shown only while la24core is not active, and never in the WordPress.org edition.

## Where to put your code

Use a child theme or a plugin for one website. Change the parent theme only for something every
website should get: an update replaces the whole folder.

A child theme can copy any file from `template-parts/` and `woocommerce/` to the same path. Its
`website-templates/` folder is read as well. For the rest there are filters:

| Filter | Changes |
|---|---|
| `loyalaxis_settings_schema` | Settings and their defaults |
| `loyalaxis_option_{key}` | The value of one setting |
| `loyalaxis_palettes` | Built-in palettes |
| `loyalaxis_sections`, `loyalaxis_section_widgets` | Page sections and their Elementor widgets |
| `loyalaxis_template_dirs` | Folders with website templates |
| `loyalaxis_installment_providers`, `loyalaxis_installment_plans` | Installment services and the plans of a product |
| `loyalaxis_content_width` | `$content_width` |

Actions: `loyalaxis_options_saved` after the settings were saved, `loyalaxis_template_applied` after a
website template was imported.

The other `loyalaxis_*` filters (`loyalaxis_login`, `loyalaxis_addresses`, `loyalaxis_cities`,
`loyalaxis_map`, `loyalaxis_pwa`, `loyalaxis_can_manage` …) are questions the
theme asks la24core. `ThemeBridge` in la24core answers most of them.
