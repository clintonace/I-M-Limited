<?php

namespace App\Services;

use App\Models\ContentTranslation;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Translates English text that comes from the database (e.g. testimonials).
 *
 * Each translation is fetched from DeepL once and stored in the
 * content_translations table. If the English text is edited later, it no
 * longer matches the stored copy, so the new version is translated instead.
 * If DeepL is unavailable, the English text is shown.
 *
 * Usage in Blade:  {{ \App\Services\ContentTranslator::text($model->field) }}
 */
class ContentTranslator
{
    /** Translations already loaded during this request, per locale: [hash => text]. */
    protected static array $loaded = [];

    /**
     * Translate one piece of text into the current (or given) language.
     */
    public static function text(?string $text, ?string $locale = null): ?string
    {
        if ($text === null || trim($text) === '') {
            return $text;
        }

        return self::many([$text], $locale)[0];
    }

    /**
     * Translate several pieces of text at once (one DeepL request for all missing ones).
     * Keys of the array are preserved.
     */
    public static function many(array $texts, ?string $locale = null): array
    {
        $locale = $locale ?: App::getLocale();

        if ($locale === 'en' || ! DeepL::supports($locale) || empty($texts)) {
            return $texts;
        }

        self::load($locale);

        // Find texts that haven't been translated yet.
        $missing = [];

        foreach ($texts as $text) {
            if (is_string($text) && trim($text) !== '' && ! isset(self::$loaded[$locale][self::hash($text)])) {
                $missing[self::hash($text)] = $text;
            }
        }

        if ($missing) {
            self::translateAndStore($missing, $locale);
        }

        return array_map(
            fn ($text) => is_string($text) ? (self::$loaded[$locale][self::hash($text)] ?? $text) : $text,
            $texts
        );
    }

    /**
     * @param  array<string, string>  $missing  [hash => English text]
     */
    protected static function translateAndStore(array $missing, string $locale): void
    {
        try {
            // Short timeout: a visitor is waiting for this page.
            $translated = DeepL::translate(array_values($missing), $locale, 10);
        } catch (Throwable $e) {
            Log::warning('Content translation failed, showing English instead: '.$e->getMessage());

            return;
        }

        foreach (array_keys($missing) as $i => $hash) {
            ContentTranslation::updateOrCreate(
                ['hash' => $hash, 'locale' => $locale],
                ['source' => $missing[$hash], 'translation' => $translated[$i]]
            );

            self::$loaded[$locale][$hash] = $translated[$i];
        }
    }

    /**
     * Load all stored translations for a language once per request.
     */
    protected static function load(string $locale): void
    {
        if (isset(self::$loaded[$locale])) {
            return;
        }

        try {
            self::$loaded[$locale] = ContentTranslation::where('locale', $locale)->pluck('translation', 'hash')->all();
        } catch (Throwable $e) {
            // e.g. the migration hasn't been run yet.
            Log::warning('Could not load content translations: '.$e->getMessage());
            self::$loaded[$locale] = [];
        }
    }

    public static function hash(string $text): string
    {
        return sha1($text);
    }
}
