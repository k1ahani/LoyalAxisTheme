<?php

declare(strict_types=1);

namespace LoyalAxis\I18nTranslator;

use LoyalAxis\I18nTranslator\Exceptions\TranslatorException;

/**
 * Bridges the React apps' i18next JSON locale files and the gettext pipeline.
 *
 * Every folder matched by `react_locale_dirs` holds an `en.json` (the source)
 * and one JSON file per language (`fa.json`, `fr.json`, ...). {@see build()}
 * turns all of them into one catalog .po per language — msgctxt
 * "{folder}:{key}", msgid the English text, msgstr the target JSON's value —
 * so ClaudeTranslator, TermGlossary, TranslationCsv and PlaceholderValidator
 * work on React strings unchanged. {@see write()} copies the catalog's
 * translations back into the target JSON files. The JSON files stay the
 * source of truth; the catalog can always be rebuilt from them.
 *
 * i18next plural keys ("Days_one", "Days_other") are expanded to the plural
 * categories of the target language (Arabic needs zero/one/two/few/many/
 * other), each as its own entry with a "#." comment naming the category.
 */
final class JsonLocaleCatalog
{
    /** CLDR plural categories, as Intl.PluralRules (used by i18next) reports them. */
    private const PLURAL_CATEGORIES = [
        'ar' => ['zero', 'one', 'two', 'few', 'many', 'other'],
        'fr' => ['one', 'many', 'other'],
        'es' => ['one', 'many', 'other'],
        'it' => ['one', 'many', 'other'],
        'pt' => ['one', 'many', 'other'],
        'ru' => ['one', 'few', 'many', 'other'],
        'uk' => ['one', 'few', 'many', 'other'],
        'pl' => ['one', 'few', 'many', 'other'],
        'cs' => ['one', 'few', 'many', 'other'],
        'sk' => ['one', 'few', 'many', 'other'],
        'he' => ['one', 'two', 'other'],
        'ja' => ['other'],
        'ko' => ['other'],
        'zh' => ['other'],
        'vi' => ['other'],
        'th' => ['other'],
        'id' => ['other'],
        'ms' => ['other'],
    ];

    private const DEFAULT_CATEGORIES = ['one', 'other'];

    private const ALL_CATEGORIES = ['zero', 'one', 'two', 'few', 'many', 'other'];

    public function __construct(private readonly Config $config)
    {
    }

    /**
     * Locale folders that contain an en.json, keyed by their label (the
     * folder relative to src/, without "/locales", e.g. "plugins/Kanban").
     *
     * @return array<string, string> label => absolute folder path
     */
    public function directories(): array
    {
        $root = rtrim(str_replace('\\', '/', $this->config->pluginPath()), '/');
        $dirs = [];

        foreach ($this->config->reactLocaleDirs() as $pattern) {
            foreach (glob($root . '/' . ltrim($pattern, '/'), GLOB_ONLYDIR) ?: [] as $dir) {
                $dir = str_replace('\\', '/', $dir);

                if (!is_file($dir . '/en.json')) {
                    continue;
                }

                $relative = substr($dir, strlen($root) + 1);
                $label = preg_replace('#^src/|/locales$#', '', $relative);
                $dirs[$label] = $dir;
            }
        }

        ksort($dirs);

        return $dirs;
    }

    /** The JSON file name (without .json) a WordPress locale is written to: fr_FR -> fr. */
    public function jsonCode(string $languageCode): string
    {
        $map = $this->config->reactLocaleCodes();

        return (string) ($map[$languageCode] ?? strtolower(explode('_', $languageCode)[0]));
    }

    /** @return string[] */
    public function pluralCategories(string $languageCode): array
    {
        $base = strtolower(explode('_', $languageCode)[0]);

        return self::PLURAL_CATEGORIES[$base] ?? self::DEFAULT_CATEGORIES;
    }

    /**
     * Builds the language's catalog from the JSON files. An entry whose
     * English text changed since the previous catalog was saved, while its
     * translation did not, comes back fuzzy so it is translated again.
     */
    public function build(string $languageCode): PoFile
    {
        $previous = $this->previousByContext($languageCode);
        $catalog = PoFile::createEmpty();
        $catalog->headers = [
            'Project-Id-Version' => $this->config->projectName() . ' React apps',
            'MIME-Version' => '1.0',
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Content-Transfer-Encoding' => '8bit',
            'Language' => $languageCode,
            'Plural-Forms' => PluralForms::forLanguage($languageCode),
            'X-Domain' => $this->config->textDomain(),
        ];

        $jsonCode = $this->jsonCode($languageCode);
        $categories = $this->pluralCategories($languageCode);

        foreach ($this->directories() as $label => $dir) {
            $source = $this->readJson($dir . '/en.json');
            $target = is_file("{$dir}/{$jsonCode}.json") ? $this->readJson("{$dir}/{$jsonCode}.json") : [];
            $reference = 'src/' . $label . '/locales/en.json';

            foreach ($this->units($source, $categories) as $unit) {
                $context = $label . ':' . implode('.', $unit['path']);
                $translation = $this->valueAt($target, $unit['path']);

                $entry = PoEntry::fromSingular($unit['source'], $context);
                $entry->references = [$reference];
                $entry->msgstr = [is_string($translation) ? $translation : ''];

                if ($unit['category'] !== null) {
                    $entry->extractedComments = [sprintf(
                        'i18next plural form "%s" of key "%s" (CLDR plural rules of %s)',
                        $unit['category'],
                        implode('.', $unit['base']),
                        LanguageNames::forCode($languageCode)
                    )];
                }

                $old = $previous[$context] ?? null;

                if ($old !== null && $old->msgid !== $entry->msgid && $entry->isTranslated()
                    && $old->msgstr === $entry->msgstr) {
                    $entry->setFuzzy(true);
                }

                $catalog->addEntry($entry);
            }
        }

        return $catalog;
    }

    /**
     * Translation memory: fills pending entries whose English text already
     * has an approved translation — elsewhere in this catalog, or in the
     * plugin's PHP .po for the language — so it is never sent to the model.
     * Plural-category entries are left alone (the same English text needs a
     * different form per category).
     */
    public function prefill(PoFile $catalog, ?PoFile $phpPo): int
    {
        $memory = [];

        foreach ($catalog->entries() as $entry) {
            if ($entry->extractedComments === [] && $entry->isTranslated() && !$entry->isFuzzy()) {
                $memory[$entry->msgid] ??= $entry->msgstr[0];
            }
        }

        foreach ($phpPo?->entries() ?? [] as $entry) {
            if ($entry->context === null && !$entry->isPlural() && $entry->isTranslated() && !$entry->isFuzzy()) {
                $memory[$entry->msgid] ??= $entry->msgstr[0];
            }
        }

        $filled = 0;

        foreach ($catalog->entries() as $entry) {
            if (!$entry->needsTranslation() || $entry->extractedComments !== [] || !isset($memory[$entry->msgid])) {
                continue;
            }

            $entry->msgstr = [$memory[$entry->msgid]];
            $entry->setFuzzy(false);
            $filled++;
        }

        return $filled;
    }

    /**
     * Writes the catalog's finished (translated, not fuzzy) entries into each
     * folder's target JSON file, in en.json key order. Keys the target file
     * already has are kept.
     *
     * @return array{files: int, keys: int}
     */
    public function write(PoFile $catalog, string $languageCode): array
    {
        $byContext = [];

        foreach ($catalog->entries() as $entry) {
            if ($entry->context !== null && $entry->isTranslated() && !$entry->isFuzzy()) {
                $byContext[$entry->context] = $entry->msgstr[0];
            }
        }

        $jsonCode = $this->jsonCode($languageCode);
        $categories = $this->pluralCategories($languageCode);
        $files = 0;
        $keys = 0;

        foreach ($this->directories() as $label => $dir) {
            $path = "{$dir}/{$jsonCode}.json";
            $existing = is_file($path) ? $this->readJson($path) : [];
            $source = $this->readJson($dir . '/en.json');

            $result = $existing;
            $translated = 0;

            foreach ($this->units($source, $categories) as $unit) {
                $context = $label . ':' . implode('.', $unit['path']);

                if (isset($byContext[$context])) {
                    $result = $this->withValueAt($result, $unit['path'], $byContext[$context]);
                    $translated++;
                }
            }

            $result = $this->ordered($result, $source, $categories);

            // == ignores key order, so an existing file is only rewritten when a value changes.
            if ($result === [] || $result == $existing) {
                continue;
            }

            $this->writeJson($path, $result, $dir . '/en.json');
            $files++;
            $keys += $translated;
        }

        return ['files' => $files, 'keys' => $keys];
    }

    /**
     * Flattens a source JSON tree into translatable units. A plural group is
     * emitted once per target category, with the closest English form as its
     * source text.
     *
     * @param array<string, mixed> $tree
     * @param string[] $categories
     * @param string[] $prefix
     * @return array<int, array{path: string[], source: string, category: ?string, base: string[]}>
     */
    private function units(array $tree, array $categories, array $prefix = []): array
    {
        $units = [];
        $groups = $this->pluralGroups($tree);
        $emittedGroups = [];

        foreach ($tree as $key => $value) {
            $key = (string) $key;

            if (is_array($value)) {
                array_push($units, ...$this->units($value, $categories, [...$prefix, $key]));
                continue;
            }

            if (!is_string($value) || trim($value) === '') {
                continue;
            }

            $group = $this->pluralBase($key);

            if ($group !== null && isset($groups[$group])) {
                if (isset($emittedGroups[$group])) {
                    continue;
                }

                $emittedGroups[$group] = true;
                $forms = $groups[$group];
                $wanted = $categories;

                if (isset($forms['zero']) && !in_array('zero', $wanted, true)) {
                    array_unshift($wanted, 'zero');
                }

                foreach ($wanted as $category) {
                    $units[] = [
                        'path' => [...$prefix, $group . '_' . $category],
                        'source' => $forms[$category] ?? $forms['other'],
                        'category' => $category,
                        'base' => [...$prefix, $group],
                    ];
                }

                continue;
            }

            $units[] = ['path' => [...$prefix, $key], 'source' => $value, 'category' => null, 'base' => [...$prefix, $key]];
        }

        return $units;
    }

    /**
     * Plural groups of one JSON level: base key => [category => English text],
     * for bases that have an "_other" form.
     *
     * @param array<string, mixed> $tree
     * @return array<string, array<string, string>>
     */
    private function pluralGroups(array $tree): array
    {
        $groups = [];

        foreach ($tree as $key => $value) {
            $base = $this->pluralBase((string) $key);

            if ($base !== null && is_string($value)) {
                $groups[$base][substr((string) $key, strlen($base) + 1)] = $value;
            }
        }

        return array_filter($groups, static fn (array $forms) => isset($forms['other']) && trim($forms['other']) !== '');
    }

    private function pluralBase(string $key): ?string
    {
        if (preg_match('/^(.+)_(' . implode('|', self::ALL_CATEGORIES) . ')$/', $key, $m)) {
            return $m[1];
        }

        return null;
    }

    /**
     * Reorders a target tree to follow the source's key order (plural groups
     * in the target language's category order), keeping keys the source does
     * not have at the end.
     *
     * @param array<string, mixed> $target
     * @param array<string, mixed> $source
     * @param string[] $categories
     * @return array<string, mixed>
     */
    private function ordered(array $target, array $source, array $categories): array
    {
        $result = [];
        $groups = $this->pluralGroups($source);

        foreach ($source as $key => $value) {
            $key = (string) $key;
            $group = $this->pluralBase($key);

            if ($group !== null && isset($groups[$group])) {
                foreach (array_unique([...(isset($groups[$group]['zero']) ? ['zero'] : []), ...$categories, ...array_keys($groups[$group])]) as $category) {
                    $plural = $group . '_' . $category;

                    if (array_key_exists($plural, $target) && !array_key_exists($plural, $result)) {
                        $result[$plural] = $target[$plural];
                    }
                }

                continue;
            }

            if (!array_key_exists($key, $target)) {
                continue;
            }

            $result[$key] = is_array($value) && is_array($target[$key])
                ? $this->ordered($target[$key], $value, $categories)
                : $target[$key];
        }

        foreach ($target as $key => $value) {
            if (!array_key_exists($key, $result)) {
                $result[$key] = $value;
            }
        }

        return $result;
    }

    /**
     * @param array<string, mixed> $tree
     * @param string[] $path
     */
    private function valueAt(array $tree, array $path): mixed
    {
        foreach ($path as $segment) {
            if (!is_array($tree) || !array_key_exists($segment, $tree)) {
                return null;
            }

            $tree = $tree[$segment];
        }

        return $tree;
    }

    /**
     * @param array<string, mixed> $tree
     * @param string[] $path
     * @return array<string, mixed>
     */
    private function withValueAt(array $tree, array $path, string $value): array
    {
        $segment = array_shift($path);

        if ($path === []) {
            $tree[$segment] = $value;

            return $tree;
        }

        $tree[$segment] = $this->withValueAt(is_array($tree[$segment] ?? null) ? $tree[$segment] : [], $path, $value);

        return $tree;
    }

    /** @return array<string, PoEntry> */
    private function previousByContext(string $languageCode): array
    {
        $path = $this->config->poPath($languageCode);

        if (!is_file($path)) {
            return [];
        }

        $map = [];

        foreach (PoFile::loadFromFile($path)->entries() as $entry) {
            if ($entry->context !== null) {
                $map[$entry->context] = $entry;
            }
        }

        return $map;
    }

    /** @return array<string, mixed> */
    private function readJson(string $path): array
    {
        $raw = file_get_contents($path);

        if ($raw === false) {
            throw new TranslatorException("Unable to read file: {$path}");
        }

        $raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw);
        $data = json_decode($raw, true);

        if (!is_array($data)) {
            throw new TranslatorException("Invalid JSON in {$path}: " . json_last_error_msg());
        }

        return $data;
    }

    /**
     * Saves with the indentation and line endings of the folder's en.json.
     *
     * @param array<string, mixed> $data
     */
    private function writeJson(string $path, array $data, string $styleSource): void
    {
        $style = (string) file_get_contents($styleSource);
        $indent = preg_match('/\n([ \t]+)"/', $style, $m) ? $m[1] : '  ';
        $eol = str_contains($style, "\r\n") ? "\r\n" : "\n";

        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        if ($json === false) {
            throw new TranslatorException("Unable to encode JSON for {$path}: " . json_last_error_msg());
        }

        $json = preg_replace_callback('/^( {4})+/m', static fn ($m) => str_repeat($indent, intdiv(strlen($m[0]), 4)), $json);
        $json = str_replace("\n", $eol, $json) . $eol;

        if (file_put_contents($path, $json) === false) {
            throw new TranslatorException("Unable to write file: {$path}");
        }
    }
}
