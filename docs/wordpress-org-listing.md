# WordPress.org listing: texts and submission checklist

Everything needed to publish LoyalAxis in the [WordPress.org Theme Directory](https://wordpress.org/themes/). The texts in
code blocks are ready to paste. Rules and the reference listing ([OceanWP](https://wordpress.org/themes/oceanwp/)) were checked
on 31 December 2026.

- [How the listing page is made](#how-the-listing-page-is-made)
- [Fix before you submit](#fix-before-you-submit)
- [What the WordPress.org edition contains](#what-the-wordpressorg-edition-contains)
- [Name, header and short description](#name-header-and-short-description)
- [Tags](#tags)
- [readme.txt](#readmetxt)
- [Screenshot](#screenshot)
- [Feature texts](#feature-texts)
- [LoyalAxis ERP and PWA](#loyalaxis-erp-and-pwa)
- [Promotional texts](#promotional-texts)
- [Links](#links)
- [Submit the theme](#submit-the-theme)

## How the listing page is made

There is no form for the listing. WordPress.org builds the page from the files in the ZIP, so to change the page you upload a
new version of the theme.

| On the page | Comes from | Can you influence it? |
|---|---|---|
| Name | `Theme Name` in `style.css` | Yes. It also sets the address, `wordpress.org/themes/loyalaxis/` |
| Description | `Description` in `style.css`, one paragraph of plain text | Yes. This is the only sales text on the page |
| Picture | `screenshot.png` | Yes, one picture. Themes have no gallery, banner or video |
| Features | `Tags` in `style.css` | Yes, only tags from the official list |
| Theme homepage | `Theme URI` in `style.css` | Yes |
| Preview | WordPress.org, with its own sample content | No. Influencing the preview is forbidden |
| Version, WordPress and PHP versions | Headers in `style.css` | Yes |
| Downloads, ratings, support forum | WordPress.org | Only by answering support questions |

OceanWP follows the same pattern: one paragraph that names the uses, speed, responsive design, right-to-left support, page
builders and WooCommerce, then one screenshot and 22 tags. Its phrases such as "the only theme you will ever need" are not a
model to copy.

`readme.txt` is required and reviewed, but its description, FAQ and installation steps don't appear on the page.

## Fix before you submit

| Point | Why | What to do |
|---|---|---|
| `Theme URI` is `https://la24crm.com/` | The address must be about the theme itself | Use `https://la24crm.com/wordpress-website-theme-builder/`, after that page describes this free theme and offers its download. On 31 December 2026 it had no download link |
| The full package contains the font IRANSans | An author may only distribute themes that are 100% GPL-compatible, also outside WordPress.org. IRANSans is a commercial font | Remove it from the full package, or get written confirmation that its license allows this |
| "Section library" can create a draft page | Creating pages is allowed with the user's consent, but demo imports are not | Keep it to one section per click. Ask themes@wordpress.org if the reviewer objects |
| `website-templates/pet-shop/walk.webp` shows two children | Pictures of children with recognizable features are not permitted | Replace the photo |
| `la24-page.php` and `la24woopanel-page.php` are in the package | They are page templates for LoyalAxis ERP, and a reviewer may ask about them | Leave them out of this edition. LoyalAxis ERP uses its own copy of `la24-page.php` when the theme has none, and its PHP code doesn't mention the other file. Test the plugin once without them |
| `Contributors: loyalaxis` | It must be one existing WordPress.org user name | Check that the account is yours and submit from it |
| The files of the settings screen contain addresses of Google Tag Manager and Microsoft Clarity | They belong to Custom JavaScript, which this edition doesn't offer. Analytics is plugin territory, and code not meant for this version must be removed | Leave that part out when building the WordPress.org package |
| The settings screen has its own design | Admin pages should generally match the WordPress admin | Be ready to explain it. The rules allow React screens and custom styles |
| `Unreleased` in `CHANGELOG.md` | The version in the ZIP must be final | Close the changelog for the version you submit |

## What the WordPress.org edition contains

`composer wporg` builds a smaller edition, because the directory keeps some functions for plugins. Describe only the right
column on WordPress.org.

| Feature | Full edition | WordPress.org |
|---|---|---|
| 15 designs | Yes | Yes |
| Importing a design | Also pages, menus and sample products | Colors, header, footer and blog design |
| 126 sections, 74 Elementor widgets | Yes | Yes |
| Block patterns in the block editor | No | No |
| Color palettes, dark mode, fonts | Yes | Yes |
| WooCommerce shop, product, cart, checkout | Yes | Yes |
| Breadcrumbs | Yes | Yes |
| Structured data, meta description | Yes | No |
| Installable app (PWA) | With LoyalAxis ERP | No |
| Custom JavaScript, installments, child theme | Yes | No |

The theme has "sections", not "patterns". In WordPress, a pattern is a block pattern, so don't use that word and don't use the
tag `block-patterns`.

## Name, header and short description

- **Name:** `LoyalAxis`. The address `wordpress.org/themes/loyalaxis/` was free when checked. Names may not contain "WordPress"
  or "Theme".
- **Slug and text domain:** `loyalaxis`

```text
Theme Name:        LoyalAxis
Theme URI:         https://la24crm.com/wordpress-website-theme-builder/
Author:            LoyalAxis
Author URI:        https://la24crm.com/about-us/
Description:       LoyalAxis is a fast, responsive theme for WooCommerce stores, company websites, online courses, portfolios and landing pages. Choose one of 15 designs and change colors, fonts, header, footer and shop pages beside a live preview. With the free Elementor plugin, you can build pages from 126 ready-made sections and 74 widgets. For WooCommerce there are three shop layouts, three product pages, product filters, a side cart and a checkout in steps. Light and dark mode, full right-to-left support and translation ready. Each page loads only the styles and scripts it uses. Elementor and WooCommerce are optional.
Requires at least: 6.2
Tested up to:      7.2
Requires PHP:      7.4
Version:           1.3.0
License:           GNU General Public License v3 or later
License URI:       https://www.gnu.org/licenses/gpl-3.0.html
Text Domain:       loyalaxis
Domain Path:       /languages
Tags:              e-commerce, blog, portfolio, one-column, two-columns, left-sidebar, right-sidebar, grid-layout, wide-blocks, custom-colors, custom-logo, custom-menu, editor-style, featured-images, rtl-language-support, theme-options, threaded-comments, translation-ready
```

`composer wporg` removes the line `Update URI`. Keep it in the source file.

Short description for `readme.txt`, at most 150 characters:

```text
Responsive theme for WooCommerce stores, companies, courses and portfolios, with 15 designs, dark mode and sections for Elementor.
```

## Tags

The directory has no categories. Subject tags take their place, and a theme may use three.

| Tag | Why it applies |
|---|---|
| `e-commerce`, `blog`, `portfolio` | Subject tags. `education` is an alternative to `blog` if courses are the main audience |
| `one-column`, `two-columns` | Blog and articles without and with a sidebar |
| `left-sidebar`, `right-sidebar` | Setting **Blog → Sidebar**: at the start or at the end |
| `grid-layout` | Setting **Blog → List design → Grid** |
| `wide-blocks` | Wide and full-width blocks have styles |
| `custom-colors`, `theme-options` | Palettes, single colors and the settings screen |
| `custom-logo`, `custom-menu`, `featured-images` | WordPress functions the theme supports |
| `editor-style` | The block editor loads `assets/css/editor.css` |
| `rtl-language-support`, `translation-ready`, `threaded-comments` | Right-to-left layout, translation files, nested comments |

Don't use:

- `accessibility-ready`: starts an extra review with its own requirements. Add it later, after an accessibility test.
- `full-site-editing`, `block-patterns`, `block-styles`, `style-variations`: LoyalAxis is a classic theme.
- `footer-widgets`, `custom-header`, `custom-background`, `post-formats`: not in the theme.

## readme.txt

Replace the part of `readme.txt` above `== Changelog ==` with this text. Keep the changelog, copyright and resources.

```text
=== LoyalAxis ===
Contributors: loyalaxis
Requires at least: 6.2
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.3.0
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Responsive theme for WooCommerce stores, companies, courses and portfolios, with 15 designs, dark mode and sections for Elementor.

== Description ==

LoyalAxis is a theme for online stores, company websites, course websites, portfolios and landing pages. You choose one of 15 designs and adjust it beside a preview of your own website. Visitors see the changes after you save.

The theme works on its own. Elementor and WooCommerce are optional.

= Design =

* 15 designs with matching colors, header and footer
* Six headers, five footers and a bottom menu for phones
* Color palettes, single colors, and a warning when text would be hard to read
* Light and dark mode, chosen by you or by each visitor
* Separate logos for light and dark mode
* Grid or list for the blog, three article designs, optional sidebar

= Elementor =

* 126 ready-made sections in the Elementor template library
* 74 widgets for products, prices, teams, galleries, contact details and more
* Works with the free version of Elementor

= WooCommerce =

* Three shop layouts and three product page designs
* Filters for category, price, attributes, rating, stock and sale
* Quick add on product cards, also for products with options
* Side cart with the amount left until free shipping
* Checkout in steps: address, delivery and payment

= Speed and languages =

* Styles and scripts load only on the pages that use them
* Fonts and pictures are part of the theme and are not loaded from other servers
* Right-to-left layout, and Persian and Arabic digits without changing the stored values
* Translation ready

== Installation ==

1. In your admin panel, go to Appearance > Themes and click Add New Theme.
2. Search for LoyalAxis, click Install and then Activate.
3. Go to Appearance > Theme Settings and open Website templates.
4. Choose a design, check it in the preview and apply it. Your pages and products stay as they are.
5. Add your logo, colors and contact details, and save.
6. Optional: install Elementor to edit the sections visually, and WooCommerce to sell products.

== Frequently Asked Questions ==

= Do I need Elementor? =

No. The settings, the header and footer designs, the blog and the shop work without it. You need Elementor to edit the ready-made sections visually. The free version is enough.

= Do I need WooCommerce? =

Only if you want to sell products. The shop designs need it.

= Does choosing a design change my content? =

No. It changes colors, fonts, header, footer and blog design. You can undo it.

= Does the theme send data anywhere? =

No. Fonts and pictures are part of the theme. WordPress contacts WordPress.org when you install a recommended plugin. A map at checkout appears only if a plugin provides one, and then loads from the service that plugin uses.

= Do I need the LoyalAxis plugin? =

No. LoyalAxis also makes a CRM and ERP plugin, and the theme is compatible with it. Every function described here works without it.

= Where is the source of the settings screen? =

In the folder src/settings. Run `npm install` and `npm run build` in the theme folder to build assets/settings from it.
```

## Screenshot

The package uses `tools/wporg/screenshot.png` (1200 x 900 px): the start of the company design with its header and picture
comparison. It meets the rules:

- at most 1200 x 900 px, in the ratio 4:3
- a real picture of the theme that doesn't look like an advertisement, without the WordPress logo

Don't submit the `screenshot.png` in the main folder. It is 1672 x 941 px, has slogans and feature icons, and shows the logos of
WordPress, Elementor and WooCommerce.

The listing shows only that one picture. Use these on GitHub and on the website:

| File in `docs/images/` | Caption |
|---|---|
| `templates.webp` | 15 designs for stores, companies, courses, portfolios and landing pages |
| `settings-templates.webp` | Choose a design and see it on your own website first |
| `settings-colors.webp` | Change palettes and single colors in light and dark mode |
| `settings-library.webp` | Find a section by its kind and add it to a page |
| `elementor-library.webp` | All sections in the Elementor template library |
| `settings-product.webp` | Three product page designs with a live preview |
| `woocommerce.webp` | Shop, product page, cart and checkout |
| `phones.webp` | The designs on a phone |

## Feature texts

Use these in support answers, on the landing page and in announcements. They are true for the WordPress.org edition.

**Elementor.** Open the template library in Elementor and choose the tab "LoyalAxis sections". Insert one of 126 sections, then
change its text, pictures and colors. The theme also adds 74 widgets. The free version of Elementor is enough.

**WooCommerce.** Choose between three shop layouts and three product pages. Customers filter products without reloading the page,
add them from the list and pay in a checkout with separate steps. Payments run through your WooCommerce gateways.

**Phones and tablets.** Every design adapts to the screen. On phones, visitors get a menu at the bottom of the screen, and a
purchase bar that stays visible on product pages.

**Speed.** Each page loads only the styles and scripts it uses. On a shop page, the theme adds 26 KB of CSS and JavaScript.

**Search engines.** The theme shows breadcrumbs and leaves titles, descriptions and structured data to
your SEO plugin.

**Customization.** Colors, fonts, page width, corners, buttons, header, footer, blog and shop pages have their own settings, and a
search field finds them. Your own CSS has its place too.

### Who it is for

| Audience | Designs |
|---|---|
| Online stores | General store, Pet shop, Dog and cat food, Auto parts, Specialty shop |
| Companies and services | Company, Professional services, Consulting, Clinic |
| Schools and teachers | Online courses |
| Freelancers and creatives | Portfolio, Resume, Creative agency |
| Campaigns and product launches | One page, 3D product launch |

## LoyalAxis ERP and PWA

**On WordPress.org.** Mention the plugin only in the FAQ answer above. The rules that matter:

- A theme may recommend only plugins hosted on WordPress.org. LoyalAxis ERP is not, so the theme must not recommend it in the
  admin. The WordPress.org edition already leaves out the banner.
- Descriptions and readme files must not be used for spam or keyword stuffing. Don't paste the feature links of the GitHub
  README here.
- PWA is not in this edition. Don't mention it in the listing.

**On GitHub and la24crm.com** you can say more:

```text
LoyalAxis works on its own. If you also use the LoyalAxis CRM and ERP plugin, orders, customers, stock and accounting are in the same WordPress installation as your website. With the full edition of the theme and the PWA module of the plugin, visitors can install the website as an app. The plugin is optional and has a free 15-day trial.
```

## Promotional texts

For use outside WordPress.org, once the theme is published.

One line:

```text
LoyalAxis: a free WordPress theme with 15 designs, 126 Elementor sections and a WooCommerce checkout in steps.
```

Announcement:

```text
LoyalAxis is now in the WordPress.org Theme Directory.

Choose one of 15 designs for a store, company, course website or portfolio, and adjust it beside a live preview. It works with the free version of Elementor and with WooCommerce, and needs neither.

It's free and open source. In your WordPress admin, go to Appearance > Themes > Add New Theme and search for LoyalAxis.
```

Highlights for a graphic or a list:

- 15 designs, each with its own colors, header and footer
- 126 sections and 74 widgets for Elementor
- Light and dark mode
- Three shop layouts, three product pages, checkout in steps
- Right-to-left languages included
- Free under the GPL

## Links

| Use | Address |
|---|---|
| Theme page (`Theme URI`) | https://la24crm.com/wordpress-website-theme-builder/ |
| Author (`Author URI`) | https://la24crm.com/about-us/ |
| Source code | https://github.com/k1ahani/LoyalAxisTheme |
| Documentation | https://la24crm.com/knowledge/ |
| LoyalAxis ERP trial, not for the listing | https://la24crm.com/trial/ |
| Support after publication | https://wordpress.org/support/theme/loyalaxis/ |
| Demo | None yet. https://demo.la24crm.com/ shows LoyalAxis ERP, not this theme |

- The GitHub address answered 404 to visitors on 31 December 2026. Make the repository public before you link to it.
- The front end may show one credit link, and only to `Theme URI` or `Author URI`.

## Submit the theme

1. Work through [Fix before you submit](#fix-before-you-submit).
2. Paste the header into `style.css`, but keep `Update URI`. Paste the text into `readme.txt`.
3. Run `composer wporg`. It writes `build/loyalaxis.zip`.
4. Install that ZIP on an empty WordPress with `WP_DEBUG` on. Run the
   [Theme Check](https://wordpress.org/plugins/theme-check/) plugin and import the
   [theme test data](https://github.com/WordPress/theme-test-data).
5. Test with the keyboard only: skip link, menus, search, cart, checkout.
6. Test without plugins, then with Elementor, then with WooCommerce.
7. Sign in to WordPress.org with the account in `Contributors` and upload the ZIP at
   [wordpress.org/themes/upload](https://wordpress.org/themes/upload/).
8. Answer the reviewer in the ticket. Three or more separate problems can close it, and you can submit again after fixing them.
   An author may have only one new theme in review.
9. After approval, upload each update as a ZIP with a higher version number.

The complete rules: [Required](https://make.wordpress.org/themes/handbook/review/required/) and
[Theme Tags](https://make.wordpress.org/themes/handbook/review/required/theme-tags/).
