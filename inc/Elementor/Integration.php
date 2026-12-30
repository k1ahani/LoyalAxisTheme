<?php

namespace LoyalAxisTheme\Elementor;

use LoyalAxisTheme\Sections\Library;

defined( 'ABSPATH' ) || exit;

/** Theme Builder locations and the theme's Elementor widgets. */
final class Integration {

	const CATEGORY = 'loyalaxis';

	/** Sections for company home pages have a group of their own in the editor. */
	const CATEGORY_COMPANY = 'loyalaxis-company';

	const CATEGORY_CREATIVE = 'loyalaxis-creative';

	/** Section id => widget class. Sections added by a filter bring their own widget class. */
	const SECTIONS = array(
		'hero'         => Widgets\Hero::class,
		'features'     => Widgets\Features::class,
		'banners'      => Widgets\Banners::class,
		'services'     => Widgets\Services::class,
		'steps'        => Widgets\Steps::class,
		'stats'        => Widgets\Stats::class,
		'team'         => Widgets\Team::class,
		'testimonials' => Widgets\Testimonials::class,
		'faq'          => Widgets\Faq::class,
		'cta'          => Widgets\Cta::class,
		'posts'        => Widgets\Posts::class,
		'contact'      => Widgets\Contact::class,
		'pricing'      => Widgets\Pricing::class,
		'text'         => Widgets\Text::class,
		'categories'   => Widgets\Categories::class,
		'products'     => Widgets\Products::class,
		'spotlight'    => Widgets\Spotlight::class,
		'story'        => Widgets\Story::class,
		'timeline'     => Widgets\Timeline::class,
		'channels'     => Widgets\Channels::class,
		'locations'    => Widgets\Locations::class,
		'policy-head'  => Widgets\PolicyHead::class,
		'policy'       => Widgets\Policy::class,
		'data-use'     => Widgets\DataUse::class,
		'duo'          => Widgets\Duo::class,
		'shipping'     => Widgets\Shipping::class,
		'payments'     => Widgets\Payments::class,
		'course-hero'   => Widgets\CourseHero::class,
		'courses'       => Widgets\Courses::class,
		'course-focus'  => Widgets\CourseFocus::class,
		'course-player' => Widgets\CoursePlayer::class,
		'learning-path' => Widgets\LearningPath::class,
		'corp-hero'     => Widgets\CorpHero::class,
		'corp-clients'  => Widgets\CorpClients::class,
		'corp-services' => Widgets\CorpServices::class,
		'corp-benefits' => Widgets\CorpBenefits::class,
		'corp-explorer' => Widgets\CorpExplorer::class,
		'corp-projects' => Widgets\CorpProjects::class,
		'corp-compare'  => Widgets\CorpCompare::class,
		'corp-figures'  => Widgets\CorpFigures::class,
		'corp-process'  => Widgets\CorpProcess::class,
		'corp-quotes'   => Widgets\CorpQuotes::class,
		'corp-plans'    => Widgets\CorpPlans::class,
		'corp-team'     => Widgets\CorpTeam::class,
		'corp-faq'      => Widgets\CorpFaq::class,
		'corp-cta'      => Widgets\CorpCta::class,
		'fx-hero'       => Widgets\FxHero::class,
		'fx-scene'      => Widgets\FxScene::class,
		'fx-gallery'    => Widgets\FxGallery::class,
		'fx-stack'      => Widgets\FxStack::class,
		'fx-marquee'    => Widgets\FxMarquee::class,
		'fx-profile'    => Widgets\FxProfile::class,
		'fx-resume'     => Widgets\FxResume::class,
	);

	public static function boot(): void {
		add_action( 'elementor/theme/register_locations', static function ( $manager ) {
			$manager->register_all_core_location();
		} );
		add_action( 'elementor/elements/categories_registered', static function ( $manager ) {
			$manager->add_category( self::CATEGORY, array( 'title' => __( 'LoyalAxis', 'loyalaxis' ), 'icon' => 'eicon-site-identity' ) );
			$manager->add_category( self::CATEGORY_COMPANY, array( 'title' => __( 'LoyalAxis: company website', 'loyalaxis' ), 'icon' => 'eicon-site-identity' ) );
			$manager->add_category( self::CATEGORY_CREATIVE, array( 'title' => __( 'LoyalAxis: creative and personal', 'loyalaxis' ), 'icon' => 'eicon-site-identity' ) );
		} );
		add_action( 'elementor/widgets/register', array( __CLASS__, 'widgets' ) );
		if ( did_action( 'elementor/loaded' ) ) {
			LibrarySource::boot();
		}
	}

	public static function widgets( $manager ): void {
		// Several small widget classes share these two files, so they are not autoloaded.
		require_once __DIR__ . '/section-widgets.php';
		require_once __DIR__ . '/part-widgets.php';

		foreach ( apply_filters( 'loyalaxis_section_widgets', self::SECTIONS ) as $id => $class ) {
			if ( Library::get( $id ) && class_exists( $class ) ) {
				$manager->register( new $class() );
			}
		}
		foreach ( Widgets\Part::classes() as $class ) {
			$manager->register( new $class() );
		}
	}

	/** Theme sections as Elementor page data: one container and one widget per section. */
	public static function page_data( array $sections ): array {
		$data = array();
		foreach ( $sections as $row ) {
			$section = Library::get( (string) $row[0] );
			if ( $section ) {
				$fields = $section->fields();
				$values = (array) ( $row[1] ?? array() );
				// Fields the template leaves out stay empty instead of taking the widget's starter text.
				foreach ( $fields as $key => $field ) {
					if ( ! isset( $values[ $key ] ) && in_array( $field[0], array( 'text', 'textarea', 'repeater' ), true ) ) {
						$values[ $key ] = $field[2] ?? '';
					}
				}
				$anchor = (string) ( $values[ Library::ANCHOR ] ?? '' );
				unset( $values[ Library::ANCHOR ] );
				$data[] = self::container( array( self::widget( 'loyalaxis-' . $row[0], self::to_controls( $fields, $values ) ) ), $anchor !== '' ? array( '_element_id' => $anchor ) : array() );
			}
		}

		return $data;
	}

	public static function widget( string $type, array $settings = array() ): array {
		return array( 'id' => self::id(), 'elType' => 'widget', 'widgetType' => $type, 'settings' => $settings, 'elements' => array() );
	}

	public static function container( array $elements, array $settings = array(), bool $inner = false ): array {
		return array(
			'id'       => self::id(),
			'elType'   => 'container',
			'isInner'  => $inner,
			'settings' => $settings + array(
				'content_width' => 'full',
				'padding'       => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true ),
			),
			'elements' => $elements,
		);
	}

	private static function id(): string {
		return substr( md5( uniqid( '', true ) ), 0, 7 );
	}

	/** Section settings in the shape Elementor stores its controls. */
	private static function to_controls( array $fields, array $values ): array {
		$out = array();
		foreach ( $values as $key => $value ) {
			$type = $fields[ $key ][0] ?? '';
			if ( $type === 'image' ) {
				$value = is_array( $value ) ? $value : array( 'url' => $value, 'id' => '' );
			} elseif ( $type === 'url' ) {
				$value = array( 'url' => $value, 'is_external' => '', 'nofollow' => '' );
			} elseif ( $type === 'toggle' ) {
				$value = $value ? 'yes' : '';
			} elseif ( $type === 'categories' ) {
				$value = array_map( 'strval', (array) $value );
			} elseif ( $type === 'repeater' ) {
				$rows = array();
				foreach ( (array) $value as $row ) {
					$rows[] = array( '_id' => self::id() ) + self::to_controls( $fields[ $key ][3], (array) $row );
				}
				$value = $rows;
			}
			$out[ $key ] = $value;
		}

		return $out;
	}
}
