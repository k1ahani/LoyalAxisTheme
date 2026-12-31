<?php

namespace LoyalAxisTheme;

use LoyalAxisTheme\Settings\Options;
use LoyalAxisTheme\Settings\Palettes;

defined( 'ABSPATH' ) || exit;

/** Parts of the header and footer. The theme's own designs and the Elementor widgets share them. */
final class Elements {

	public static function logo_url( bool $footer = false, bool $dark = false ): string {
		// The first one that is set. A footer logo of its own wins over the header logos in both modes.
		$keys = $footer ? ( $dark ? array( 'logo_footer_dark', 'logo_footer' ) : array( 'logo_footer' ) ) : array();
		$keys = array_merge( $keys, $dark ? array( 'logo_dark', 'logo' ) : array( 'logo' ) );
		foreach ( $keys as $key ) {
			$url = (string) Options::get( $key );
			if ( $url !== '' ) {
				return $url;
			}
		}

		return get_theme_mod( 'custom_logo' ) ? (string) wp_get_attachment_image_url( get_theme_mod( 'custom_logo' ), 'full' ) : '';
	}

	public static function logo( bool $footer = false ): void {
		$light = self::logo_url( $footer );
		$dark  = Palettes::has_dark() ? self::logo_url( $footer, true ) : $light;
		$name  = get_bloginfo( 'name' );
		echo '<a class="la-logo" href="' . esc_url( home_url( '/' ) ) . '" rel="home">';
		if ( $light !== '' && $light === $dark ) {
			self::logo_image( $light, $name, '', $footer ? 'loading="lazy"' : 'fetchpriority="high"' );
		} elseif ( $light . $dark !== '' ) {
			// The style sheet shows one of the two. In the header both are loaded, so the other one is there when a visitor switches.
			$start = Options::get( 'scheme_default' ) === 'dark' ? 'dark' : 'light';
			foreach ( array( 'light' => $light, 'dark' => $dark ) as $scheme => $url ) {
				if ( $url !== '' ) {
					self::logo_image( $url, $name, 'la-logo-' . $scheme, $footer ? 'loading="lazy"' : ( $scheme === $start ? 'fetchpriority="high"' : 'fetchpriority="low"' ) );
				} else {
					echo '<span class="la-logo-text la-logo-' . esc_attr( $scheme ) . '">' . esc_html( $name ) . '</span>';
				}
			}
		} else {
			$template = Preview::template();
			echo '<span class="la-logo-text">' . esc_html( $template ? $template['name'] : $name ) . '</span>';
		}
		echo '</a>';
	}

	private static function logo_image( string $url, string $name, string $class, string $loading ): void {
		echo '<img' . ( $class !== '' ? ' class="' . esc_attr( $class ) . '"' : '' ) . ' src="' . esc_url( $url ) . '" alt="' . esc_attr( $name ) . '"' . self::image_size( $url ) . ' ' . $loading . ' decoding="async">'; // phpcs:ignore WordPress.Security.EscapeOutput
	}

	/** width and height attributes of a logo from the media library, so it reserves its space. */
	private static function image_size( string $url ): string {
		$key  = 'la_logo_' . md5( $url );
		$size = get_transient( $key );
		if ( ! is_array( $size ) ) {
			$id   = attachment_url_to_postid( $url );
			$meta = $id ? wp_get_attachment_metadata( $id ) : array();
			$size = array( (int) ( $meta['width'] ?? 0 ), (int) ( $meta['height'] ?? 0 ) );
			set_transient( $key, $size, WEEK_IN_SECONDS );
		}

		return $size[0] && $size[1] ? ' width="' . $size[0] . '" height="' . $size[1] . '"' : '';
	}

	public static function menu( string $location, string $class = 'la-menu', int $depth = 3 ): void {
		$template = Preview::template();
		if ( $template && ! empty( $template['menus'][ $location ] ) ) {
			echo '<ul class="' . esc_attr( $class ) . '">';
			foreach ( $template['menus'][ $location ] as $item ) {
				echo '<li class="menu-item"><a href="' . esc_url( strpos( $item['link'] ?? '', '#' ) === 0 ? $item['link'] : '#' ) . '">' . esc_html( $item['title'] ) . '</a></li>';
			}
			echo '</ul>';

			return;
		}
		if ( has_nav_menu( $location ) ) {
			wp_nav_menu( array( 'theme_location' => $location, 'container' => false, 'menu_class' => $class, 'depth' => $depth, 'fallback_cb' => false ) );
		} elseif ( $location === 'categories' && taxonomy_exists( 'product_cat' ) ) {
			self::category_menu( $class, $depth );
		} elseif ( $location === 'primary' ) {
			echo '<ul class="' . esc_attr( $class ) . '">' . wp_list_pages( array( 'title_li' => '', 'echo' => false, 'depth' => 1, 'number' => 6, 'exclude' => self::system_pages() ) ) . '</ul>'; // phpcs:ignore WordPress.Security.EscapeOutput
		} elseif ( $location === 'mobile' ) {
			self::menu( 'primary', $class, $depth );
		}
	}

	private static function system_pages(): string {
		$ids = function_exists( 'wc_get_page_id' ) ? array_map( 'wc_get_page_id', array( 'cart', 'checkout', 'myaccount' ) ) : array();
		foreach ( Theme::PANEL_TEMPLATES as $template ) {
			$ids = array_merge( $ids, get_posts( array( 'post_type' => 'page', 'fields' => 'ids', 'numberposts' => 50, 'meta_key' => '_wp_page_template', 'meta_value' => $template ) ) );
		}

		return implode( ',', array_filter( $ids ) );
	}

	private static function category_menu( string $class, int $depth ): void {
		$html = wp_list_categories( array(
			'taxonomy'         => 'product_cat',
			'title_li'         => '',
			'echo'             => false,
			'depth'            => $depth,
			'show_option_none' => '',
			'exclude'          => array( (int) get_option( 'default_product_cat' ) ),
			'orderby'          => 'menu_order',
		) );
		// Same class names as a WordPress menu, so both share one set of styles.
		$html = str_replace( array( "class='children'", '<li class="cat-item' ), array( "class='sub-menu'", '<li class="menu-item cat-item' ), (string) $html );
		$html = preg_replace( '#(<li class="menu-item)([^>]*>\s*<a[^>]*>[^<]*</a>\s*<ul)#', '$1 menu-item-has-children$2', $html );
		if ( trim( $html ) !== '' ) {
			echo '<ul class="' . esc_attr( $class ) . '">' . $html . '</ul>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
	}

	public static function search( string $id = 'la-search' ): void {
		get_search_form( array( 'loyalaxis_id' => $id ) );
	}

	/** The about text of the footer. */
	public static function about(): void {
		$text = (string) Options::get( 'footer_about' );
		if ( $text !== '' ) {
			$align = (string) Options::get( 'footer_about_align' );
			echo '<p' . ( $align !== '' ? ' class="is-' . esc_attr( $align ) . '"' : '' ) . '>' . nl2br( esc_html( $text ) ) . '</p>';
		}
	}

	/** The slogan above the footer. */
	public static function slogan(): void {
		$text = trim( (string) Options::get( 'slogan_text' ) );
		if ( $text === '' ) {
			return;
		}
		$class = 'la-slogan is-' . Options::get( 'slogan_align' ) . ' font-' . Options::get( 'slogan_font' ) . ' color-' . Options::get( 'slogan_color' ) . ( Options::get( 'slogan_italic' ) ? ' is-italic' : '' );
		$html  = esc_html( $text );
		if ( Options::get( 'slogan_line' ) ) {
			$class .= ' line-' . Options::get( 'slogan_line_style' ) . ' line-color-' . Options::get( 'slogan_line_color' );
			$mark   = esc_html( trim( (string) Options::get( 'slogan_mark' ) ) );
			$at     = $mark !== '' ? strpos( $html, $mark ) : false;
			$html   = $at === false ? '<span class="la-slogan-mark">' . $html . '</span>' : substr( $html, 0, $at ) . '<span class="la-slogan-mark">' . $mark . '</span>' . substr( $html, $at + strlen( $mark ) );
		}
		echo '<section class="' . esc_attr( $class ) . '" aria-label="' . esc_attr__( 'Slogan', 'loyalaxis' ) . '"><div class="la-container"><p>' . nl2br( $html ) . '</p></div></section>'; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above
	}

	public static function has_cart(): bool {
		return class_exists( 'WooCommerce' ) && Options::get( 'header_cart' );
	}

	public static function cart(): void {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return;
		}
		$drawer = Options::get( 'cart_action' ) !== 'page' && ! is_cart() && ! is_checkout();
		echo '<a class="la-act la-cart" href="' . esc_url( wc_get_cart_url() ) . '"' . ( $drawer ? ' data-la-open="la-cart-drawer"' : '' ) . '>' . Icons::get( 'cart' ) . '<span class="la-count" data-la-count hidden></span><span class="la-act-label">' . esc_html__( 'Cart', 'loyalaxis' ) . '</span></a>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}

	public static function account_url(): string {
		return function_exists( 'wc_get_page_permalink' ) && wc_get_page_id( 'myaccount' ) > 0 ? wc_get_page_permalink( 'myaccount' ) : wp_login_url();
	}

	/** The label is the same for everyone, so a page cache can serve one copy to all visitors. */
	public static function account(): void {
		$menu = AccountMenu::enabled() && ! is_account_page();
		echo $menu ? '<div class="la-account-wrap" data-la-account>' : '';
		echo '<a class="la-act la-account" href="' . esc_url( self::account_url() ) . '">' . Icons::get( 'user' ) . '<span class="la-act-label">' . esc_html__( 'Account', 'loyalaxis' ) . '</span></a>'; // phpcs:ignore WordPress.Security.EscapeOutput
		if ( $menu ) {
			echo '<div class="la-account-panel" role="group" aria-label="' . esc_attr__( 'Account', 'loyalaxis' ) . '" hidden><div class="la-loading" role="status"></div></div></div>';
		}
	}

	public static function phone( string $number = '' ): void {
		$number = $number !== '' ? $number : (string) Options::get( 'header_phone' );
		if ( $number !== '' ) {
			echo '<a class="la-phone" href="' . esc_url( 'tel:' . self::tel( $number ) ) . '">' . Icons::get( 'phone', 18 ) . '<bdi>' . esc_html( $number ) . '</bdi></a>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
	}

	/** Dialable number: Persian and Arabic digits become Latin ones. */
	public static function tel( string $number ): string {
		$number = strtr( $number, array_combine( array( '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹', '٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩' ), array_merge( range( 0, 9 ), range( 0, 9 ) ) ) );

		return preg_replace( '/[^0-9+]/', '', $number );
	}

	public static function cta( string $text = '', string $url = '' ): void {
		$text = $text !== '' ? $text : (string) Options::get( 'header_cta_text' );
		$url  = $url !== '' ? $url : (string) Options::get( 'header_cta_url' );
		if ( $text !== '' ) {
			echo '<a class="la-btn la-cta" href="' . esc_url( $url !== '' ? $url : home_url( '/' ) ) . '">' . esc_html( $text ) . '</a>';
		}
	}

	/** The tagline of the site in large type, with the button of the header. */
	public static function statement(): void {
		$tagline = get_bloginfo( 'description' );
		echo '<div class="la-footer-statement-top"><p class="la-tagline">' . esc_html( $tagline !== '' ? $tagline : get_bloginfo( 'name' ) ) . '</p>';
		self::cta();
		echo '</div>';
	}

	public static function burger(): void {
		echo '<button type="button" class="la-act la-burger" data-la-open="la-menu-drawer" aria-label="' . esc_attr__( 'Menu', 'loyalaxis' ) . '">' . Icons::get( 'menu' ) . '</button>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}

	public static function search_button(): void {
		echo '<button type="button" class="la-act la-search-open" data-la-open="la-search-dialog" aria-label="' . esc_attr__( 'Search', 'loyalaxis' ) . '">' . Icons::get( 'search' ) . '</button>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}

	/** Appearance switch, account and cart, in the order every header design uses. */
	public static function actions(): void {
		echo '<div class="la-actions">';
		Scheme::toggle();
		if ( Options::get( 'header_account' ) ) {
			self::account();
		}
		if ( self::has_cart() ) {
			self::cart();
		}
		self::cta();
		echo '</div>';
	}

	public static function social(): void {
		$labels = array( 'instagram' => __( 'Instagram', 'loyalaxis' ), 'telegram' => __( 'Telegram', 'loyalaxis' ), 'whatsapp' => __( 'WhatsApp', 'loyalaxis' ), 'linkedin' => __( 'LinkedIn', 'loyalaxis' ), 'x' => __( 'X', 'loyalaxis' ) );
		$html   = '';
		foreach ( $labels as $network => $label ) {
			$url = (string) Options::get( 'social_' . $network );
			if ( $url !== '' ) {
				$html .= '<a href="' . esc_url( $url ) . '" rel="noopener" target="_blank" aria-label="' . esc_attr( $label ) . '">' . Icons::get( $network, 20 ) . '</a>';
			}
		}
		if ( $html !== '' ) {
			echo '<div class="la-social">' . $html . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
	}

	public static function contact(): void {
		$rows = array(
			'pin'   => nl2br( esc_html( (string) Options::get( 'footer_address' ) ) ),
			'phone' => Options::get( 'footer_phone' ) ? '<a href="' . esc_url( 'tel:' . self::tel( Options::get( 'footer_phone' ) ) ) . '"><bdi>' . esc_html( Options::get( 'footer_phone' ) ) . '</bdi></a>' : '',
			'mail'  => is_email( Options::get( 'footer_email' ) ) ? '<a href="' . esc_url( 'mailto:' . Options::get( 'footer_email' ) ) . '"><bdi>' . esc_html( Options::get( 'footer_email' ) ) . '</bdi></a>' : '',
		);
		$rows = array_filter( $rows );
		if ( ! $rows ) {
			return;
		}
		echo '<ul class="la-footer-contact">';
		foreach ( $rows as $icon => $html ) {
			echo '<li>' . Icons::get( $icon, 20 ) . '<span>' . $html . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</ul>';
	}

	/** Trust seals: pasted code (Enamad and similar) and images. */
	public static function badges(): void {
		$html = wp_kses_post( Options::get( 'footer_badges' ) );
		foreach ( (array) Options::get( 'footer_seals' ) as $seal ) {
			$image = '<img src="' . esc_url( $seal['image'] ) . '" alt="' . esc_attr( $seal['name'] ) . '" loading="lazy" width="90" height="90">';
			$html .= $seal['url'] !== '' ? '<a href="' . esc_url( $seal['url'] ) . '" target="_blank" rel="noopener">' . $image . '</a>' : $image;
		}
		if ( trim( $html ) !== '' ) {
			echo '<div class="la-badges">' . $html . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
	}

	/** Form of the shop's newsletter plugin. */
	public static function newsletter( string $title = '', string $form = '' ): void {
		$title = $title !== '' ? $title : (string) Options::get( 'footer_newsletter_title' );
		$form  = $form !== '' ? $form : (string) Options::get( 'footer_newsletter' );
		if ( trim( $form ) !== '' ) {
			echo '<div class="la-newsletter">' . ( $title !== '' ? '<h2>' . esc_html( $title ) . '</h2>' : '' ) . do_shortcode( wp_kses_post( $form ) ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
	}

	public static function copyright(): void {
		$text = (string) Options::get( 'footer_copyright' );
		echo '<p class="la-copyright">' . esc_html( $text !== '' ? $text : '© ' . Dates::year() . ' ' . get_bloginfo( 'name' ) ) . '</p>';
	}

	/** Bottom navigation bar on phones. */
	public static function bottom_nav(): void {
		$woo    = class_exists( 'WooCommerce' );
		$orders = $woo ? wc_get_endpoint_url( 'orders', '', self::account_url() ) : '';
		$phone  = self::tel( (string) ( Options::get( 'header_phone' ) ?: Options::get( 'footer_phone' ) ) );
		$items  = array(
			'home'       => array( 'home', __( 'Home', 'loyalaxis' ), home_url( '/' ), '', is_front_page() ),
			'categories' => array( 'grid', __( 'Categories', 'loyalaxis' ), $woo ? wc_get_page_permalink( 'shop' ) : '', 'la-categories-drawer', $woo && ( is_shop() || is_product_taxonomy() ) ),
			'search'     => array( 'search', __( 'Search', 'loyalaxis' ), home_url( '/?s=' ), 'la-search-dialog', is_search() ),
			'cart'       => array( 'cart', __( 'Cart', 'loyalaxis' ), $woo ? wc_get_cart_url() : '', '', $woo && is_cart() ),
			'orders'     => array( 'list', __( 'Orders', 'loyalaxis' ), $orders, '', $woo && is_wc_endpoint_url( 'orders' ) ),
			'account'    => array( 'user', __( 'Account', 'loyalaxis' ), self::account_url(), '', $woo && is_account_page() && ! is_wc_endpoint_url( 'orders' ) ),
			'menu'       => array( 'menu', __( 'Menu', 'loyalaxis' ), '#', 'la-menu-drawer', false ),
			'phone'      => array( 'phone', __( 'Call', 'loyalaxis' ), $phone !== '' ? 'tel:' . $phone : '', '', false ),
		);
		echo '<nav class="la-bottom-nav" aria-label="' . esc_attr__( 'Quick navigation', 'loyalaxis' ) . '">';
		foreach ( array_slice( (array) Options::get( 'mobile_nav_items' ), 0, 5 ) as $key ) {
			if ( empty( $items[ $key ][2] ) ) {
				continue;
			}
			list( $icon, $label, $url, $dialog, $current ) = $items[ $key ];
			echo '<a href="' . esc_url( $url ) . '"' . ( $dialog !== '' ? ' data-la-open="' . esc_attr( $dialog ) . '"' : '' ) . ( $current ? ' aria-current="page"' : '' ) . '><span class="la-nav-icon">' . Icons::get( $icon ) . ( $key === 'cart' ? '<span class="la-count" data-la-count hidden></span>' : '' ) . '</span>' . esc_html( $label ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</nav>';
	}

	public static function dialog_open( string $id, string $title, string $class = 'la-drawer' ): void {
		echo '<dialog id="' . esc_attr( $id ) . '" class="' . esc_attr( $class ) . '" aria-labelledby="' . esc_attr( $id ) . '-title"><div class="la-dialog-head"><h2 id="' . esc_attr( $id ) . '-title">' . esc_html( $title ) . '</h2><button type="button" class="la-act" data-la-close aria-label="' . esc_attr__( 'Close', 'loyalaxis' ) . '">' . Icons::get( 'close' ) . '</button></div><div class="la-dialog-body">'; // phpcs:ignore WordPress.Security.EscapeOutput
	}

	public static function dialog_close(): void {
		echo '</div></dialog>';
	}

	/** Panels opened from the header and the bottom bar. */
	public static function dialogs(): void {
		self::dialog_open( 'la-menu-drawer', __( 'Menu', 'loyalaxis' ) );
		self::menu( 'mobile', 'la-menu-tree' );
		self::phone();
		self::cta();
		if ( Options::get( 'scheme_toggle' ) ) {
			echo '<div class="la-scheme-row"><span>' . esc_html__( 'Dark appearance', 'loyalaxis' ) . '</span>';
			Scheme::toggle();
			echo '</div>';
		}
		self::dialog_close();

		self::dialog_open( 'la-search-dialog', __( 'Search', 'loyalaxis' ), 'la-drawer la-drawer-top' );
		self::search( 'la-search-dialog-input' );
		self::dialog_close();

		if ( ! class_exists( 'WooCommerce' ) ) {
			return;
		}
		self::dialog_open( 'la-categories-drawer', __( 'Categories', 'loyalaxis' ) );
		self::menu( 'categories', 'la-menu-tree' );
		self::dialog_close();

		self::dialog_open( 'la-cart-drawer', __( 'Cart', 'loyalaxis' ), Options::get( 'cart_action' ) === 'drawer' ? 'la-drawer la-drawer-end' : 'la-drawer la-drawer-end la-drop' );
		echo '<div data-la-minicart></div>';
		self::dialog_close();

		self::dialog_open( 'la-options-dialog', __( 'Choose options', 'loyalaxis' ), 'la-drawer la-sheet' );
		echo '<div data-la-options></div>';
		self::dialog_close();
	}
}
