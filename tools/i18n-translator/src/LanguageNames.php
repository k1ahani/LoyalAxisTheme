<?php

declare(strict_types=1);

namespace LoyalAxis\I18nTranslator;

/**
 * Best-effort English display name for a locale code, used to make the
 * Claude prompt read naturally ("Translate into Persian" instead of
 * "Translate into fa_IR"). Falls back to the raw code when unknown.
 */
final class LanguageNames
{
    private const NAMES = [
        'fa' => 'Persian (Farsi)',
        'ar' => 'Arabic',
        'de' => 'German',
        'fr' => 'French',
        'es' => 'Spanish',
        'it' => 'Italian',
        'pt' => 'Portuguese',
        'ru' => 'Russian',
        'tr' => 'Turkish',
        'nl' => 'Dutch',
        'pl' => 'Polish',
        'uk' => 'Ukrainian',
        'zh' => 'Chinese',
        'ja' => 'Japanese',
        'ko' => 'Korean',
        'hi' => 'Hindi',
        'ur' => 'Urdu',
        'id' => 'Indonesian',
        'ms' => 'Malay',
        'vi' => 'Vietnamese',
        'th' => 'Thai',
        'he' => 'Hebrew',
        'cs' => 'Czech',
        'sk' => 'Slovak',
        'sv' => 'Swedish',
        'da' => 'Danish',
        'fi' => 'Finnish',
        'no' => 'Norwegian',
        'el' => 'Greek',
        'ro' => 'Romanian',
        'hu' => 'Hungarian',
        'bg' => 'Bulgarian',
        'en' => 'English',
    ];

    public static function forCode(string $languageCode): string
    {
        $base = strtolower(explode('_', $languageCode)[0]);

        return self::NAMES[$base] ?? $languageCode;
    }
}
