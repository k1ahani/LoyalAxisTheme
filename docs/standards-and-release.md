# Development standards and release

## Code

- PHP 7.4, WordPress coding style, tabs. Every file starts with the `ABSPATH` check.
- Namespace `LoyalAxisTheme`. Functions, options, meta keys and filters begin with `loyalaxis`, CSS
  classes and custom properties with `la-`.
- The theme must work without la24core, WooCommerce and Elementor. Ask la24core through a filter with a
  usable default. Never name one of its classes.
- Escape on output, sanitize on input, check a nonce and a capability before writing.
- Two files in one folder must not differ only in upper and lower case. Windows treats them as one.

## CSS and JavaScript

- Load a style sheet or script only on pages that use it (`inc/Assets.php`). No jQuery in the theme's own
  scripts, except where WooCommerce events need it.
- Logical properties (`margin-inline-start`, `inset-inline-end`) instead of left and right, so
  right-to-left works without a second style sheet.
- Colors from the palette properties only. Check light and dark.
- Keep focus visible, buttons at least 44 px high on touch screens, and `prefers-reduced-motion` respected.

## Text and translation

English in the source, text domain `loyalaxis`. Mark every string and add a `translators:` comment when it
has placeholders.

```
composer i18n                          # collects the strings, updates and compiles languages/*.po
composer translate-status              # counts translated, waiting and new strings; changes nothing
composer translate                     # translates new and changed strings, into a review file
composer translate-manual              # the same review file, with empty translations to fill in
composer translate-compile             # takes over the review files and compiles
```

The translator is in `tools/i18n-translator/`. It needs PHP 8.1 or newer, and `composer translate` also needs
the Claude Code command `claude`, signed in. la24core is not needed.

- `config.php` has the settings, `languages.txt` the locales. To start a language, add its locale there and
  run `composer translate`.
- `terminology/<locale>.json` has the fixed terms. Every translation is asked to use them.
- The review file is `languages/<locale>.po.review.csv`. Its finished rows are not translated again, so
  `composer translate` can run several times before `composer translate-compile`. Empty rows are.
- A changed English text is a new string. The translation of the old text stays at the end of the `.po` file as
  an obsolete entry.
- `composer i18n` and `composer release` do not take over a review file.

Options go after `--`, for example `composer translate -- --lang=ar`:

| Option | Result |
|---|---|
| `--lang=ar,fa_IR` | Only these languages |
| `--max-batches=1` | Stops after one batch of 200 strings; run it again to continue |
| `--auto-approve` | Without review: takes over a waiting review file, translates the rest and compiles |
| `--force` | Translates every string again and replaces a waiting review file |

`php tools/i18n-translator/bin/translate help` lists all commands.

## Before a release

1. Check a page of each kind in light and dark mode, in a right-to-left and a left-to-right language, at
   360, 768 and 1280 px.
2. Order something: add to the cart, change the address, pay with a test gateway.
3. Deactivate la24core, WooCommerce and Elementor in turn and open the home page.
4. `php tools/check-palettes.php`, `php tools/test-settings.php` and `php tools/test-plugins.php`
5. Add the changes to `CHANGELOG.md`.

## Release

```
composer release                     # builds the current version
composer release -- version=1.2.0    # sets a new version first
composer release -- build=0          # keeps the settings screen as it was built last
composer wporg                       # builds build/loyalaxis.zip for WordPress.org
composer check                       # compares the manifests with the package and looks for stray files
```

The release builds the settings screen (`npm install` and `npm run build`), collects and compiles the translations,
writes minified copies, and builds `info/themes/loyalaxis.zip`. It then writes version, date, size and
checksum to the entry `loyalaxis-theme` in `info/update.json` and `info/update_fa_IR.json`. `tools/`,
`docs/` and the Composer files stay out of the package.

la24core reads that entry for the Update page and for automatic updates, downloads the package and refuses
it when the checksum or version differs. The folder `info/` must be uploaded to the update server after a
release.

## Editions

One source, two packages. `Edition::NAME` in `inc/Edition.php` says which one is running; the release script writes it.

| | Full (`composer release`) | WordPress.org (`composer wporg`) |
|---|---|---|
| Published on | GitHub and la24crm.com | WordPress.org |
| Updates | `inc/Updates.php`, header `Update URI` | WordPress.org |
| Settings | Own menu item | Under Appearance |
| Template import | Everything, also pages, menus and products | Colors, header, footer and blog design |
| App (PWA), Custom JavaScript, installments, meta description | Yes | No |
| LoyalAxis ERP banner, child theme, page templates for LoyalAxis ERP | Yes | No |
| React source in the package | No, it is on GitHub | Yes |

WordPress.org reserves functions that create content or belong to a plugin for plugins, so its edition leaves them out.
Put such a feature behind `Edition::full()`, and add files that only it needs to `LEFT_OUT_WPORG` in `tools/release.php`.
A React component that only the full edition has goes into `FULL_ONLY` in `webpack.config.js` too: the script builds the
settings screen again without it.

Both packages may contain only fonts and pictures with a GPL-compatible license. List each of them in `readme.txt` or in the
`CREDITS.md` of its template. Photos may not show children who can be recognized.

Keep `Update URI` in the full edition. Without it WordPress would offer the theme of the same name on WordPress.org as an
update, and the full edition would be replaced by the smaller one.

Before you submit a package: unpack `build/loyalaxis.zip` on a test site and run the Theme Check plugin.

## Pictures of the templates

`npm run previews -- <site> <user> <password> [template ids]` opens every template and section on a test site and writes
`website-templates/<id>/previews/*.webp`. The settings screen and the Elementor library show these pictures. Run it after you
add or redesign a template.

### Source protection

`tools/protect.php` encodes the listed files with ionCube when the encoder is installed, and otherwise with
the encoder la24core's build uses. Code encoded the second way runs only while la24core is active, so list
only files that the settings screen alone needs. Packages are readable by default; `composer release -- protect=1` encodes
the files in `tools/protected-files.txt`. WordPress.org and GitHub packages must stay readable.

The theme is released under the GPL, which entitles whoever receives it to the source code. Keep the source
of encoded files available, or leave them out of the list.

To read an encoded file, use `la24core/tools/build/decrypt-files.php` or the source in this repository.
