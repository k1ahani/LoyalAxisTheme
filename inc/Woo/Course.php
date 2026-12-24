<?php

namespace LoyalAxisTheme\Woo;

use LoyalAxisTheme\Assets;
use LoyalAxisTheme\Icons;
use LoyalAxisTheme\Sections\Library;
use LoyalAxisTheme\Settings\Options;

defined( 'ABSPATH' ) || exit;

/**
 * Products that sell an online course get a landing page with the chapters and lessons of the course.
 * The LMS module of LoyalAxis answers the `loyalaxis_courses` filter; without an answer a product
 * keeps the normal product page, so nothing here invents lessons.
 */
final class Course {

	private static $courses = array();

	public static function boot(): void {
		add_filter( 'wc_get_template_part', array( __CLASS__, 'template' ), 10, 3 );
		add_filter( 'body_class', array( __CLASS__, 'body_class' ), 20 );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'register' ), 5 );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue' ), 25 );
		add_action( 'wp_head', array( __CLASS__, 'structured_data' ), 6 );
	}

	/** @return array[] Courses a product sells, as described in docs/courses.md. */
	public static function of( $product ): array {
		if ( ! $product instanceof \WC_Product || ! $product->get_id() ) {
			return array();
		}
		$id = $product->get_id();
		if ( ! isset( self::$courses[ $id ] ) ) {
			self::$courses[ $id ] = array_values( array_filter( (array) apply_filters( 'loyalaxis_courses', array(), $product ), static function ( $course ) {
				return ! empty( $course['chapters'] );
			} ) );
		}

		return self::$courses[ $id ];
	}

	/** The courses of the product page being viewed, when it uses the course design. */
	private static function current(): array {
		return is_product() && Options::get( 'course_page' ) ? self::of( wc_get_product( get_queried_object_id() ) ) : array();
	}

	public static function template( $file, $slug, $name ) {
		if ( $slug !== 'content' || $name !== 'single-product' || ! Options::get( 'course_page' ) || ! self::of( $GLOBALS['product'] ?? null ) ) {
			return $file;
		}

		return locate_template( 'template-parts/course.php' ) ?: $file;
	}

	public static function body_class( array $classes ): array {
		$courses = self::current();
		if ( ! $courses ) {
			return $classes;
		}
		$classes[] = 'la-course-page';

		// Someone who has the course sees their progress in place of the purchase bar.
		return self::owned( $courses ) ? array_diff( $classes, array( 'la-sticky-buy' ) ) : $classes;
	}

	public static function enqueue(): void {
		if ( self::current() || Library::has_courses( (int) get_queried_object_id() ) ) {
			wp_enqueue_style( 'loyalaxis-courses' );
			wp_enqueue_script( 'loyalaxis-courses' );
		}
	}

	/** Registered on every page, so an Elementor widget can ask for them anywhere. */
	public static function register(): void {
		wp_register_style( 'loyalaxis-courses', Assets::url( 'css/courses.css' ), array( 'loyalaxis' ), Assets::version( 'css/courses.css' ) );
		wp_register_script( 'loyalaxis-courses', Assets::url( 'js/courses.js' ), array( 'loyalaxis-theme' ), Assets::version( 'js/courses.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
		wp_localize_script( 'loyalaxis-courses', 'loyalaxisCourses', array(
			'preview' => rest_url( 'loyalaxis/v1/course-preview' ),
			'nonce'   => is_user_logged_in() ? wp_create_nonce( 'wp_rest' ) : '',
			'i18n'    => array(
				'close'   => __( 'Close', 'loyalaxis' ),
				'loading' => __( 'Loading the lesson…', 'loyalaxis' ),
				'failed'  => __( 'The lesson could not be opened. Try again later.', 'loyalaxis' ),
				'media'   => __( 'This browser cannot play the file. The lesson also opens in the course player.', 'loyalaxis' ),
				'pdf'     => __( 'Open the PDF', 'loyalaxis' ),
				'openAll' => __( 'Open all chapters', 'loyalaxis' ),
				'closeAll' => __( 'Close all chapters', 'loyalaxis' ),
				'copied'  => __( 'Copied', 'loyalaxis' ),
			),
		) );
	}

	/** Whether the visitor has all courses of the product. */
	public static function owned( array $courses ): bool {
		return $courses && ! in_array( false, array_map( static function ( $course ) {
			return ! empty( $course['enrolled'] );
		}, $courses ), true );
	}

	/** Totals over all courses of a product. */
	public static function totals( array $courses ): array {
		$types = array();
		$free  = 0;
		foreach ( $courses as $course ) {
			foreach ( $course['types'] as $type => $count ) {
				$types[ $type ] = ( $types[ $type ] ?? 0 ) + $count;
			}
			foreach ( $course['chapters'] as $chapter ) {
				$free += count( array_filter( array_column( $chapter['lessons'], 'free' ) ) );
			}
		}
		$days = array_unique( array_column( $courses, 'access_days' ), SORT_REGULAR );

		return array(
			'chapters'    => array_sum( array_map( 'count', array_column( $courses, 'chapters' ) ) ),
			'lessons'     => array_sum( array_column( $courses, 'lessons' ) ),
			'duration'    => array_sum( array_column( $courses, 'duration' ) ),
			'types'       => $types,
			'free'        => $free,
			'access_days' => count( $days ) === 1 ? reset( $days ) : null,
			'certificate' => ! in_array( false, array_column( $courses, 'certificate' ), true ),
		);
	}

	/** The first free video, sound or text of the courses, for the button on the cover. */
	public static function first_preview( array $courses ): array {
		$found = array();
		foreach ( $courses as $course ) {
			foreach ( $course['chapters'] as $chapter ) {
				foreach ( $chapter['lessons'] as $lesson ) {
					if ( $lesson['free'] === 'web' ) {
						if ( $lesson['type'] === 'video' ) {
							return $lesson;
						}
						$found = $found ?: $lesson;
					}
				}
			}
		}

		return $found;
	}

	public static function duration( int $seconds ): string {
		$minutes = (int) ceil( $seconds / 60 );
		$hours   = intdiv( $minutes, 60 );
		$rest    = $minutes % 60;
		/* translators: %s: number of minutes */
		$short = sprintf( __( '%s min', 'loyalaxis' ), number_format_i18n( $rest ) );
		if ( ! $hours ) {
			return $short;
		}
		/* translators: %s: number of hours */
		$long = sprintf( _n( '%s hour', '%s hours', $hours, 'loyalaxis' ), number_format_i18n( $hours ) );

		/* translators: 1: hours, 2: minutes, for example "3 hours and 20 min" */
		return $rest ? sprintf( __( '%1$s and %2$s', 'loyalaxis' ), $long, $short ) : $long;
	}

	public static function count_lessons( int $count ): string {
		/* translators: %s: number of lessons */
		return sprintf( _n( '%s lesson', '%s lessons', $count, 'loyalaxis' ), number_format_i18n( $count ) );
	}

	public static function count_chapters( int $count ): string {
		/* translators: %s: number of chapters */
		return sprintf( _n( '%s chapter', '%s chapters', $count, 'loyalaxis' ), number_format_i18n( $count ) );
	}

	/** Icon and "12 videos" for each lesson type. */
	public static function type( string $type, int $count = 1 ): array {
		$n = number_format_i18n( $count );
		switch ( $type ) {
			case 'video':
				/* translators: %s: number of videos */
				return array( 'play', sprintf( _n( '%s video', '%s videos', $count, 'loyalaxis' ), $n ), __( 'Video', 'loyalaxis' ) );
			case 'audio':
				/* translators: %s: number of audio lessons */
				return array( 'headphones', sprintf( _n( '%s audio lesson', '%s audio lessons', $count, 'loyalaxis' ), $n ), __( 'Audio', 'loyalaxis' ) );
			case 'pdf':
				/* translators: %s: number of PDF files */
				return array( 'file', sprintf( _n( '%s PDF', '%s PDFs', $count, 'loyalaxis' ), $n ), __( 'PDF', 'loyalaxis' ) );
			case 'quiz':
				/* translators: %s: number of quizzes */
				return array( 'quiz', sprintf( _n( '%s quiz', '%s quizzes', $count, 'loyalaxis' ), $n ), __( 'Quiz', 'loyalaxis' ) );
			case 'assignment':
				/* translators: %s: number of exercises */
				return array( 'pencil', sprintf( _n( '%s exercise', '%s exercises', $count, 'loyalaxis' ), $n ), __( 'Exercise', 'loyalaxis' ) );
			case 'file':
				/* translators: %s: number of files */
				return array( 'download', sprintf( _n( '%s file', '%s files', $count, 'loyalaxis' ), $n ), __( 'File', 'loyalaxis' ) );
			default:
				/* translators: %s: number of written lessons */
				return array( 'book', sprintf( _n( '%s written lesson', '%s written lessons', $count, 'loyalaxis' ), $n ), __( 'Text', 'loyalaxis' ) );
		}
	}

	/** Number of lessons and length, under the name on a product card. */
	public static function card( \WC_Product $product ): string {
		$totals = $product->get_id() ? (array) apply_filters( 'loyalaxis_course_totals', array(), $product->get_id() ) : array();
		if ( empty( $totals['lessons'] ) ) {
			return '';
		}

		return '<p class="la-card-course"><span>' . Icons::get( 'play', 15 ) . esc_html( self::count_lessons( (int) $totals['lessons'] ) ) . '</span>' . ( $totals['duration'] ? '<span>' . Icons::get( 'clock', 15 ) . esc_html( self::duration( (int) $totals['duration'] ) ) . '</span>' : '' ) . '</p>';
	}

	/** Cover: the product photo, else the cover of the course in the LMS, else the icon of the category. */
	public static function cover( \WC_Product $product, array $courses, bool $first = true ): string {
		$id   = $product->get_image_id() ?: ( $courses[0]['cover_id'] ?? 0 );
		$load = $first ? array( 'loading' => 'eager', 'fetchpriority' => 'high' ) : array( 'loading' => 'lazy' );
		if ( $id && wp_attachment_is_image( $id ) ) {
			return wp_get_attachment_image( $id, 'woocommerce_single', false, $load + array( 'alt' => $product->get_name() ) );
		}
		$photo = Card::photo( $product );
		if ( $photo !== '' ) {
			return '<img src="' . esc_url( $photo ) . '" alt="" loading="' . $load['loading'] . '" decoding="async">';
		}
		$icon = Card::category_icon( $product );

		return '<span class="la-cover-empty">' . Icons::get( $icon !== '' ? $icon : 'cap', 96 ) . '</span>';
	}

	/** Apps that play the lessons. */
	public static function player(): array {
		return array_merge( array( 'apps' => array(), 'site' => '', 'activation' => '' ), (array) apply_filters( 'loyalaxis_course_player', array() ) );
	}

	/** Download buttons of the player, one per platform and store. */
	public static function downloads( array $player ): string {
		$icons = array( 'windows' => 'windows', 'android' => 'android', 'macos' => 'apple', 'ios' => 'apple', 'linux' => 'linux' );
		$html  = '';
		foreach ( $player['apps'] as $app ) {
			foreach ( $app['links'] as $link ) {
				$html .= '<li><a href="' . esc_url( $link['url'] ) . '" rel="nofollow noopener"' . ( $link['store'] ? ' target="_blank"' : '' ) . '>' . Icons::get( $icons[ $app['platform'] ] ?? 'device', 26 ) . '<span><strong>' . esc_html( $app['label'] ) . '</strong><small>' . esc_html( $link['label'] ) . '</small></span></a></li>';
			}
		}

		return $html === '' ? '' : '<ul class="la-apps">' . $html . '</ul>';
	}

	/** Chapters of one course, each with its lessons. */
	public static function curriculum( array $course ): string {
		$html = '<ol class="la-chapters">';
		foreach ( $course['chapters'] as $i => $chapter ) {
			$count = count( $chapter['lessons'] );
			$done  = count( array_filter( array_column( $chapter['lessons'], 'done' ) ) );
			$small = self::count_lessons( $count ) . ( $chapter['duration'] ? ' · ' . self::duration( (int) $chapter['duration'] ) : '' );
			if ( $course['enrolled'] && $done ) {
				/* translators: 1: finished lessons, 2: all lessons */
				$small .= ' · ' . sprintf( __( '%1$s of %2$s done', 'loyalaxis' ), number_format_i18n( $done ), number_format_i18n( $count ) );
			}
			$html .= '<li><details' . ( $i === 0 ? ' open' : '' ) . '><summary><span class="la-chapter-no" aria-hidden="true">' . esc_html( number_format_i18n( $i + 1 ) ) . '</span><span class="la-chapter-name"><strong>' . esc_html( $chapter['title'] ) . '</strong><small>' . esc_html( $small ) . '</small></span>' . Icons::get( 'plus', 20 ) . '</summary><ol class="la-lessons">';
			foreach ( $chapter['lessons'] as $lesson ) {
				$html .= self::lesson( $lesson, ! empty( $course['enrolled'] ) );
			}
			$html .= '</ol></details></li>';
		}

		return $html . '</ol>';
	}

	private static function lesson( array $lesson, bool $enrolled ): string {
		list( $icon, , $name ) = self::type( (string) $lesson['type'] );
		$web   = $lesson['free'] === 'web';
		$state = '';
		if ( $lesson['done'] ) {
			$state = '<span class="la-lesson-tag is-done">' . Icons::get( 'check', 15 ) . esc_html__( 'Done', 'loyalaxis' ) . '</span>';
		} elseif ( $web ) {
			$state = '<span class="la-lesson-tag is-free">' . esc_html__( 'Free', 'loyalaxis' ) . '</span>';
		} elseif ( $lesson['free'] === 'app' ) {
			$state = '<span class="la-lesson-tag is-free">' . esc_html__( 'Free in the player', 'loyalaxis' ) . '</span>';
		} elseif ( ! $enrolled ) {
			$state = '<span class="la-lesson-lock">' . Icons::get( 'lock', 16 ) . '<span class="screen-reader-text">' . esc_html__( 'After purchase', 'loyalaxis' ) . '</span></span>';
		}
		$body = '<span class="la-lesson-icon" title="' . esc_attr( $name ) . '">' . Icons::get( $icon, 18 ) . '<span class="screen-reader-text">' . esc_html( $name ) . '</span></span><span class="la-lesson-name">' . esc_html( $lesson['title'] ) . '</span>' . $state . ( $lesson['duration'] ? '<span class="la-lesson-time">' . esc_html( self::duration( (int) $lesson['duration'] ) ) . '</span>' : '' );

		return '<li>' . ( $web ? '<button type="button" class="la-lesson" data-la-lesson="' . (int) $lesson['id'] . '" aria-haspopup="dialog">' . $body . '</button>' : '<div class="la-lesson">' . $body . '</div>' ) . '</li>';
	}

	/** Course data for search engines; WooCommerce prints the product itself. */
	public static function structured_data(): void {
		$courses = self::current();
		if ( ! $courses || ! Options::get( 'seo_schema' ) ) {
			return;
		}
		$graph = array();
		foreach ( $courses as $course ) {
			$text    = trim( wp_strip_all_tags( $course['description'] !== '' ? $course['description'] : get_the_excerpt( get_queried_object_id() ) ) );
			$graph[] = array_filter( array(
				'@type'             => 'Course',
				'name'              => $course['title'],
				'description'       => wp_html_excerpt( $text !== '' ? $text : $course['title'], 300, '…' ),
				'url'               => get_permalink( get_queried_object_id() ),
				'provider'          => array( '@type' => 'Organization', 'name' => get_bloginfo( 'name' ), 'url' => home_url( '/' ) ),
				'hasCourseInstance' => array_filter( array(
					'@type'          => 'CourseInstance',
					'courseMode'     => 'Online',
					'courseWorkload' => $course['duration'] ? 'PT' . max( 1, (int) ceil( $course['duration'] / 60 ) ) . 'M' : '',
				) ),
			) );
		}
		echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . "</script>\n";
	}
}
