<?php

namespace LoyalAxisTheme\Sections\Fx;

defined( 'ABSPATH' ) || exit;

/** Work experience and education by year, with skills and languages beside them. */
final class Resume extends Base {

	public function id(): string {
		return 'fx-resume';
	}

	public function title(): string {
		return __( 'Personal: resume', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-time-line';
	}

	protected function own_fields(): array {
		return array(
			'items'        => array( 'repeater', __( 'Jobs and education', 'loyalaxis' ), array(), array(
				'when'  => array( 'text', __( 'Period', 'loyalaxis' ) ),
				'title' => array( 'text', __( 'Position or degree', 'loyalaxis' ) ),
				'place' => array( 'text', __( 'Company or school', 'loyalaxis' ) ),
				'group' => array( 'text', __( 'Heading of the group, such as Experience', 'loyalaxis' ) ),
				'text'  => array( 'textarea', __( 'Text', 'loyalaxis' ) ),
			) ),
			'skills_title' => array( 'text', __( 'Title of the skills', 'loyalaxis' ), '' ),
			'skills'       => array( 'textarea', __( 'Skills, one per line', 'loyalaxis' ), '' ),
			'more_title'   => array( 'text', __( 'Title of the second list', 'loyalaxis' ), '' ),
			'more'         => array( 'textarea', __( 'Second list, such as languages. One per line: name | level', 'loyalaxis' ), '' ),
		);
	}

	protected function render( array $s ): void {
		$groups = array();
		foreach ( $this->rows( $s ) as $item ) {
			$groups[ $item['group'] ][] = $item;
		}
		$skills = self::lines( (string) $s['skills'] );
		$more   = self::lines( (string) $s['more'] );
		$this->start( $s, 'fx' );
		$this->heading( $s );
		echo '<div class="fx-resume' . ( $skills || $more ? ' has-side' : '' ) . '"><div>';
		foreach ( $groups as $group => $items ) {
			echo $group !== '' ? '<h3>' . esc_html( $group ) . '</h3>' : '';
			echo '<ol>';
			foreach ( $items as $item ) {
				echo '<li><span class="fx-when">' . esc_html( $item['when'] ) . '</span><div><h4>' . esc_html( $item['title'] ) . '</h4>';
				echo $item['place'] !== '' ? '<p class="fx-place">' . esc_html( $item['place'] ) . '</p>' : '';
				echo $item['text'] !== '' ? '<p>' . esc_html( $item['text'] ) . '</p>' : '';
				echo '</div></li>';
			}
			echo '</ol>';
		}
		echo '</div>';
		if ( $skills || $more ) {
			echo '<aside>';
			if ( $skills ) {
				echo $s['skills_title'] !== '' ? '<h3>' . esc_html( $s['skills_title'] ) . '</h3>' : '';
				echo '<ul class="fx-tags"><li>' . implode( '</li><li>', array_map( 'esc_html', $skills ) ) . '</li></ul>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}
			if ( $more ) {
				echo $s['more_title'] !== '' ? '<h3>' . esc_html( $s['more_title'] ) . '</h3>' : '';
				echo '<dl>';
				foreach ( $more as $line ) {
					list( $name, $level ) = array_map( 'trim', array_pad( explode( '|', $line, 2 ), 2, '' ) );
					echo '<div><dt>' . esc_html( $name ) . '</dt><dd>' . esc_html( $level ) . '</dd></div>';
				}
				echo '</dl>';
			}
			echo '</aside>';
		}
		echo '</div>';
		$this->close();
	}
}
