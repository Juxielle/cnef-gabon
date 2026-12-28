<?php

namespace App\Http\Middleware;

use App\Services\LocalTranslator;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class LocalizePublicSite
{
    public function __construct(private LocalTranslator $translator) {}

    public function handle(Request $request, Closure $next): SymfonyResponse
    {
        $selected = $request->session()->get('locale');
        $locale = in_array($selected, array_keys(config('locales.supported')), true)
            ? $selected
            : config('locales.default');

        App::setLocale($locale);
        $response = $next($request);

        if ($locale === config('locales.default') || ! is_file(lang_path($locale.'/site.php')) ||
            ! $response instanceof Response || ! str_contains((string) $response->headers->get('Content-Type'), 'text/html')) {
            return $response;
        }

        $translations = trans('site');
        $html = $response->getContent();
        $missing = [];
        $rendered = $this->render($html, $translations, $missing);
        $automatic = $this->translator->translate(array_keys($missing));
        if ($automatic) {
            $rendered = $this->render($html, $translations + $automatic, $missing);
        }
        $response->setContent($rendered);

        return $response;
    }

    private function render(string $html, array $translations, array &$missing): string
    {
        // Keep scripts, styles, editable values and explicitly marked original content intact.
        $pattern = <<<'REGEX'
~<!--.*?-->|<(script|style)\b[^>]*>.*?</\1\s*>|<(\w+)\b[^>]*\btranslate="no"[^>]*>.*?</\2\s*>|(?<=>)([^<]+)(?=</textarea>)|<(?:[^>"']++|"[^"]*"|'[^']*')*>|[^<]++~isu
REGEX;
        return preg_replace_callback($pattern, function ($match) use ($translations, &$missing) {
            $token = $match[0];
            if (count($match) > 1 || str_starts_with($token, '<!--')) {
                return $token;
            }
            if ($token[0] !== '<') {
                return $this->translateText($token, $translations, $missing);
            }

            // Only description metadata is prose. Never translate CSRF tokens, URLs or form values.
            $attributes = str_starts_with($token, '<meta name="description"')
                ? 'content'
                : 'placeholder|aria-label|title|alt|data-member-name';

            return preg_replace_callback('/\s('.$attributes.')=(["\'])(.*?)\2/s',
                function ($attr) use ($translations, &$missing) {
                    return ' '.$attr[1].'='.$attr[2].$this->translateText($attr[3], $translations, $missing).$attr[2];
                }, $token
            );
        }, $html) ?? $html;
    }

    private function translateText(string $value, array $translations, array &$missing): string
    {
        $text = trim($value);
        if ($text === '') {
            return $value;
        }

        $decoded = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $key = trim(preg_replace('/\s+/u', ' ', $decoded));
        $translated = $this->translateLabel($key, $translations, $missing);

        return $translated === $key ? $value : str_replace($text, e($translated), $value);
    }

    private function translateLabel(string $text, array $translations, array &$missing): string
    {
        if (is_string($translations[$text] ?? null)) {
            return $translations[$text];
        }

        // Only match complete labels and known templates, never individual words in free text.
        if (preg_match('/^[▲▼+\- ]*\d+,\d+(?:%|pts?| M| MT|×)?$/u', $text)) {
            return str_replace(',', '.', $text);
        }

        foreach ($translations['_patterns'] ?? [] as $pattern => $replacement) {
            if (preg_match($pattern, $text)) {
                return preg_replace($pattern, $replacement, $text);
            }
        }

        foreach ([' | ', ' — ', ' · '] as $separator) {
            if (str_contains($text, $separator)) {
                return implode($separator, array_map(
                    function ($part) use ($translations, &$missing) {
                        return $this->translateLabel($part, $translations, $missing);
                    },
                    explode($separator, $text)
                ));
            }
        }

        if (preg_match('/^(?:(\d{1,2}) )?(\pL+) (\d{4})$/u', $text, $date)) {
            $month = $translations['_months'][mb_strtolower($date[2])] ?? null;
            if ($month) {
                return trim($date[1].' '.$month.' '.$date[3]);
            }
        }

        if (preg_match('/\p{L}{2,}/u', $text)
            && ! preg_match('~^(?:https?://|www\.|[\w.+-]+@|Page \d+$|AGR-[A-Z0-9-]+$|© \d{4} CNEF Gabon$|[\W\d]+(?:pts?|m³|MT)$)~iu', $text)
            && ! preg_match('/^(Monday|Tuesday|Wednesday|Thursday|Friday|Saturday|Sunday) \d{1,2} [a-z]+ \d{4}$/i', $text)
            && ! in_array($text, $translations['_unchanged'] ?? [], true)) {
            $missing[$text] = true;
        }

        return $text;
    }
}
