<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Small client for the DeepL translation API.
 */
class DeepL
{
    /** Laravel locale => DeepL target language. */
    public const LANGUAGES = [
        'de' => 'DE',
        'fr' => 'FR',
        'es' => 'ES',
    ];

    public static function supports(string $locale): bool
    {
        return isset(self::LANGUAGES[$locale]);
    }

    /**
     * Translate English strings into $locale. Returns translations in the same order.
     *
     * @param  string[]  $texts
     * @return string[]
     */
    public static function translate(array $texts, string $locale, int $timeout = 60): array
    {
        $texts = array_values($texts);

        if (empty($texts)) {
            return [];
        }

        $apiKey = config('services.deepl.key');

        if (! $apiKey) {
            throw new RuntimeException('DEEPL_API_KEY is not set in .env');
        }

        if (! self::supports($locale)) {
            throw new RuntimeException("No DeepL language configured for '{$locale}'.");
        }

        // Free API keys end in ":fx" and use a different host.
        $endpoint = str_ends_with($apiKey, ':fx')
            ? 'https://api-free.deepl.com/v2/translate'
            : 'https://api.deepl.com/v2/translate';

        // Protect Laravel placeholders such as :name from being translated.
        $prepared = array_map(
            fn ($text) => preg_replace('/:([A-Za-z_]+)/', '<span translate="no">:$1</span>', $text),
            $texts
        );

        $translations = [];

        // DeepL accepts at most 50 texts per request.
        foreach (array_chunk($prepared, 40) as $chunk) {
            $response = Http::withHeaders(['Authorization' => "DeepL-Auth-Key {$apiKey}"])
                ->timeout($timeout)
                ->retry(2, 1000)
                ->post($endpoint, [
                    'text' => $chunk,
                    'source_lang' => 'EN',
                    'target_lang' => self::LANGUAGES[$locale],
                    // Formal tone ("Sie" in German) suits business clients.
                    'formality' => 'prefer_more',
                    'tag_handling' => 'html',
                ]);

            $response->throw();

            foreach ($response->json('translations') as $item) {
                $translations[] = preg_replace('/<span translate="no">(:[A-Za-z_]+)<\/span>/', '$1', $item['text']);
            }
        }

        // In HTML mode DeepL returns "&" as "&amp;" etc. Plain-text strings are
        // escaped again by Blade's {{ }}, so turn the entities back into characters.
        foreach ($texts as $i => $original) {
            if (! preg_match('/<[a-z\/][^>]*>/i', $original)) {
                $translations[$i] = html_entity_decode($translations[$i], ENT_QUOTES | ENT_HTML5, 'UTF-8');
            }
        }

        return $translations;
    }
}
