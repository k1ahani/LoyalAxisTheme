<?php

namespace LoyalAxisTheme\Sections\Corp;

use LoyalAxisTheme\Icons;

defined( 'ABSPATH' ) || exit;

/** Features and benefits: a table of cells, or a list beside a photo. */
final class Benefits extends Base {

	public function id(): string {
		return 'corp-benefits';
	}

	public function title(): string {
		return __( 'Company: benefits', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-icon-box';
	}

	protected function own_fields(): array {
		return array(
			'layout' => array( 'select', __( 'Design', 'loyalaxis' ), 'cells', array( 'cells' => __( 'Cells with thin lines', 'loyalaxis' ), 'side' => __( 'List beside the title', 'loyalaxis' ) ) ),
			'items'  => array( 'repeater', __( 'Items', 'loyalaxis' ), array(), array(
				'icon'  => array( 'icon', __( 'Icon', 'loyalaxis' ) ),
				'title' => array( 'text', __( 'Title', 'loyalaxis' ) ),
				'text'  => array( 'textarea', __( 'Text', 'loyalaxis' ) ),
			) ),
			'image'  => array( 'image', __( 'Image', 'loyalaxis' ) ),
		);
	}

	public function sizes(): array {
		return self::column_sizes() + parent::sizes();
	}

	protected function render( array $s ): void {
		$side = $s['layout'] === 'side';
		$this->start( $s, $side ? 'c-side' : 'c-cells' );
		echo $side ? '<div class="corp-split"><div class="corp-split-head">' : '';
		$this->heading( $s );
		if ( $this->has_image( $s['image'] ) ) {
			echo '<figure class="corp-frame">';
			$this->image( $s['image'] );
			echo '</figure>';
		}
		echo $side ? '</div>' : '';
		echo '<ul class="corp-benefits" data-la-steps>';
		foreach ( $this->rows( $s ) as $item ) {
			echo '<li>' . Icons::get( (string) $item['icon'], 28 ) . '<div><h3>' . esc_html( $item['title'] ) . '</h3><p>' . esc_html( $item['text'] ) . '</p></div></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</ul>' . ( $side ? '</div>' : '' );
		$this->close();
	}
}
