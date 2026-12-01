@php
    $isAr = app()->getLocale() === 'ar';
    $dashboardUrl = route('home');
    if (auth()->check()) {
        $role = auth()->user()->getRoleNames()->first() ?? 'user';
        $dashboardUrl = match ($role) {
            'super_admin', 'admin' => '/admin',
            'staff', 'agent' => '/staff',
            'buyer' => '/buyer',
            'tenant' => '/tenant',
            'landlord' => '/landlord',
            'seller' => '/seller',
            'contractor' => '/contractor',
            default => '/admin',
        };
    }
    $links = [
        ['url' => route('home'), 'label' => $isAr ? 'الرئيسية' : 'Home', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
        ['url' => route('property.list'), 'label' => $isAr ? 'العقارات' : 'Properties', 'icon' => 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10'],
        ['url' => route('wishlist'), 'label' => $isAr ? 'المفضلة' : 'Saved', 'icon' => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z'],
        ['url' => $dashboardUrl, 'label' => $isAr ? 'حسابي' : 'Account', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
    ];
@endphp
<nav class="ui-mobile-tabbar fixed bottom-0 inset-x-0 z-40 border-t border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900">
    <div class="grid grid-cols-4">
        @foreach ($links as $link)
            <a href="{{ $link['url'] }}"
               class="flex flex-col items-center justify-center gap-1 py-2.5 text-[11px] font-semibold text-gray-500 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $link['icon'] }}" />
                </svg>
                <span>{{ $link['label'] }}</span>
            </a>
        @endforeach
    </div>
</nav>
