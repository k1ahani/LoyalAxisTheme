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

	/** Sections that need the course styles and script. */
	const COURSES = array( 'course-hero', 'courses', 'course-focus', 'course-player', 'learning-path' );

	private static $sections;

	/** @return array<string,Section> */
	public static function all(): array {
		if ( self::$sections === null ) {
			$classes = array( Hero::class, Features::class, Banners::class, Services::class, Steps::class, Stats::class, Team::class, Testimonials::class, Faq::class, Cta::class, Posts::class, Contact::class, Pricing::class, Text::class, Story::class, Timeline::class, Channels::class, Locations::class, PolicyHead::class, Policy::class, DataUse::class );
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
		$template = \LoyalAxisTheme\Preview::template();
		$list     = $template ? (array) $template['home'] : (array) get_post_meta( $page_id, self::META, true );
		if ( array_intersect( array_filter( array_column( $list, 0 ), 'is_string' ), self::COURSES ) ) {
			return true;
		}
		$data = $template ? '' : get_post_meta( $page_id, '_elementor_data', true );

		return is_string( $data ) && ( strpos( $data, 'loyalaxis-course' ) !== false || strpos( $data, 'loyalaxis-learning-path' ) !== false );
	}

	/** @param array $list Rows of array( section id, settings, hidden ). */
	public static function render_all( array $list ): void {
		$list = array_values( array_filter( $list, static function ( $row ) {
			return empty( $row[2] );
		} ) );
		foreach ( $list as $i => $row ) {
			$section = self::get( (string) ( $row[0] ?? '' ) );
			if ( $section ) {
				$section->output( (array) ( $row[1] ?? array() ), $i === 0 );
			}
		}
	}

	public static function enqueue(): void {
		Assets::style( 'sections' );
		Assets::script( 'sections', array( 'loyalaxis-theme' ) );
	}
}
