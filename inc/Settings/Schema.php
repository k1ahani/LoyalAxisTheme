<?php

namespace LoyalAxisTheme\Settings;

use LoyalAxisTheme\Edition;

defined( 'ABSPATH' ) || exit;

/**
 * Every theme setting. The settings screen is drawn from this list, so a new setting only needs
 * an entry here (or on the `loyalaxis_settings_schema` filter) and code that reads it.
 *
 * Field keys:
 *   type     toggle|range|number|color|select|visual|list|image|url|text|textarea|html|css,
 *            rows (a table; see columns), palette and palettes (colors section only),
 *            media (array( id, url ) from the media library), snippets (see Scripts)
 *   target   CSS selector of the page area the setting changes; the preview outlines it
 *   css      custom property to set, applied in the preview without a reload
 *   columns  columns of a rows field: key => type (text|number|select|url|image), label, default
 *   required columns of a rows field; a row in which all of them are empty is dropped. Default: the first column
 *   show_if  array( other field, value ): shown only while the other field has that value
 *   option   WordPress option that holds the value instead of the theme settings, see CoreOptions
 *   cap      the field is left out for users for whom Schema::allows() is false
 *   scheme   light or dark: the preview switches to it while an image field is in use
 */
final class Schema {

	private static $sections;

	private static $fields;

	public static function sections(): array {
		if ( self::$sections === null ) {
			self::$sections = apply_filters( 'loyalaxis_settings_schema', self::build() );
		}

		return self::$sections;
	}

	public static function fields(): array {
		if ( self::$fields === null ) {
			self::$fields = array();
			foreach ( self::sections() as $section ) {
				self::$fields += $section['fields'];
			}
		}

		return self::$fields;
	}

	public static function defaults(): array {
		return array_map( static function ( $field ) {
			return $field['default'];
		}, self::fields() );
	}

	public static function css_vars(): array {
		$vars = array();
		foreach ( self::fields() as $key => $field ) {
			if ( ! empty( $field['css'] ) ) {
				$vars[ $key ] = array(
					'name'     => $field['css'],
					'unit'     => $field['unit'] ?? '',
				);
			}
		}

		return $vars;
	}

	/** Whether the current user may see and change a field. */
	public static function allows( array $field ): bool {
		return empty( $field['cap'] ) || ( $field['cap'] === 'code' ? Scripts::can_edit() : current_user_can( $field['cap'] ) );
	}

	/** Lists instead of maps: JSON objects do not keep the order of numeric keys. */
	public static function for_client(): array {
		$sections = array();
		foreach ( self::sections() as $id => $section ) {
			$fields = array();
			foreach ( array_filter( $section['fields'], array( __CLASS__, 'allows' ) ) as $key => $field ) {
				if ( isset( $field['choices'] ) ) {
					$field['choices'] = self::choice_list( $field['choices'] );
				}
				if ( isset( $field['columns'] ) ) {
					$columns = array();
					foreach ( $field['columns'] as $name => $column ) {
						if ( isset( $column['choices'] ) ) {
							// A callback, because the list is not known until plugins have loaded.
							$column['choices'] = self::choice_list( is_callable( $column['choices'] ) ? $column['choices']() : $column['choices'] );
						}
						$columns[] = array( 'key' => $name ) + $column;
					}
					$field['columns'] = $columns;
				}
				$fields[] = array( 'key' => $key ) + $field;
			}
			if ( ! $fields ) {
				continue;
			}
			$sections[] = array( 'id' => $id, 'fields' => $fields ) + $section;
		}

		return $sections;
	}

	private static function choice_list( array $choices ): array {
		$list = array();
		foreach ( $choices as $value => $label ) {
			$list[] = array( 'value' => (string) $value, 'label' => $label );
		}

		return $list;
	}

	private static function color_fields(): array {
		$fields = array(
			'scheme_default'  => array( 'type' => 'visual', 'label' => __( 'Appearance', 'loyalaxis' ), 'default' => 'light', 'choices' => array( 'light' => __( 'Light', 'loyalaxis' ), 'dark' => __( 'Dark', 'loyalaxis' ), 'system' => __( 'Same as the device', 'loyalaxis' ) ) ),
			'scheme_toggle'   => array( 'type' => 'toggle', 'label' => __( 'Let visitors switch between light and dark', 'loyalaxis' ), 'default' => true, 'target' => '.la-scheme', 'desc' => __( 'Adds a button to the header and remembers the choice on that device.', 'loyalaxis' ) ),
			'palette_light'   => array( 'type' => 'palette', 'label' => __( 'Light palette', 'loyalaxis' ), 'default' => Palettes::FALLBACK, 'scheme' => 'light' ),
			'palette_dark'    => array( 'type' => 'palette', 'label' => __( 'Dark palette', 'loyalaxis' ), 'default' => Palettes::FALLBACK, 'scheme' => 'dark' ),
			'palettes_custom' => array( 'type' => 'palettes', 'label' => __( 'Your palettes', 'loyalaxis' ), 'default' => array() ),
		);
		foreach ( Palettes::SCHEMES as $scheme => $prefix ) {
			foreach ( Palettes::labels() as $token => $label ) {
				$fields[ $prefix . $token ] = array( 'type' => 'color', 'label' => $label, 'default' => '', 'scheme' => $scheme, 'token' => $token );
			}
		}

		return $fields;
	}

	private static function build(): array {
		$woo      = class_exists( 'WooCommerce' );
		$sections = array(
			'site'        => array(
				'title'  => __( 'Site Identity', 'loyalaxis' ),
				'icon'   => 'globe',
				'fields' => array(
					'site_title'   => array( 'type' => 'text', 'label' => __( 'Site title', 'loyalaxis' ), 'default' => '', 'option' => 'blogname', 'target' => '.la-logo-text', 'desc' => __( 'Shown in browser tabs and search results, and in place of a missing logo.', 'loyalaxis' ) ),
					'site_tagline' => array( 'type' => 'text', 'label' => __( 'Short description (tagline)', 'loyalaxis' ), 'default' => '', 'option' => 'blogdescription', 'target' => '.la-tagline', 'desc' => __( 'What the website is about, in a few words. Search engines may show it below the title.', 'loyalaxis' ) ),
					'site_icon'    => array( 'type' => 'media', 'label' => __( 'Site icon (favicon)', 'loyalaxis' ), 'default' => array( 'id' => 0, 'url' => '' ), 'option' => 'site_icon', 'desc' => __( 'Use a square image of at least 512 × 512 pixels. Other shapes are cropped around the middle.', 'loyalaxis' ) ),
				),
			),
			'identity'    => array(
				'title'  => __( 'Logos', 'loyalaxis' ),
				'icon'   => 'image',
				'fields' => array(
					'logo'        => array( 'type' => 'image', 'label' => __( 'Header logo, light mode', 'loyalaxis' ), 'default' => '', 'scheme' => 'light', 'target' => '.la-header .la-logo', 'desc' => __( 'Without a logo, the site title is shown.', 'loyalaxis' ) ),
					'logo_dark'   => array( 'type' => 'image', 'label' => __( 'Header logo, dark mode', 'loyalaxis' ), 'default' => '', 'scheme' => 'dark', 'target' => '.la-header .la-logo', 'desc' => __( 'Empty: the logo for light mode is used in dark mode too.', 'loyalaxis' ) ),
					'logo_width'  => array( 'type' => 'range', 'label' => __( 'Logo width', 'loyalaxis' ), 'default' => 140, 'min' => 40, 'max' => 320, 'unit' => 'px', 'css' => '--la-logo-w', 'target' => '.la-logo' ),
					'logo_footer' => array( 'type' => 'image', 'label' => __( 'Footer logo, light mode', 'loyalaxis' ), 'default' => '', 'scheme' => 'light', 'target' => '.la-footer .la-logo', 'desc' => __( 'Many palettes have a dark footer in light mode as well. Empty: the header logos are used.', 'loyalaxis' ) ),
					'logo_footer_dark' => array( 'type' => 'image', 'label' => __( 'Footer logo, dark mode', 'loyalaxis' ), 'default' => '', 'scheme' => 'dark', 'target' => '.la-footer .la-logo', 'desc' => __( 'Empty: the footer logo for light mode is used in dark mode too.', 'loyalaxis' ) ),
				),
			),
			'colors'      => array(
				'title'  => __( 'Colors', 'loyalaxis' ),
				'icon'   => 'palette',
				'fields' => self::color_fields(),
			),
			'typography'  => array(
				'title'  => __( 'Fonts', 'loyalaxis' ),
				'icon'   => 'type',
				'fields' => array(
					'font_fa'         => array( 'type' => 'visual', 'label' => __( 'Persian and Arabic font', 'loyalaxis' ), 'default' => 'vazirmatn', 'choices' => array( 'vazirmatn' => __( 'Vazirmatn', 'loyalaxis' ), 'system' => __( 'Device font', 'loyalaxis' ) ), 'desc' => __( 'Used while the site language is Persian or Arabic.', 'loyalaxis' ) ),
					'font_latin'      => array( 'type' => 'select', 'label' => __( 'Font for other languages', 'loyalaxis' ), 'default' => 'system', 'choices' => array( 'system' => __( 'Device font (no download)', 'loyalaxis' ), 'archivo' => __( 'Archivo', 'loyalaxis' ), 'serif' => __( 'Serif (no download)', 'loyalaxis' ), 'vazirmatn' => __( 'Vazirmatn', 'loyalaxis' ), 'custom' => __( 'Your own font file', 'loyalaxis' ) ) ),
					'font_custom_url' => array( 'type' => 'url', 'label' => __( 'Font file address (WOFF2)', 'loyalaxis' ), 'default' => '', 'show_if' => array( 'font_latin', 'custom' ) ),
					'digits'          => array( 'type' => 'select', 'label' => __( 'Digits on Persian and Arabic pages', 'loyalaxis' ), 'default' => 'local', 'choices' => array( 'local' => __( 'Persian or Arabic, by language', 'loyalaxis' ), 'latin' => __( 'Latin (0-9)', 'loyalaxis' ) ), 'desc' => __( 'Changes how prices, quantities and other numbers look. The stored values stay the same.', 'loyalaxis' ) ),
					'font_size'       => array( 'type' => 'range', 'label' => __( 'Text size', 'loyalaxis' ), 'default' => 16, 'min' => 14, 'max' => 20, 'unit' => 'px', 'css' => '--la-size' ),
					'heading_weight'  => array( 'type' => 'range', 'label' => __( 'Heading weight', 'loyalaxis' ), 'default' => 700, 'min' => 400, 'max' => 900, 'step' => 100, 'css' => '--la-h-weight', 'target' => 'h1, h2, h3' ),
				),
			),
			'layout'      => array(
				'title'  => __( 'Layout', 'loyalaxis' ),
				'icon'   => 'layout',
				'fields' => array(
					'container' => array( 'type' => 'range', 'label' => __( 'Content width', 'loyalaxis' ), 'default' => 1240, 'min' => 960, 'max' => 1600, 'step' => 20, 'unit' => 'px', 'css' => '--la-container' ),
					'radius'    => array( 'type' => 'range', 'label' => __( 'Corner rounding', 'loyalaxis' ), 'default' => 12, 'min' => 0, 'max' => 28, 'unit' => 'px', 'css' => '--la-radius', 'target' => '.la-card, .la-btn' ),
					'btn_shape' => array( 'type' => 'visual', 'label' => __( 'Button shape', 'loyalaxis' ), 'default' => 'rounded', 'choices' => array( 'square' => __( 'Square', 'loyalaxis' ), 'rounded' => __( 'Rounded', 'loyalaxis' ), 'pill' => __( 'Pill', 'loyalaxis' ) ), 'target' => '.la-btn, .button' ),
				),
			),
			'header'      => array(
				'title'  => __( 'Header and menu', 'loyalaxis' ),
				'icon'   => 'header',
				'fields' => array(
					'header_layout'   => array( 'type' => 'visual', 'label' => __( 'Header design', 'loyalaxis' ), 'default' => 'standard', 'target' => '.la-header', 'choices' => array( 'standard' => __( 'Standard', 'loyalaxis' ), 'floating' => __( 'Floating bar', 'loyalaxis' ), 'market' => __( 'Store with large search', 'loyalaxis' ), 'centered' => __( 'Centered logo', 'loyalaxis' ), 'stacked' => __( 'Contact bar on top', 'loyalaxis' ), 'minimal' => __( 'Minimal', 'loyalaxis' ) ) ),
					'header_sticky'   => array( 'type' => 'toggle', 'label' => __( 'Keep the header visible while scrolling', 'loyalaxis' ), 'default' => true, 'target' => '.la-header' ),
					'header_search'   => array( 'type' => 'toggle', 'label' => __( 'Search', 'loyalaxis' ), 'default' => true, 'target' => '.la-header .la-search, .la-header [data-la-open="la-search-dialog"]' ),
					'header_account'  => array( 'type' => 'toggle', 'label' => __( 'Account link', 'loyalaxis' ), 'default' => true, 'target' => '.la-header .la-account' ),
					'header_account_menu' => array( 'type' => 'toggle', 'label' => __( 'Open a menu with login from the account link', 'loyalaxis' ), 'default' => $woo, 'target' => '.la-header .la-account', 'show_if' => array( 'header_account', true ), 'desc' => __( 'Guests can log in there with the methods that are on in the LoyalAxis login settings.', 'loyalaxis' ) ),
					'header_cart'     => array( 'type' => 'toggle', 'label' => __( 'Cart', 'loyalaxis' ), 'default' => true, 'target' => '.la-header .la-cart' ),
					'header_cta_text' => array( 'type' => 'text', 'label' => __( 'Button text', 'loyalaxis' ), 'default' => '', 'target' => '.la-header .la-cta', 'desc' => __( 'For example "Book an appointment". Leave empty for no button.', 'loyalaxis' ) ),
					'header_cta_url'  => array( 'type' => 'url', 'label' => __( 'Button link', 'loyalaxis' ), 'default' => '', 'target' => '.la-header .la-cta' ),
					'header_phone'    => array( 'type' => 'text', 'label' => __( 'Phone number', 'loyalaxis' ), 'default' => '', 'target' => '.la-header .la-phone' ),
					'topbar_text'     => array( 'type' => 'text', 'label' => __( 'Announcement above the header', 'loyalaxis' ), 'default' => '', 'target' => '.la-announce', 'desc' => __( 'Leave empty to hide the bar.', 'loyalaxis' ) ),
				),
			),
			'mobile'      => array(
				'title'  => __( 'Mobile navigation', 'loyalaxis' ),
				'icon'   => 'smartphone',
				'device' => 'mobile',
				'fields' => array(
					'mobile_nav'       => array( 'type' => 'toggle', 'label' => __( 'Navigation bar at the bottom of the screen', 'loyalaxis' ), 'default' => true, 'target' => '.la-bottom-nav' ),
					'mobile_nav_items' => array( 'type' => 'list', 'label' => __( 'Bar items', 'loyalaxis' ), 'default' => $woo ? array( 'home', 'categories', 'cart', 'orders', 'account' ) : array( 'home', 'menu', 'search', 'phone' ), 'choices' => array( 'home' => __( 'Home', 'loyalaxis' ), 'categories' => __( 'Categories', 'loyalaxis' ), 'search' => __( 'Search', 'loyalaxis' ), 'cart' => __( 'Cart', 'loyalaxis' ), 'orders' => __( 'Orders', 'loyalaxis' ), 'account' => __( 'Account', 'loyalaxis' ), 'menu' => __( 'Menu', 'loyalaxis' ), 'phone' => __( 'Call', 'loyalaxis' ) ), 'max_items' => 5, 'target' => '.la-bottom-nav', 'show_if' => array( 'mobile_nav', true ) ),
					'mobile_search'    => array( 'type' => 'toggle', 'label' => __( 'Search box under the mobile header', 'loyalaxis' ), 'default' => $woo, 'target' => '.la-mobile-search' ),
				),
			),
			'slogan'      => array(
				'title'  => __( 'Slogan above the footer', 'loyalaxis' ),
				'icon'   => 'type',
				'fields' => array(
					'slogan_text'      => array( 'type' => 'textarea', 'label' => __( 'Slogan', 'loyalaxis' ), 'default' => '', 'target' => '.la-slogan', 'desc' => __( 'Shown above the footer on every page. Without a text, nothing is shown.', 'loyalaxis' ) ),
					'slogan_align'     => array( 'type' => 'select', 'label' => __( 'Alignment', 'loyalaxis' ), 'default' => 'center', 'choices' => array( 'left' => __( 'Left', 'loyalaxis' ), 'center' => __( 'Center', 'loyalaxis' ), 'right' => __( 'Right', 'loyalaxis' ) ), 'target' => '.la-slogan' ),
					'slogan_font'      => array( 'type' => 'select', 'label' => __( 'Font', 'loyalaxis' ), 'default' => 'theme', 'choices' => array( 'theme' => __( 'Same as the website', 'loyalaxis' ), 'archivo' => __( 'Archivo', 'loyalaxis' ), 'serif' => __( 'Serif', 'loyalaxis' ) ), 'target' => '.la-slogan', 'desc' => __( 'Persian and Arabic letters always use the font of the website.', 'loyalaxis' ) ),
					'slogan_size'      => array( 'type' => 'range', 'label' => __( 'Text size on wide screens', 'loyalaxis' ), 'default' => 52, 'min' => 20, 'max' => 110, 'unit' => 'px', 'css' => '--la-slogan-size', 'target' => '.la-slogan' ),
					'slogan_weight'    => array( 'type' => 'range', 'label' => __( 'Text weight', 'loyalaxis' ), 'default' => 800, 'min' => 300, 'max' => 900, 'step' => 100, 'css' => '--la-slogan-weight', 'target' => '.la-slogan' ),
					'slogan_italic'    => array( 'type' => 'toggle', 'label' => __( 'Italic', 'loyalaxis' ), 'default' => false, 'target' => '.la-slogan' ),
					'slogan_color'     => array( 'type' => 'select', 'label' => __( 'Text color', 'loyalaxis' ), 'default' => 'text', 'choices' => array( 'text' => __( 'Text color of the palette', 'loyalaxis' ), 'primary' => __( 'Main color', 'loyalaxis' ), 'gradient' => __( 'Gradient of the main and second color', 'loyalaxis' ) ), 'target' => '.la-slogan' ),
					'slogan_line'      => array( 'type' => 'toggle', 'label' => __( 'Underline', 'loyalaxis' ), 'default' => true, 'target' => '.la-slogan' ),
					'slogan_mark'      => array( 'type' => 'text', 'label' => __( 'Underlined words', 'loyalaxis' ), 'default' => '', 'show_if' => array( 'slogan_line', true ), 'target' => '.la-slogan', 'desc' => __( 'A part of the slogan, exactly as written above. Empty: the whole slogan.', 'loyalaxis' ) ),
					'slogan_line_style' => array( 'type' => 'select', 'label' => __( 'Underline style', 'loyalaxis' ), 'default' => 'solid', 'choices' => array( 'solid' => __( 'Line', 'loyalaxis' ), 'marker' => __( 'Marker', 'loyalaxis' ), 'wavy' => __( 'Wave', 'loyalaxis' ), 'double' => __( 'Double line', 'loyalaxis' ), 'dashed' => __( 'Dashes', 'loyalaxis' ), 'dotted' => __( 'Dots', 'loyalaxis' ) ), 'show_if' => array( 'slogan_line', true ), 'target' => '.la-slogan' ),
					'slogan_line_color' => array( 'type' => 'select', 'label' => __( 'Underline color', 'loyalaxis' ), 'default' => 'accent', 'choices' => array( 'accent' => __( 'Accent color', 'loyalaxis' ), 'primary' => __( 'Main color', 'loyalaxis' ), 'text' => __( 'Text color of the palette', 'loyalaxis' ) ), 'show_if' => array( 'slogan_line', true ), 'target' => '.la-slogan' ),
					'slogan_line_size' => array( 'type' => 'range', 'label' => __( 'Underline thickness', 'loyalaxis' ), 'default' => 6, 'min' => 1, 'max' => 24, 'unit' => 'px', 'css' => '--la-slogan-line', 'show_if' => array( 'slogan_line', true ), 'target' => '.la-slogan' ),
					'slogan_line_gap'  => array( 'type' => 'range', 'label' => __( 'Space between text and underline', 'loyalaxis' ), 'default' => 8, 'min' => 0, 'max' => 30, 'unit' => 'px', 'css' => '--la-slogan-gap', 'show_if' => array( 'slogan_line', true ), 'target' => '.la-slogan' ),
				),
			),
			'footer'      => array(
				'title'  => __( 'Footer', 'loyalaxis' ),
				'icon'   => 'footer',
				'fields' => array(
					'footer_layout'    => array( 'type' => 'visual', 'label' => __( 'Footer design', 'loyalaxis' ), 'default' => 'columns', 'target' => '.la-footer', 'choices' => array( 'columns' => __( 'Columns', 'loyalaxis' ), 'statement' => __( 'Large closing line', 'loyalaxis' ), 'store' => __( 'Store with trust badges', 'loyalaxis' ), 'centered' => __( 'Centered', 'loyalaxis' ), 'simple' => __( 'One line', 'loyalaxis' ) ) ),
					'footer_about'     => array( 'type' => 'textarea', 'label' => __( 'About text', 'loyalaxis' ), 'default' => '', 'target' => '.la-footer-about' ),
					'footer_about_align' => array( 'type' => 'select', 'label' => __( 'Alignment of the about text', 'loyalaxis' ), 'default' => '', 'choices' => array( '' => __( 'As in the footer design', 'loyalaxis' ), 'start' => __( 'Start of the line', 'loyalaxis' ), 'center' => __( 'Center', 'loyalaxis' ), 'justify' => __( 'Justified', 'loyalaxis' ) ), 'target' => '.la-footer-about' ),
					'footer_address'   => array( 'type' => 'textarea', 'label' => __( 'Address', 'loyalaxis' ), 'default' => '', 'target' => '.la-footer-contact' ),
					'footer_phone'     => array( 'type' => 'text', 'label' => __( 'Phone number', 'loyalaxis' ), 'default' => '', 'target' => '.la-footer-contact' ),
					'footer_email'     => array( 'type' => 'text', 'label' => __( 'Email', 'loyalaxis' ), 'default' => '', 'target' => '.la-footer-contact' ),
					'social_instagram' => array( 'type' => 'url', 'label' => __( 'Instagram', 'loyalaxis' ), 'default' => '', 'target' => '.la-social' ),
					'social_telegram'  => array( 'type' => 'url', 'label' => __( 'Telegram', 'loyalaxis' ), 'default' => '', 'target' => '.la-social' ),
					'social_whatsapp'  => array( 'type' => 'url', 'label' => __( 'WhatsApp', 'loyalaxis' ), 'default' => '', 'target' => '.la-social' ),
					'social_linkedin'  => array( 'type' => 'url', 'label' => __( 'LinkedIn', 'loyalaxis' ), 'default' => '', 'target' => '.la-social' ),
					'social_x'         => array( 'type' => 'url', 'label' => __( 'X', 'loyalaxis' ), 'default' => '', 'target' => '.la-social' ),
					'footer_badges'    => array( 'type' => 'html', 'label' => __( 'Trust badges (HTML)', 'loyalaxis' ), 'default' => '', 'target' => '.la-badges', 'desc' => __( 'Paste the image and link code of your trust seals.', 'loyalaxis' ) ),
					'footer_seals'     => array( 'type' => 'rows', 'label' => __( 'Trust badge images', 'loyalaxis' ), 'default' => array(), 'max_items' => 8, 'target' => '.la-badges', 'columns' => array( 'image' => array( 'type' => 'image', 'label' => __( 'Image', 'loyalaxis' ), 'default' => '' ), 'name' => array( 'type' => 'text', 'label' => __( 'Name', 'loyalaxis' ), 'default' => '' ), 'url' => array( 'type' => 'url', 'label' => __( 'Link', 'loyalaxis' ), 'default' => '' ) ) ),
					'footer_newsletter_title' => array( 'type' => 'text', 'label' => __( 'Newsletter title', 'loyalaxis' ), 'default' => '', 'target' => '.la-newsletter' ),
					'footer_newsletter' => array( 'type' => 'html', 'label' => __( 'Newsletter form (shortcode)', 'loyalaxis' ), 'default' => '', 'target' => '.la-newsletter', 'desc' => __( 'Shortcode of the form from your newsletter or form plugin. The theme does not store email addresses itself.', 'loyalaxis' ) ),
					'footer_copyright' => array( 'type' => 'text', 'label' => __( 'Copyright line', 'loyalaxis' ), 'default' => '', 'target' => '.la-copyright', 'desc' => __( 'Empty: the year and the site title.', 'loyalaxis' ) ),
				),
			),
			'search'      => array(
				'title'  => __( 'Search', 'loyalaxis' ),
				'icon'   => 'search',
				'fields' => array(
					'search_live'   => array( 'type' => 'toggle', 'label' => __( 'Show results while typing', 'loyalaxis' ), 'default' => true, 'target' => '.la-search' ),
					'search_sku'    => array( 'type' => 'toggle', 'label' => __( 'Also search product codes, variations and attributes', 'loyalaxis' ), 'default' => true, 'desc' => __( 'A search for "red" also finds products that have a red variation.', 'loyalaxis' ) ),
					'search_scope'  => array( 'type' => 'select', 'label' => __( 'Search in', 'loyalaxis' ), 'default' => $woo ? 'product' : 'any', 'choices' => array( 'product' => __( 'Products', 'loyalaxis' ), 'any' => __( 'The whole site', 'loyalaxis' ) ) ),
				),
			),
			'blog'        => array(
				'title'  => __( 'Blog', 'loyalaxis' ),
				'icon'   => 'file-text',
				'page'   => 'blog',
				'fields' => array(
					'blog_layout'  => array( 'type' => 'visual', 'label' => __( 'List design', 'loyalaxis' ), 'default' => 'grid', 'choices' => array( 'grid' => __( 'Grid', 'loyalaxis' ), 'list' => __( 'List', 'loyalaxis' ) ), 'target' => '.la-posts' ),
					'blog_columns' => array( 'type' => 'range', 'label' => __( 'Columns of the grid', 'loyalaxis' ), 'default' => 3, 'min' => 1, 'max' => 4, 'css' => '--la-post-cols', 'show_if' => array( 'blog_layout', 'grid' ), 'target' => '.la-posts', 'desc' => __( 'The most columns on a wide screen. Tablets and phones show fewer.', 'loyalaxis' ) ),
					'blog_featured' => array( 'type' => 'toggle', 'label' => __( 'Show the first article large', 'loyalaxis' ), 'default' => true, 'show_if' => array( 'blog_layout', 'grid' ), 'target' => '.la-post' ),
					'blog_per_page' => array( 'type' => 'range', 'label' => __( 'Articles per page', 'loyalaxis' ), 'default' => 10, 'min' => 1, 'max' => 60, 'option' => 'posts_per_page', 'target' => '.la-posts', 'desc' => __( 'Also changes the number of blog posts in the WordPress settings under Reading.', 'loyalaxis' ) ),
					'blog_card'    => array( 'type' => 'list', 'fixed' => true, 'label' => __( 'Shown in article cards', 'loyalaxis' ), 'default' => array( 'image', 'categories', 'title', 'excerpt', 'date', 'author', 'more' ), 'choices' => array( 'image' => __( 'Featured image', 'loyalaxis' ), 'categories' => __( 'Categories', 'loyalaxis' ), 'title' => __( 'Title', 'loyalaxis' ), 'excerpt' => __( 'Short description', 'loyalaxis' ), 'date' => __( 'Date', 'loyalaxis' ), 'author' => __( 'Author name', 'loyalaxis' ), 'comments' => __( 'Number of comments', 'loyalaxis' ), 'more' => __( 'Read more', 'loyalaxis' ) ), 'target' => '.la-post' ),
					'blog_excerpt' => array( 'type' => 'range', 'label' => __( 'Words in the short description', 'loyalaxis' ), 'default' => 22, 'min' => 8, 'max' => 60, 'target' => '.la-post-text' ),
					'blog_more'    => array( 'type' => 'select', 'label' => __( '“Read more” looks like', 'loyalaxis' ), 'default' => 'link', 'choices' => array( 'link' => __( 'A link with an arrow', 'loyalaxis' ), 'button' => __( 'A button', 'loyalaxis' ) ), 'target' => '.la-post-more' ),
					'post_layout'  => array( 'type' => 'visual', 'label' => __( 'Article design', 'loyalaxis' ), 'default' => 'classic', 'choices' => array( 'classic' => __( 'Title above the image', 'loyalaxis' ), 'cover' => __( 'Title on the image', 'loyalaxis' ), 'sidebar' => __( 'With sidebar', 'loyalaxis' ) ), 'target' => '.la-article' ),
					'blog_sidebar' => array( 'type' => 'visual', 'label' => __( 'Sidebar', 'loyalaxis' ), 'default' => 'none', 'choices' => array( 'none' => __( 'No sidebar', 'loyalaxis' ), 'start' => __( 'At the start', 'loyalaxis' ), 'end' => __( 'At the end', 'loyalaxis' ) ), 'target' => '.la-sidebar' ),
					'blog_author'  => array( 'type' => 'toggle', 'label' => __( 'Author name on the article page', 'loyalaxis' ), 'default' => true, 'target' => '.la-meta' ),
					'blog_related' => array( 'type' => 'toggle', 'label' => __( 'Related articles', 'loyalaxis' ), 'default' => true, 'target' => '.la-related' ),
				),
			),
			'seo'         => array(
				'title'  => Edition::full() ? __( 'SEO', 'loyalaxis' ) : __( 'Breadcrumbs', 'loyalaxis' ),
				'icon'   => 'trending-up',
				'fields' => array(
					'seo_breadcrumbs' => array( 'type' => 'toggle', 'label' => __( 'Breadcrumbs', 'loyalaxis' ), 'default' => true, 'target' => '.la-breadcrumb' ),
					'seo_schema'      => array( 'type' => 'toggle', 'label' => __( 'Structured data for search engines', 'loyalaxis' ), 'default' => true, 'desc' => __( 'Switches itself off while an SEO plugin provides this data.', 'loyalaxis' ) ),
				),
			),
			'performance' => array(
				'title'  => __( 'Speed', 'loyalaxis' ),
				'icon'   => 'zap',
				'fields' => array(
					'perf_preload'   => array( 'type' => 'toggle', 'label' => __( 'Load the main font first', 'loyalaxis' ), 'default' => true ),
					'perf_emoji'     => array( 'type' => 'toggle', 'label' => __( 'Remove the WordPress emoji script', 'loyalaxis' ), 'default' => true ),
					'perf_block_css' => array( 'type' => 'toggle', 'label' => __( 'Load block editor styles only on pages with blocks', 'loyalaxis' ), 'default' => true ),
					'perf_woo'       => array( 'type' => 'toggle', 'label' => __( 'Load WooCommerce scripts only where they are used', 'loyalaxis' ), 'default' => true, 'desc' => __( 'Turn this off if a plugin that extends the product list stops working.', 'loyalaxis' ) ),
				),
			),
			'advanced'    => array(
				'title'  => __( 'Custom CSS', 'loyalaxis' ),
				'icon'   => 'code',
				'fields' => array(
					'custom_css' => array( 'type' => 'css', 'label' => __( 'CSS', 'loyalaxis' ), 'default' => '' ),
				),
			),
		);
		if ( Edition::full() ) {
			$sections = array_merge( $sections, self::site_sections() );
		} else {
			unset( $sections['seo']['fields']['seo_schema'] );
		}

		if ( $woo ) {
			$at       = array_search( 'search', array_keys( $sections ), true );
			$sections = array_slice( $sections, 0, $at, true ) + self::shop_sections() + array_slice( $sections, $at, null, true );
		}

		return $sections;
	}

	/** Features that belong to a plugin by the rules of the WordPress.org directory. */
	private static function site_sections(): array {
		return array(
			'pwa'         => array(
				'title'  => __( 'App (PWA)', 'loyalaxis' ),
				'icon'   => 'download',
				'fields' => array(
					'pwa_enabled' => array( 'type' => 'toggle', 'label' => __( 'Let visitors install the website as an app', 'loyalaxis' ), 'default' => false, 'desc' => __( 'Needs the LoyalAxis PWA module. The app name and icons are set in that module.', 'loyalaxis' ) ),
					'pwa_banner'  => array( 'type' => 'toggle', 'label' => __( 'Show the install banner', 'loyalaxis' ), 'default' => true, 'show_if' => array( 'pwa_enabled', true ) ),
				),
			),
			'scripts'     => array(
				'title'  => __( 'Custom JavaScript', 'loyalaxis' ),
				'icon'   => 'braces',
				'fields' => array(
					'js_snippets' => array( 'type' => 'snippets', 'label' => __( 'Scripts', 'loyalaxis' ), 'default' => array(), 'option' => Scripts::OPTION, 'cap' => 'code', 'places' => Scripts::places(), 'pages' => Scripts::pages(), 'max_items' => Scripts::MAX, 'desc' => __( 'Paste the code as the service gives it, with or without script tags. It runs on the website, not in the preview or in the management panel.', 'loyalaxis' ) ),
				),
			),
		);
	}

	private static function shop_sections(): array {
		$sections = array(
			'shop'     => array(
				'title'  => __( 'Shop and categories', 'loyalaxis' ),
				'icon'   => 'grid',
				'page'   => 'shop',
				'fields' => array(
					'shop_layout'      => array( 'type' => 'visual', 'label' => __( 'Page design', 'loyalaxis' ), 'default' => 'start', 'target' => '.la-shop', 'choices' => array( 'start' => __( 'Filters at the start', 'loyalaxis' ), 'end' => __( 'Filters at the end', 'loyalaxis' ), 'drawer' => __( 'Filters in a drawer', 'loyalaxis' ) ) ),
					'card_style'       => array( 'type' => 'visual', 'label' => __( 'Product card', 'loyalaxis' ), 'default' => 'market', 'target' => '.la-card', 'choices' => array( 'market' => __( 'Compact with add button', 'loyalaxis' ), 'classic' => __( 'Framed with full button', 'loyalaxis' ), 'plain' => __( 'Large image, no frame', 'loyalaxis' ) ) ),
					'shop_columns'     => array( 'type' => 'range', 'label' => __( 'Columns on desktop', 'loyalaxis' ), 'default' => 4, 'min' => 2, 'max' => 6, 'css' => '--la-cols', 'target' => 'ul.products' ),
					'shop_columns_m'   => array( 'type' => 'range', 'label' => __( 'Columns on mobile', 'loyalaxis' ), 'default' => 2, 'min' => 1, 'max' => 3, 'css' => '--la-cols-m', 'target' => 'ul.products' ),
					'shop_per_page'    => array( 'type' => 'number', 'label' => __( 'Products per page', 'loyalaxis' ), 'default' => 24, 'min' => 4, 'max' => 100 ),
					'shop_ratio'       => array( 'type' => 'select', 'label' => __( 'Image shape', 'loyalaxis' ), 'default' => '1', 'css' => '--la-ratio', 'choices' => array( '1' => _x( 'Square', 'image shape', 'loyalaxis' ), '3/4' => __( 'Portrait', 'loyalaxis' ), '4/3' => __( 'Landscape', 'loyalaxis' ) ), 'target' => '.la-card-media' ),
					'card_rating'      => array( 'type' => 'toggle', 'label' => __( 'Rating on the card', 'loyalaxis' ), 'default' => true, 'target' => '.la-card' ),
					'card_low_stock'   => array( 'type' => 'toggle', 'label' => __( 'Show how many are left when stock is low', 'loyalaxis' ), 'default' => true, 'target' => '.la-card' ),
					'card_options'     => array( 'type' => 'toggle', 'label' => __( 'Show the options of variable products on the card', 'loyalaxis' ), 'default' => true, 'target' => '.la-card-options', 'desc' => __( 'For example sizes or colors. A click opens the option chooser.', 'loyalaxis' ) ),
					'shop_strip'       => array( 'type' => 'toggle', 'label' => __( 'Category row above the products', 'loyalaxis' ), 'default' => true, 'target' => '.la-strip' ),
					'shop_filters'     => array( 'type' => 'list', 'label' => __( 'Filters', 'loyalaxis' ), 'default' => array( 'categories', 'price', 'attributes', 'rating', 'stock', 'sale' ), 'choices' => array( 'categories' => __( 'Categories', 'loyalaxis' ), 'price' => __( 'Price', 'loyalaxis' ), 'attributes' => __( 'Attributes', 'loyalaxis' ), 'rating' => __( 'Rating', 'loyalaxis' ), 'stock' => __( 'In stock', 'loyalaxis' ), 'sale' => __( 'On sale', 'loyalaxis' ) ), 'target' => '.la-filters' ),
				),
			),
			'product'  => array(
				'title'  => __( 'Product page', 'loyalaxis' ),
				'icon'   => 'package',
				'page'   => 'product',
				'fields' => array(
					'product_layout'  => array( 'type' => 'visual', 'label' => __( 'Page design', 'loyalaxis' ), 'default' => 'split', 'target' => 'div.product', 'choices' => array( 'split' => __( 'Image beside details', 'loyalaxis' ), 'buybox' => __( 'Separate purchase box', 'loyalaxis' ), 'wide' => __( 'Wide image', 'loyalaxis' ) ) ),
					'course_page'     => array( 'type' => 'toggle', 'label' => __( 'Course page for products with an LMS course', 'loyalaxis' ), 'default' => true, 'target' => '.la-course', 'desc' => __( 'Shows the chapters and lessons registered in the LMS module of LoyalAxis, free lessons and the player downloads.', 'loyalaxis' ) ),
					'product_tabs'    => array( 'type' => 'visual', 'label' => __( 'Description and reviews', 'loyalaxis' ), 'default' => 'stacked', 'target' => '.woocommerce-tabs', 'choices' => array( 'stacked' => __( 'One after another', 'loyalaxis' ), 'tabs' => __( 'Tabs', 'loyalaxis' ) ) ),
					'product_sticky'  => array( 'type' => 'toggle', 'label' => __( 'Purchase bar at the bottom on mobile', 'loyalaxis' ), 'default' => true, 'target' => 'form.cart' ),
					'product_zoom'    => array( 'type' => 'toggle', 'label' => __( 'Open images full screen', 'loyalaxis' ), 'default' => true, 'target' => '.woocommerce-product-gallery' ),
					'product_hover_zoom' => array( 'type' => 'toggle', 'label' => __( 'Enlarge the image under the mouse', 'loyalaxis' ), 'default' => true, 'target' => '.woocommerce-product-gallery' ),
					'product_gallery_sticky' => array( 'type' => 'toggle', 'label' => __( 'Keep the image visible while the details scroll', 'loyalaxis' ), 'default' => false, 'target' => '.woocommerce-product-gallery', 'desc' => __( 'Applies on desktop, when the whole gallery fits on the screen.', 'loyalaxis' ) ),
					'product_specs'   => array( 'type' => 'toggle', 'label' => __( 'Main specifications next to the image', 'loyalaxis' ), 'default' => true, 'target' => '.la-specs' ),
					'product_related' => array( 'type' => 'number', 'label' => __( 'Related products', 'loyalaxis' ), 'default' => 8, 'min' => 0, 'max' => 24, 'target' => '.related' ),
					'product_updated' => array( 'type' => 'toggle', 'label' => __( 'Show when the price and stock last changed', 'loyalaxis' ), 'default' => false, 'target' => '.la-updated' ),
					'info_returns'        => array( 'type' => 'toggle', 'label' => __( 'Return and refund policy', 'loyalaxis' ), 'default' => true, 'target' => '.la-info', 'desc' => __( 'A button on the product page that opens the text in a window. Without a text here, the refund page chosen in WooCommerce is used.', 'loyalaxis' ) ),
					'info_returns_title'  => array( 'type' => 'text', 'label' => __( 'Title: returns', 'loyalaxis' ), 'default' => '', 'target' => '.la-info', 'show_if' => array( 'info_returns', true ) ),
					'info_returns_text'   => array( 'type' => 'textarea', 'label' => __( 'Text: returns', 'loyalaxis' ), 'default' => '', 'target' => '.la-info', 'show_if' => array( 'info_returns', true ) ),
					'info_shipping'       => array( 'type' => 'toggle', 'label' => __( 'Shipping and delivery methods', 'loyalaxis' ), 'default' => true, 'target' => '.la-info', 'desc' => __( 'The shipping methods of WooCommerce are listed below your text.', 'loyalaxis' ) ),
					'info_shipping_title' => array( 'type' => 'text', 'label' => __( 'Title: shipping', 'loyalaxis' ), 'default' => '', 'target' => '.la-info', 'show_if' => array( 'info_shipping', true ) ),
					'info_shipping_text'  => array( 'type' => 'textarea', 'label' => __( 'Text: shipping', 'loyalaxis' ), 'default' => '', 'target' => '.la-info', 'show_if' => array( 'info_shipping', true ) ),
					'info_support'        => array( 'type' => 'toggle', 'label' => __( 'Customer support', 'loyalaxis' ), 'default' => true, 'target' => '.la-info', 'desc' => __( 'The phone numbers, email, address and social links of the header and footer settings are listed below your text.', 'loyalaxis' ) ),
					'info_support_title'  => array( 'type' => 'text', 'label' => __( 'Title: support', 'loyalaxis' ), 'default' => '', 'target' => '.la-info', 'show_if' => array( 'info_support', true ) ),
					'info_support_text'   => array( 'type' => 'textarea', 'label' => __( 'Text: support', 'loyalaxis' ), 'default' => '', 'target' => '.la-info', 'show_if' => array( 'info_support', true ) ),
				),
			),
			'checkout' => array(
				'title'  => __( 'Cart and checkout', 'loyalaxis' ),
				'icon'   => 'shopping-cart',
				'page'   => 'cart',
				'fields' => array(
					'checkout_steps'     => array( 'type' => 'toggle', 'label' => __( 'Checkout in steps', 'loyalaxis' ), 'default' => true, 'target' => '.la-steps', 'desc' => __( 'Address, delivery and payment on separate steps. Replaces the block versions of the cart and checkout.', 'loyalaxis' ) ),
					'checkout_focus'     => array( 'type' => 'toggle', 'label' => __( 'Hide menus during checkout', 'loyalaxis' ), 'default' => true, 'target' => '.la-header' ),
					'checkout_addresses' => array( 'type' => 'toggle', 'label' => __( 'Choose from saved addresses', 'loyalaxis' ), 'default' => true, 'target' => '.la-addresses' ),
					'checkout_map'       => array( 'type' => 'toggle', 'label' => __( 'Choose the address on a map', 'loyalaxis' ), 'default' => true, 'target' => '.la-map-open' ),
					'cart_action'        => array( 'type' => 'select', 'label' => __( 'The cart icon opens', 'loyalaxis' ), 'default' => 'dropdown', 'choices' => array( 'dropdown' => __( 'A panel below the icon', 'loyalaxis' ), 'drawer' => __( 'A side panel', 'loyalaxis' ), 'page' => __( 'The cart page', 'loyalaxis' ) ), 'target' => '.la-header .la-cart' ),
					'cart_after_add'     => array( 'type' => 'select', 'label' => __( 'After a product is added', 'loyalaxis' ), 'default' => 'panel', 'choices' => array( 'panel' => __( 'Open the cart panel', 'loyalaxis' ), 'stay' => __( 'Show a short message', 'loyalaxis' ), 'cart' => __( 'Go to the cart page', 'loyalaxis' ), 'checkout' => __( 'Go to checkout', 'loyalaxis' ) ) ),
					'free_shipping_bar'  => array( 'type' => 'toggle', 'label' => __( 'Show the amount left until free shipping', 'loyalaxis' ), 'default' => true, 'target' => '.la-free-shipping' ),
				),
			),
		);

		if ( ! Edition::full() ) {
			return $sections;
		}

		$iran  = \LoyalAxisTheme\Theme::site_is_persian();
		$plans = \LoyalAxisTheme\Woo\Installments::class;

		$sections['installments'] = array(
			'title'  => __( 'Installment payment', 'loyalaxis' ),
			'icon'   => 'calendar',
			'page'   => 'product',
			'fields' => array(
				'inst_enabled' => array( 'type' => 'toggle', 'label' => __( 'Show installments on product pages', 'loyalaxis' ), 'default' => true, 'target' => '.la-installments', 'desc' => __( 'Also shows the terms of the LoyalAxis installment module while it sells in the online store.', 'loyalaxis' ) ),
				'inst_card'    => array( 'type' => 'toggle', 'label' => __( 'Show the installment amount on product cards', 'loyalaxis' ), 'default' => false, 'target' => '.la-card-inst', 'show_if' => array( 'inst_enabled', true ) ),
				'inst_methods' => array(
					'type'      => 'rows',
					'label'     => __( 'Payment services', 'loyalaxis' ),
					'default'   => $plans::default_rows(),
					'required'  => array( 'name', 'gateway' ),
					'max_items' => 12,
					'target'    => '.la-installments',
					'show_if'   => array( 'inst_enabled', true ),
					'desc'      => __( 'Each product can have its own number of installments, amount and discount: see the Installments tab of the product. The discount is taken off the order when the customer pays with the gateway of that service.', 'loyalaxis' ),
					'columns'   => array(
						'name'     => array( 'type' => 'text', 'label' => __( 'Name', 'loyalaxis' ), 'default' => '' ),
						'show'     => array( 'type' => 'select', 'label' => __( 'Status', 'loyalaxis' ), 'default' => 'on', 'choices' => array( 'on' => __( 'On', 'loyalaxis' ), 'auto' => __( 'On while its gateway is active', 'loyalaxis' ), 'off' => __( 'Off', 'loyalaxis' ) ) ),
						'service'  => array( 'type' => 'select', 'label' => __( 'Service', 'loyalaxis' ), 'default' => '', 'choices' => array( $plans, 'service_choices' ) ),
						'gateway'  => array( 'type' => 'select', 'label' => __( 'Payment gateway', 'loyalaxis' ), 'default' => '', 'choices' => array( $plans, 'gateway_choices' ) ),
						'logo'     => array( 'type' => 'image', 'label' => __( 'Logo', 'loyalaxis' ), 'default' => '' ),
						'method'   => array( 'type' => 'select', 'label' => __( 'Calculation', 'loyalaxis' ), 'default' => 'equal', 'choices' => array( 'equal' => __( 'Equal parts, the first when ordering', 'loyalaxis' ), 'later' => __( 'Equal parts, the first after a month', 'loyalaxis' ), 'down' => __( 'Down payment, then monthly parts', 'loyalaxis' ) ) ),
						'count'    => array( 'type' => 'number', 'label' => __( 'Installments', 'loyalaxis' ), 'default' => 4, 'min' => 1, 'max' => 60 ),
						'down'     => array( 'type' => 'number', 'label' => __( 'Down payment (%)', 'loyalaxis' ), 'default' => 0, 'min' => 0, 'max' => 99 ),
						'fee'      => array( 'type' => 'number', 'label' => __( 'Service fee (%)', 'loyalaxis' ), 'default' => 0, 'min' => 0, 'max' => 100, 'step' => 0.1 ),
						'fee_type' => array( 'type' => 'select', 'label' => __( 'Fee applies', 'loyalaxis' ), 'default' => 'total', 'choices' => array( 'total' => __( 'Once', 'loyalaxis' ), 'month' => __( 'Per installment', 'loyalaxis' ) ) ),
						'discount' => array( 'type' => 'number', 'label' => __( 'Discount (%)', 'loyalaxis' ), 'default' => 0, 'min' => 0, 'max' => 90, 'step' => 0.1 ),
						'round'    => array( 'type' => 'number', 'label' => $iran ? __( 'Round up to (toman)', 'loyalaxis' ) : __( 'Round up to', 'loyalaxis' ), 'default' => 0, 'min' => 0, 'max' => 1000000, 'step' => $iran ? 1 : 0.01 ),
						'min'      => array( 'type' => 'number', 'label' => $iran ? __( 'Lowest price (toman)', 'loyalaxis' ) : __( 'Lowest price', 'loyalaxis' ), 'default' => $iran ? 50000 : 0, 'min' => 0, 'max' => 10000000000 ),
						'max'      => array( 'type' => 'number', 'label' => $iran ? __( 'Highest price (toman)', 'loyalaxis' ) : __( 'Highest price (0: no limit)', 'loyalaxis' ), 'default' => $iran ? 100000000 : 0, 'min' => 0, 'max' => 10000000000 ),
						'note'     => array( 'type' => 'text', 'label' => __( 'Note for the customer', 'loyalaxis' ), 'default' => '' ),
					),
				),
			),
		);

		return $sections;
	}
}
