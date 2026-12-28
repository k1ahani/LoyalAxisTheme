<?php

namespace LoyalAxisTheme\Sections\Corp;

defined( 'ABSPATH' ) || exit;

/** Portfolio with a filter by kind. */
final class Projects extends Base {

	public function id(): string {
		return 'corp-projects';
	}

	public function title(): string {
		return __( 'Company: projects', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-gallery-grid';
	}

	protected function own_fields(): array {
		return array(
			'layout' => array( 'select', __( 'Design', 'loyalaxis' ), 'mosaic', array( 'mosaic' => __( 'Pictures of different sizes', 'loyalaxis' ), 'grid' => __( 'Grid', 'loyalaxis' ), 'row' => __( 'Row that scrolls sideways', 'loyalaxis' ) ) ),
			'items'  => array( 'repeater', __( 'Projects', 'loyalaxis' ), array(), array(
				'image' => array( 'image', __( 'Image', 'loyalaxis' ) ),
				'title' => array( 'text', __( 'Title', 'loyalaxis' ) ),
				'group' => array( 'text', __( 'Kind, used as a filter', 'loyalaxis' ) ),
				'text'  => array( 'text', __( 'Place, year or size', 'loyalaxis' ) ),
				'url'   => array( 'url', __( 'Link', 'loyalaxis' ) ),
			) ),
			'filter' => array( 'toggle', __( 'Filter by kind', 'loyalaxis' ), true ),
			'button' => array( 'text', __( 'Link below the title', 'loyalaxis' ), '' ),
			'url'    => array( 'url', __( 'Address of that link', 'loyalaxis' ), '' ),
		);
	}

	public function sizes(): array {
		return array( '--corp-tile-h' => array( __( 'Height of the pictures', 'loyalaxis' ), 180, 560, 'px' ) ) + self::column_sizes() + parent::sizes();
	}

	protected function render( array $s ): void {
		$items = $this->rows( $s );
		if ( ! $items ) {
			return;
		}
		$groups = array_values( array_unique( array_filter( array_map( 'trim', array_column( $items, 'group' ) ), 'strlen' ) ) );
		$row    = $s['layout'] === 'row';
		$this->start( $s );
		$this->heading( $s, (string) $s['button'], (string) $s['url'] );
		if ( $s['filter'] && ! $row && count( $groups ) > 1 ) {
			echo '<div class="corp-filter" role="group" aria-label="' . esc_attr__( 'Filter by kind', 'loyalaxis' ) . '" data-corp-filter hidden><button type="button" aria-pressed="true">' . esc_html__( 'All', 'loyalaxis' ) . '</button>';
			foreach ( $groups as $group ) {
				echo '<button type="button" aria-pressed="false" data-group="' . esc_attr( $group ) . '">' . esc_html( $group ) . '</button>';
			}
			echo '</div>';
		}
		echo '<ul class="' . ( $row ? 'la-rail corp-projects c-row' : 'corp-projects c-' . esc_attr( $s['layout'] === 'grid' ? 'grid' : 'mosaic' ) ) . '"' . ( $row ? ' tabindex="0"' : ' data-la-steps' ) . '>';
		foreach ( $items as $item ) {
			echo '<li data-group="' . esc_attr( trim( $item['group'] ) ) . '">';
			echo '<div class="corp-project-media">';
			$this->image( $item['image'] );
			echo '</div><div class="corp-project-text"><h3>' . ( $item['url'] !== '' ? '<a href="' . esc_url( self::url( $item['url'] ) ) . '">' . esc_html( $item['title'] ) . '</a>' : esc_html( $item['title'] ) ) . '</h3>';
			$details = array_filter( array( $item['group'], $item['text'] ), 'strlen' );
			echo $details ? '<p><span>' . implode( '</span><span>', array_map( 'esc_html', $details ) ) . '</span></p>' : ''; // phpcs:ignore WordPress.Security.EscapeOutput
			echo '</div></li>';
		}
		echo '</ul>';
		$this->close();
	}
}
