<?php

namespace App\Console\Commands;

use App\Models\ContentTranslation;
use App\Models\Testimony;
use App\Services\ContentTranslator;
use Illuminate\Console\Command;

/**
 * Pre-translates text stored in the database (testimonials) so visitors never
 * wait for DeepL. Already-translated text is skipped, so it is safe to re-run.
 *
 *   php artisan translations:content         # all languages except English
 *   php artisan translations:content de      # German only
 */
class TranslateContent extends Command
{
    protected $signature = 'translations:content
                            {locales?* : Language codes to translate into (default: all available except en)}';

    protected $description = 'Translate database content (testimonials) with DeepL';

    public function handle(): int
    {
        if (! config('services.deepl.key')) {
            $this->error('DEEPL_API_KEY is not set in .env');

            return self::FAILURE;
        }

        $locales = $this->argument('locales') ?: array_values(array_diff(config('app.available_locales', []), ['en']));

        // Collect every piece of database text shown on the website.
        $texts = [];

        foreach (Testimony::all() as $testimony) {
            $texts[] = $testimony->title;

            foreach ($testimony->lines() as $line) {
                $texts[] = $line;
            }
        }

        $texts = array_values(array_unique(array_filter($texts, fn ($text) => is_string($text) && trim($text) !== '')));
        $this->info(count($texts).' pieces of database text found.');

        $hashes = array_map([ContentTranslator::class, 'hash'], $texts);
        $failed = false;

        foreach ($locales as $locale) {
            ContentTranslator::many($texts, $locale);

            $stored = ContentTranslation::where('locale', $locale)->whereIn('hash', $hashes)->count();
            $this->line("<comment>{$locale}</comment>: {$stored} of ".count($texts).' translated');

            if ($stored < count($texts)) {
                $failed = true;
            }
        }

        if ($failed) {
            $this->error('Some text could not be translated – see storage/logs/laravel.log');

            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}
