<nav class="admin-language" aria-label="Choisir la langue">
  @foreach (config('locales.supported') as $code => $language)
    <a href="{{ route('locale.switch', $code) }}" lang="{{ $code }}" title="{{ $language['label'] }}"
       @if (app()->isLocale($code)) aria-current="true" @endif>{{ $language['short'] }}</a>
  @endforeach
</nav>
