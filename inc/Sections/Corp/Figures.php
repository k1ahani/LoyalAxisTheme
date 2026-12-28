<?php

namespace LoyalAxisTheme\Sections\Corp;

defined( 'ABSPATH' ) || exit;

/** Figures that count up when they come into view. */
final class Figures extends Base {

	public function id(): string {
		return 'corp-figures';
	}

	public function title(): string {
		return __( 'Company: figures', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-counter';
	}

	protected function own_fields(): array {
		return array(
			'items' => array( 'repeater', __( 'Figures', 'loyalaxis' ), array(), array(
				'value' => array( 'text', __( 'Figure', 'loyalaxis' ) ),
				'after' => array( 'text', __( 'Sign after it, for example % or +', 'loyalaxis' ) ),
				'title' => array( 'text', __( 'Label', 'loyalaxis' ) ),
				'text'  => array( 'text', __( 'Explanation', 'loyalaxis' ) ),
				'share' => array( 'number', __( 'Bar below it, in percent (0: no bar)', 'loyalaxis' ), 0 ),
			) ),
			'count' => array( 'toggle', __( 'Count up', 'loyalaxis' ), true ),
		);
	}

	public function sizes(): array {
		return self::column_sizes() + parent::sizes();
	}

	protected function render( array $s ): void {
		$this->start( $s );
		$this->heading( $s );
		echo '<dl class="corp-figures"' . ( $s['count'] ? ' data-corp-count' : '' ) . '>';
		foreach ( $this->rows( $s ) as $item ) {
			$share = max( 0, min( 100, (int) $item['share'] ) );
			echo '<div><dt>' . esc_html( $item['title'] ) . '</dt><dd><strong><span>' . esc_html( $item['value'] ) . '</span>' . esc_html( $item['after'] ) . '</strong>';
			echo $share ? '<i style="--share:' . esc_attr( (string) $share ) . '%" aria-hidden="true"></i>' : '';
			echo $item['text'] !== '' ? '<p>' . esc_html( $item['text'] ) . '</p>' : '';
			echo '</dd></div>';
		}
		echo '</dl>';
		$this->close();
	}
}
