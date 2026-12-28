<?php

namespace LoyalAxisTheme\Sections\Corp;

defined( 'ABSPATH' ) || exit;

/** Steps on a line that is drawn while the page scrolls. */
final class Process extends Base {

	public function id(): string {
		return 'corp-process';
	}

	public function title(): string {
		return __( 'Company: steps of a project', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-time-line';
	}

	protected function own_fields(): array {
		return array(
			'items' => array( 'repeater', __( 'Steps', 'loyalaxis' ), array(), array(
				'title' => array( 'text', __( 'Title', 'loyalaxis' ) ),
				'text'  => array( 'textarea', __( 'Text', 'loyalaxis' ) ),
				'after' => array( 'text', __( 'Duration or result', 'loyalaxis' ) ),
			) ),
		);
	}

	public function sizes(): array {
		return self::column_sizes() + parent::sizes();
	}

	protected function render( array $s ): void {
		$items = $this->rows( $s );
		$this->start( $s );
		$this->heading( $s );
		echo '<ol class="corp-process" data-corp-line style="--steps:' . count( $items ) . '">';
		foreach ( $items as $i => $item ) {
			echo '<li style="--i:' . (int) $i . '"><h3>' . esc_html( $item['title'] ) . '</h3><p>' . esc_html( $item['text'] ) . '</p>' . ( $item['after'] !== '' ? '<small>' . esc_html( $item['after'] ) . '</small>' : '' ) . '</li>';
		}
		echo '</ol>';
		$this->close();
	}
}
