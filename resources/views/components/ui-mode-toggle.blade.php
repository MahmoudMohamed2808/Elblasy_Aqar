@php
    $isAr = app()->getLocale() === 'ar';
    $next = $uiMode === 'mobile' ? 'desktop' : 'mobile';
    $label = $next === 'desktop'
        ? ($isAr ? 'ديسكتوب' : 'Desktop')
        : ($isAr ? 'موبايل' : 'Mobile');
    $title = $isAr
        ? 'التبديل إلى نسخة '.$label
        : 'Switch to the '.$label.' version';
@endphp

<form method="POST" action="{{ route('ui-mode.update') }}" class="ui-mode-toggle-form">
    @csrf
    <input type="hidden" name="mode" value="{{ $next }}">
    <button type="submit"
            class="ui-mode-toggle-btn inline-flex items-center gap-1.5 rounded-full border border-gray-200 dark:border-gray-700 bg-gray-100 dark:bg-gray-800 px-3 py-1.5 text-xs font-bold text-gray-700 dark:text-gray-200 hover:text-primary-600 dark:hover:text-primary-400 transition-colors cursor-pointer"
            title="{{ $title }}"
            aria-label="{{ $title }}">
        @if ($next === 'mobile')
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
            </svg>
        @else
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
        @endif
        <span>{{ $label }}</span>
    </button>
</form>
