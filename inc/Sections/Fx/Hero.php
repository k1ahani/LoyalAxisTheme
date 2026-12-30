<?php

namespace LoyalAxisTheme\Sections\Fx;

defined( 'ABSPATH' ) || exit;

/** Opening with depth: pictures in layers, a turning ring, a very large title, or a light that follows the pointer. */
final class Hero extends Base {

	const LAYOUTS = array( 'layers', 'ring', 'type', 'light' );

	public function id(): string {
		return 'fx-hero';
	}

	public function title(): string {
		return __( 'Creative: opening', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-parallax';
	}

	public function opens_page(): bool {
		return true;
	}

	protected function own_fields(): array {
		return array(
			'layout'  => array( 'select', __( 'Design', 'loyalaxis' ), 'layers', array(
				'layers' => __( 'Pictures in layers that tilt with the pointer', 'loyalaxis' ),
				'ring'   => __( 'Pictures on a turning 3D ring', 'loyalaxis' ),
				'type'   => __( 'Very large title filled with a picture', 'loyalaxis' ),
				'light'  => __( 'Picture lit by the pointer', 'loyalaxis' ),
			) ),
			'button'  => array( 'text', __( 'Button text', 'loyalaxis' ), '' ),
			'url'     => array( 'url', __( 'Button link', 'loyalaxis' ), '' ),
			'button2' => array( 'text', __( 'Second button', 'loyalaxis' ), '' ),
			'url2'    => array( 'url', __( 'Second button link', 'loyalaxis' ), '' ),
			'items'   => array( 'repeater', __( 'Pictures. Layers use the first three, the large title and the light only the first.', 'loyalaxis' ), array(), self::picture_fields() ),
		);
	}

	public function sizes(): array {
		return array( '--fx-h' => array( __( 'Height', 'loyalaxis' ), 320, 1000, 'px' ) ) + parent::sizes();
	}

	protected function render( array $s ): void {
		$layout   = in_array( $s['layout'], self::LAYOUTS, true ) ? $s['layout'] : 'layers';
		$pictures = $this->pictures( $s );
		$this->start( $s, 'fx fx-hero f-' . $layout . ( $this->first ? ' c-opening' : '' ) );
		if ( $layout === 'light' && $pictures ) {
			echo '<div class="fx-light" data-fx-light>';
			$this->image( $pictures[0]['image'], '', 'full' );
			echo '</div>';
		}
		$style = '';
		if ( $layout === 'type' && $pictures ) {
			$image = $pictures[0]['image'];
			$url   = is_array( $image ) ? ( ! empty( $image['id'] ) ? (string) wp_get_attachment_image_url( (int) $image['id'], 'full' ) : (string) ( $image['url'] ?? '' ) ) : (string) $image;
			$style = ' style="--fx-image:url(' . esc_url( $url ) . ')"';
		}
		echo '<div class="corp-hero"><div class="corp-hero-text"' . $style . '>'; // phpcs:ignore WordPress.Security.EscapeOutput
		$this->heading( $s );
		$this->buttons( $s );
		echo '</div>';
		if ( $layout === 'layers' && $pictures ) {
			echo '<div class="fx-layers" data-fx-tilt><div>';
			foreach ( array_slice( $pictures, 0, 3 ) as $picture ) {
				echo '<figure>';
				$this->image( $picture['image'], $picture['title'] );
				echo '</figure>';
			}
			echo '</div></div>';
		} elseif ( $layout === 'ring' && $pictures ) {
			$this->ring( $pictures );
		}
		echo '</div>';
		$this->close();
	}

	/** At least six faces, so the ring has no holes. */
	private function ring( array $pictures ): void {
		$count = count( $pictures );
		$faces = max( 6, min( 12, $count ) );
		echo '<div class="fx-ring" data-fx-ring style="--n:' . esc_attr( (string) $faces ) . '"><div>';
		for ( $i = 0; $i < $faces; $i++ ) {
			$picture = $pictures[ $i % $count ];
			echo '<figure style="--i:' . esc_attr( (string) $i ) . '"' . ( $i >= $count ? ' aria-hidden="true"' : '' ) . '>';
			$this->image( $picture['image'], $i < $count ? $picture['title'] : '' );
			echo '</figure>';
		}
		echo '</div></div>';
	}
}
