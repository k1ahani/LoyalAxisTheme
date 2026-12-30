<?php

namespace LoyalAxisTheme\Elementor;

use Elementor\TemplateLibrary\Source_Base;
use LoyalAxisTheme\Preview;
use LoyalAxisTheme\Templates\SectionLibrary;
use WP_Error;

defined( 'ABSPATH' ) || exit;

/** The sections of the theme as a source of Elementor's template library. They can be inserted, not changed. */
final class LibrarySource extends Source_Base {

	const ID = 'loyalaxis';

	/** Elementor prints the type after the title. */
	const TYPE = 'LoyalAxis';

	public static function boot(): void {
		add_action( 'elementor/init', static function () {
			\Elementor\Plugin::$instance->templates_manager->register_source( self::class );
		} );
		add_action( 'elementor/editor/after_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
		add_filter( 'elementor/library/full-data', static function ( $data ) {
			$data['config'][ self::TYPE ] = array( 'categories' => array_values( SectionLibrary::categories() ) );

			return $data;
		} );
		// Elementor lists nothing at all, not even local templates, where its own server cannot be reached.
		foreach ( array( 'option_elementor_remote_info_library', 'default_option_elementor_remote_info_library' ) as $filter ) {
			add_filter( $filter, static function ( $value ) {
				return empty( $value ) ? array( 'types_data' => array(), 'categories' => '[]', 'templates' => array() ) : $value;
			} );
		}
	}

	public static function enqueue(): void {
		$url = LOYALAXIS_URI . '/assets/elementor/library';
		wp_enqueue_style( 'loyalaxis-library', $url . '.css', array(), LOYALAXIS_VERSION );
		wp_enqueue_script( 'loyalaxis-library', $url . '.js', array( 'elementor-editor' ), LOYALAXIS_VERSION, true );
		wp_localize_script( 'loyalaxis-library', 'loyalaxisLibrary', array( 'source' => self::ID, 'type' => self::TYPE, 'title' => __( 'LoyalAxis sections', 'loyalaxis' ), 'all' => __( 'All categories', 'loyalaxis' ) ) );
	}

	public function get_id() {
		return self::ID;
	}

	public function get_title() {
		return __( 'LoyalAxis sections', 'loyalaxis' );
	}

	public function register_data() {}

	public function get_items( $args = array() ) {
		return array_values( array_map( array( $this, 'item' ), SectionLibrary::all() ) );
	}

	public function get_item( $template_id ) {
		$item = SectionLibrary::get( (string) $template_id );

		return $item ? $this->item( $item ) : new WP_Error( 'loyalaxis_section', __( 'This section does not exist.', 'loyalaxis' ) );
	}

	private function item( array $item ): array {
		$categories = SectionLibrary::categories();
		$favorites  = (array) $this->get_user_meta( 'favorites' );

		return array(
			'template_id'     => $item['id'],
			'source'          => self::ID,
			'type'            => self::TYPE,
			'subtype'         => $categories[ $item['category'] ],
			'title'           => $item['title'],
			'thumbnail'       => $item['thumbnail'],
			'date'            => 0,
			'author'          => 'LoyalAxis',
			'tags'            => array( $categories[ $item['category'] ] ),
			'isPro'           => false,
			'accessLevel'     => 0,
			'accessTier'      => 'free',
			'popularityIndex' => 0,
			'trendIndex'      => 0,
			'hasPageSettings' => false,
			'url'             => Preview::section_url( $item['id'] ),
			'favorite'        => ! empty( $favorites[ $item['id'] ] ),
		);
	}

	public function get_data( array $args ) {
		$item = SectionLibrary::get( (string) $args['template_id'] );
		if ( ! $item ) {
			return new WP_Error( 'loyalaxis_section', __( 'This section does not exist.', 'loyalaxis' ) );
		}

		return array( 'content' => Integration::page_data( array( SectionLibrary::row( $item ) ) ), 'page_settings' => array() );
	}

	private static function read_only(): WP_Error {
		return new WP_Error( 'loyalaxis_section', __( 'The sections of the theme cannot be changed. Save your version as a template of your own.', 'loyalaxis' ) );
	}

	public function delete_template( $template_id ) {
		return self::read_only();
	}

	public function save_item( $template_data ) {
		return self::read_only();
	}

	public function update_item( $new_data ) {
		return self::read_only();
	}

	public function export_template( $template_id ) {
		return self::read_only();
	}
}
