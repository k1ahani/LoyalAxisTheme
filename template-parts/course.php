<?php
/**
 * Product page of an online course. Replaces WooCommerce's content-single-product.php for products
 * with a course in the LMS, and runs the same hooks except the one of the image gallery.
 *
 * @package LoyalAxis
 */

defined( 'ABSPATH' ) || exit;

use LoyalAxisTheme\Icons;
use LoyalAxisTheme\Settings\Options;
use LoyalAxisTheme\Woo\Course;
use LoyalAxisTheme\Woo\Product;

global $product;

do_action( 'woocommerce_before_single_product' );
if ( post_password_required() ) {
	echo get_the_password_form(); // phpcs:ignore WordPress.Security.EscapeOutput
	return;
}

$loyalaxis_courses  = Course::of( $product );
$loyalaxis_totals   = Course::totals( $loyalaxis_courses );
$loyalaxis_owned    = Course::owned( $loyalaxis_courses );
$loyalaxis_preview  = Course::first_preview( $loyalaxis_courses );
$loyalaxis_player   = Course::player();
$loyalaxis_download = Course::downloads( $loyalaxis_player );
$loyalaxis_teachers = array();
foreach ( $loyalaxis_courses as $loyalaxis_course ) {
	if ( ! empty( $loyalaxis_course['instructor']['name'] ) ) {
		$loyalaxis_teachers[ $loyalaxis_course['instructor']['name'] ] = $loyalaxis_course['instructor'];
	}
}
$loyalaxis_about = array_filter( $loyalaxis_teachers, static function ( $teacher ) {
	return $teacher['about'] !== '';
} );

$loyalaxis_includes = array();
foreach ( $loyalaxis_totals['types'] as $loyalaxis_type => $loyalaxis_count ) {
	list( $loyalaxis_icon, $loyalaxis_label ) = Course::type( (string) $loyalaxis_type, (int) $loyalaxis_count );
	$loyalaxis_includes[]                     = array( $loyalaxis_icon, $loyalaxis_label );
}
if ( $loyalaxis_totals['access_days'] !== null ) {
	$loyalaxis_days       = (int) $loyalaxis_totals['access_days'];
	/* translators: %s: number of days */
	$loyalaxis_includes[] = array( 'calendar', $loyalaxis_days ? sprintf( _n( 'Access for %s day', 'Access for %s days', $loyalaxis_days, 'loyalaxis' ), number_format_i18n( $loyalaxis_days ) ) : __( 'Access without a time limit', 'loyalaxis' ) );
}
if ( $loyalaxis_totals['certificate'] ) {
	$loyalaxis_includes[] = array( 'certificate', __( 'Certificate at the end of the course', 'loyalaxis' ) );
}

// Stacked tabs become parts of the page, so their links join the ones of the course.
$loyalaxis_nav = array( 'la-curriculum' => __( 'Chapters and lessons', 'loyalaxis' ) );
if ( $loyalaxis_download !== '' ) {
	$loyalaxis_nav['la-player'] = __( 'Course player', 'loyalaxis' );
}
if ( $loyalaxis_about ) {
	$loyalaxis_nav['la-teacher'] = __( 'Instructor', 'loyalaxis' );
}
if ( Options::get( 'product_tabs' ) === 'stacked' ) {
	foreach ( (array) apply_filters( 'woocommerce_product_tabs', array() ) as $loyalaxis_key => $loyalaxis_tab ) {
		$loyalaxis_nav[ 'tab-' . $loyalaxis_key ] = wp_strip_all_tags( apply_filters( 'woocommerce_product_' . $loyalaxis_key . '_tab_title', $loyalaxis_tab['title'] ?? '', $loyalaxis_key ) );
	}
}
?>
<div id="product-<?php the_ID(); ?>" <?php wc_product_class( 'la-course', $product ); ?>>
	<header class="la-course-hero">
		<?php Product::eyebrow(); ?>
		<h1 class="product_title entry-title"><?php the_title(); ?></h1>
		<?php
		woocommerce_template_single_excerpt();
		woocommerce_template_single_rating();
		?>
		<ul class="la-course-facts">
			<li><?php echo Icons::get( 'play', 20 ) . esc_html( Course::count_lessons( $loyalaxis_totals['lessons'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></li>
			<li><?php echo Icons::get( 'list', 20 ) . esc_html( Course::count_chapters( $loyalaxis_totals['chapters'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></li>
			<?php if ( $loyalaxis_totals['duration'] ) : ?>
				<li><?php echo Icons::get( 'clock', 20 ) . esc_html( Course::duration( (int) $loyalaxis_totals['duration'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></li>
			<?php endif; ?>
		</ul>
		<?php foreach ( $loyalaxis_teachers as $loyalaxis_teacher ) : ?>
			<p class="la-course-by">
				<?php if ( $loyalaxis_teacher['image'] !== '' ) : ?>
					<img src="<?php echo esc_url( $loyalaxis_teacher['image'] ); ?>" alt="" width="44" height="44">
				<?php else : ?>
					<span><?php echo Icons::get( $loyalaxis_teacher['center'] ? 'cap' : 'user', 24 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				<?php endif; ?>
				<span><small><?php echo esc_html( $loyalaxis_teacher['center'] ? __( 'Training center', 'loyalaxis' ) : __( 'Instructor', 'loyalaxis' ) ); ?></small><strong><?php echo esc_html( $loyalaxis_teacher['name'] ); ?></strong></span>
			</p>
		<?php endforeach; ?>
	</header>

	<div class="la-course-side">
		<div class="la-course-card summary entry-summary">
			<div class="la-course-cover">
				<?php echo Course::cover( $product, $loyalaxis_courses ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<?php if ( $loyalaxis_preview ) : ?>
					<button type="button" data-la-lesson="<?php echo (int) $loyalaxis_preview['id']; ?>" aria-haspopup="dialog"><i><?php echo Icons::get( Course::type( (string) $loyalaxis_preview['type'] )[0], 30 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></i><span><?php esc_html_e( 'Open a free lesson', 'loyalaxis' ); ?></span></button>
				<?php endif; ?>
			</div>
			<?php
			foreach ( $loyalaxis_courses as $loyalaxis_course ) {
				if ( ! $loyalaxis_course['enrolled'] ) {
					continue;
				}
				$loyalaxis_percent = (int) round( $loyalaxis_course['progress'] );
				echo '<div class="la-course-progress"><strong>' . esc_html( count( $loyalaxis_courses ) > 1 ? $loyalaxis_course['title'] : __( 'You have this course', 'loyalaxis' ) ) . '</strong>';
				/* translators: %s: percentage of the course that is finished */
				echo '<span>' . esc_html( sprintf( __( '%s%% finished', 'loyalaxis' ), number_format_i18n( $loyalaxis_percent ) ) ) . '</span><progress max="100" value="' . esc_attr( $loyalaxis_percent ) . '" aria-label="' . esc_attr__( 'Your progress', 'loyalaxis' ) . '"></progress>';
				if ( $loyalaxis_course['expires'] ) {
					/* translators: %s: date */
					echo '<small>' . esc_html( sprintf( __( 'Your access ends on %s', 'loyalaxis' ), \LoyalAxisTheme\Dates::format( (int) $loyalaxis_course['expires'] ) ) ) . '</small>';
				}
				echo '</div>';
			}
			if ( $loyalaxis_owned ) {
				if ( $loyalaxis_download !== '' ) {
					echo '<a class="la-btn la-course-go" href="#la-player">' . Icons::get( 'play', 20 ) . esc_html__( 'Watch it in the player', 'loyalaxis' ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput
				}
				echo '<details class="la-course-again"><summary>' . esc_html__( 'Buy it again', 'loyalaxis' ) . '</summary>';
			}

			// These parts are in the header of the page.
			$loyalaxis_moved = array( array( array( Product::class, 'eyebrow' ), 4 ), array( 'woocommerce_template_single_title', 5 ), array( 'woocommerce_template_single_rating', 10 ), array( 'woocommerce_template_single_excerpt', 20 ) );
			foreach ( $loyalaxis_moved as $loyalaxis_key => list( $loyalaxis_callback, $loyalaxis_priority ) ) {
				if ( ! remove_action( 'woocommerce_single_product_summary', $loyalaxis_callback, $loyalaxis_priority ) ) {
					unset( $loyalaxis_moved[ $loyalaxis_key ] );
				}
			}
			$loyalaxis_list = static function () use ( $loyalaxis_includes ) {
				echo '<div class="la-course-includes"><h2>' . esc_html__( 'What you get', 'loyalaxis' ) . '</h2><ul>';
				foreach ( $loyalaxis_includes as list( $icon, $label ) ) {
					echo '<li>' . Icons::get( $icon, 20 ) . esc_html( $label ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput
				}
				echo '</ul></div>';
			};
			add_action( 'woocommerce_single_product_summary', $loyalaxis_list, 25 );
			do_action( 'woocommerce_single_product_summary' );
			remove_action( 'woocommerce_single_product_summary', $loyalaxis_list, 25 );
			foreach ( $loyalaxis_moved as list( $loyalaxis_callback, $loyalaxis_priority ) ) {
				add_action( 'woocommerce_single_product_summary', $loyalaxis_callback, $loyalaxis_priority );
			}
			if ( $loyalaxis_owned ) {
				echo '</details>';
			}
			?>
		</div>
	</div>

	<div class="la-course-main">
		<nav class="la-course-nav" aria-label="<?php esc_attr_e( 'Parts of this page', 'loyalaxis' ); ?>">
			<?php foreach ( $loyalaxis_nav as $loyalaxis_id => $loyalaxis_name ) : ?>
				<a href="#<?php echo esc_attr( $loyalaxis_id ); ?>"><?php echo esc_html( $loyalaxis_name ); ?></a>
			<?php endforeach; ?>
		</nav>

		<section class="la-course-part" id="la-curriculum">
			<div class="la-course-head">
				<div>
					<h2><?php esc_html_e( 'Chapters and lessons', 'loyalaxis' ); ?></h2>
					<p>
						<?php
						if ( $loyalaxis_owned ) {
							esc_html_e( 'The lessons open in the course player.', 'loyalaxis' );
						} elseif ( $loyalaxis_preview ) {
							esc_html_e( 'You can open the lessons marked as free here. The others open in the course player after you buy.', 'loyalaxis' );
						} else {
							esc_html_e( 'The lessons open in the course player after you buy.', 'loyalaxis' );
						}
						?>
					</p>
				</div>
				<?php if ( $loyalaxis_totals['chapters'] > 1 ) : ?>
					<button type="button" class="la-act" data-la-chapters hidden><?php esc_html_e( 'Open all chapters', 'loyalaxis' ); ?></button>
				<?php endif; ?>
			</div>
			<?php
			foreach ( $loyalaxis_courses as $loyalaxis_course ) {
				if ( count( $loyalaxis_courses ) > 1 ) {
					echo '<h3 class="la-course-name">' . esc_html( $loyalaxis_course['title'] ) . '<small>' . esc_html( Course::count_lessons( $loyalaxis_course['lessons'] ) . ( $loyalaxis_course['duration'] ? ' · ' . Course::duration( (int) $loyalaxis_course['duration'] ) : '' ) ) . '</small></h3>';
				}
				echo Course::curriculum( $loyalaxis_course ); // phpcs:ignore WordPress.Security.EscapeOutput
			}
			?>
		</section>

		<?php if ( $loyalaxis_download !== '' ) : ?>
			<section class="la-course-part la-course-player" id="la-player">
				<h2><?php esc_html_e( 'Watch the lessons in the course player', 'loyalaxis' ); ?></h2>
				<ol>
					<li><?php esc_html_e( 'Install the player on your device.', 'loyalaxis' ); ?></li>
					<li><?php esc_html_e( 'Enter the address of this website:', 'loyalaxis' ); ?> <button type="button" class="la-site" data-la-copy="<?php echo esc_attr( $loyalaxis_player['site'] ); ?>"><code><?php echo esc_html( $loyalaxis_player['site'] ); ?></code><span><?php esc_html_e( 'Copy', 'loyalaxis' ); ?></span></button></li>
					<li><?php esc_html_e( 'Sign in with the account you buy the course with. Your courses are listed there.', 'loyalaxis' ); ?></li>
				</ol>
				<?php echo $loyalaxis_download; // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</section>
		<?php endif; ?>

		<?php if ( $loyalaxis_about ) : ?>
			<section class="la-course-part la-course-teacher" id="la-teacher">
				<h2><?php esc_html_e( 'Instructor', 'loyalaxis' ); ?></h2>
				<?php foreach ( $loyalaxis_about as $loyalaxis_teacher ) : ?>
					<div>
						<?php if ( $loyalaxis_teacher['image'] !== '' ) : ?>
							<img src="<?php echo esc_url( $loyalaxis_teacher['image'] ); ?>" alt="" width="88" height="88" loading="lazy">
						<?php else : ?>
							<span class="la-teacher-icon"><?php echo Icons::get( $loyalaxis_teacher['center'] ? 'cap' : 'user', 40 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
						<?php endif; ?>
						<div><h3><?php echo esc_html( $loyalaxis_teacher['name'] ); ?></h3><?php echo wp_kses_post( wpautop( esc_html( $loyalaxis_teacher['about'] ) ) ); ?></div>
					</div>
				<?php endforeach; ?>
			</section>
		<?php endif; ?>

		<?php
		if ( trim( (string) $product->get_description() ) === '' ) {
			foreach ( $loyalaxis_courses as $loyalaxis_course ) {
				if ( trim( $loyalaxis_course['description'] ) !== '' ) {
					echo '<section class="la-course-part"><h2>' . esc_html( count( $loyalaxis_courses ) > 1 ? $loyalaxis_course['title'] : __( 'About this course', 'loyalaxis' ) ) . '</h2>' . wp_kses_post( wpautop( $loyalaxis_course['description'] ) ) . '</section>';
				}
			}
		}
		woocommerce_output_product_data_tabs();
		?>
	</div>

	<?php
	$loyalaxis_tabs = remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10 );
	echo '<div class="la-course-more">';
	do_action( 'woocommerce_after_single_product_summary' );
	echo '</div>';
	if ( $loyalaxis_tabs ) {
		add_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10 );
	}
	?>
</div>
<?php
do_action( 'woocommerce_after_single_product' );
