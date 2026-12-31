<?php

declare(strict_types=1);

namespace LoyalAxis\I18nTranslator;

/**
 * Lookup table of standard gettext "Plural-Forms" headers by base
 * language code. Falls back to the common Germanic/English rule
 * (nplurals=2; plural=(n != 1);) for anything not listed.
 */
final class PluralForms
{
    private const TABLE = [
        'ar' => 'nplurals=6; plural=(n==0 ? 0 : n==1 ? 1 : n==2 ? 2 : n%100>=3 && n%100<=10 ? 3 : n%100>=11 ? 4 : 5);',
        'fa' => 'nplurals=2; plural=(n==0 || n==1);',
        'fr' => 'nplurals=2; plural=(n > 1);',
        'pt' => 'nplurals=2; plural=(n != 1);',
        'ru' => 'nplurals=3; plural=(n%10==1 && n%100!=11 ? 0 : n%10>=2 && n%10<=4 && (n%100<10 || n%100>=20) ? 1 : 2);',
        'uk' => 'nplurals=3; plural=(n%10==1 && n%100!=11 ? 0 : n%10>=2 && n%10<=4 && (n%100<10 || n%100>=20) ? 1 : 2);',
        'pl' => 'nplurals=3; plural=(n==1 ? 0 : n%10>=2 && n%10<=4 && (n%100<10 || n%100>=20) ? 1 : 2);',
        'cs' => 'nplurals=3; plural=(n==1) ? 0 : (n>=2 && n<=4) ? 1 : 2;',
        'sk' => 'nplurals=3; plural=(n==1) ? 0 : (n>=2 && n<=4) ? 1 : 2;',
        'tr' => 'nplurals=2; plural=(n > 1);',
        'ja' => 'nplurals=1; plural=0;',
        'ko' => 'nplurals=1; plural=0;',
        'zh' => 'nplurals=1; plural=0;',
        'vi' => 'nplurals=1; plural=0;',
        'th' => 'nplurals=1; plural=0;',
        'id' => 'nplurals=1; plural=0;',
        'ms' => 'nplurals=1; plural=0;',
    ];

    private const DEFAULT_FORM = 'nplurals=2; plural=(n != 1);';

    public static function forLanguage(string $languageCode): string
    {
        $base = strtolower(explode('_', $languageCode)[0]);

        return self::TABLE[$base] ?? self::DEFAULT_FORM;
    }

    public static function npluralsFor(string $languageCode): int
    {
        if (preg_match('/nplurals\s*=\s*(\d+)/', self::forLanguage($languageCode), $m)) {
            return (int) $m[1];
        }

        return 2;
    }
}
