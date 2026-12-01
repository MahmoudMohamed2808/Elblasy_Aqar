@php
    $isAr = app()->getLocale() === 'ar';
    $next = $uiMode === 'mobile' ? 'desktop' : 'mobile';
    $label = $next === 'mobile' ? ($isAr ? 'موبايل' : 'Mobile') : ($isAr ? 'ديسكتوب' : 'Desktop');
@endphp
<form method="POST" action="{{ route('ui-mode.update') }}"
      class="fixed bottom-4 end-4 z-[100]">
    @csrf
    <input type="hidden" name="mode" value="{{ $next }}">
    <button type="submit"
            title="{{ $isAr ? 'التبديل إلى نسخة' : 'Switch to' }} {{ $label }}"
            class="inline-flex items-center gap-1.5 rounded-full bg-primary-600 px-3 py-2 text-xs font-bold text-white shadow-lg hover:bg-primary-700 transition-colors cursor-pointer">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            @if ($next === 'mobile')
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
            @else
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            @endif
        </svg>
        <span>{{ $label }}</span>
    </button>
</form>
