<div class="flex items-center gap-1">
    <form method="POST" action="{{ route('language.update') }}" class="flex items-center gap-1">
        @csrf
        <input type="hidden" name="return_to" value="{{ request()->getRequestUri() }}">
        <label for="language-picker" class="sr-only">{{ __('Bahasa') }}</label>
        <select id="language-picker" name="locale" class="preference-select" aria-label="{{ __('Bahasa') }}">
            <option value="id" @selected(app()->getLocale() === 'id')>ID</option>
            <option value="en" @selected(app()->getLocale() === 'en')>EN</option>
        </select>
        <button type="submit" class="preference-button">{{ __('Terapkan') }}</button>
    </form>

    <label for="theme-picker" class="sr-only">{{ __('Tema') }}</label>
    <select id="theme-picker" class="preference-select" aria-label="{{ __('Tema') }}">
        <option value="system">{{ __('Ikuti sistem') }}</option>
        <option value="light">{{ __('Terang') }}</option>
        <option value="dark">{{ __('Gelap') }}</option>
    </select>
</div>
