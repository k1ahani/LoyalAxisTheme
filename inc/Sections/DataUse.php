<?php

namespace LoyalAxisTheme\Sections;

use LoyalAxisTheme\Icons;

defined( 'ABSPATH' ) || exit;

/** Which information is stored, why, who sees it and for how long. A table that turns into cards on phones. */
final class DataUse extends Section {

	public function id(): string {
		return 'data-use';
	}

	public function title(): string {
		return __( 'Privacy: stored information', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-table';
	}

	public function fields(): array {
		return array(
			'title' => array( 'text', __( 'Title', 'loyalaxis' ), '' ),
			'text'  => array( 'textarea', __( 'Text', 'loyalaxis' ), '' ),
			'items' => array( 'repeater', __( 'Rows', 'loyalaxis' ), array(), array(
				'icon'  => array( 'icon', __( 'Icon', 'loyalaxis' ) ),
				'title' => array( 'text', __( 'Information', 'loyalaxis' ) ),
				'why'   => array( 'textarea', __( 'Used for', 'loyalaxis' ) ),
				'who'   => array( 'textarea', __( 'Who sees it', 'loyalaxis' ) ),
				'time'  => array( 'text', __( 'Kept for', 'loyalaxis' ) ),
			) ),
			'tint'  => array( 'toggle', __( 'Tinted background', 'loyalaxis' ), false ),
		);
	}

	protected function render( array $s ): void {
		$items = array_map( static function ( $item ) {
			return (array) $item + array_fill_keys( array( 'icon', 'title', 'why', 'who', 'time' ), '' );
		}, (array) $s['items'] );
		$names = array( 'why' => __( 'Used for', 'loyalaxis' ), 'who' => __( 'Who sees it', 'loyalaxis' ), 'time' => __( 'Kept for', 'loyalaxis' ) );
		$names = array_filter( $names, static function ( $key ) use ( $items ) {
			return (bool) array_filter( array_column( $items, $key ) );
		}, ARRAY_FILTER_USE_KEY );
		$this->open( '', $s );
		$this->head( $s );
		// The roles keep it a table for screen readers when CSS shows the rows as cards.
		echo '<table class="la-data" role="table"><thead role="rowgroup"><tr role="row"><th role="columnheader" scope="col">' . esc_html__( 'Information', 'loyalaxis' ) . '</th>';
		foreach ( $names as $name ) {
			echo '<th role="columnheader" scope="col">' . esc_html( $name ) . '</th>';
		}
		echo '</tr></thead><tbody role="rowgroup">';
		foreach ( $items as $item ) {
			echo '<tr role="row"><th role="rowheader" scope="row"><div><span>' . Icons::get( $item['icon'] !== '' ? $item['icon'] : 'info', 22 ) . '</span>' . esc_html( $item['title'] ) . '</div></th>'; // phpcs:ignore WordPress.Security.EscapeOutput
			foreach ( $names as $key => $name ) {
				echo '<td role="cell" data-title="' . esc_attr( $name ) . '">' . nl2br( esc_html( $item[ $key ] ) ) . '</td>';
			}
			echo '</tr>';
		}
		echo '</tbody></table>';
		$this->close();
	}
}
