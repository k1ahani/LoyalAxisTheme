<?php
/**
 * Website template: online courses, played in the LoyalAxis course player.
 *
 * @package LoyalAxis
 */

defined( 'ABSPATH' ) || exit;

$loyalaxis_img = LOYALAXIS_URI . '/website-templates/academy/';

$loyalaxis_cat = static function ( $slug, $name, $icon, $photo ) {
	return array( 'slug' => $slug, 'name' => $name, 'icon' => $icon, 'photo' => 'academy/' . $photo . '.webp', 'children' => array() );
};

$loyalaxis_course = static function ( $name, $category, $photo, $text, array $price, array $sale = array(), $featured = false ) {
	return array_filter( array( 'name' => $name, 'category' => $category, 'photo' => 'academy/' . $photo . '.webp', 'text' => $text, 'price' => $price, 'sale' => $sale, 'featured' => $featured, 'virtual' => true ) );
};

return array(
	'name'        => __( 'Online courses', 'loyalaxis' ),
	'description' => __( 'Courses with chapters and lessons from the LMS, played in the course player.', 'loyalaxis' ),
	'type'        => 'shop',
	'for'         => __( 'Online schools, teachers and training companies', 'loyalaxis' ),
	'features'    => array( __( 'Course cards with chapters and lessons', 'loyalaxis' ), __( 'Course player', 'loyalaxis' ), __( 'Learning path', 'loyalaxis' ) ),
	'group'       => 'courses',
	'about'       => __( 'Write here who teaches, what your courses cover, and how students can ask questions.', 'loyalaxis' ),
	'settings'    => array(
		'palette_dark'     => 'blue',
		'color_primary'    => '#2541c4',
		'color_secondary'  => '#4a5794',
		'color_accent'     => '#cf3a30',
		'color_button'     => '#2541c4',
		'color_link'       => '#2541c4',
		'color_text'       => '#141a3c',
		'color_muted'      => '#555d7d',
		'color_bg'         => '#ffffff',
		'color_surface'    => '#f3f5fc',
		'color_border'     => '#dde2f1',
		'color_header_bg'  => '#ffffff',
		'color_footer_bg'  => '#141a3c',
		'radius'           => 14,
		'btn_shape'        => 'rounded',
		'header_layout'    => 'market',
		'header_cta_text'  => '',
		'topbar_text'      => '',
		'footer_layout'    => 'store',
		'mobile_nav_items' => array( 'home', 'categories', 'cart', 'orders', 'account' ),
		'mobile_search'    => true,
		'shop_layout'      => 'start',
		'card_style'       => 'classic',
		'shop_columns'     => 4,
		'shop_columns_m'   => 1,
		'shop_ratio'       => '4/3',
		'shop_filters'     => array( 'categories', 'price', 'attributes', 'rating', 'sale' ),
		'product_layout'   => 'buybox',
		'course_page'      => true,
		'search_scope'     => 'product',
	),
	'categories'  => array(
		$loyalaxis_cat( 'programming', __( 'Programming', 'loyalaxis' ), 'code', 'code' ),
		$loyalaxis_cat( 'design', __( 'Design and illustration', 'loyalaxis' ), 'palette', 'pencils' ),
		$loyalaxis_cat( 'photography', __( 'Photography and video', 'loyalaxis' ), 'camera', 'camera' ),
		$loyalaxis_cat( 'languages', __( 'Languages', 'loyalaxis' ), 'language', 'words' ),
		$loyalaxis_cat( 'music', __( 'Music', 'loyalaxis' ), 'music', 'guitar' ),
		$loyalaxis_cat( 'cooking', __( 'Cooking', 'loyalaxis' ), 'chef', 'pasta' ),
		$loyalaxis_cat( 'business', __( 'Business', 'loyalaxis' ), 'briefcase', 'meeting' ),
		$loyalaxis_cat( 'writing', __( 'Reading and writing', 'loyalaxis' ), 'pencil', 'reading' ),
	),
	'products'    => array(
		$loyalaxis_course( __( 'Build your first website', 'loyalaxis' ), 'programming', 'code', __( 'HTML, CSS and a little JavaScript, from an empty file to a page you can publish.', 'loyalaxis' ), array( 980000, 49 ), array( 780000, 39 ), true ),
		$loyalaxis_course( __( 'Python for data work', 'loyalaxis' ), 'programming', 'code-desk', __( 'Read files, clean tables and draw charts with Python.', 'loyalaxis' ), array( 1250000, 65 ) ),
		$loyalaxis_course( __( 'Drawing with colored pencils', 'loyalaxis' ), 'design', 'pencils', __( 'Layering, shading and mixing colors, with an exercise in each chapter.', 'loyalaxis' ), array( 540000, 28 ), array(), true ),
		$loyalaxis_course( __( 'Color for designers', 'loyalaxis' ), 'design', 'swatches', __( 'Choose palettes that stay readable on a screen and in print.', 'loyalaxis' ), array( 620000, 32 ), array( 490000, 25 ) ),
		$loyalaxis_course( __( 'Studio photography basics', 'loyalaxis' ), 'photography', 'camera', __( 'Camera settings, light and background for product and portrait photos.', 'loyalaxis' ), array( 890000, 45 ), array(), true ),
		$loyalaxis_course( __( 'Better photos with your phone', 'loyalaxis' ), 'photography', 'phone-camera', __( 'Framing, light and editing with the apps already on your phone.', 'loyalaxis' ), array( 360000, 19 ) ),
		$loyalaxis_course( __( 'English vocabulary in context', 'loyalaxis' ), 'languages', 'words', __( 'Everyday words in short texts, with a quiz after each topic.', 'loyalaxis' ), array( 450000, 24 ), array(), true ),
		$loyalaxis_course( __( 'Acoustic guitar from the first chord', 'loyalaxis' ), 'music', 'guitar', __( 'Tuning, open chords and strumming patterns for beginners.', 'loyalaxis' ), array( 720000, 36 ), array( 590000, 29 ) ),
		$loyalaxis_course( __( 'Record a podcast at home', 'loyalaxis' ), 'music', 'headphones', __( 'Microphone placement, recording and editing a finished episode.', 'loyalaxis' ), array( 480000, 25 ) ),
		$loyalaxis_course( __( 'Fresh pasta at home', 'loyalaxis' ), 'cooking', 'pasta', __( 'Dough, shapes and four sauces.', 'loyalaxis' ), array( 390000, 20 ) ),
		$loyalaxis_course( __( 'Bread and pastry for beginners', 'loyalaxis' ), 'cooking', 'baking', __( 'Weighing, kneading and proofing, with recipes for a home oven.', 'loyalaxis' ), array( 420000, 22 ) ),
		$loyalaxis_course( __( 'Run meetings that end on time', 'loyalaxis' ), 'business', 'meeting', __( 'Agenda, roles and notes for teams of any size.', 'loyalaxis' ), array( 310000, 16 ) ),
		$loyalaxis_course( __( 'Write a short story', 'loyalaxis' ), 'writing', 'reading', __( 'Character, scene and dialogue, with a draft to finish by the last chapter.', 'loyalaxis' ), array( 380000, 20 ) ),
	),
	'menus'       => array(
		'primary'  => array(
			array( 'title' => __( 'All courses', 'loyalaxis' ), 'link' => 'shop' ),
			array( 'title' => __( 'Offers', 'loyalaxis' ), 'link' => 'sale' ),
			array( 'title' => __( 'Articles', 'loyalaxis' ), 'page' => 'blog' ),
			array( 'title' => __( 'About us', 'loyalaxis' ), 'page' => 'about' ),
			array( 'title' => __( 'Contact us', 'loyalaxis' ), 'page' => 'contact' ),
		),
		'footer-1' => array(
			array( 'title' => __( 'All courses', 'loyalaxis' ), 'link' => 'shop' ),
			array( 'title' => __( 'Offers', 'loyalaxis' ), 'link' => 'sale' ),
			array( 'title' => __( 'Articles', 'loyalaxis' ), 'page' => 'blog' ),
		),
		'footer-2' => array(
			array( 'title' => __( 'My account', 'loyalaxis' ), 'link' => 'account' ),
			array( 'title' => __( 'About us', 'loyalaxis' ), 'page' => 'about' ),
			array( 'title' => __( 'Contact us', 'loyalaxis' ), 'page' => 'contact' ),
		),
	),
	'home'        => array(
		array( 'course-hero', array( 'title' => __( 'Learn a skill you can use this week', 'loyalaxis' ), 'mark' => __( 'this week', 'loyalaxis' ), 'text' => __( 'Short lessons in chapters, with exercises to practice what you saw. Watch on your computer or phone.', 'loyalaxis' ), 'search' => true, 'ids' => array( 'programming', 'design', 'photography', 'languages' ), 'image' => $loyalaxis_img . 'hero.webp', 'note' => __( 'Stop, take notes, go on later', 'loyalaxis' ), 'lessons' => true ) ),
		array( 'categories', array( 'title' => __( 'What do you want to learn?', 'loyalaxis' ), 'layout' => 'mosaic', 'ids' => array( 'programming', 'design', 'photography', 'languages', 'music', 'cooking', 'business', 'writing' ) ) ),
		array( 'courses', array( 'title' => __( 'Choose a course', 'loyalaxis' ), 'text' => __( 'Each course page lists its chapters and lessons.', 'loyalaxis' ), 'ids' => array( 'programming', 'design', 'photography', 'languages', 'music', 'cooking', 'business', 'writing' ), 'source' => 'latest', 'count' => 12, 'tint' => true ) ),
		array( 'course-focus', array( 'title' => __( 'Look inside a course', 'loyalaxis' ), 'text' => __( 'Read the table of contents before you decide.', 'loyalaxis' ), 'source' => 'featured', 'button' => __( 'See the course', 'loyalaxis' ) ) ),
		array( 'learning-path', array( 'title' => __( 'How a course works', 'loyalaxis' ), 'items' => array(
			array( 'icon' => 'search', 'title' => __( 'Choose', 'loyalaxis' ), 'text' => __( 'Read the chapters and open the free lessons.', 'loyalaxis' ), 'button' => __( 'See all courses', 'loyalaxis' ), 'url' => '@shop' ),
			array( 'icon' => 'play', 'title' => __( 'Watch', 'loyalaxis' ), 'text' => __( 'Sign in to the player and start with the first chapter.', 'loyalaxis' ) ),
			array( 'icon' => 'pencil', 'title' => __( 'Practice', 'loyalaxis' ), 'text' => __( 'Do the exercises and quizzes your instructor added.', 'loyalaxis' ) ),
			array( 'icon' => 'cap', 'title' => __( 'Finish', 'loyalaxis' ), 'text' => __( 'Your progress is saved in the player until the last lesson.', 'loyalaxis' ) ),
		) ) ),
		array( 'course-player', array( 'title' => __( 'Your lessons in one player', 'loyalaxis' ), 'text' => __( 'Install the player, enter the address of this website, and sign in with your account.', 'loyalaxis' ), 'image' => $loyalaxis_img . 'code.webp', 'image2' => $loyalaxis_img . 'camera.webp', 'apps' => true, 'items' => array(
			array( 'icon' => 'list', 'title' => __( 'Chapters beside the video', 'loyalaxis' ), 'text' => __( 'Move between lessons without leaving the player.', 'loyalaxis' ) ),
			array( 'icon' => 'clock', 'title' => __( 'Go on where you stopped', 'loyalaxis' ), 'text' => __( 'The player remembers your place in each lesson.', 'loyalaxis' ) ),
			array( 'icon' => 'quiz', 'title' => __( 'Exercises and quizzes', 'loyalaxis' ), 'text' => __( 'Answer them next to the lesson they belong to.', 'loyalaxis' ) ),
		) ) ),
		array( 'faq', array( 'title' => __( 'Before you start', 'loyalaxis' ), 'items' => array(
			array( 'title' => __( 'How do I open a course after I buy it?', 'loyalaxis' ), 'text' => __( 'Install the course player, enter the address of this website, and sign in with the account you used for the order.', 'loyalaxis' ) ),
			array( 'title' => __( 'Can I see a lesson before I buy?', 'loyalaxis' ), 'text' => __( 'Lessons marked as free on the course page open without an account.', 'loyalaxis' ) ),
			array( 'title' => __( 'How long can I use a course?', 'loyalaxis' ), 'text' => __( 'The course page shows the access time next to the price.', 'loyalaxis' ) ),
		) ) ),
		array( 'posts', array( 'title' => __( 'Articles', 'loyalaxis' ), 'count' => 3 ) ),
		array( 'cta', array( 'title' => __( 'Not sure which course fits you?', 'loyalaxis' ), 'text' => __( 'Tell us what you know already and what you want to make.', 'loyalaxis' ), 'button' => __( 'Contact us', 'loyalaxis' ), 'url' => '@page:contact' ) ),
	),
	'pages'       => array(
		'blog'    => array( 'title' => __( 'Articles', 'loyalaxis' ) ),
		'about'   => array( 'title' => __( 'About us', 'loyalaxis' ), 'sections' => array(
			array( 'story', array( 'kicker' => __( 'About us', 'loyalaxis' ), 'title' => __( 'Who teaches here', 'loyalaxis' ), 'text' => __( 'Write here who teaches, what your courses cover, and how students can ask questions.', 'loyalaxis' ), 'button' => __( 'See all courses', 'loyalaxis' ), 'url' => '@shop', 'image' => $loyalaxis_img . 'reader.webp', 'image2' => $loyalaxis_img . 'teacher.webp', 'image3' => $loyalaxis_img . 'reading.webp', 'badge' => __( 'Courses in chapters and lessons', 'loyalaxis' ), 'icon' => 'book', 'main' => true ) ),
			array( 'features', array( 'title' => __( 'How we make a course', 'loyalaxis' ), 'tint' => true, 'layout' => 'cards', 'items' => array(
				array( 'icon' => 'list', 'title' => __( 'Plan', 'loyalaxis' ), 'text' => __( 'Sample text: write how you choose the topics of a course.', 'loyalaxis' ) ),
				array( 'icon' => 'camera', 'title' => __( 'Record', 'loyalaxis' ), 'text' => __( 'Sample text: write where and how you record the lessons.', 'loyalaxis' ) ),
				array( 'icon' => 'support', 'title' => __( 'Answer', 'loyalaxis' ), 'text' => __( 'Sample text: write who answers the questions of students, and when.', 'loyalaxis' ) ),
			) ) ),
			array( 'cta', array( 'title' => __( 'Do you have a question?', 'loyalaxis' ), 'button' => __( 'Contact us', 'loyalaxis' ), 'url' => '@page:contact' ) ),
		) ),
		'contact' => array( 'title' => __( 'Contact us', 'loyalaxis' ), 'sections' => array(
			array( 'contact', array( 'layout' => 'panel', 'main' => true, 'motif' => 'book', 'title' => __( 'Contact us', 'loyalaxis' ), 'text' => __( 'Ask about a course, your account or the player.', 'loyalaxis' ), 'address' => __( 'Your address', 'loyalaxis' ), 'phone' => '021-00000000', 'hours' => __( "Saturday to Wednesday, 9 to 18\nThursday, 9 to 13", 'loyalaxis' ), 'image' => $loyalaxis_img . 'teacher.webp' ) ),
			array( 'channels', array( 'title' => __( 'Other ways to reach us', 'loyalaxis' ), 'items' => array(
				array( 'icon' => 'phone', 'title' => __( 'Phone', 'loyalaxis' ), 'text' => __( 'For questions about an order', 'loyalaxis' ), 'button' => '021-00000000' ),
				array( 'icon' => 'user', 'title' => __( 'My account', 'loyalaxis' ), 'text' => __( 'See your orders and downloads', 'loyalaxis' ), 'button' => __( 'Open my account', 'loyalaxis' ), 'url' => '@account' ),
				array( 'icon' => 'book', 'title' => __( 'Articles', 'loyalaxis' ), 'text' => __( 'Short reads between lessons', 'loyalaxis' ), 'button' => __( 'Read the articles', 'loyalaxis' ), 'url' => '@page:blog' ),
			) ) ),
		) ),
	),
);
