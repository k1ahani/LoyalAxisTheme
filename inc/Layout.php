<?php

namespace LoyalAxisTheme;

use LoyalAxisTheme\Settings\Options;

defined( 'ABSPATH' ) || exit;

/** Chooses between an Elementor Theme Builder template and the theme's own design. */
final class Layout {

	/** Whether Elementor Theme Builder printed a template for the location. */
	public static function builder( string $location ): bool {
		return ! Preview::template() && function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( $location );
	}

	/** Whether a Theme Builder template will be used for the location, without printing it. */
	public static function has_builder( string $location ): bool {
		return ! Preview::template() && class_exists( '\ElementorPro\Modules\ThemeBuilder\Module' ) && \ElementorPro\Modules\ThemeBuilder\Module::instance()->get_conditions_manager()->get_documents_for_location( $location );
	}

	public static function header( string $design = '' ): void {
		if ( $design === '' && self::builder( 'header' ) ) {
			return;
		}
		if ( Theme::is_focus_page() && $design === '' ) {
			get_template_part( 'template-parts/header/focus' );

			return;
		}
		$announcement = (string) Options::get( 'topbar_text' );
		if ( $announcement !== '' ) {
			echo '<div class="la-announce"><div class="la-container">' . esc_html( $announcement ) . '</div></div>';
		}
		$design = $design !== '' ? $design : (string) Options::get( 'header_layout' );
		echo '<header class="la-header la-header-' . esc_attr( $design ) . ( Options::get( 'header_sticky' ) ? ' is-sticky' : '' ) . '">';
		get_template_part( 'template-parts/header/' . $design );
		echo '</header>';
		if ( Options::get( 'mobile_search' ) && Options::get( 'header_search' ) ) {
			echo '<div class="la-mobile-search la-container">';
			Elements::search( 'la-search-mobile' );
			echo '</div>';
		}
	}

	public static function footer( string $design = '' ): void {
		$inline = $design !== '';
		if ( ! $inline && Theme::is_focus_page() ) {
			return;
		}
		if ( ! $inline ) {
			Elements::slogan();
		}
		if ( $inline || ! self::builder( 'footer' ) ) {
			$design = $inline ? $design : (string) Options::get( 'footer_layout' );
			echo '<footer class="la-footer la-footer-' . esc_attr( $design ) . '"><div class="la-container">';
			get_template_part( 'template-parts/footer/' . $design );
			echo '</div></footer>';
		}
		if ( $inline ) {
			return;
		}
		if ( Options::get( 'mobile_nav' ) ) {
			Elements::bottom_nav();
		}
		// Needed with a Theme Builder header too: its widgets open the same panels.
		Elements::dialogs();
	}
}
