<?php

declare(strict_types=1);

/** Settings of the i18n translator for the LoyalAxis theme. */

$root = dirname(__DIR__, 2);
preg_match('/^Version:\s*(\S+)/m', (string) file_get_contents($root . '/style.css'), $version);

return [
    'plugin_path'     => $root,
    'text_domain'     => 'loyalaxis',
    'project_name'    => 'LoyalAxis',
    'project_version' => $version[1] ?? '',

    'languages_file'   => __DIR__ . '/languages.txt',
    'output_dir'       => $root . '/languages',
    // WordPress loads languages/<locale>.mo in a theme, without the text domain in the name.
    'catalog_filename' => '{locale}',
    'terminology_dir'  => __DIR__ . '/terminology',

    'scan_extensions'   => ['php'],
    'scan_exclude_dirs' => ['.git', 'vendor', 'node_modules', 'build', 'tools', 'docs', 'languages', 'assets', 'child-theme'],

    'claude_command' => 'claude',
    'claude_args'    => ['--allowed-tools', 'Read,Edit,Write,Grep,Glob'],
    'claude_timeout' => 1800,
    'claude_stream'  => true,

    'glossary_enabled'   => true,
    'glossary_max_terms' => 400,

    'skip_existing_translated' => true,
    'backup_before_translate'  => true,
    'validate_placeholders'    => true,
    'translate_batch_size'     => 200,
];
