<?php
/**
 * One section of the library by itself, for previews.
 *
 * @package LoyalAxis
 */

defined( 'ABSPATH' ) || exit;

use LoyalAxisTheme\Preview;
use LoyalAxisTheme\Sections\Library;

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'la-section-preview' ); ?>>
<main id="content" class="la-sections"><?php Library::render_all( Preview::template()['home'] ); ?></main>
<?php wp_footer(); ?>
</body>
</html>
