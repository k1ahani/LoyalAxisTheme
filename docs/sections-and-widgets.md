# Page sections and Elementor widgets

There are two kinds of widgets, both in the category **LoyalAxis**:

- **Sections** (`inc/Sections/`): full-width parts of a page. The same class draws the section in
  Elementor, on a page without Elementor and in a template preview.
- **Parts** (`inc/Elementor/part-widgets.php`): pieces of headers, footers and Theme Builder templates,
  such as logo, menu, cart or product list.

## Add a section

This works in a child theme's `functions.php` or a plugin.

```php
add_action( 'after_setup_theme', function () {
	/** Opening hours beside each other. */
	class Shop_Hours_Section extends \LoyalAxisTheme\Sections\Section {

		public function id(): string {
			return 'hours';
		}

		public function title(): string {
			return __( 'Opening hours', 'loyalaxis-child' );
		}

		public function icon(): string {
			return 'eicon-clock-o';
		}

		public function fields(): array {
			return array(
				'title' => array( 'text', __( 'Title', 'loyalaxis-child' ), '' ),
				'items' => array( 'repeater', __( 'Days', 'loyalaxis-child' ), array(), array(
					'title' => array( 'text', __( 'Day', 'loyalaxis-child' ) ),
					'text'  => array( 'text', __( 'Hours', 'loyalaxis-child' ) ),
				) ),
				'tint'  => array( 'toggle', __( 'Tinted background', 'loyalaxis-child' ), false ),
			);
		}

		protected function render( array $s ): void {
			$this->open( '', $s );
			$this->head( $s );
			echo '<dl class="shop-hours">';
			foreach ( (array) $s['items'] as $item ) {
				echo '<div><dt>' . esc_html( $item['title'] ?? '' ) . '</dt><dd>' . esc_html( $item['text'] ?? '' ) . '</dd></div>';
			}
			echo '</dl>';
			$this->close();
		}
	}

	add_filter( 'loyalaxis_sections', function ( $classes ) {
		$classes[] = Shop_Hours_Section::class;
		return $classes;
	} );
} );
```

The section can now be used in website templates and on the home page editor. For the Elementor widget,
extend `Section_Widget`. It exists only once Elementor registers widgets, so declare the class inside
the filter:

```php
add_filter( 'loyalaxis_section_widgets', function ( $widgets ) {
	if ( ! class_exists( 'Shop_Hours_Widget' ) ) {
		class Shop_Hours_Widget extends \LoyalAxisTheme\Elementor\Widgets\Section_Widget {
			const SECTION = 'hours';
		}
	}
	$widgets['hours'] = Shop_Hours_Widget::class;
	return $widgets;
} );
```

Controls, starter content and the Style tab come from the base class. In the parent theme the same is
done with a class in `inc/Sections/`, an entry in `Library::all()`, one in `Integration::SECTIONS` and
a line in `section-widgets.php`.

### Fields

`key => array( type, label, default, choices or fields )`

| Type | Value `render()` receives |
|---|---|
| `text`, `textarea`, `url`, `number`, `color` | string or number |
| `toggle` | true or false |
| `image` | address, or `array( id, url )`. Print it with `$this->image()` |
| `icon` | name of an icon in `inc/Icons.php` |
| `select` | key of `choices` |
| `categories` | list of product category ids |
| `repeater` | list of rows |

### Sliders, patterns and reveal

`assets/js/sections.js` adds arrows, dots, dragging with the mouse and autoplay to the rows of the theme.
Without JavaScript they are rows that scroll. Autoplay stops on hover, focus and in a hidden tab, and does
not start with `prefers-reduced-motion`.

Hero slides and banners have a photo shape and a background pattern. The category layout `mosaic` uses
the picture of the category in WooCommerce, then the term meta `_loyalaxis_photo` that a template import
stores, then an icon.

### Rules

- Escape every value when you print it.
- `is_static()` returns true by default, and Elementor may then cache the output. Return false when it
  depends on the visitor or on changing data, such as products.
- Use `$this->first` or `$this->image()`: the image of the first section must not be lazy loaded.
- Use the CSS properties of the palette, so the section works in dark mode. See
  [settings-and-palettes.md](settings-and-palettes.md#colors-in-css).

## Add a part widget

Add a class to `inc/Elementor/part-widgets.php` and list it in `Part::classes()`:

```php
class Phone_Link extends Part {
	const NAME = 'phone';
	const ICON = 'eicon-tel-field';

	public function get_title() {
		return __( 'Phone number', 'loyalaxis' );
	}

	protected function render() {
		Elements::phone();
	}
}
```

`options()` returns Elementor controls for the Content tab. `self::designs( 'header_layout' )` makes a
control from the choices of a setting, so new designs appear in the widget by themselves.

## Theme Builder

`Layout::builder( $location )` prints an Elementor Pro Theme Builder template if one applies, and the
theme's own design otherwise. Every core location is registered: `header`, `footer`, `archive`,
`single`. The panel's **Edit in Elementor** buttons call `Importer::create_builder_template( $type,
$design )`, which saves a template made of the theme's widgets.
