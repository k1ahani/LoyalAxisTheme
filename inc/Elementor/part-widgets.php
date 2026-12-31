<?php
/**
 * Elementor widgets for headers, footers and shop templates.
 *
 * @package LoyalAxis
 */

namespace LoyalAxisTheme\Elementor\Widgets;

use LoyalAxisTheme\Edition;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Widget_Base;
use LoyalAxisTheme\Elementor\Integration;
use LoyalAxisTheme\Elements;
use LoyalAxisTheme\Layout;
use LoyalAxisTheme\Scheme;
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
		$classes = array( Header_Design::class, Footer_Design::class, Logo::class, Menu::class, Search_Box::class, Account_Link::class, Phone_Link::class, Contact_List::class, Social_Links::class, Breadcrumb::class, Scheme_Switch::class, Newsletter::class, Trust_Badges::class, Copyright_Line::class, Tagline::class, Post_List::class, Post_Page::class );
		if ( class_exists( 'WooCommerce' ) ) {
			$classes = array_merge( $classes, array( Cart_Link::class, Product_Archive::class, Product_Page::class ) );
			if ( Edition::full() ) {
				$classes[] = Product_Installments::class;
			}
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
		if ( $controls ) {
			$this->start_controls_section( 'content', array( 'label' => $this->get_title() ) );
			foreach ( $controls as $key => $control ) {
				$this->add_control( $key, $control );
			}
			$this->end_controls_section();
		}
		$this->start_controls_section( 'style', array( 'label' => __( 'Style', 'loyalaxis' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_control( 'color', array( 'label' => __( 'Text', 'loyalaxis' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}}' => 'color: {{VALUE}};' ) ) );
		$this->add_control( 'main_color', array( 'label' => __( 'Main color', 'loyalaxis' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}}' => '--la-primary: {{VALUE}};' ) ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'text', 'selector' => '{{WRAPPER}}, {{WRAPPER}} a, {{WRAPPER}} p' ) );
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

class Scheme_Switch extends Part {
	const NAME = 'scheme';
	const ICON = 'eicon-adjust';

	public function get_title() {
		return __( 'Light and dark switch', 'loyalaxis' );
	}

	protected function render() {
		Scheme::toggle();
	}
}

class Newsletter extends Part {
	const NAME = 'newsletter';
	const ICON = 'eicon-email-field';

	public function get_title() {
		return __( 'Newsletter form', 'loyalaxis' );
	}

	protected function options(): array {
		return array(
			'title' => array( 'label' => __( 'Title', 'loyalaxis' ), 'type' => Controls_Manager::TEXT ),
			'form'  => array( 'label' => __( 'Form shortcode', 'loyalaxis' ), 'type' => Controls_Manager::TEXTAREA, 'description' => __( 'Empty: the form from the theme settings.', 'loyalaxis' ) ),
		);
	}

	protected function render() {
		Elements::newsletter( (string) $this->get_settings_for_display( 'title' ), (string) $this->get_settings_for_display( 'form' ) );
	}
}

class Trust_Badges extends Part {
	const NAME = 'badges';
	const ICON = 'eicon-lock-user';

	public function get_title() {
		return __( 'Trust badges', 'loyalaxis' );
	}

	protected function render() {
		Elements::badges();
	}
}

class Copyright_Line extends Part {
	const NAME = 'copyright';
	const ICON = 'eicon-footer';

	public function get_title() {
		return __( 'Copyright line', 'loyalaxis' );
	}

	protected function render() {
		Elements::copyright();
	}
}

class Tagline extends Part {
	const NAME = 'tagline';
	const ICON = 'eicon-animated-headline';

	public function get_title() {
		return __( 'Tagline with button', 'loyalaxis' );
	}

	protected function render() {
		Elements::statement();
	}
}

class Post_List extends Part {
	const NAME = 'post-list';
	const ICON = 'eicon-archive-posts';

	public function get_title() {
		return __( 'Blog list', 'loyalaxis' );
	}

	protected function options(): array {
		return array( 'design' => self::designs( 'blog_layout' ) );
	}

	protected function render() {
		get_template_part( 'template-parts/post-list', null, array( 'design' => (string) $this->get_settings_for_display( 'design' ) ) );
	}
}

class Post_Page extends Part {
	const NAME = 'post';
	const ICON = 'eicon-post-content';

	public function get_title() {
		return __( 'Article', 'loyalaxis' );
	}

	protected function options(): array {
		return array( 'design' => self::designs( 'post_layout' ) );
	}

	protected function render() {
		global $post;
		if ( ! $post instanceof \WP_Post || $post->post_type === 'elementor_library' ) {
			echo '<p>' . esc_html__( 'The article being viewed appears here.', 'loyalaxis' ) . '</p>';

			return;
		}
		get_template_part( 'template-parts/post-single', null, array( 'design' => (string) $this->get_settings_for_display( 'design' ) ) );
	}
}

class Product_Page extends Part {
	const NAME = 'product';
	const ICON = 'eicon-product-info';

	public function get_title() {
		return __( 'Product page', 'loyalaxis' );
	}

	protected function options(): array {
		return array( 'design' => self::designs( 'product_layout' ) );
	}

	protected function render() {
		global $product;
		$product = wc_get_product();
		if ( ! $product ) {
			echo '<p>' . esc_html__( 'The product being viewed appears here.', 'loyalaxis' ) . '</p>';

			return;
		}
		echo '<div class="la-product-' . esc_attr( $this->get_settings_for_display( 'design' ) ) . '"><div class="la-product-page">';
		wc_get_template_part( 'content', 'single-product' );
		echo '</div></div>';
	}
}

class Cart_Link extends Part {
	const NAME = 'cart';
	const ICON = 'eicon-cart';

	public function get_title() {
		return __( 'Cart with panel', 'loyalaxis' );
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
		return array(
			'design'  => self::designs( 'shop_layout' ),
			'heading' => array( 'label' => __( 'Show the title and description', 'loyalaxis' ), 'type' => Controls_Manager::SWITCHER ),
		);
	}

	protected function render() {
		// The list belongs to the shop or category being viewed; other pages have none.
		if ( ! is_shop() && ! is_product_taxonomy() ) {
			if ( current_user_can( 'edit_posts' ) ) {
				echo '<p>' . esc_html__( 'The products of the shop or category appear here.', 'loyalaxis' ) . '</p>';
			}

			return;
		}
		if ( $this->get_settings_for_display( 'heading' ) === 'yes' ) {
			do_action( 'woocommerce_shop_loop_header' );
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
		if ( Edition::full() && Installments::enabled() ) {
			Installments::product();
		}
	}
}
