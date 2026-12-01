```blade
@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? 'من نحن | '.$brand->name('ar') : 'About Us | '.$brand->name('en'))

@section('content')
<div class="container mx-auto px-4 lg:px-8 py-12">

    <!-- Header -->
    <div class="text-center max-w-3xl mx-auto mb-16">
        <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-blue-50 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 text-xs font-bold uppercase tracking-wider mb-4 border border-blue-100 dark:border-blue-800">
            {{ __('About Us') }}
        </span>

        <h1 class="text-3xl sm:text-5xl font-black text-gray-900 dark:text-white tracking-tight mb-4">
            {{ $brand->name() }}
        </h1>

        <p class="text-base sm:text-lg text-gray-500 dark:text-gray-400 leading-relaxed font-light">
            {{ app()->getLocale() === 'ar'
                ? 'وجهتك الموثوقة للتملك والاستثمار العقاري في جمهورية مصر العربية. بنوفرلك حلول متكاملة للشراء والبيع والإيجار، مع مساعدتك في اختيار العقار المناسب بأعلى معايير المصداقية والشفافية.'
                : 'Your trusted destination for real estate ownership and investment in Egypt. We provide comprehensive solutions for buying, selling, and renting properties with transparency and reliability.' }}
        </p>
    </div>

    <!-- Main Content Card -->
    <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 p-8 lg:p-12 mb-12">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

            <div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 dark:text-white mb-6">
                    {{ app()->getLocale() === 'ar' ? 'رؤيتنا ورسالتنا العقارية' : 'Our Vision & Real Estate Mission' }}
                </h2>

                <p class="text-gray-600 dark:text-gray-300 leading-relaxed mb-6">
                    {{ app()->getLocale() === 'ar'
                        ? 'تأسست '.$brand->name('ar').' لتكون شريكك الموثوق في سوق العقارات المصري، سواء كنت بتدور على شقة سكنية أو فيلا أو محل تجاري أو فرصة استثمارية. بنغطي أهم المناطق العقارية في مصر، من القاهرة والجيزة والإسكندرية لحد المدن الجديدة زي التجمع الخامس والشيخ زايد و6 أكتوبر والعاصمة الإدارية الجديدة.'
                        : $brand->name('en').' was established to become your trusted partner in the Egyptian real estate market, offering residential, commercial, and investment properties across Cairo, Giza, Alexandria, and Egypt’s new cities.' }}
                </p>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 pt-4 border-t border-gray-100 dark:border-gray-700">

                    <div class="p-4 bg-gray-50 dark:bg-gray-700/50 rounded-2xl text-center">
                        <div class="text-2xl font-black text-blue-600 dark:text-blue-400 mb-1">
                            100%
                        </div>
                        <div class="text-xs font-semibold text-gray-500 dark:text-gray-400">
                            {{ app()->getLocale() === 'ar' ? 'مصداقية وشفافية' : 'Trust & Transparency' }}
                        </div>
                    </div>

                    <div class="p-4 bg-gray-50 dark:bg-gray-700/50 rounded-2xl text-center">
                        <div class="text-2xl font-black text-blue-600 dark:text-blue-400 mb-1">
                            +500
                        </div>
                        <div class="text-xs font-semibold text-gray-500 dark:text-gray-400">
                            {{ app()->getLocale() === 'ar' ? 'عقار ومشروع عقاري' : 'Listed Properties' }}
                        </div>
                    </div>

                    <div class="p-4 bg-gray-50 dark:bg-gray-700/50 rounded-2xl text-center col-span-2 sm:col-span-1">
                        <div class="text-2xl font-black text-blue-600 dark:text-blue-400 mb-1">
                            24/7
                        </div>
                        <div class="text-xs font-semibold text-gray-500 dark:text-gray-400">
                            {{ app()->getLocale() === 'ar' ? 'خدمة ودعم العملاء' : 'Customer Support' }}
                        </div>
                    </div>

                </div>
            </div>

            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-gray-700 dark:to-gray-800 p-8 rounded-3xl border border-blue-100 dark:border-gray-600">

                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">
                    {{ app()->getLocale() === 'ar' ? 'قيمنا الأساسية والتزاماتنا' : 'Our Core Commitments' }}
                </h3>

                <ul class="space-y-4 text-sm text-gray-600 dark:text-gray-300">

                    <li class="flex items-start gap-3">
                        <span class="text-blue-600 text-lg">
                            <svg class="w-6 h-6 inline-block" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                            </svg>
                        </span>

                        <div>
                            <strong>{{ app()->getLocale() === 'ar' ? 'الأمان والمصداقية:' : 'Security & Trust:' }}</strong>
                            <span>{{ app()->getLocale() === 'ar' ? 'بنحرص على مراجعة بيانات العقارات ومساعدة العملاء في التأكد من المستندات والإجراءات القانونية قبل إتمام التعامل.' : 'We help clients verify property information and legal documentation before completing transactions.' }}</span>
                        </div>
                    </li>

                    <li class="flex items-start gap-3">
                        <span class="text-blue-600 text-lg">
                            <svg class="w-6 h-6 inline-block" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 18v-5.25m0 0a6.01 6.01 0 001.5-.189m-1.5.189a6.01 6.01 0 01-1.5-.189m3.75 7.478a12.06 12.06 0 01-4.5 0m3.75 2.383a14.406 14.406 0 01-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 10-7.517 0c.85.493 1.509 1.333 1.509 2.316V18" />
                            </svg>
                        </span>

                        <div>
                            <strong>{{ app()->getLocale() === 'ar' ? 'الأسعار العادلة والشفافية:' : 'Fair Pricing & Transparency:' }}</strong>
                            <span>{{ app()->getLocale() === 'ar' ? 'بنساعدك تتعرف على الأسعار المناسبة حسب المنطقة والمساحة ومستوى التشطيب وحالة العقار.' : 'We help clients understand property prices based on location, size, finishing, and condition.' }}</span>
                        </div>
                    </li>

                    <li class="flex items-start gap-3">
                        <span class="text-blue-600 text-lg">
                            <svg class="w-6 h-6 inline-block" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 01-4.5 0z" />
                            </svg>
                        </span>

                        <div>
                            <strong>{{ app()->getLocale() === 'ar' ? 'خدمة متميزة لكل العملاء:' : 'Customer Care:' }}</strong>
                            <span>{{ app()->getLocale() === 'ar' ? 'بنقدم المساعدة للأفراد والمستثمرين وأصحاب العقارات في البيع والشراء والتأجير وإدارة العقارات.' : 'We support individuals, investors, and property owners with buying, selling, renting, and property management.' }}</span>
                        </div>
                    </li>

                </ul>
            </div>

        </div>
    </div>

    <!-- Geographic Coverage & Branches -->
    <section class="mb-12">

        <div class="text-center max-w-2xl mx-auto mb-10">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 dark:text-white mb-3">
                {{ app()->getLocale() === 'ar' ? 'مناطق خدمتنا في مصر' : 'Our Coverage Across Egypt' }}
            </h2>

            <p class="text-gray-500 dark:text-gray-400 text-sm">
                {{ app()->getLocale() === 'ar' ? 'بنخدم عملائنا في أهم المناطق السكنية والتجارية والمدن الجديدة في مصر.' : 'Serving clients across Egypt’s major residential, commercial, and new urban areas.' }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <!-- Main Office -->
            <div class="bg-white dark:bg-gray-800 p-6 rounded-3xl border border-gray-100 dark:border-gray-700 shadow-xs">

                <div class="text-blue-500 mb-3">
                    <svg class="w-9 h-9" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582" />
                    </svg>
                </div>

                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">
                    {{ app()->getLocale() === 'ar' ? 'المقر الرئيسي - القاهرة' : 'Headquarters - Cairo' }}
                </h3>

                <p class="text-xs text-gray-500 dark:text-gray-400 leading-relaxed mb-3">
                    {{ $brand->address() }}
                </p>

                <div class="text-xs font-mono text-blue-600 dark:text-blue-400 font-bold">
                    <svg class="w-3.5 h-3.5 inline-block" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0zM19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                    </svg>
                    <span dir="ltr">{{ $brand->phone() }}</span>
                </div>

            </div>

            <!-- Giza -->
            <div class="bg-white dark:bg-gray-800 p-6 rounded-3xl border border-gray-100 dark:border-gray-700 shadow-xs">

                <div class="text-blue-500 mb-3">
                    <svg class="w-9 h-9" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0012 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18" />
                    </svg>
                </div>

                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">
                    {{ app()->getLocale() === 'ar' ? 'منطقة الجيزة و6 أكتوبر' : 'Giza & 6th of October' }}
                </h3>

                <p class="text-xs text-gray-500 dark:text-gray-400 leading-relaxed mb-3">
                    {{ app()->getLocale() === 'ar' ? 'تغطية مناطق الشيخ زايد، 6 أكتوبر، حدائق أكتوبر، الهرم، فيصل، والدقي.' : 'Covering Sheikh Zayed, 6th of October, Hadayek October, Haram, Faisal, and Dokki.' }}
                </p>

                <div class="text-xs font-mono text-blue-600 dark:text-blue-400 font-bold">
                    <svg class="w-3.5 h-3.5 inline-block" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0zM19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                    </svg>
                    <span dir="ltr">01068202484</span>
                </div>

            </div>

            <!-- New Cairo -->
            <div class="bg-white dark:bg-gray-800 p-6 rounded-3xl border border-gray-100 dark:border-gray-700 shadow-xs">

                <div class="text-blue-500 mb-3">
                    <svg class="w-9 h-9" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 21v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21m0 0h4.5V3.545M12.75 21h7.5V10.75M2.25 21h1.5m18 0h-18" />
                    </svg>
                </div>

                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">
                    {{ app()->getLocale() === 'ar' ? 'القاهرة الجديدة والتجمع الخامس' : 'New Cairo & Fifth Settlement' }}
                </h3>

                <p class="text-xs text-gray-500 dark:text-gray-400 leading-relaxed mb-3">
                    {{ app()->getLocale() === 'ar' ? 'تغطية التجمع الأول والثالث والخامس، العاصمة الإدارية الجديدة، مدينتي، والرحاب.' : 'Covering First, Third, and Fifth Settlements, the New Administrative Capital, Madinaty, and Al Rehab.' }}
                </p>

                <div class="text-xs font-mono text-blue-600 dark:text-blue-400 font-bold">
                    <svg class="w-3.5 h-3.5 inline-block" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0zM19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                    </svg>
                    <span dir="ltr">01068202484</span>
                </div>

            </div>

        </div>
    </section>

</div>
@endsection
```