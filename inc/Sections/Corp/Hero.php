<?php

namespace LoyalAxisTheme\Sections\Corp;

use LoyalAxisTheme\Icons;

defined( 'ABSPATH' ) || exit;

/** Opening of a page: a comparison of two pictures, a photo, a full-width photo or video, or a page title. */
final class Hero extends Base {

	public function id(): string {
		return 'corp-hero';
	}

	public function title(): string {
		return __( 'Company: opening', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-banner';
	}

	public function opens_page(): bool {
		return true;
	}

	protected function own_fields(): array {
		return array(
			'layout'       => array( 'select', __( 'Design', 'loyalaxis' ), 'compare', array(
				'compare' => __( 'Two pictures with a handle between them', 'loyalaxis' ),
				'photo'   => __( 'Text beside a photo', 'loyalaxis' ),
				'cover'   => __( 'Text on a photo or video', 'loyalaxis' ),
				'page'    => __( 'Title of a page, without a picture', 'loyalaxis' ),
			) ),
			'button'       => array( 'text', __( 'Button text', 'loyalaxis' ), '' ),
			'url'          => array( 'url', __( 'Button link', 'loyalaxis' ), '' ),
			'button2'      => array( 'text', __( 'Second button', 'loyalaxis' ), '' ),
			'url2'         => array( 'url', __( 'Second button link', 'loyalaxis' ), '' ),
			'points'       => array( 'textarea', __( 'Short points, one per line', 'loyalaxis' ), '' ),
			'image'        => array( 'image', __( 'Image', 'loyalaxis' ) ),
			'before'       => array( 'image', __( 'Picture before, for example the drawing', 'loyalaxis' ) ),
			'before_label' => array( 'text', __( 'Label of the picture before', 'loyalaxis' ), '' ),
			'after_label'  => array( 'text', __( 'Label of the image', 'loyalaxis' ), '' ),
			'video'        => array( 'url', __( 'Address of an MP4 video without sound', 'loyalaxis' ), '' ),
		);
	}

	public function sizes(): array {
		return array( '--corp-hero-h' => array( __( 'Height', 'loyalaxis' ), 240, 960, 'px' ) ) + parent::sizes();
	}

	protected function render( array $s ): void {
		$layout = in_array( $s['layout'], array( 'compare', 'photo', 'cover', 'page' ), true ) ? $s['layout'] : 'compare';
		if ( $layout === 'compare' && ! $this->has_image( $s['before'] ) ) {
			$layout = 'photo';
		}
		if ( $layout === 'photo' && ! $this->has_image( $s['image'] ) ) {
			$layout = 'page';
		}
		$this->start( $s, 'c-' . $layout . ( $this->first ? ' c-opening' : '' ) );
		if ( $layout === 'cover' ) {
			echo '<div class="corp-cover">';
			$this->image( $s['image'], '', 'full' );
			if ( $s['video'] !== '' ) {
				// The script starts it, so it is not downloaded with reduced motion or saved data.
				echo '<video data-corp-video="' . esc_url( $s['video'] ) . '" muted loop playsinline preload="none" aria-hidden="true" tabindex="-1"></video>';
			}
			echo '</div>';
		}
		echo '<div class="corp-hero"><div class="corp-hero-text">';
		$this->heading( $s );
		$this->buttons( $s );
		$points = self::lines( (string) $s['points'] );
		if ( $points ) {
			echo '<ul class="corp-points">';
			foreach ( $points as $point ) {
				echo '<li>' . Icons::get( 'check', 18 ) . '<span>' . esc_html( $point ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '</ul>';
		}
		echo '</div>';
		if ( $layout === 'compare' ) {
			echo '<div class="corp-hero-media">';
			$this->comparison( $s['before'], $s['image'], (string) $s['before_label'], (string) $s['after_label'], 46 );
			echo '</div>';
		} elseif ( $layout === 'photo' ) {
			echo '<div class="corp-hero-media"><figure class="corp-frame">';
			$this->image( $s['image'] );
			echo '</figure></div>';
		}
		echo '</div>';
		$this->close();
	}
}
