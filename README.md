# LoyalAxis: a free WordPress theme

LoyalAxis is a WordPress theme for stores, companies, courses, portfolios and one-page websites. You choose
one of 15 ready-made websites, change its design beside a live preview, and publish. It works with
WooCommerce and Elementor, and also without them.

It is also fully compatible with LoyalAxis, a [WordPress CRM and ERP plugin](https://la24crm.com/). Together they put your
website, orders, customers and accounts in one WordPress installation. The plugin is optional.

[About the theme](https://la24crm.com/wordpress-website-theme-builder/) · **[Try LoyalAxis ERP free for 15 days](https://la24crm.com/trial/)** · [Knowledge base](https://la24crm.com/knowledge/)

![The 15 website templates](docs/images/templates.webp)

- [Website and business in one WordPress](#website-and-business-in-one-wordpress): what LoyalAxis ERP adds to the theme
- [User guide](#user-guide): install the theme, choose a template, change the design
- [Developer guide](#developer-guide): structure, build, translations, release

---

# Website and business in one WordPress

The theme gives you the website. LoyalAxis adds the work behind it: when a customer orders in your shop, the order, the stock
and the customer's history are in the same WordPress admin. You can use the theme alone for as long as you like and add
the plugin later. Your pages, products and theme settings stay as they are.

| With LoyalAxis you can | Feature |
|---|---|
| Record invoices, expenses and bank accounts, and read financial reports | [WordPress accounting software](https://la24crm.com/accounting-plugin-wordpress/) |
| Track the stock of your products in one or more warehouses | [WooCommerce inventory management](https://la24crm.com/woocommerce-inventory-management-plugin/) |
| Answer customers in tickets and pass them to the right person | [WordPress helpdesk and ticketing system](https://la24crm.com/customer-support-ticketing-system/) |
| Send order updates and campaigns as text messages | [SMS marketing for WooCommerce](https://la24crm.com/wordpress-sms-plugin-woocommerce-bulk-sms/) |
| Design emails and send them to groups of customers | [Email marketing in WordPress](https://la24crm.com/email-marketing/) |
| See the orders, calls and messages of each customer | [Customer profiles](https://la24crm.com/comprehensive-profile/) |
| Follow each deal from first contact to sale | [Sales pipeline management](https://la24crm.com/sales-pipeline-management-software/) |
| Start tasks and messages when something happens, such as a new order | [Workflow automation](https://la24crm.com/automated-workflows/) |

These features belong to the plugin, not to the theme.

### Try it free for 15 days

You can test the complete [WordPress business management system](https://la24crm.com/) for 15 days, with no commitment. If you decide
against it, the theme keeps working without the plugin.

**[Start your free 15-day trial](https://la24crm.com/trial/)**

---

# User guide

## What the theme does

- **15 website templates** for stores, companies, clinics, courses, agencies, portfolios and resumes
- **126 page sections** that you can use on any page, whichever template they come from
- **74 Elementor widgets**, and a tab with all sections in the Elementor template library
- **WooCommerce designs** for the shop, product page, cart, checkout and account
- **Six headers, five footers**, and a bottom menu for phones
- **Light and dark mode** with color palettes and a warning when text is hard to read
- **Right-to-left languages** and Persian or Arabic digits
- **Small pages**: each page loads only the styles and scripts it uses. Apart from the checkout, the theme's scripts do not need jQuery.
- **For search engines**: one main heading per page, breadcrumbs, structured data

## Requirements

| | |
|---|---|
| WordPress | 6.2 or later |
| PHP | 7.4 or later |
| WooCommerce | Optional. Needed for the store templates and shop pages |
| Elementor | Optional, recommended. The free version is enough |
| LoyalAxis ERP | Optional. See the [installation guide](https://la24crm.com/knowledge/install/) |

## Install

1. Download the ZIP file of the theme.
2. In WordPress, open **Appearance → Themes → Add New Theme → Upload Theme** and choose the file.
3. Activate the theme and open **Theme Settings** in the admin menu.

When the LoyalAxis ERP plugin (la24core) is active, the same settings are in its panel under **Settings → Website
Theme Management**, and the admin menu item takes you there.

Use a release package, not the ZIP that GitHub offers under **Code**. That one has another folder name and contains the
development files.

## Choose a website template

![Website templates in the settings](docs/images/settings-templates.webp)

1. Open **Website templates** and select one. The preview shows it on your own site. Nothing changes yet.
2. Choose what to add: colors and fonts, header, footer, blog design, pages, menus, product categories or sample products.
3. Apply it.

Your existing pages and products stay. **Undo** removes what the import created and brings the earlier settings back.
Pages you have edited since then are kept.

| Template | Suitable for |
|---|---|
| General store | Shops with many categories |
| Pet shop | Pet shops and shops with several departments |
| Dog and cat food | Shops for food and other supplies |
| Auto parts | Spare parts and accessories |
| Specialty shop | Small shops with a few selected products |
| Company | Manufacturers, contractors, engineering companies |
| Professional services | Law, accounting and advisory firms |
| Consulting | Consultants, coaches, trainers |
| Clinic | Clinics, dentists, doctors |
| Online courses | Online schools and teachers |
| 3D product launch | Apps, devices, software, new products |
| Creative agency | Design, advertising, film and event agencies |
| Portfolio | Illustrators, photographers, designers, architects |
| Resume | Job seekers, freelancers, researchers |
| One page | Trades, small offices, events, campaigns |

The texts and photos are samples. Replace them before you publish.

More: [Website templates and home page editor](https://la24crm.com/knowledge/website-templates-home-page/)

## Settings

![Color settings with the preview](docs/images/settings-colors.webp)

Changes appear in the preview at once. Visitors see them after **Save**. The buttons above the preview switch between
desktop and phone, and between light and dark mode. The search field looks through all settings.

| Section | What you set there |
|---|---|
| Home page | Add, hide, remove and reorder sections without Elementor |
| Site Identity, Logos | Title, tagline, icon, and separate logos for light and dark mode |
| Colors, Fonts, Layout | Palettes, fonts, sizes, corners, page width |
| Header and menu, Mobile navigation, Footer | Design and content of each |
| Shop and categories | Page layout, product card, columns, filters |
| Product page | Page design, gallery, purchase bar on phones |
| Cart and checkout | Side cart, free shipping progress, checkout steps |
| Search, Blog | Search suggestions, article list and article design |
| SEO, Speed | Structured data, loading options |
| Custom CSS, Custom JavaScript | Your own code. JavaScript is for administrators only |
| App (PWA) | Lets visitors install the website as an app. Needs the [PWA module](https://la24crm.com/knowledge/pwa/) of LoyalAxis ERP |

More: [Colors, dark mode and fonts](https://la24crm.com/knowledge/website-theme-colors-fonts/) and [header, footer and menus](https://la24crm.com/knowledge/website-header-footer-menus/).
The online guides show the settings in the LoyalAxis panel. The screen is the same without the plugin.

## Section library and Elementor

![Section library in the settings](docs/images/settings-library.webp)

**Section library** shows every section of every template. Filter them, open a preview, and add one to a new or an
existing page.

We recommend the free Elementor plugin. With it you can edit the text, pictures and colors of every section on the page
itself. The settings screen installs it with one button. In the editor, open the template library (folder icon) and
choose the tab **LoyalAxis sections**:

![LoyalAxis sections in the Elementor library](docs/images/elementor-library.webp)

Without Elementor, the settings, header, footer, blog, shop and home page sections still work. With Elementor Pro, you can
also edit the header, footer, shop and product pages in its Theme Builder.

More: [Elementor and the LoyalAxis theme](https://la24crm.com/knowledge/website-theme-elementor/)

## WooCommerce

![Shop, product, cart and checkout](docs/images/woocommerce.webp)

- Three shop layouts and three product page designs
- Filters for category, price, attributes, rating, stock and sale, without reloading the page
- Quick add on product cards, also for products with options
- Side cart with a free shipping progress bar
- Checkout in steps

More: [Shop and product page design](https://la24crm.com/knowledge/woocommerce-shop-product-page-design/) and [cart and checkout](https://la24crm.com/knowledge/woocommerce-cart-checkout-installments/).
To process the orders, LoyalAxis ERP has [WooCommerce order management](https://la24crm.com/woocommerce-sales-order-management-automation/)
with printed invoices and payment links.

![Templates on a phone](docs/images/phones.webp)

## Online courses

A product linked to a course in the LMS of LoyalAxis ERP gets a course page, with its chapters, free lessons and
instructor. The LMS also [encrypts course videos](https://la24crm.com/protect-video/), so that only enrolled students can play them.

## Updates

A theme installed from WordPress.org is updated by WordPress.org. The package from GitHub or la24crm.com has the header
`Update URI` and gets its updates from la24crm.com, on the same **Updates** screen of WordPress.

An update replaces the theme folder. Keep your own code in a child theme.

---

# Developer guide

More detailed guides are in [`docs/`](docs/README.md).

## Structure

| Path | Content |
|---|---|
| `inc/` | PHP classes, namespace `LoyalAxisTheme`, loaded by path |
| `inc/Admin/` | Settings page, its AJAX and REST answers, plugin installation |
| `inc/Settings/` | List of settings, saved values, palettes, CSS custom properties |
| `inc/Sections/` | Page sections. Each is also an Elementor widget |
| `inc/Templates/` | Website templates: list, import, undo, section library |
| `inc/Elementor/` | Widgets, Theme Builder locations, tab in the template library |
| `inc/Woo/`, `woocommerce/` | WooCommerce features and template files |
| `website-templates/` | One folder per website template, with its pictures |
| `template-parts/` | Headers, footers, articles |
| `assets/` | Styles, scripts, fonts, pictures |
| `src/settings/` | React source of the settings screen |
| `assets/settings/` | The built settings screen |
| `languages/` | Translations of the PHP texts |
| `tools/` | Release, translation, minification, previews, tests |

## Development setup

You need PHP 7.4+, Composer, Node.js 18+ and a local WordPress. The translation and release commands need PHP 8.1+ on the
command line.

```bash
cd wp-content/themes
git clone https://github.com/k1ahani/LoyalAxisTheme.git loyalaxis
cd loyalaxis
composer build
```

The folder must be named `loyalaxis`.

## Settings screen (React)

`composer build` runs `npm install` and `npm run build`, so no separate npm step is needed.

| Command | Result |
|---|---|
| `composer build` | Installs the packages and builds `settings.js`, `settings.css` and their `.min` copies |
| `npm run dev` | Development build that follows your changes |
| `npm run build` | Both builds, without installing packages |

React and ReactDOM come from WordPress and are not bundled. The entry point is `src/settings/index.js`. The screen draws its
controls from `inc/Settings/Schema.php`, so a new setting usually needs no JavaScript.

With `SCRIPT_DEBUG` on, WordPress loads the readable files instead of the `.min` copies.

## Styles and scripts

The files in `assets/css` and `assets/js` need no build. Edit them directly. `composer release` writes the `.min` copies into
the package, not into the source folder. `inc/Assets.php` decides which page loads which file.

## Composer commands

| Command | Result |
|---|---|
| `composer build` | Builds the settings screen |
| `composer release` | Builds everything and writes the full package and its update manifests |
| `composer release -- version=1.4.0` | The same, with a new version number |
| `composer wporg` | Builds `build/loyalaxis.zip` for WordPress.org |
| `composer check` | Compares the update manifests with the package |
| `composer i18n` | Collects the strings and compiles the translations |
| `composer translate` | Translates new and changed strings with Claude, into a review file |
| `composer translate-manual` | Writes the untranslated strings to a review file, to fill in by hand |
| `composer translate-compile` | Takes over the review files and compiles the translations |
| `composer translate-status` | Counts translated, waiting and new strings; changes nothing |

`composer release` writes to the folder `info/` in the WordPress root, where LoyalAxis keeps the files of its update server.
Most contributors need only `composer build` and `composer wporg`.

There are two packages because WordPress.org does not allow some features in a theme. See
[Editions](docs/standards-and-release.md#editions).

## Translations

The theme has two sets of texts.

**PHP texts** (website, setting labels, templates) are in `languages/`, text domain `loyalaxis`.

1. For a new language, add its WordPress locale, for example `de_DE`, to `tools/i18n-translator/languages.txt`.
2. Run `composer translate`. It needs the [Claude Code](https://claude.com/claude-code) command `claude`, signed in. Without it,
   run `composer translate-manual` and fill in the `translation` columns yourself.
3. Check the translations in `languages/<locale>.po.review.csv`. The file opens in Excel.
4. Run `composer translate-compile`. It moves the translations to the `.po` file, compiles the `.mo` file and deletes the
   review file.

Repeat steps 2 to 4 after you change texts in the code. Only new and changed strings are translated: those with a translation in
the `.po` file or in a review file are skipped. For one language, add `-- --lang=de_DE` to a command.

You can also edit a `.po` file directly, for example with Poedit. Run `composer i18n` afterwards. It adds new strings, compiles
the `.mo` files and leaves review files alone.

More options are in [standards-and-release.md](docs/standards-and-release.md#text-and-translation).

**Settings screen texts** are in `src/settings/locales/<language>.json`. The English text is the key.

1. Copy `en.json` to `de.json` and translate the values. Keep placeholders such as `{{name}}`.
2. Run `composer build`.

English, Persian and Arabic are included. The PHP texts of the Arabic translation are not complete yet:
most of them wait for review in `languages/ar.po.review.csv`.

## Extending the theme

- **A website template**: create `website-templates/<id>/template.php`. It appears in the settings, the previews and the section
  library without other code. See [website-templates.md](docs/website-templates.md).
- **A section with its Elementor widget**: see [sections-and-widgets.md](docs/sections-and-widgets.md).
- **From a plugin or child theme**: filters such as `loyalaxis_template_dirs`, `loyalaxis_sections` and
  `loyalaxis_settings_schema` are listed in [docs/README.md](docs/README.md).

## Tests

```bash
php tools/check-palettes.php                 # contrast of the palettes
php tools/test-settings.php /path/to/wp      # settings outside the theme option
php tools/test-plugins.php /path/to/wp       # Elementor and WooCommerce recommendations
```

Texts and checks for the WordPress.org listing are in [wordpress-org-listing.md](docs/wordpress-org-listing.md).

For the WordPress.org package, also run the [Theme Check](https://wordpress.org/plugins/theme-check/) plugin on the
unpacked `build/loyalaxis.zip`.

## Contributing

Follow the WordPress coding standards: escape output, sanitize input, check a nonce and a capability before writing. Check
your change in light and dark mode, in a left-to-right and a right-to-left language, and at phone width.
[Code rules](docs/standards-and-release.md#code)

## License

GPL version 3 or later, see [LICENSE](LICENSE). Fonts and pictures from other sources are listed with their licenses in
[readme.txt](readme.txt).
