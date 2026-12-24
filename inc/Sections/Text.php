<?php

namespace LoyalAxisTheme\Sections;

defined( 'ABSPATH' ) || exit;

/** Heading with running text, for pages such as About us and Terms. */
final class Text extends Section {

	public function id(): string {
		return 'text';
	}

	public function title(): string {
		return __( 'Text', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-text-area';
	}

	public function fields(): array {
		return array(
			'title' => array( 'text', __( 'Title', 'loyalaxis' ), '' ),
			'main'  => array( 'toggle', __( 'This is the title of the page (H1)', 'loyalaxis' ), false ),
			'body'  => array( 'textarea', __( 'Text. An empty line starts a new paragraph.', 'loyalaxis' ), '' ),
			'image' => array( 'image', __( 'Image', 'loyalaxis' ) ),
			'tint'  => array( 'toggle', __( 'Tinted background', 'loyalaxis' ), false ),
		);
	}

	protected function render( array $s ): void {
		$this->open( $this->has_image( $s['image'] ) ? 'has-image' : '', $s );
		$tag = $s['main'] ? 'h1' : 'h2';
		echo '<div class="la-text">';
		if ( $s['title'] !== '' ) {
			echo '<' . $tag . '>' . esc_html( $s['title'] ) . '</' . $tag . '>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo wp_kses_post( wpautop( $s['body'] ) ) . '</div>';
		if ( $this->has_image( $s['image'] ) ) {
			echo '<figure>';
			$this->image( $s['image'] );
			echo '</figure>';
		}
		$this->close();
	}
}
