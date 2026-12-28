<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Process;
use Throwable;

class LocalTranslator
{
    /**
     * @param  list<string>  $texts
     * @return array<string, string>
     */
    public function translate(array $texts): array
    {
        if (! $texts || ! config('locales.automatic') || ! app()->isLocale('en')) {
            return [];
        }

        $translations = [];
        try {
            $cache = Cache::store(app()->runningUnitTests() ? 'array' : 'file');
            $missing = [];
            foreach ($texts as $text) {
                $key = 'translation:fr-en:1.9:'.hash('sha256', $text);
                $cached = $cache->get($key);
                if (is_string($cached)) {
                    $translations[$text] = $cached;
                } else {
                    $missing[$key] = $text;
                }
            }

            if (! $missing) {
                return $translations;
            }

            // One local process per batch, with source text passed only on standard input.
            $result = Process::timeout(20)
                ->input(json_encode(array_values($missing), JSON_THROW_ON_ERROR))
                ->run([config('locales.python'), '-I', base_path('scripts/translate.py')]);

            if (! $result->successful()) {
                throw new \RuntimeException('Local translation failed');
            }

            $output = json_decode($result->output(), true, flags: JSON_THROW_ON_ERROR);
            if (! is_array($output) || ! array_is_list($output) || count($output) !== count($missing)) {
                throw new \UnexpectedValueException('Invalid local translation response');
            }

            foreach (array_keys($missing) as $i => $key) {
                if (is_string($output[$i]) && trim($output[$i]) !== '') {
                    $translations[$missing[$key]] = $output[$i];
                    $cache->put($key, $output[$i], now()->addDays(90));
                }
            }
        } catch (Throwable $error) {
            // Do not log original content or process input.
            Log::warning('Local translation unavailable', ['exception' => $error::class]);
        }

        return $translations;
    }
}
