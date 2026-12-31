<?php

namespace LoyalAxisTheme\Sections;

defined( 'ABSPATH' ) || exit;

final class Posts extends Section {

	public function id(): string {
		return 'posts';
	}

	public function title(): string {
		return __( 'Latest articles', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-posts-grid';
	}

	public function fields(): array {
		return array(
			'title' => array( 'text', __( 'Title', 'loyalaxis' ), '' ),
			'text'  => array( 'textarea', __( 'Text', 'loyalaxis' ), '' ),
			'count' => array( 'number', __( 'Number of articles', 'loyalaxis' ), 3 ),
			'tint'  => array( 'toggle', __( 'Tinted background', 'loyalaxis' ), false ),
		);
	}

	protected function render( array $s ): void {
		$query = new \WP_Query( array( 'post_type' => 'post', 'posts_per_page' => max( 1, min( 12, (int) $s['count'] ) ), 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
		if ( ! $query->have_posts() ) {
			return;
		}
		$blog = (int) get_option( 'page_for_posts' );
		$this->open( '', $s );
		$this->head( $s, __( 'All articles', 'loyalaxis' ), $blog ? get_permalink( $blog ) : '' );
		// As many columns as articles, up to four.
		echo '<div class="la-posts la-posts-grid" style="--la-post-cols:' . ( (int) $s['count'] % 4 === 0 ? 4 : 3 ) . '">';
		while ( $query->have_posts() ) {
			$query->the_post();
			get_template_part( 'template-parts/post-card' );
		}
		wp_reset_postdata();
		echo '</div>';
		$this->close();
	}

	public function is_static(): bool {
		return false;
	}
}
