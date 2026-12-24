<?php
/** Settings of la24core's i18n translator for the theme. Used by translate.php. */

$translator = dirname( __DIR__, 3 ) . '/plugins/la24core/tools/i18n-translator';

return array_merge( require $translator . '/config.php', array(
	'plugin_path'       => dirname( __DIR__ ),
	'text_domain'       => 'loyalaxis',
	'project_name'      => 'LoyalAxis',
	'languages_file'    => __DIR__ . '/languages.txt',
	'output_dir'        => dirname( __DIR__ ) . '/languages/work',
	'terminology_dir'   => $translator . '/terminology',
	'scan_exclude_dirs' => array( '.git', 'vendor', 'node_modules', 'tools', 'docs', 'languages', 'assets', 'child-theme' ),
) );
