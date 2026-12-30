<?php

namespace LoyalAxisTheme\Sections\Fx;

use LoyalAxisTheme\Sections\Corp\Base as Corp;

defined( 'ABSPATH' ) || exit;

/** Base of the creative sections. Headings, buttons and backgrounds are those of the company sections; the rest is in studio.css and studio.js. */
abstract class Base extends Corp {

	public function asset(): string {
		return 'studio';
	}

	/** Pictures with a title, for the sections that move them. */
	protected static function picture_fields(): array {
		return array(
			'image' => array( 'image', __( 'Image', 'loyalaxis' ) ),
			'title' => array( 'text', __( 'Title', 'loyalaxis' ) ),
			'url'   => array( 'url', __( 'Link', 'loyalaxis' ) ),
		);
	}

	/** Rows that have a picture. */
	protected function pictures( array $s ): array {
		return array_values( array_filter( $this->rows( $s ), function ( $row ) {
			return $this->has_image( $row['image'] );
		} ) );
	}
}
