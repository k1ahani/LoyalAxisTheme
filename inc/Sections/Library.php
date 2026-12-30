<?php

namespace LoyalAxisTheme\Sections;

use LoyalAxisTheme\Assets;

defined( 'ABSPATH' ) || exit;

/**
 * Page sections. Each one is a class with its fields and its markup, and is used three ways:
 * as an Elementor widget, on a page without Elementor (list in META), and in template previews.
 * Add your own with the `loyalaxis_sections` filter.
 */
final class Library {

	const META = '_loyalaxis_sections';

	/** Setting of any section: the name a menu link such as #work jumps to. In Elementor it is the CSS ID of the container. */
	const ANCHOR = '_anchor';

	/** Sections that need the course styles and script. */
	const COURSES = array( 'course-hero', 'courses', 'course-focus', 'course-player', 'learning-path' );

	private static $sections;

	/** @return array<string,Section> */
	public static function all(): array {
		if ( self::$sections === null ) {
			$classes = array( Hero::class, Features::class, Banners::class, Services::class, Steps::class, Stats::class, Team::class, Testimonials::class, Faq::class, Cta::class, Posts::class, Contact::class, Pricing::class, Text::class, Story::class, Timeline::class, Channels::class, Locations::class, PolicyHead::class, Policy::class, DataUse::class, Duo::class, Shipping::class, Payments::class, Corp\Hero::class, Corp\Clients::class, Corp\Services::class, Corp\Benefits::class, Corp\Explorer::class, Corp\Projects::class, Corp\Compare::class, Corp\Figures::class, Corp\Process::class, Corp\Quotes::class, Corp\Plans::class, Corp\Team::class, Corp\Faq::class, Corp\Cta::class, Fx\Hero::class, Fx\Scene::class, Fx\Gallery::class, Fx\Stack::class, Fx\Marquee::class, Fx\Profile::class, Fx\Resume::class );
			if ( class_exists( 'WooCommerce' ) ) {
				$classes = array_merge( $classes, array( Categories::class, Products::class, Spotlight::class, CourseHero::class, Courses::class, CourseFocus::class, CoursePlayer::class, LearningPath::class ) );
			}
			self::$sections = array();
			foreach ( apply_filters( 'loyalaxis_sections', $classes ) as $class ) {
				$section = new $class();
				if ( $section instanceof Section ) {
					self::$sections[ $section->id() ] = $section;
				}
			}
		}

		return self::$sections;
	}

	public static function get( string $id ): ?Section {
		return self::all()[ $id ] ?? null;
	}

	/** Whether a page shows one of the course sections, from its section list or its Elementor data. */
	public static function has_courses( int $page_id ): bool {
		return self::shows( $page_id, self::COURSES );
	}

	/** Whether a page shows a section that needs the given style sheet and script. */
	public static function needs( int $page_id, string $asset ): bool {
		return self::shows( $page_id, array_keys( array_filter( self::all(), static function ( $section ) use ( $asset ) {
			return $section->asset() === $asset;
		} ) ) );
	}

	private static function shows( int $page_id, array $ids ): bool {
		$template = \LoyalAxisTheme\Preview::template();
		$list     = $template ? (array) $template['home'] : (array) get_post_meta( $page_id, self::META, true );
		if ( array_intersect( array_filter( array_column( $list, 0 ), 'is_string' ), $ids ) ) {
			return true;
		}
		$data = $template ? '' : get_post_meta( $page_id, '_elementor_data', true );
		foreach ( is_string( $data ) && $data !== '' ? $ids : array() as $id ) {
			if ( strpos( $data, '"loyalaxis-' . $id . '"' ) !== false ) {
				return true;
			}
		}

		return false;
	}

	/** @param array $list Rows of array( section id, settings, hidden ). */
	public static function render_all( array $list ): void {
		$list = array_values( array_filter( $list, static function ( $row ) {
			return empty( $row[2] );
		} ) );
		foreach ( $list as $i => $row ) {
			$section = self::get( (string) ( $row[0] ?? '' ) );
			if ( $section ) {
				$settings = (array) ( $row[1] ?? array() );
				if ( empty( $settings[ self::ANCHOR ] ) ) {
					$section->output( $settings, $i === 0 );
					continue;
				}
				ob_start();
				$section->output( $settings, $i === 0 );
				echo preg_replace( '/<section /', '<section id="' . esc_attr( $settings[ self::ANCHOR ] ) . '" ', (string) ob_get_clean(), 1 ); // phpcs:ignore WordPress.Security.EscapeOutput
			}
		}
	}

	public static function enqueue(): void {
		Assets::style( 'sections' );
		Assets::script( 'sections', array( 'loyalaxis-theme' ) );
	}
}
