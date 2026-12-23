<?php

namespace LoyalAxisTheme\Settings;

defined( 'ABSPATH' ) || exit;

/**
 * Every theme setting. The settings screen is drawn from this list, so a new setting only needs
 * an entry here (or on the `loyalaxis_settings_schema` filter) and code that reads it.
 *
 * Field keys:
 *   type     toggle|range|number|color|select|visual|list|image|url|text|textarea|html|css
 *   target   CSS selector of the page area the setting changes; the preview outlines it
 *   css      custom property to set, applied in the preview without a reload
 *   show_if  array( other field, value ): shown only while the other field has that value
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
					'contrast' => ! empty( $field['contrast'] ),
				);
			}
		}

		return $vars;
	}

	/** Lists instead of maps: JSON objects do not keep the order of numeric keys. */
	public static function for_client(): array {
		$sections = array();
		foreach ( self::sections() as $id => $section ) {
			$fields = array();
			foreach ( $section['fields'] as $key => $field ) {
				if ( isset( $field['choices'] ) ) {
					$choices = array();
					foreach ( $field['choices'] as $value => $label ) {
						$choices[] = array( 'value' => (string) $value, 'label' => $label );
					}
					$field['choices'] = $choices;
				}
				$fields[] = array( 'key' => $key ) + $field;
			}
			$sections[] = array( 'id' => $id, 'fields' => $fields ) + $section;
		}

		return $sections;
	}

	private static function build(): array {
		$woo      = class_exists( 'WooCommerce' );
		$sections = array(
			'identity'    => array(
				'title'  => __( 'Logo and identity', 'loyalaxis' ),
				'icon'   => 'image',
				'fields' => array(
					'logo'        => array( 'type' => 'image', 'label' => __( 'Logo', 'loyalaxis' ), 'default' => '', 'target' => '.la-logo', 'desc' => __( 'Without a logo, the site title is shown.', 'loyalaxis' ) ),
					'logo_width'  => array( 'type' => 'range', 'label' => __( 'Logo width', 'loyalaxis' ), 'default' => 140, 'min' => 40, 'max' => 320, 'unit' => 'px', 'css' => '--la-logo-w', 'target' => '.la-logo' ),
					'logo_footer' => array( 'type' => 'image', 'label' => __( 'Footer logo', 'loyalaxis' ), 'default' => '', 'target' => '.la-footer .la-logo', 'desc' => __( 'For a footer whose background needs another version of the logo.', 'loyalaxis' ) ),
				),
			),
			'colors'      => array(
				'title'  => __( 'Colors', 'loyalaxis' ),
				'icon'   => 'palette',
				'fields' => array(
					'color_primary'   => array( 'type' => 'color', 'label' => __( 'Main color', 'loyalaxis' ), 'default' => '#0f5f57', 'css' => '--la-primary', 'contrast' => true, 'target' => '.la-btn, .button', 'desc' => __( 'Buttons, links and the selected item in menus.', 'loyalaxis' ) ),
					'color_accent'    => array( 'type' => 'color', 'label' => __( 'Accent color', 'loyalaxis' ), 'default' => '#e4572e', 'css' => '--la-accent', 'contrast' => true, 'target' => '.la-badge, .la-count', 'desc' => __( 'Sale labels and the number on the cart.', 'loyalaxis' ) ),
					'color_text'      => array( 'type' => 'color', 'label' => __( 'Text', 'loyalaxis' ), 'default' => '#1c2326', 'css' => '--la-text' ),
					'color_muted'     => array( 'type' => 'color', 'label' => __( 'Secondary text', 'loyalaxis' ), 'default' => '#5d6a6e', 'css' => '--la-muted' ),
					'color_bg'        => array( 'type' => 'color', 'label' => __( 'Page background', 'loyalaxis' ), 'default' => '#ffffff', 'css' => '--la-bg' ),
					'color_surface'   => array( 'type' => 'color', 'label' => __( 'Tinted areas', 'loyalaxis' ), 'default' => '#f1f5f4', 'css' => '--la-surface', 'desc' => __( 'Search box, product image background and alternating sections.', 'loyalaxis' ) ),
					'color_border'    => array( 'type' => 'color', 'label' => __( 'Lines', 'loyalaxis' ), 'default' => '#dde4e2', 'css' => '--la-line' ),
					'color_header_bg' => array( 'type' => 'color', 'label' => __( 'Header background', 'loyalaxis' ), 'default' => '#ffffff', 'css' => '--la-header-bg', 'contrast' => true, 'target' => '.la-header' ),
					'color_footer_bg' => array( 'type' => 'color', 'label' => __( 'Footer background', 'loyalaxis' ), 'default' => '#12302d', 'css' => '--la-footer-bg', 'contrast' => true, 'target' => '.la-footer' ),
				),
			),
			'typography'  => array(
				'title'  => __( 'Fonts', 'loyalaxis' ),
				'icon'   => 'type',
				'fields' => array(
					'font_fa'         => array( 'type' => 'visual', 'label' => __( 'Persian font', 'loyalaxis' ), 'default' => 'vazirmatn', 'choices' => array( 'vazirmatn' => __( 'Vazirmatn', 'loyalaxis' ), 'iransans' => __( 'IRANSans', 'loyalaxis' ), 'system' => __( 'Device font', 'loyalaxis' ) ), 'desc' => __( 'Used while the site language is Persian.', 'loyalaxis' ) ),
					'font_latin'      => array( 'type' => 'select', 'label' => __( 'Font for other languages', 'loyalaxis' ), 'default' => 'system', 'choices' => array( 'system' => __( 'Device font (no download)', 'loyalaxis' ), 'serif' => __( 'Serif (no download)', 'loyalaxis' ), 'vazirmatn' => __( 'Vazirmatn', 'loyalaxis' ), 'custom' => __( 'Your own font file', 'loyalaxis' ) ) ),
					'font_custom_url' => array( 'type' => 'url', 'label' => __( 'Font file address (WOFF2)', 'loyalaxis' ), 'default' => '', 'show_if' => array( 'font_latin', 'custom' ) ),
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
					'header_layout'   => array( 'type' => 'visual', 'label' => __( 'Header design', 'loyalaxis' ), 'default' => 'standard', 'target' => '.la-header', 'choices' => array( 'standard' => __( 'Standard', 'loyalaxis' ), 'market' => __( 'Store with large search', 'loyalaxis' ), 'centered' => __( 'Centered logo', 'loyalaxis' ), 'stacked' => __( 'Contact bar on top', 'loyalaxis' ), 'minimal' => __( 'Minimal', 'loyalaxis' ) ) ),
					'header_sticky'   => array( 'type' => 'toggle', 'label' => __( 'Keep the header visible while scrolling', 'loyalaxis' ), 'default' => true, 'target' => '.la-header' ),
					'header_search'   => array( 'type' => 'toggle', 'label' => __( 'Search', 'loyalaxis' ), 'default' => true, 'target' => '.la-header .la-search, .la-header [data-la-open="la-search-dialog"]' ),
					'header_account'  => array( 'type' => 'toggle', 'label' => __( 'Account link', 'loyalaxis' ), 'default' => true, 'target' => '.la-header .la-account' ),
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
			'footer'      => array(
				'title'  => __( 'Footer', 'loyalaxis' ),
				'icon'   => 'footer',
				'fields' => array(
					'footer_layout'    => array( 'type' => 'visual', 'label' => __( 'Footer design', 'loyalaxis' ), 'default' => 'columns', 'target' => '.la-footer', 'choices' => array( 'columns' => __( 'Columns', 'loyalaxis' ), 'store' => __( 'Store with trust badges', 'loyalaxis' ), 'centered' => __( 'Centered', 'loyalaxis' ), 'simple' => __( 'One line', 'loyalaxis' ) ) ),
					'footer_about'     => array( 'type' => 'textarea', 'label' => __( 'About text', 'loyalaxis' ), 'default' => '', 'target' => '.la-footer-about' ),
					'footer_address'   => array( 'type' => 'textarea', 'label' => __( 'Address', 'loyalaxis' ), 'default' => '', 'target' => '.la-footer-contact' ),
					'footer_phone'     => array( 'type' => 'text', 'label' => __( 'Phone number', 'loyalaxis' ), 'default' => '', 'target' => '.la-footer-contact' ),
					'footer_email'     => array( 'type' => 'text', 'label' => __( 'Email', 'loyalaxis' ), 'default' => '', 'target' => '.la-footer-contact' ),
					'social_instagram' => array( 'type' => 'url', 'label' => __( 'Instagram', 'loyalaxis' ), 'default' => '', 'target' => '.la-social' ),
					'social_telegram'  => array( 'type' => 'url', 'label' => __( 'Telegram', 'loyalaxis' ), 'default' => '', 'target' => '.la-social' ),
					'social_whatsapp'  => array( 'type' => 'url', 'label' => __( 'WhatsApp', 'loyalaxis' ), 'default' => '', 'target' => '.la-social' ),
					'social_linkedin'  => array( 'type' => 'url', 'label' => __( 'LinkedIn', 'loyalaxis' ), 'default' => '', 'target' => '.la-social' ),
					'social_x'         => array( 'type' => 'url', 'label' => __( 'X', 'loyalaxis' ), 'default' => '', 'target' => '.la-social' ),
					'footer_badges'    => array( 'type' => 'html', 'label' => __( 'Trust badges (HTML)', 'loyalaxis' ), 'default' => '', 'target' => '.la-badges', 'desc' => __( 'Paste the image and link code of your trust seals.', 'loyalaxis' ), 'show_if' => array( 'footer_layout', 'store' ) ),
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
					'blog_sidebar' => array( 'type' => 'visual', 'label' => __( 'Sidebar', 'loyalaxis' ), 'default' => 'none', 'choices' => array( 'none' => __( 'No sidebar', 'loyalaxis' ), 'start' => __( 'At the start', 'loyalaxis' ), 'end' => __( 'At the end', 'loyalaxis' ) ), 'target' => '.la-sidebar' ),
					'blog_author'  => array( 'type' => 'toggle', 'label' => __( 'Author name', 'loyalaxis' ), 'default' => true, 'target' => '.la-meta' ),
					'blog_related' => array( 'type' => 'toggle', 'label' => __( 'Related articles', 'loyalaxis' ), 'default' => true, 'target' => '.la-related' ),
				),
			),
			'seo'         => array(
				'title'  => __( 'SEO', 'loyalaxis' ),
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
			'pwa'         => array(
				'title'  => __( 'App (PWA)', 'loyalaxis' ),
				'icon'   => 'download',
				'fields' => array(
					'pwa_enabled' => array( 'type' => 'toggle', 'label' => __( 'Let visitors install the website as an app', 'loyalaxis' ), 'default' => false, 'desc' => __( 'Needs the LoyalAxis PWA module. The app name and icons are set in that module.', 'loyalaxis' ) ),
					'pwa_banner'  => array( 'type' => 'toggle', 'label' => __( 'Show the install banner', 'loyalaxis' ), 'default' => true, 'show_if' => array( 'pwa_enabled', true ) ),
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

		if ( $woo ) {
			$at       = array_search( 'search', array_keys( $sections ), true );
			$sections = array_slice( $sections, 0, $at, true ) + self::shop_sections() + array_slice( $sections, $at, null, true );
		}

		return $sections;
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
					'shop_ratio'       => array( 'type' => 'select', 'label' => __( 'Image shape', 'loyalaxis' ), 'default' => '1', 'css' => '--la-ratio', 'choices' => array( '1' => __( 'Square', 'loyalaxis' ), '3/4' => __( 'Portrait', 'loyalaxis' ), '4/3' => __( 'Landscape', 'loyalaxis' ) ), 'target' => '.la-card-media' ),
					'card_rating'      => array( 'type' => 'toggle', 'label' => __( 'Rating on the card', 'loyalaxis' ), 'default' => true, 'target' => '.la-card' ),
					'card_low_stock'   => array( 'type' => 'toggle', 'label' => __( 'Show how many are left when stock is low', 'loyalaxis' ), 'default' => true, 'target' => '.la-card' ),
					'shop_filters'     => array( 'type' => 'list', 'label' => __( 'Filters', 'loyalaxis' ), 'default' => array( 'categories', 'price', 'attributes', 'stock', 'sale' ), 'choices' => array( 'categories' => __( 'Categories', 'loyalaxis' ), 'price' => __( 'Price', 'loyalaxis' ), 'attributes' => __( 'Attributes', 'loyalaxis' ), 'rating' => __( 'Rating', 'loyalaxis' ), 'stock' => __( 'In stock', 'loyalaxis' ), 'sale' => __( 'On sale', 'loyalaxis' ) ), 'target' => '.la-filters' ),
				),
			),
			'product'  => array(
				'title'  => __( 'Product page', 'loyalaxis' ),
				'icon'   => 'package',
				'page'   => 'product',
				'fields' => array(
					'product_layout'  => array( 'type' => 'visual', 'label' => __( 'Page design', 'loyalaxis' ), 'default' => 'split', 'target' => 'div.product', 'choices' => array( 'split' => __( 'Image beside details', 'loyalaxis' ), 'buybox' => __( 'Separate purchase box', 'loyalaxis' ), 'wide' => __( 'Wide image', 'loyalaxis' ) ) ),
					'product_tabs'    => array( 'type' => 'visual', 'label' => __( 'Description and reviews', 'loyalaxis' ), 'default' => 'stacked', 'target' => '.woocommerce-tabs', 'choices' => array( 'stacked' => __( 'One after another', 'loyalaxis' ), 'tabs' => __( 'Tabs', 'loyalaxis' ) ) ),
					'product_sticky'  => array( 'type' => 'toggle', 'label' => __( 'Purchase bar at the bottom on mobile', 'loyalaxis' ), 'default' => true, 'target' => 'form.cart' ),
					'product_zoom'    => array( 'type' => 'toggle', 'label' => __( 'Open images full screen', 'loyalaxis' ), 'default' => true, 'target' => '.woocommerce-product-gallery' ),
					'product_related' => array( 'type' => 'number', 'label' => __( 'Related products', 'loyalaxis' ), 'default' => 8, 'min' => 0, 'max' => 24, 'target' => '.related' ),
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
					'cart_action'        => array( 'type' => 'select', 'label' => __( 'The cart icon opens', 'loyalaxis' ), 'default' => 'drawer', 'choices' => array( 'drawer' => __( 'A side panel', 'loyalaxis' ), 'page' => __( 'The cart page', 'loyalaxis' ) ), 'target' => '.la-header .la-cart' ),
					'free_shipping_bar'  => array( 'type' => 'toggle', 'label' => __( 'Show the amount left until free shipping', 'loyalaxis' ), 'default' => true, 'target' => '.la-free-shipping' ),
				),
			),
		);

		// Torob Pay and SnappPay only work in Iran.
		if ( \LoyalAxisTheme\Theme::is_persian() ) {
			$sections['installments'] = array(
				'title'  => __( 'Installment payment', 'loyalaxis' ),
				'icon'   => 'calendar',
				'page'   => 'product',
				'fields' => array(
					'inst_enabled' => array( 'type' => 'toggle', 'label' => __( 'Show installments on product pages', 'loyalaxis' ), 'default' => true, 'target' => '.la-installments', 'desc' => __( 'Only services whose payment gateway is active in WooCommerce are shown.', 'loyalaxis' ) ),
					'inst_card'    => array( 'type' => 'toggle', 'label' => __( 'Show the installment amount on product cards', 'loyalaxis' ), 'default' => false, 'target' => '.la-card-inst', 'show_if' => array( 'inst_enabled', true ) ),
					'inst_count'   => array( 'type' => 'number', 'label' => __( 'Number of installments', 'loyalaxis' ), 'default' => 4, 'min' => 2, 'max' => 12, 'target' => '.la-installments', 'show_if' => array( 'inst_enabled', true ) ),
					'inst_min'     => array( 'type' => 'number', 'label' => __( 'Lowest price (toman)', 'loyalaxis' ), 'default' => 50000, 'min' => 0, 'max' => 10000000000, 'show_if' => array( 'inst_enabled', true ) ),
					'inst_max'     => array( 'type' => 'number', 'label' => __( 'Highest price (toman)', 'loyalaxis' ), 'default' => 100000000, 'min' => 0, 'max' => 10000000000, 'show_if' => array( 'inst_enabled', true ) ),
				),
			);
		}

		return $sections;
	}
}
