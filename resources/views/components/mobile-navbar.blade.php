@php
    $isAr = app()->getLocale() === 'ar';
@endphp
<header class="ui-mobile-header sticky top-0 z-40 w-full border-b border-gray-100 dark:border-gray-800 bg-white/95 dark:bg-gray-900/95 backdrop-blur-md">
    <div class="flex items-center justify-between gap-2 px-4 h-14">
        <a href="{{ route('home') }}" class="flex items-center gap-2 min-w-0">
            <img src="{{ asset('images/logo.svg') }}" class="h-8 w-auto shrink-0 rounded-lg" alt="{{ $brand->name() }}">
            <span class="text-sm font-extrabold truncate text-gray-900 dark:text-white">{{ $brand->name() }}</span>
        </a>

        <div class="flex items-center gap-1.5 shrink-0">
            <x-ui-mode-toggle />

            <button type="button" onclick="window.toggleTheme()"
                    class="p-2 rounded-full bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 cursor-pointer"
                    aria-label="{{ $isAr ? 'تبديل المظهر' : 'Toggle theme' }}">
                <svg class="w-4 h-4 hidden dark:block text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                <svg class="w-4 h-4 block dark:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                </svg>
            </button>

            <a href="{{ route('lang.switch', $isAr ? 'en' : 'ar') }}"
               class="px-2 py-1.5 rounded-full bg-gray-100 dark:bg-gray-800 text-[11px] font-bold text-gray-700 dark:text-gray-200">
                {{ $isAr ? 'EN' : 'ع' }}
            </a>
        </div>
    </div>
</header>
