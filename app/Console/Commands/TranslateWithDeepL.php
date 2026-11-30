<?php

namespace App\Console\Commands;

use App\Services\DeepL;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Symfony\Component\Finder\Finder;

/**
 * Finds every __('...') / @lang('...') string in the website views and fills in
 * missing translations in lang/{locale}.json using the DeepL API.
 *
 * Existing translations are never overwritten (unless --force), so manual
 * corrections made by a reviewer are kept when the command is run again.
 *
 *   php artisan translations:deepl            # all languages except English
 *   php artisan translations:deepl de         # German only
 *   php artisan translations:deepl --dry-run  # list missing strings, call nothing
 */
class TranslateWithDeepL extends Command
{
    protected $signature = 'translations:deepl
                            {locales?* : Language codes to translate into (default: all available except en)}
                            {--force : Re-translate strings that already have a translation}
                            {--dry-run : Only show what is missing, do not call DeepL}';

    protected $description = 'Translate the website text into other languages with DeepL';

    /** Views that are scanned for translatable text. */
    protected array $paths = [
        'resources/views/welcome.blade.php',
        'resources/views/newonboarding',
        'resources/views/auth',
        'resources/views/components/new',
    ];

    public function handle(): int
    {
        $locales = $this->argument('locales') ?: array_values(array_diff(config('app.available_locales', []), ['en']));

        $keys = $this->collectKeys();
        $this->info(count($keys).' translatable strings found in the views.');

        if (! $this->option('dry-run') && ! config('services.deepl.key')) {
            $this->error('DEEPL_API_KEY is not set in .env');

            return self::FAILURE;
        }

        foreach ($locales as $locale) {
            if (! DeepL::supports($locale)) {
                $this->warn("Skipping '{$locale}': no DeepL language configured.");

                continue;
            }

            $file = lang_path("{$locale}.json");
            $existing = File::exists($file) ? json_decode(File::get($file), true) ?? [] : [];

            $missing = $this->option('force')
                ? $keys
                : array_values(array_filter($keys, fn ($key) => ! array_key_exists($key, $existing)));

            $characters = array_sum(array_map('mb_strlen', $missing));
            $this->line("<comment>{$locale}</comment>: ".count($missing)." strings to translate ({$characters} characters).");

            if ($this->option('dry-run') || empty($missing)) {
                continue;
            }

            foreach (array_chunk($missing, 40) as $chunk) {
                $translated = DeepL::translate($chunk, $locale);

                foreach ($chunk as $i => $key) {
                    $existing[$key] = $translated[$i];
                }

                // Save after every batch so progress isn't lost if a later request fails.
                $this->save($file, $existing);
            }

            $this->info("Saved lang/{$locale}.json");
        }

        return self::SUCCESS;
    }

    /**
     * Collect the English keys used in __('...'), trans('...') and @lang('...') calls.
     */
    protected function collectKeys(): array
    {
        $files = [];

        foreach ($this->paths as $path) {
            $full = base_path($path);

            if (File::isFile($full)) {
                $files[] = $full;
            } elseif (File::isDirectory($full)) {
                foreach ((new Finder)->files()->in($full)->name('*.blade.php') as $file) {
                    $files[] = $file->getRealPath();
                }
            }
        }

        $keys = [];
        $pattern = '/(?:__|trans|@lang)\(\s*([\'"])((?:\\\\.|(?!\1).)*?)\1/s';

        foreach ($files as $file) {
            preg_match_all($pattern, File::get($file), $matches, PREG_SET_ORDER);

            foreach ($matches as $match) {
                $key = stripcslashes($match[2]);

                // Skip group keys such as 'auth.failed' – those live in lang/{locale}/*.php files.
                if (preg_match('/^[a-z_]+(\.[a-z_]+)+$/', $key)) {
                    continue;
                }

                $keys[$key] = true;
            }
        }

        $keys = array_keys($keys);
        sort($keys);

        return $keys;
    }

    protected function save(string $file, array $translations): void
    {
        ksort($translations);

        File::put(
            $file,
            json_encode($translations, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES).PHP_EOL
        );
    }
}
