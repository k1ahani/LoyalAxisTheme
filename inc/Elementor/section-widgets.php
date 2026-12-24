<?php
/**
 * Elementor widgets of the theme sections. Controls and output come from the section classes.
 *
 * @package LoyalAxis
 */

namespace LoyalAxisTheme\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Widget_Base;
use LoyalAxisTheme\Elementor\Integration;
use LoyalAxisTheme\Icons;
use LoyalAxisTheme\Sections\Library;
use LoyalAxisTheme\Sections\Section;

defined( 'ABSPATH' ) || exit;

abstract class Section_Widget extends Widget_Base {

	const SECTION = '';

	private function section(): Section {
		return Library::get( static::SECTION );
	}

	public function get_name() {
		return 'loyalaxis-' . static::SECTION;
	}

	public function get_title() {
		return $this->section()->title();
	}

	public function get_icon() {
		return $this->section()->icon();
	}

	public function get_categories() {
		return array( Integration::CATEGORY );
	}

	public function get_style_depends(): array {
		return in_array( static::SECTION, Library::COURSES, true ) ? array( 'loyalaxis-sections', 'loyalaxis-courses' ) : array( 'loyalaxis-sections' );
	}

	public function get_script_depends(): array {
		return in_array( static::SECTION, Library::COURSES, true ) ? array( 'loyalaxis-sections', 'loyalaxis-courses' ) : array( 'loyalaxis-sections' );
	}

	protected function is_dynamic_content(): bool {
		return ! $this->section()->is_static();
	}

	public function has_widget_inner_wrapper(): bool {
		return false;
	}

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => $this->get_title() ) );
		$this->controls( $this, $this->section()->fields() );
		$this->end_controls_section();

		$this->start_controls_section( 'style', array( 'label' => __( 'Style', 'loyalaxis' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		foreach ( array( '--la-primary' => __( 'Main color', 'loyalaxis' ), '--la-text' => __( 'Text', 'loyalaxis' ), '--la-surface' => __( 'Tinted areas', 'loyalaxis' ), '--la-card' => __( 'Cards', 'loyalaxis' ), '--la-btn' => __( 'Buttons', 'loyalaxis' ) ) as $var => $label ) {
			$this->add_control( 'style' . str_replace( '-', '_', $var ), array( 'label' => $label, 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}}' => $var . ': {{VALUE}};' ) ) );
		}
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'heading', 'label' => __( 'Heading', 'loyalaxis' ), 'selector' => '{{WRAPPER}} h1, {{WRAPPER}} h2' ) );
		$this->add_responsive_control( 'spacing', array(
			'label'      => __( 'Space above and below', 'loyalaxis' ),
			'type'       => Controls_Manager::SLIDER,
			'size_units' => array( 'px' ),
			'range'      => array( 'px' => array( 'min' => 0, 'max' => 160 ) ),
			'selectors'  => array( '{{WRAPPER}} .la-sec' => 'padding-block: {{SIZE}}{{UNIT}};' ),
		) );
		$this->end_controls_section();
	}

	/** @param Widget_Base|Repeater $target */
	private function controls( $target, array $fields ): void {
		$types = array(
			'text'     => Controls_Manager::TEXT,
			'textarea' => Controls_Manager::TEXTAREA,
			'image'    => Controls_Manager::MEDIA,
			'url'      => Controls_Manager::URL,
			'number'   => Controls_Manager::NUMBER,
			'toggle'   => Controls_Manager::SWITCHER,
			'color'    => Controls_Manager::COLOR,
			'select'   => Controls_Manager::SELECT,
			'icon'     => Controls_Manager::SELECT,
		);
		foreach ( $fields as $key => $field ) {
			list( $type, $label ) = $field;
			$control = array( 'label' => $label, 'type' => $types[ $type ] ?? Controls_Manager::TEXT, 'label_block' => in_array( $type, array( 'text', 'textarea', 'url' ), true ) );
			if ( $type === 'repeater' ) {
				$repeater = new Repeater();
				$this->controls( $repeater, $field[3] );
				$control += array( 'fields' => $repeater->get_controls(), 'title_field' => '{{{ title }}}' );
				$control['type'] = Controls_Manager::REPEATER;
			} elseif ( $type === 'categories' ) {
				$control = array( 'label' => $label, 'type' => Controls_Manager::SELECT2, 'multiple' => true, 'label_block' => true, 'options' => is_admin() ? self::category_choices() : array() );
			} elseif ( $type === 'select' ) {
				$control['options'] = $field[3];
			} elseif ( $type === 'icon' ) {
				$control['options'] = Icons::choices();
			}
			if ( isset( $field[2] ) && $field[2] !== '' && ! is_bool( $field[2] ) ) {
				$control['default'] = $field[2];
			}
			if ( $type === 'toggle' && ! empty( $field[2] ) ) {
				$control['default'] = 'yes';
			}
			$starter = $target === $this && empty( $control['default'] ) ? $this->starter( $key, $field ) : '';
			if ( $starter !== '' ) {
				$control['default'] = $starter;
			}
			$target->add_control( $key, $control );
		}
	}

	/** What a newly added widget shows, so there is something to edit. */
	private function starter( string $key, array $field ) {
		if ( $field[0] === 'repeater' ) {
			$row = array();
			foreach ( $field[3] as $name => $column ) {
				if ( in_array( $column[0], array( 'text', 'textarea' ), true ) && ! in_array( $name, array( 'button2', 'map' ), true ) ) {
					$row[ $name ] = $column[1];
				} elseif ( $column[0] === 'icon' && $name === 'icon' ) {
					$row[ $name ] = 'check';
				}
			}

			return array_fill( 0, $key === 'slides' ? 1 : 3, $row );
		}
		$starters = array(
			'title'   => $this->get_title(),
			'button'  => __( 'Contact us', 'loyalaxis' ),
			'address' => __( 'Your address', 'loyalaxis' ),
		);

		return $starters[ $key ] ?? '';
	}

	private static function category_choices(): array {
		static $choices = null;
		if ( $choices === null ) {
			$terms   = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false ) );
			$choices = is_wp_error( $terms ) ? array() : wp_list_pluck( $terms, 'name', 'term_id' );
		}

		return $choices;
	}

	/** Control values in the shape the section expects. */
	private static function values( array $fields, array $settings ): array {
		$values = array();
		foreach ( $fields as $key => $field ) {
			$value = $settings[ $key ] ?? null;
			if ( $value === null ) {
				continue;
			}
			if ( $field[0] === 'url' ) {
				$value = is_array( $value ) ? (string) ( $value['url'] ?? '' ) : (string) $value;
			} elseif ( $field[0] === 'toggle' ) {
				$value = $value === 'yes' || $value === true;
			} elseif ( $field[0] === 'repeater' ) {
				$value = array_map( static function ( $row ) use ( $field ) {
					return self::values( $field[3], (array) $row );
				}, (array) $value );
			}
			$values[ $key ] = $value;
		}

		return $values;
	}

	protected function render() {
		$section = $this->section();
		$section->output( self::values( $section->fields(), $this->get_settings_for_display() ), in_array( static::SECTION, array( 'hero', 'course-hero' ), true ) );
	}
}

// Elementor creates widgets by class, so each section needs one of its own.
class Hero extends Section_Widget { const SECTION = 'hero'; }
class Features extends Section_Widget { const SECTION = 'features'; }
class Banners extends Section_Widget { const SECTION = 'banners'; }
class Services extends Section_Widget { const SECTION = 'services'; }
class Steps extends Section_Widget { const SECTION = 'steps'; }
class Stats extends Section_Widget { const SECTION = 'stats'; }
class Team extends Section_Widget { const SECTION = 'team'; }
class Testimonials extends Section_Widget { const SECTION = 'testimonials'; }
class Faq extends Section_Widget { const SECTION = 'faq'; }
class Cta extends Section_Widget { const SECTION = 'cta'; }
class Posts extends Section_Widget { const SECTION = 'posts'; }
class Contact extends Section_Widget { const SECTION = 'contact'; }
class Pricing extends Section_Widget { const SECTION = 'pricing'; }
class Text extends Section_Widget { const SECTION = 'text'; }
class Categories extends Section_Widget { const SECTION = 'categories'; }
class Products extends Section_Widget { const SECTION = 'products'; }
class Spotlight extends Section_Widget { const SECTION = 'spotlight'; }
class Story extends Section_Widget { const SECTION = 'story'; }
class Timeline extends Section_Widget { const SECTION = 'timeline'; }
class Channels extends Section_Widget { const SECTION = 'channels'; }
class Locations extends Section_Widget { const SECTION = 'locations'; }
class PolicyHead extends Section_Widget { const SECTION = 'policy-head'; }
class Policy extends Section_Widget { const SECTION = 'policy'; }
class DataUse extends Section_Widget { const SECTION = 'data-use'; }
class CourseHero extends Section_Widget { const SECTION = 'course-hero'; }
class Courses extends Section_Widget { const SECTION = 'courses'; }
class CourseFocus extends Section_Widget { const SECTION = 'course-focus'; }
class CoursePlayer extends Section_Widget { const SECTION = 'course-player'; }
class LearningPath extends Section_Widget { const SECTION = 'learning-path'; }
