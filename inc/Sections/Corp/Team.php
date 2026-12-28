<?php

namespace LoyalAxisTheme\Sections\Corp;

use LoyalAxisTheme\Icons;

defined( 'ABSPATH' ) || exit;

/** People with their role, a short text and ways to reach them. */
final class Team extends Base {

	public function id(): string {
		return 'corp-team';
	}

	public function title(): string {
		return __( 'Company: team', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-person';
	}

	protected function own_fields(): array {
		return array(
			'layout' => array( 'select', __( 'Design', 'loyalaxis' ), 'grid', array( 'grid' => __( 'Grid', 'loyalaxis' ), 'row' => __( 'Row that scrolls sideways', 'loyalaxis' ) ) ),
			'items'  => array( 'repeater', __( 'People', 'loyalaxis' ), array(), array(
				'image'    => array( 'image', __( 'Photo', 'loyalaxis' ) ),
				'title'    => array( 'text', __( 'Name', 'loyalaxis' ) ),
				'role'     => array( 'text', __( 'Role', 'loyalaxis' ) ),
				'text'     => array( 'textarea', __( 'About this person', 'loyalaxis' ) ),
				'mail'     => array( 'text', __( 'Email', 'loyalaxis' ) ),
				'linkedin' => array( 'url', __( 'LinkedIn', 'loyalaxis' ) ),
			) ),
		);
	}

	public function sizes(): array {
		return self::column_sizes() + parent::sizes();
	}

	protected function render( array $s ): void {
		$row = $s['layout'] === 'row';
		$this->start( $s );
		$this->heading( $s );
		echo '<ul class="corp-team' . ( $row ? ' la-rail" tabindex="0"' : '" data-la-steps' ) . '>';
		foreach ( $this->rows( $s ) as $item ) {
			echo '<li><div class="corp-portrait">';
			if ( $this->has_image( $item['image'] ) ) {
				$this->image( $item['image'], $item['title'], 'medium_large' );
			} else {
				echo Icons::get( 'user', 64 ); // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '</div><h3>' . esc_html( $item['title'] ) . '</h3><p class="corp-role">' . esc_html( $item['role'] ) . '</p>';
			echo $item['text'] !== '' ? '<p>' . esc_html( $item['text'] ) . '</p>' : '';
			$links = '';
			if ( is_email( $item['mail'] ) ) {
				/* translators: %s: name of a person */
				$links .= '<a href="' . esc_url( 'mailto:' . $item['mail'] ) . '" aria-label="' . esc_attr( sprintf( __( 'Email to %s', 'loyalaxis' ), $item['title'] ) ) . '">' . Icons::get( 'mail', 20 ) . '</a>';
			}
			if ( $item['linkedin'] !== '' ) {
				/* translators: %s: name of a person */
				$links .= '<a href="' . esc_url( $item['linkedin'] ) . '" target="_blank" rel="noopener" aria-label="' . esc_attr( sprintf( __( '%s on LinkedIn', 'loyalaxis' ), $item['title'] ) ) . '">' . Icons::get( 'linkedin', 20 ) . '</a>';
			}
			echo $links !== '' ? '<div class="corp-person-links">' . $links . '</div>' : ''; // phpcs:ignore WordPress.Security.EscapeOutput
			echo '</li>';
		}
		echo '</ul>';
		$this->close();
	}
}
