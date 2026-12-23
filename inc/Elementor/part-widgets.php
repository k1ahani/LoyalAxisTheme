<?php
/**
 * Elementor widgets for headers, footers and shop templates.
 *
 * @package LoyalAxis
 */

namespace LoyalAxisTheme\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;
use LoyalAxisTheme\Elementor\Integration;
use LoyalAxisTheme\Elements;
use LoyalAxisTheme\Layout;
use LoyalAxisTheme\Seo;
use LoyalAxisTheme\Settings\Schema;
use LoyalAxisTheme\Woo\Archive;
use LoyalAxisTheme\Woo\Installments;

defined( 'ABSPATH' ) || exit;

abstract class Part extends Widget_Base {

	const NAME = '';
	const ICON = 'eicon-site-identity';

	/** @return string[] */
	public static function classes(): array {
		$classes = array( Header_Design::class, Footer_Design::class, Logo::class, Menu::class, Search_Box::class, Account_Link::class, Phone_Link::class, Contact_List::class, Social_Links::class, Breadcrumb::class );
		if ( class_exists( 'WooCommerce' ) ) {
			$classes = array_merge( $classes, array( Cart_Link::class, Product_Archive::class, Product_Installments::class ) );
		}

		return $classes;
	}

	public function get_name() {
		return 'loyalaxis-' . static::NAME;
	}

	public function get_icon() {
		return static::ICON;
	}

	public function get_categories() {
		return array( Integration::CATEGORY );
	}

	protected function is_dynamic_content(): bool {
		return true;
	}

	public function has_widget_inner_wrapper(): bool {
		return false;
	}

	protected function register_controls() {
		$controls = $this->options();
		if ( ! $controls ) {
			return;
		}
		$this->start_controls_section( 'content', array( 'label' => $this->get_title() ) );
		foreach ( $controls as $key => $control ) {
			$this->add_control( $key, $control );
		}
		$this->end_controls_section();
	}

	protected function options(): array {
		return array();
	}

	/** Choices of a design setting, so a new design appears here by itself. */
	protected static function designs( string $setting ): array {
		return array( 'label' => __( 'Design', 'loyalaxis' ), 'type' => Controls_Manager::SELECT, 'options' => Schema::fields()[ $setting ]['choices'], 'default' => Schema::fields()[ $setting ]['default'] );
	}
}

class Header_Design extends Part {
	const NAME = 'header';
	const ICON = 'eicon-header';

	public function get_title() {
		return __( 'Ready-made header', 'loyalaxis' );
	}

	protected function options(): array {
		return array( 'design' => self::designs( 'header_layout' ) );
	}

	protected function render() {
		Layout::header( (string) $this->get_settings_for_display( 'design' ) );
	}
}

class Footer_Design extends Part {
	const NAME = 'footer';
	const ICON = 'eicon-footer';

	public function get_title() {
		return __( 'Ready-made footer', 'loyalaxis' );
	}

	protected function options(): array {
		return array( 'design' => self::designs( 'footer_layout' ) );
	}

	protected function render() {
		Layout::footer( (string) $this->get_settings_for_display( 'design' ) );
	}
}

class Logo extends Part {
	const NAME = 'logo';
	const ICON = 'eicon-site-logo';

	public function get_title() {
		return __( 'Site logo', 'loyalaxis' );
	}

	protected function options(): array {
		return array(
			'footer' => array( 'label' => __( 'Use the footer logo', 'loyalaxis' ), 'type' => Controls_Manager::SWITCHER ),
			'width'  => array( 'label' => __( 'Logo width', 'loyalaxis' ), 'type' => Controls_Manager::SLIDER, 'range' => array( 'px' => array( 'min' => 40, 'max' => 320 ) ), 'selectors' => array( '{{WRAPPER}}' => '--la-logo-w: {{SIZE}}px;' ) ),
		);
	}

	protected function render() {
		Elements::logo( $this->get_settings_for_display( 'footer' ) === 'yes' );
	}
}

class Menu extends Part {
	const NAME = 'menu';
	const ICON = 'eicon-nav-menu';

	public function get_title() {
		return __( 'Site menu', 'loyalaxis' );
	}

	protected function options(): array {
		return array(
			'location' => array( 'label' => __( 'Menu', 'loyalaxis' ), 'type' => Controls_Manager::SELECT, 'options' => get_registered_nav_menus(), 'default' => 'primary' ),
			'vertical' => array( 'label' => __( 'One item per line', 'loyalaxis' ), 'type' => Controls_Manager::SWITCHER ),
		);
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		if ( $s['vertical'] === 'yes' ) {
			Elements::menu( $s['location'], 'la-footer-menu', 1 );

			return;
		}
		Elements::burger();
		echo '<nav class="la-nav" aria-label="' . esc_attr( get_registered_nav_menus()[ $s['location'] ] ?? '' ) . '">';
		Elements::menu( $s['location'] );
		echo '</nav>';
	}
}

class Search_Box extends Part {
	const NAME = 'search';
	const ICON = 'eicon-search';

	public function get_title() {
		return __( 'Search with suggestions', 'loyalaxis' );
	}

	protected function render() {
		Elements::search( 'la-search-' . $this->get_id() );
	}
}

class Account_Link extends Part {
	const NAME = 'account';
	const ICON = 'eicon-my-account';

	public function get_title() {
		return __( 'Account link', 'loyalaxis' );
	}

	protected function render() {
		Elements::account();
	}
}

class Phone_Link extends Part {
	const NAME = 'phone';
	const ICON = 'eicon-headphones';

	public function get_title() {
		return __( 'Phone number', 'loyalaxis' );
	}

	protected function options(): array {
		return array( 'number' => array( 'label' => __( 'Phone number', 'loyalaxis' ), 'type' => Controls_Manager::TEXT, 'description' => __( 'Empty: the number from the theme settings.', 'loyalaxis' ) ) );
	}

	protected function render() {
		Elements::phone( (string) $this->get_settings_for_display( 'number' ) );
	}
}

class Contact_List extends Part {
	const NAME = 'contact-list';
	const ICON = 'eicon-bullet-list';

	public function get_title() {
		return __( 'Contact details', 'loyalaxis' );
	}

	protected function render() {
		Elements::contact();
	}
}

class Social_Links extends Part {
	const NAME = 'social';
	const ICON = 'eicon-social-icons';

	public function get_title() {
		return __( 'Social links', 'loyalaxis' );
	}

	protected function render() {
		Elements::social();
	}
}

class Breadcrumb extends Part {
	const NAME = 'breadcrumb';
	const ICON = 'eicon-product-breadcrumbs';

	public function get_title() {
		return __( 'Breadcrumbs', 'loyalaxis' );
	}

	protected function render() {
		Seo::breadcrumb();
	}
}

class Cart_Link extends Part {
	const NAME = 'cart';
	const ICON = 'eicon-cart';

	public function get_title() {
		return __( 'Cart with side panel', 'loyalaxis' );
	}

	protected function render() {
		Elements::cart();
	}
}

class Product_Archive extends Part {
	const NAME = 'product-archive';
	const ICON = 'eicon-archive-posts';

	public function get_title() {
		return __( 'Product list with filters', 'loyalaxis' );
	}

	protected function options(): array {
		return array( 'design' => self::designs( 'shop_layout' ) );
	}

	protected function render() {
		// The list belongs to the shop or category being viewed; other pages have none.
		if ( ! is_shop() && ! is_product_taxonomy() ) {
			if ( current_user_can( 'edit_posts' ) ) {
				echo '<p>' . esc_html__( 'The products of the shop or category appear here.', 'loyalaxis' ) . '</p>';
			}

			return;
		}
		Archive::render( (string) $this->get_settings_for_display( 'design' ) );
	}
}

class Product_Installments extends Part {
	const NAME = 'installments';
	const ICON = 'eicon-price-list';

	public function get_title() {
		return __( 'Installment plan', 'loyalaxis' );
	}

	protected function render() {
		if ( Installments::enabled() ) {
			Installments::product();
		}
	}
}
