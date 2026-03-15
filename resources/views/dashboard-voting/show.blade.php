<!doctype html>
<html lang="ar" class="light scroll-smooth group" data-layout="vertical" data-sidebar="light" data-sidebar-size="lg"
    data-mode="light" data-topbar="light" data-skin="default" data-navbar="sticky" data-content="fluid" dir="rtl">

<head>
    <meta charset="utf-8">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta content="Voting-system" name="description">
    <meta content="Huusmey M.A" name="author">
    <link rel="shortcut icon" href="{{ asset('dashboardassets/assets/images/favicon.ico') }}">
    <script src="{{ asset('dashboardassets/assets/js/layout.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('dashboardassets/assets/css/starcode2.css') }}">
</head>

@php

    $treemapSeries = $lists
        ->map(function ($l) {
            $label = trim($l->name ?? '—') . ' — رقم ' . ($l->number ?? '؟');
            return ['x' => $label, 'y' => (int) ($l->votes ?? 0)];
        })
        ->values();
@endphp

@php
    $indLabels = $independents
        ->map(function ($i) {
            $name = trim($i->name ?? '—');
            $short = mb_strlen($name) > 22 ? mb_substr($name, 0, 22) . '…' : $name;
            return $short . ' — رقم ' . ($i->number ?? '؟');
        })
        ->values();

    $indVotes = $independents->map(fn($i) => (int) ($i->votes ?? 0))->values();
@endphp

@php
    $hourLabels = $hourLabels ?? [];
    $hourSeries = $hourSeries ?? [];
@endphp

@php
    $listsGenderCats = $listsGenderCats ?? [];
    $listMaleData = $listMaleData ?? [];
    $listFemaleData = $listFemaleData ?? [];
@endphp
@php
    $sorted = ($lists ?? collect())->sortByDesc('votes');
    $totalListVotes = max(1, $sorted->sum('votes'));
@endphp
@php
    $indSorted = ($independents ?? collect())->sortByDesc('votes');
    $indTotalVotes = max(1, (int) $indSorted->sum('votes'));
@endphp

<body
    class="text-base bg-body-bg text-body font-public dark:text-zink-100 dark:bg-zink-800 group-data-[skin=bordered]:bg-body-bordered group-data-[skin=bordered]:dark:bg-zink-700">
    <div class="group-data-[sidebar-size=sm]:min-h-sm group-data-[sidebar-size=sm]:relative">

        <div class="relative min-h-screen group-data-[sidebar-size=sm]:min-h-sm">
            <div
                class="
                group-data-[sidebar-size=sm]:rtl:mr-vertical-menu-sm
                pt-[calc(theme('spacing.header')_*_1)]
                pb-[calc(theme('spacing.header')_*_0.8)]
                px-4
                !px-0 !pt-0 !pb-0 !max-w-none !mx-0">

                <div class="container-fluid group-data-[content=boxed]:max-w-boxed mx-auto">

                    <div class="flex flex-col gap-2 py-4 md:flex-row md:items-center print:hidden">
                        <div class="grow">
                            <h5 class="text-16">لوحة نتائج خاصة باستفتاء:- {{ $survey->title }}</h5>
                        </div>
                        <ul class="flex items-center gap-2 text-sm font-normal shrink-0">
                            <li
                                class="relative before:content-['\ea54'] before:font-remix ltr:before:-right-1 rtl:before:-left-1  before:absolute before:text-[18px] before:-top-[3px] ltr:pr-4 rtl:pl-4 before:text-slate-400 dark:text-zink-200">
                                <a href="#!" class="text-slate-400 dark:text-zink-200">لوحة نتائج خاصة باستفتاء:
                                    {{ $survey->title }}</a>
                            </li>
                            <li class="text-slate-700 dark:text-zink-100">
                                {{ $survey->title }}
                            </li>
                        </ul>
                    </div>
                    <div class="grid grid-cols-12 gap-x-5">
                        <div
                            class="order-1 md:col-span-6 lg:col-span-3 col-span-12 2xl:order-1 bg-green-100 dark:bg-green-500/20 card 2xl:col-span-2 group-data-[skin=bordered]:border-green-500/20 relative overflow-hidden">
                            <div class="card-body">
                                <i data-lucide="kanban"
                                    class="absolute top-0 stroke-1 size-32 text-green-200/50 dark:text-green-500/20 ltr:-right-10 rtl:-left-10"></i>
                                <div
                                    class="flex items-center justify-center bg-green-500 rounded-md size-12 text-15 text-green-50">
                                    <i data-lucide="users"></i>
                                </div>
                                <h5 class="mt-5 mb-2"><span class="counter-value" data-target="5110">0</span>
                                </h5>
                                <p class="text-slate-500 dark:text-slate-200">مجموع الناخبين</p>
                            </div>
                        </div><!--end col-->
                        <div
                            class="order-2 md:col-span-6 lg:col-span-3 col-span-12 2xl:order-1 bg-orange-100 dark:bg-orange-500/20 card 2xl:col-span-2 group-data-[skin=bordered]:border-orange-500/20 relative overflow-hidden">
                            <div class="card-body">
                                <i data-lucide="list-filter"
                                    class="absolute top-0 stroke-1 size-32 text-orange-200/50 dark:text-orange-500/20 ltr:-right-10 rtl:-left-10"></i>
                                <div
                                    class="flex items-center justify-center bg-orange-500 rounded-md size-12 text-15 text-orange-50">
                                    <i data-lucide="vote"></i>
                                </div>
                                <h5 class="mt-5 mb-2"><span class="counter-value" id="totalVotes"
                                        data-target="{{ number_format($total) }}">0</span>
                                </h5>
                                <p class="text-slate-500 dark:text-slate-200">إجمالي الأصوات</p>
                            </div>
                        </div><!--end col-->
                        <div class="order-5 col-span-12 2xl:order-1 card 2xl:row-span-2 2xl:col-span-8">
                            <div class="card-body">
                                <div class="flex items-center gap-2 mb-3">
                                    <h6 class="text-15 grow">القوائم المشاركة</h6>
                                </div>

                                <div id="listsTreemap" class="apex-charts" dir="ltr"></div>
                            </div>

                        </div><!--end col-->
                        <div
                            class="order-3 md:col-span-6 lg:col-span-3 col-span-12 2xl:order-1 bg-sky-100 dark:bg-sky-500/20 card 2xl:col-span-2 group-data-[skin=bordered]:border-sky-500/20 relative overflow-hidden">
                            <div class="card-body">
                                <i data-lucide="list-filter"
                                    class="absolute top-0 stroke-1 size-32 text-sky-200/50 dark:text-sky-500/20 ltr:-right-10 rtl:-left-10"></i>
                                <div
                                    class="flex items-center justify-center rounded-md size-12 bg-sky-500 text-15 text-sky-50">
                                    <i data-lucide="timer-reset"></i>
                                </div>
                                <h5 class="mt-5 mb-2">
                                    <span class="counter-value" id="votesLast10Min"
                                        data-target="{{ $votesLast10Min }}">0</span>
                                </h5>
                                <p class="text-slate-500 dark:text-slate-200">أصوات آخر 10 دقائق</p>
                            </div>
                        </div><!--end col-->
                        <div
                            class="order-4 md:col-span-6 lg:col-span-3 col-span-12 2xl:order-1 bg-purple-100 dark:bg-purple-500/20 card 2xl:col-span-2 group-data-[skin=bordered]:border-purple-500/20 relative overflow-hidden">
                            <div class="card-body">
                                <i data-lucide="kanban"
                                    class="absolute top-0 stroke-1 size-32 text-purple-200/50 dark:text-purple-500/20 ltr:-right-10 rtl:-left-10"></i>
                                <div
                                    class="flex items-center justify-center bg-purple-500 rounded-md size-12 text-15 text-purple-50">
                                    <i data-lucide="users"></i>
                                </div>
                                <h5 class="mt-5 mb-2">
                                    <span class="counter-value" id="percentageValue"
                                        data-target="{{ $percentage }}">{{ $percentage }}</span>%
                                </h5>
                                <p id="percentDelta" class="text-slate-500 dark:text-slate-200 text-xs">0% </p>

                                <p class="text-slate-500 dark:text-slate-200">نسبة المصوتين</p>
                            </div>
                        </div><!--end col-->
                        <div class="order-6 col-span-12 2xl:order-1 card 2xl:col-span-5">
                            <div class="card-body">
                                <div class="flex items-center gap-2 mb-3">
                                    <h6 class="text-15 grow">أصوات المستقلّين</h6>
                                </div>
                                <div id="responseTimes" class="apex-charts" dir="ltr"></div>
                            </div>

                        </div><!--end col-->
                        <div class="order-7 col-span-12 2xl:order-1 card 2xl:col-span-7">
                            <div class="card-body">
                                <div class="flex items-center gap-2">
                                    <h6 class="mb-3 text-15 grow">التصويت حسب الساعة</h6>

                                    <div class="relative">
                                        <button type="button" id="hoursFilterBtn"
                                            class="px-2 py-1.5 text-xs text-custom-500 btn bg-custom-100 hover:text-white hover:bg-custom-600 focus:text-white focus:bg-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:ring active:ring-custom-100 dark:bg-custom-500/20 dark:text-custom-500 dark:hover:bg-custom-500 dark:hover:text-white dark:focus:bg-custom-500 dark:focus:text-white dark:active:bg-custom-500 dark:active:text-white dark:ring-custom-400/20">
                                            آخر 24 ساعة
                                            <i data-lucide="chevron-down"
                                                class="inline-block size-4 ltr:ml-1 rtl:mr-1"></i>
                                        </button>

                                        <ul id="hoursMenu"
                                            class="absolute z-50 hidden mt-1 w-40 bg-white dark:bg-zink-600 rounded-md shadow-md overflow-hidden">
                                            <li><a href="#" data-hours="6"
                                                    class="block px-4 py-2 text-sm hover:bg-slate-100 dark:hover:bg-zink-500">آخر
                                                    6 ساعات</a></li>
                                            <li><a href="#" data-hours="12"
                                                    class="block px-4 py-2 text-sm hover:bg-slate-100 dark:hover:bg-zink-500">آخر
                                                    12 ساعة</a></li>
                                            <li><a href="#" data-hours="18"
                                                    class="block px-4 py-2 text-sm hover:bg-slate-100 dark:hover:bg-zink-500">آخر
                                                    18 ساعة</a></li>
                                            <li><a href="#" data-hours="24"
                                                    class="block px-4 py-2 text-sm hover:bg-slate-100 dark:hover:bg-zink-500">آخر
                                                    24 ساعة</a></li>
                                        </ul>
                                    </div>
                                </div>

                                <div id="pagesInteraction" class="apex-charts" dir="ltr"></div>
                            </div>
                        </div><!--end col-->
                        <div class="order-8 col-span-12 lg:col-span-6 2xl:order-1 card 2xl:col-span-4">
                            <div class="card-body">
                                <div class="flex items-center gap-2 mb-3">
                                    <h6 class="text-15 grow">توزيع المصوّتين حسب الأعمار</h6>
                                </div>

                                <div id="userDeviceCharts" class="apex-charts"
                                    data-chart-colors='["bg-sky-500","bg-emerald-500","bg-slate-500"]' dir="ltr">
                                </div>
                            </div>

                        </div><!--end col-->
                        <div class="order-9 col-span-12 lg:col-span-6 2xl:order-1 card 2xl:col-span-4">
                            <div class="card-body">
                                <div class="flex items-center gap-2 mb-3">
                                    <h6 class="text-15 grow">إجمالي الناخبين</h6>
                                </div>

                                <!-- الرسم -->
                                <div id="totalVotersChart" class="apex-charts" data-chart-colors='["bg-custom-500"]'
                                    dir="ltr"></div>

                                <p class="text-center text-15 text-slate-500 dark:text-zink-200">
                                    العدد الكلي والنسبة من الإجمالي
                                </p>
                            </div>

                        </div><!--end col-->
                        <div class="order-10 col-span-12 2xl:order-1 card 2xl:col-span-4">
                            <div class="card-body">
                                <div class="flex items-center gap-2 mb-3">
                                    <h6 class="text-15 grow">أصوات القوائم حسب النوع</h6>
                                </div>
                                <div id="dailyVisitInsightsChart" class="apex-charts" dir="ltr"></div>
                            </div>

                        </div><!--end col-->
                        <div class="order-12 col-span-12 lg:col-span-6 2xl:order-1 card 2xl:col-span-3">
                            <div class="card-body">
                                <h6 class="mb-3 text-15">ترتيب المستقلّين بحسب الأصوات</h6>

                                <ul class="flex flex-col gap-5" id="indsContainer">
                                    @forelse($indSorted as $c)
                                        @php
                                            $cVotes = (int) ($c->votes ?? 0);
                                            $pct = round(($cVotes / $indTotalVotes) * 100, 1);

                                            $hasTrend =
                                                isset($indTrends) &&
                                                is_array($indTrends) &&
                                                array_key_exists($c->id, $indTrends);
                                            $chg = $hasTrend ? (float) $indTrends[$c->id] : null;
                                            $isUp = $hasTrend ? $chg >= 0 : null;

                                            $avatar = $c->photo_path ?? ($c->avatar_path ?? null);
                                            $avatarUrl = $avatar
                                                ? asset('storage/' . $avatar)
                                                : 'https://via.placeholder.com/40?text=ID';
                                        @endphp

                                        <li class="flex items-center gap-3">
                                            <div
                                                class="flex items-center justify-center rounded-md size-10 overflow-hidden bg-slate-100 border border-slate-200 shrink-0">
                                                <img src="{{ $avatarUrl }}" alt="Candidate"
                                                    class="w-full h-full object-cover">
                                            </div>

                                            <div class="grow min-w-0">
                                                <div class="flex items-center gap-2">
                                                    <h6 class="grow truncate">
                                                        {{ $c->name ?? 'مرشّح مستقل' }}
                                                        @if (!empty($c->code))
                                                            <span class="text-xs text-slate-500">— كود
                                                                {{ $c->code }}</span>
                                                        @endif
                                                    </h6>

                                                    <p class="text-slate-500 dark:text-zink-200">
                                                        {{ number_format($cVotes) }}</p>

                                                    <div
                                                        class="w-14 ltr:text-right rtl:text-left text-slate-600 dark:text-zink-100">
                                                        {{ $pct }}%
                                                    </div>

                                                    @if ($hasTrend)
                                                        <div
                                                            class="w-16 ltr:text-right rtl:text-left {{ $isUp ? 'text-green-500' : 'text-red-500' }}">
                                                            <i data-lucide="{{ $isUp ? 'trending-up' : 'trending-down' }}"
                                                                class="inline-block align-[-2px] size-4"></i>
                                                            {{ number_format(abs($chg), 1) }}%
                                                        </div>
                                                    @endif
                                                </div>

                                                <div class="mt-2 h-2 w-full rounded bg-slate-100 dark:bg-zink-600">
                                                    <div class="h-2 rounded bg-custom-500 dark:bg-custom-500/80 transition-all"
                                                        style="width: {{ $pct }}%;"></div>
                                                </div>
                                            </div>
                                        </li>
                                    @empty
                                        <li class="text-slate-500 dark:text-zink-200">لا توجد بيانات للمستقلّين.</li>
                                    @endforelse
                                </ul>
                            </div>
                        </div><!--end col-->
                        <div class="col-span-12 lg:col-span-6 order-[13] 2xl:order-1 card 2xl:col-span-3">
                            <div class="card-body">
                                <h6 class="mb-3 text-15">ترتيب القوائم بحسب الأصوات</h6>

                                <ul class="flex flex-col gap-5" id="listsContainer">
                                    @forelse($sorted as $l)
                                        @php
                                            $pct = round(($l->votes / $totalListVotes) * 100, 1);
                                            $hasTrend =
                                                isset($trends) &&
                                                is_array($trends) &&
                                                array_key_exists($l->id, $trends);
                                            $chg = $hasTrend ? (float) $trends[$l->id] : null;
                                            $isUp = $hasTrend ? $chg >= 0 : null;
                                        @endphp

                                        <li class="flex items-center gap-3">
                                            <div
                                                class="flex items-center justify-center rounded-md size-10 overflow-hidden bg-slate-100 border border-slate-200 shrink-0">
                                                <img src="{{ $l->logo_path ? asset('storage/' . $l->logo_path) : 'https://via.placeholder.com/40?text=Logo' }}"
                                                    alt="Logo" class="w-full h-full object-cover">
                                            </div>

                                            <div class="grow min-w-0">
                                                <div class="flex items-center gap-2">
                                                    <h6 class="grow truncate">
                                                        {{ $l->name }}
                                                        <span class="text-xs text-slate-500">— رقم
                                                            {{ $l->number }}</span>
                                                    </h6>

                                                    <p class="text-slate-500 dark:text-zink-200">
                                                        {{ number_format((int) $l->votes) }}</p>

                                                    <div
                                                        class="w-14 ltr:text-right rtl:text-left text-slate-600 dark:text-zink-100">
                                                        {{ $pct }}%
                                                    </div>

                                                    @if ($hasTrend)
                                                        <div
                                                            class="w-16 ltr:text-right rtl:text-left {{ $isUp ? 'text-green-500' : 'text-red-500' }}">
                                                            <i data-lucide="{{ $isUp ? 'trending-up' : 'trending-down' }}"
                                                                class="inline-block align-[-2px] size-4"></i>
                                                            {{ number_format(abs($chg), 1) }}%
                                                        </div>
                                                    @endif
                                                </div>

                                                <div class="mt-2 h-2 w-full rounded bg-slate-100 dark:bg-zink-600">
                                                    <div class="h-2 rounded bg-custom-500 dark:bg-custom-500/80 transition-all"
                                                        style="width: {{ $pct }}%;"></div>
                                                </div>
                                            </div>
                                        </li>
                                    @empty
                                        <li class="text-slate-500 dark:text-zink-200">لا توجد بيانات قوائم.</li>
                                    @endforelse
                                </ul>
                            </div>
                        </div>

                        <div class="col-span-12 lg:col-span-6 order-[15] 2xl:order-1 card 2xl:col-span-3">
                            <div class="card-body">
                                <div class="flex items-center gap-4 mb-3">
                                    <h6 class="text-15 grow">توزيع الأصوات حسب الإقامة</h6>
                                </div>

                                <div class="flex flex-col gap-5" id="residencyBars">
                                    @foreach ($residencyLabels as $key => $label)
                                        @php
                                            $count = $residencyCounts[$key] ?? 0;
                                            $percentage =
                                                $totalResidencyVotes > 0
                                                    ? round(($count / $totalResidencyVotes) * 100, 1)
                                                    : 0;
                                            $barColor = $residencyColors[$key] ?? 'bg-slate-500';
                                        @endphp

                                        <div>
                                            <div class="flex items-center justify-between gap-4 mb-2">
                                                <h6>{{ $label }}</h6>
                                                <span class="text-slate-500 dark:text-zink-200">
                                                    {{ number_format($count) }}
                                                </span>
                                            </div>
                                            <div class="w-full h-3.5 rounded bg-slate-200 dark:bg-zink-600">
                                                <div class="h-3.5 rounded {{ $barColor }}"
                                                    style="width: {{ $percentage }}%"></div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                        </div>

                        <div class="col-span-12 lg:col-span-6 order-[14] 2xl:order-1 card 2xl:col-span-3">
                            <div class="card-body">
                                <h6 class="mb-3 text-15">أعلى الفئات تصويتاً (إقامة / جنس / عمر)</h6>
                                <div id="donutTopCategories" data-colors='["#3b82f6","#eab308","#22c55e"]'
                                    style="height:270px;"></div>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
            <footer
                class="ltr:md:left-vertical-menu rtl:md:right-vertical-menu group-data-[sidebar-size=md]:ltr:md:left-vertical-menu-md group-data-[sidebar-size=md]:rtl:md:right-vertical-menu-md group-data-[sidebar-size=sm]:ltr:md:left-vertical-menu-sm group-data-[sidebar-size=sm]:rtl:md:right-vertical-menu-sm absolute right-0 bottom-0 px-4 h-14 group-data-[layout=horizontal]:ltr:left-0  group-data-[layout=horizontal]:rtl:right-0 left-0 border-t py-3 flex items-center dark:border-zink-600">
                <div
                    class="group-data-[layout=horizontal]:mx-auto group-data-[layout=horizontal]:max-w-screen-2xl w-full">
                    <div
                        class="grid items-center grid-cols-1 text-center lg:grid-cols-2 text-slate-400 dark:text-zink-200 ltr:lg:text-left rtl:lg:text-right">
                        <div>
                            <script>
                                document.write(new Date().getFullYear())
                            </script> Hussam AHTASH
                        </div>
                        <div class="hidden lg:block">
                            <div class="ltr:text-right rtl:text-left">
                                Design & Develop by Hussam AHTASH
                            </div>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <!-- end main content -->

    <script src="{{ asset('dashboardassets/assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
    <script src="{{ asset('dashboardassets/assets/libs/%40popperjs/core/umd/popper.min.js') }}"></script>
    <script src="{{ asset('dashboardassets/assets/libs/tippy.js/tippy-bundle.umd.min.js') }}"></script>
    <script src="{{ asset('dashboardassets/assets/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('dashboardassets/assets/libs/prismjs/prism.js') }}"></script>
    <script src="{{ asset('dashboardassets/assets/libs/lucide/umd/lucide.js') }}"></script>
    <script src="{{ asset('dashboardassets/assets/js/starcode.bundle.js') }}"></script>
    <script src="{{ asset('dashboardassets/assets/libs/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('dashboardassets/assets/js/pages/dashboards-ecommerce.init.js') }}"></script>

    <!-- App js -->
    <script src="{{ asset('dashboardassets/assets/js/app.js') }}"></script>
    <script src="{{ asset('dashboardassets/assets/js/appwork.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


    <script>
        (function() {
            const data = @json($treemapSeries);

            const safeData = (Array.isArray(data) && data.length) ? data : [{
                x: 'لا توجد قوائم',
                y: 0
            }];

            const options = {
                series: [{
                    data: safeData
                }],
                chart: {
                    type: 'treemap',
                    height: 320,
                    toolbar: {
                        show: false
                    }
                },
                legend: {
                    show: false
                },
                grid: {
                    show: false,
                    padding: {
                        top: -10,
                        bottom: 0,
                        left: 0,
                        right: 0
                    }
                },
                colors: [
                    '#60a5fa', '#93c5fd', '#38bdf8', '#67e8f9', '#34d399',
                    '#86efac', '#fbbf24', '#f87171', '#a78bfa', '#f472b6'
                ],

                dataLabels: {
                    enabled: true,
                    style: {
                        fontSize: '13px',
                        fontWeight: 600
                    },
                    formatter: function(text, opt) {
                        return text;
                    },
                    background: {
                        enabled: true,
                        borderRadius: 6,
                        padding: 4,
                        borderWidth: 0,
                        foreColor: '#0f172a',
                        opacity: 0.7
                    }
                },

                tooltip: {
                    enabled: true,
                    y: {
                        formatter: function(val) {
                            return 'عدد الأصوات: ' + (val ?? 0);
                        },
                        title: {
                            formatter: function(seriesName, opts) {
                                return opts.w.globals.labels[opts.dataPointIndex] || '';
                            }
                        }
                    }
                },

                plotOptions: {
                    treemap: {
                        enableShades: true,
                        shadeIntensity: 0.15,
                        distributed: false,
                        useFillColorAsStroke: false
                    }
                },

                responsive: [{
                    breakpoint: 768,
                    options: {
                        chart: {
                            height: 360
                        },
                        dataLabels: {
                            style: {
                                fontSize: '12px'
                            }
                        }
                    }
                }]
            };

            const el = document.querySelector('#listsTreemap');
            if (el) {
                const chart = new ApexCharts(el, options);
                chart.render();
            }
        })();
    </script>
    <script>
        (function() {
            const labels = @json($indLabels);
            const votes = @json($indVotes);

            const safeLabels = (Array.isArray(labels) && labels.length) ? labels : ['لا توجد بيانات'];
            const safeVotes = (Array.isArray(votes) && votes.length) ? votes : [0];

            const options = {
                series: [{
                    name: 'عدد الأصوات',
                    data: safeVotes
                }],
                chart: {
                    type: 'bar',
                    height: 360,
                    toolbar: {
                        show: false
                    }
                },
                plotOptions: {
                    bar: {
                        borderRadius: 6,
                        columnWidth: '48%',
                        dataLabels: {
                            position: 'top'
                        }
                    }
                },
                dataLabels: {
                    enabled: true,
                    formatter: function(val) {
                        return val;
                    },
                    offsetY: -12,
                    style: {
                        fontSize: '12px',
                        colors: ['#0f172a']
                    }
                },
                tooltip: {
                    y: {
                        formatter: (val) => `أصوات: ${val}`
                    },
                    x: {
                        formatter: (val, opts) => labels[opts.dataPointIndex] || ''
                    }
                },
                colors: ['#6366f1'],
                states: {
                    hover: {
                        filter: {
                            type: 'lighten',
                            value: 0.05
                        }
                    },
                    active: {
                        filter: {
                            type: 'darken',
                            value: 0.05
                        }
                    }
                },
                grid: {
                    borderColor: 'rgba(15,23,42,.08)',
                    strokeDashArray: 4,
                    padding: {
                        left: 8,
                        right: 8
                    }
                },
                xaxis: {
                    categories: safeLabels,
                    labels: {
                        rotate: -20,
                        hideOverlappingLabels: true,
                        trim: true,
                        style: {
                            fontSize: '12px',
                            colors: '#475569'
                        }
                    },
                    axisBorder: {
                        show: false
                    },
                    axisTicks: {
                        show: false
                    },
                    tooltip: {
                        enabled: true
                    }
                },
                yaxis: {
                    title: {
                        text: 'عدد الأصوات',
                        style: {
                            fontSize: '12px'
                        }
                    },
                    labels: {
                        style: {
                            colors: '#475569'
                        }
                    },
                    min: 0,
                    forceNiceScale: true
                },
                responsive: [{
                    breakpoint: 1024,
                    options: {
                        chart: {
                            height: 380
                        },
                        xaxis: {
                            labels: {
                                rotate: -30
                            }
                        },
                        plotOptions: {
                            bar: {
                                columnWidth: '58%'
                            }
                        }
                    }
                }, {
                    breakpoint: 640,
                    options: {
                        chart: {
                            height: 420
                        },
                        dataLabels: {
                            offsetY: -8
                        },
                        xaxis: {
                            labels: {
                                rotate: -40
                            }
                        },
                        plotOptions: {
                            bar: {
                                columnWidth: '62%'
                            }
                        }
                    }
                }]
            };

            const el = document.querySelector("#responseTimes");
            if (el) {
                const chart = new ApexCharts(el, options);
                chart.render();
            }
        })();
    </script>

    <script>
        (function() {
            const initialLabels = @json($hourLabels);
            const initialSeries = @json($hourSeries);
            const chartEl = document.querySelector('#pagesInteraction');

            const options = {
                series: [{
                    name: 'أصوات/ساعة',
                    data: initialSeries
                }],
                chart: {
                    height: 350,
                    type: 'bar',
                    toolbar: {
                        show: false
                    }
                },
                plotOptions: {
                    bar: {
                        borderRadius: 10,
                        dataLabels: {
                            position: 'top'
                        },
                        columnWidth: '55%'
                    }
                },
                dataLabels: {
                    enabled: true,
                    offsetY: -18,
                    style: {
                        fontSize: '12px',
                        colors: ['#334155']
                    }
                },
                xaxis: {
                    categories: initialLabels,
                    title: {
                        text: 'الساعة'
                    },
                    axisBorder: {
                        show: false
                    },
                    axisTicks: {
                        show: false
                    },
                    crosshairs: {
                        show: false
                    },
                    tooltip: {
                        enabled: true
                    }
                },
                yaxis: {
                    min: 0,
                    labels: {
                        show: true
                    },
                    title: {
                        text: 'عدد الأصوات'
                    }
                },
                stroke: {
                    show: true,
                    width: 4,
                    colors: ['transparent']
                },
                grid: {
                    show: false,
                    padding: {
                        top: 0,
                        right: 0,
                        bottom: 0,
                        left: -10
                    }
                },
                colors: ['#6366f1']
            };

            const chart = new ApexCharts(chartEl, options);
            chart.render();

            const btn = document.getElementById('hoursFilterBtn');
            const menu = document.getElementById('hoursMenu');
            btn.addEventListener('click', () => {
                menu.classList.toggle('hidden');
            });
            document.addEventListener('click', (e) => {
                if (!btn.contains(e.target) && !menu.contains(e.target)) {
                    menu.classList.add('hidden');
                }
            });

            menu.querySelectorAll('a[data-hours]').forEach(a => {
                a.addEventListener('click', async (e) => {
                    e.preventDefault();
                    const hours = a.getAttribute('data-hours');
                    btn.innerHTML =
                        `آخر ${hours} ساعة <i data-lucide="chevron-down" class="inline-block size-4 ltr:ml-1 rtl:mr-1"></i>`;
                    menu.classList.add('hidden');

                    try {
                        const url = @json(route('dashboard.voting.hourly', $survey)) + `?hours=${hours}`;
                        const res = await fetch(url, {
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        });
                        const json = await res.json();

                        chart.updateOptions({
                            xaxis: {
                                categories: json.labels
                            }
                        });
                        chart.updateSeries([{
                            name: 'أصوات/ساعة',
                            data: json.series
                        }]);
                    } catch (err) {
                        console.error(err);
                        alert('تعذّر تحميل البيانات.');
                    }
                });
            });
        })();
    </script>

    <script>
        (function() {
            const cats = @json($listsGenderCats);
            const maleSeries = @json($listMaleData);
            const femSeries = @json($listFemaleData);

            const safeCats = (Array.isArray(cats) && cats.length) ? cats : ['لا توجد قوائم'];
            const safeMale = (Array.isArray(maleSeries) && maleSeries.length) ? maleSeries : [0];
            const safeFem = (Array.isArray(femSeries) && femSeries.length) ? femSeries : [0];

            const options = {
                series: [{
                        name: 'ذكر',
                        data: safeMale
                    },
                    {
                        name: 'أنثى',
                        data: safeFem
                    },
                ],
                chart: {
                    type: 'bar',
                    height: 280,
                    toolbar: {
                        show: false
                    },
                    parentHeightOffset: 0
                },
                plotOptions: {
                    bar: {
                        borderRadius: 8,
                        columnWidth: '55%',
                    }
                },
                dataLabels: {
                    enabled: true,
                    formatter: (val) => val,
                    style: {
                        fontSize: '12px'
                    },
                    offsetY: -10
                },
                stroke: {
                    width: 2
                },
                grid: {
                    borderColor: 'rgba(15,23,42,.08)',
                    strokeDashArray: 4,
                    padding: {
                        left: 6,
                        right: 6,
                        bottom: 8
                    }
                },
                colors: ['#22c55e', '#a855f7'],
                xaxis: {
                    categories: safeCats,
                    labels: {
                        rotate: -15,
                        trim: true,
                        hideOverlappingLabels: true,
                        style: {
                            fontSize: '12px',
                            colors: '#475569'
                        }
                    },
                    tooltip: {
                        enabled: true
                    },
                    axisBorder: {
                        show: false
                    },
                    axisTicks: {
                        show: false
                    }
                },
                yaxis: {
                    labels: {
                        style: {
                            colors: '#475569'
                        }
                    },
                    min: 0,
                    forceNiceScale: true,
                    title: {
                        text: 'عدد الأصوات',
                        style: {
                            fontSize: '12px'
                        }
                    }
                },
                tooltip: {
                    shared: true,
                    intersect: false,
                    y: {
                        formatter: (val) => (val ?? 0) + ' صوت'
                    }
                },
                legend: {
                    position: 'top',
                    horizontalAlign: 'center',
                    fontSize: '12px',
                    markers: {
                        radius: 8
                    }
                },
                responsive: [{
                        breakpoint: 1024,
                        options: {
                            chart: {
                                height: 320
                            },
                            plotOptions: {
                                bar: {
                                    columnWidth: '62%'
                                }
                            },
                            xaxis: {
                                labels: {
                                    rotate: -25
                                }
                            }
                        }
                    },
                    {
                        breakpoint: 640,
                        options: {
                            chart: {
                                height: 360
                            },
                            dataLabels: {
                                offsetY: -6
                            },
                            plotOptions: {
                                bar: {
                                    columnWidth: '68%'
                                }
                            },
                            xaxis: {
                                labels: {
                                    rotate: -35
                                }
                            },
                            grid: {
                                padding: {
                                    bottom: 16
                                }
                            }
                        }
                    }
                ]
            };

            const el = document.querySelector('#dailyVisitInsightsChart');
            if (el) {
                const chart = new ApexCharts(el, options);
                chart.render();
            }
        })();
    </script>
    <script>
        (function() {
            const totalVoters = @json($totalVoters ?? 0);
            const percentage = @json($percentage ?? 0);

            const formatNumber = (n) => {
                try {
                    return n.toLocaleString('ar-EG');
                } catch (e) {
                    return String(n).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                }
            };

            const options = {
                series: [percentage],
                chart: {
                    type: 'radialBar',
                    height: 320,
                    offsetY: -10,
                    sparkline: {
                        enabled: true
                    }
                },
                plotOptions: {
                    radialBar: {
                        startAngle: -90,
                        endAngle: 90,
                        hollow: {
                            size: '64%'
                        },
                        track: {
                            strokeWidth: '95%',
                            margin: 6
                        },
                        dataLabels: {
                            name: {
                                show: true,
                                offsetY: 28,
                                fontSize: '13px',
                                color: '#64748b',
                                formatter: () => `النسبة: ${percentage}%`
                            },
                            value: {
                                show: true,
                                offsetY: -8,
                                fontSize: '22px',
                                fontWeight: 700,
                                formatter: () => formatNumber(totalVoters)
                            }
                        }
                    }
                },
                grid: {
                    padding: {
                        top: -8,
                        bottom: 0
                    }
                },
                colors: (typeof getChartColorsArray === 'function') ?
                    getChartColorsArray('totalVotersChart') : ['#10b981'],
                fill: {
                    type: 'gradient',
                    gradient: {
                        shade: 'light',
                        shadeIntensity: 0.3,
                        inverseColors: false,
                        opacityFrom: 1,
                        opacityTo: 1,
                        stops: [0, 50, 100]
                    },
                },
                stroke: {
                    dashArray: 4
                },
                labels: ['إجمالي']
            };

            const el = document.querySelector('#totalVotersChart');
            if (el) {
                const chart = new ApexCharts(el, options);
                chart.render();
            }
        })();
    </script>
    <script>
        (function() {
            const cats = @json($ageCats ?? []);
            const total = @json($ageTotal ?? []);

            const safeCats = (Array.isArray(cats) && cats.length) ? cats : ['لا توجد بيانات'];
            const safeTotal = (Array.isArray(total) && total.length) ? total : [0];

            const palette = (typeof getChartColorsArray === 'function') ?
                getChartColorsArray('userDeviceCharts') : ['#38bdf8'];

            const options = {
                series: [{
                    name: 'إجمالي الأصوات',
                    data: safeTotal
                }],
                chart: {
                    height: 280,
                    type: 'radar',
                    dropShadow: {
                        enabled: true,
                        blur: 1,
                        left: 1,
                        top: 1
                    },
                    toolbar: {
                        show: false
                    },
                    parentHeightOffset: 0
                },
                colors: palette,
                stroke: {
                    width: 2
                },
                fill: {
                    opacity: 0.15
                },
                markers: {
                    size: 4
                },
                legend: {
                    show: false
                },
                xaxis: {
                    categories: safeCats,
                    labels: {
                        style: {
                            colors: '#475569',
                            fontSize: '12px'
                        }
                    }
                },
                yaxis: {
                    show: true,
                    labels: {
                        style: {
                            colors: '#475569'
                        }
                    }
                },
                tooltip: {
                    y: {
                        formatter: (val) => `أصوات: ${val}`
                    }
                },
                grid: {
                    show: false
                },
                responsive: [{
                    breakpoint: 768,
                    options: {
                        chart: {
                            height: 300
                        }
                    }
                }]
            };

            const el = document.querySelector('#userDeviceCharts');
            if (el) {
                const chart = new ApexCharts(el, options);
                chart.render();
            }
        })();
    </script>
    <script>
        function getChartColorsArray(id) {
            const el = document.getElementById(id);
            const colors = el?.getAttribute('data-colors');
            return colors ? JSON.parse(colors) : ['#3b82f6', '#eab308', '#22c55e'];
        }

        document.addEventListener('DOMContentLoaded', function() {
            var options = {
                series: @json($combinedSeries),
                labels: @json($combinedLabels),
                chart: {
                    height: 270,
                    type: 'donut'
                },
                plotOptions: {
                    pie: {
                        startAngle: -90,
                        donut: {
                            size: '75%'
                        }
                    }
                },
                dataLabels: {
                    enabled: false
                },
                fill: {
                    type: 'gradient'
                },
                colors: getChartColorsArray("donutTopCategories"),
                legend: {
                    position: 'bottom',
                    formatter: function(val, opts) {
                        return val + " - " + opts.w.globals.series[opts.seriesIndex];
                    }
                },
                tooltip: {
                    y: {
                        formatter: (v) => v.toLocaleString()
                    }
                },
            };

            var chart = new ApexCharts(document.querySelector("#donutTopCategories"), options);
            chart.render();
        });
    </script>

    <script>
        let donutTopCategories, hourlyChart, agesChart,
            treemapChart, indsBarChart, genderBarChart, radialVotersChart;

        (function initTreemap() {
            const el = document.querySelector('#listsTreemap');
            if (!el) return;
            const initial = @json($treemapSeries ?? []);
            treemapChart = new ApexCharts(el, {
                series: [{
                    data: (Array.isArray(initial) && initial.length) ? initial : [{
                        x: 'لا توجد قوائم',
                        y: 0
                    }]
                }],
                chart: {
                    type: 'treemap',
                    height: 320,
                    toolbar: {
                        show: false
                    }
                },
                legend: {
                    show: false
                },
                grid: {
                    show: false,
                    padding: {
                        top: -10,
                        bottom: 0,
                        left: 0,
                        right: 0
                    }
                },
                colors: ['#60a5fa', '#93c5fd', '#38bdf8', '#67e8f9', '#34d399', '#86efac', '#fbbf24', '#f87171',
                    '#a78bfa', '#f472b6'
                ],
                dataLabels: {
                    enabled: true,
                    style: {
                        fontSize: '13px',
                        fontWeight: 600
                    },
                    formatter: (text) => text,
                    background: {
                        enabled: true,
                        borderRadius: 6,
                        padding: 4,
                        borderWidth: 0,
                        foreColor: '#0f172a',
                        opacity: .7
                    }
                },
                plotOptions: {
                    treemap: {
                        enableShades: true,
                        shadeIntensity: .15
                    }
                }
            });
            treemapChart.render();
        })();

        (function initDonut() {
            const el = document.querySelector('#donutTopCategories');
            if (!el) return;
            donutTopCategories = new ApexCharts(el, {
                series: @json($combinedSeries),
                labels: @json($combinedLabels),
                chart: {
                    type: 'donut',
                    height: 270
                },
                plotOptions: {
                    pie: {
                        startAngle: -90,
                        donut: {
                            size: '75%'
                        }
                    }
                },
                dataLabels: {
                    enabled: false
                },
                fill: {
                    type: 'gradient'
                },
                colors: @json($combinedColors),
                legend: {
                    position: 'bottom',
                    formatter: (val, opts) => `${val} - ${opts.w.globals.series[opts.seriesIndex]}`
                }
            });
            donutTopCategories.render();
        })();

        (function initHourly() {
            const el = document.querySelector('#pagesInteraction');
            if (!el) return;
            hourlyChart = new ApexCharts(el, {
                chart: {
                    type: 'area',
                    height: 260,
                    toolbar: {
                        show: false
                    }
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    curve: 'smooth',
                    width: 2
                },
                series: [{
                    name: 'الأصوات',
                    data: @json($hourSeries)
                }],
                xaxis: {
                    categories: @json($hourLabels)
                }
            });
            hourlyChart.render();
        })();

        (function initAges() {
            const el = document.querySelector('#userDeviceCharts');
            if (!el) return;
            agesChart = new ApexCharts(el, {
                series: [{
                    name: 'إجمالي الأصوات',
                    data: @json($ageTotal ?? [])
                }],
                chart: {
                    height: 280,
                    type: 'radar',
                    toolbar: {
                        show: false
                    }
                },
                colors: ['#38bdf8'],
                stroke: {
                    width: 2
                },
                fill: {
                    opacity: .15
                },
                markers: {
                    size: 4
                },
                xaxis: {
                    categories: @json($ageCats ?? [])
                }
            });
            agesChart.render();
        })();

        (function initIndsBar() {
            const el = document.querySelector('#responseTimes');
            if (!el) return;
            const labels = @json($indLabels ?? []);
            const votes = @json($indVotes ?? []);
            indsBarChart = new ApexCharts(el, {
                series: [{
                    name: 'عدد الأصوات',
                    data: votes.length ? votes : [0]
                }],
                chart: {
                    type: 'bar',
                    height: 360,
                    toolbar: {
                        show: false
                    }
                },
                plotOptions: {
                    bar: {
                        borderRadius: 6,
                        columnWidth: '48%',
                        dataLabels: {
                            position: 'top'
                        }
                    }
                },
                dataLabels: {
                    enabled: true,
                    formatter: (v) => v,
                    offsetY: -12,
                    style: {
                        fontSize: '12px',
                        colors: ['#0f172a']
                    }
                },
                colors: ['#6366f1'],
                xaxis: {
                    categories: labels.length ? labels : ['لا توجد بيانات']
                }
            });
            indsBarChart.render();
        })();

        (function initGenderBar() {
            const el = document.querySelector('#dailyVisitInsightsChart');
            if (!el) return;
            const cats = @json($listsGenderCats ?? []);
            const male = @json($listMaleData ?? []);
            const fem = @json($listFemaleData ?? []);
            genderBarChart = new ApexCharts(el, {
                series: [{
                    name: 'ذكر',
                    data: male.length ? male : [0]
                }, {
                    name: 'أنثى',
                    data: fem.length ? fem : [0]
                }],
                chart: {
                    type: 'bar',
                    height: 280,
                    toolbar: {
                        show: false
                    }
                },
                plotOptions: {
                    bar: {
                        borderRadius: 8,
                        columnWidth: '55%'
                    }
                },
                dataLabels: {
                    enabled: true,
                    formatter: (v) => v,
                    style: {
                        fontSize: '12px'
                    },
                    offsetY: -10
                },
                colors: ['#22c55e', '#a855f7'],
                xaxis: {
                    categories: cats.length ? cats : ['لا توجد قوائم']
                }
            });
            genderBarChart.render();
        })();

        (function initRadial() {
            const el = document.querySelector('#totalVotersChart');
            if (!el) return;
            const totalVoters = @json($totalVoters ?? 0);
            const percentage = @json($percentage ?? 0);
            radialVotersChart = new ApexCharts(el, {
                series: [percentage],
                chart: {
                    type: 'radialBar',
                    height: 320,
                    sparkline: {
                        enabled: true
                    }
                },
                plotOptions: {
                    radialBar: {
                        startAngle: -90,
                        endAngle: 90,
                        hollow: {
                            size: '64%'
                        },
                        dataLabels: {
                            name: {
                                show: true,
                                offsetY: 28,
                                fontSize: '13px',
                                color: '#64748b',
                                formatter: () => `النسبة: ${percentage}%`
                            },
                            value: {
                                show: true,
                                offsetY: -8,
                                fontSize: '22px',
                                fontWeight: 700,
                                formatter: () => (totalVoters).toLocaleString('ar-EG')
                            }
                        }
                    }
                },
                colors: ['#10b981'],
                labels: ['إجمالي']
            });
            radialVotersChart.render();
        })();

        async function fetchStats() {
            const res = await fetch('{{ route('dashboard.voting.stats', $survey) }}', {
                cache: 'no-store'
            });
            return await res.json();
        }

        function byId(id) {
            return document.getElementById(id);
        }

        function makeTreemapFromLists(lists) {
            if (!lists || !lists.length) return [{
                x: 'لا توجد قوائم',
                y: 0
            }];
            return lists.map(l => ({
                x: `${(l.name||'—').trim()} — رقم ${l.number??'؟'}`,
                y: parseInt(l.votes || 0)
            }));
        }

        function renderResidencyBars(residencyCounts, residencyLabels, totalResidencyVotes) {
            const holder = byId('residencyBars');
            if (!holder) return;
            const order = ['y_y', 'y_n', 'n_y', 'n_n'];
            const colors = {
                y_y: 'bg-custom-500',
                y_n: 'bg-yellow-500',
                n_y: 'bg-green-500',
                n_n: 'bg-slate-500'
            };
            holder.innerHTML = order.map(k => {
                const label = residencyLabels?.[k] ?? k;
                const count = parseInt(residencyCounts?.[k] ?? 0);
                const pct = totalResidencyVotes > 0 ? Math.round((count / totalResidencyVotes) * 1000) / 10 : 0;
                return `
        <div>
          <div class="flex items-center justify-between gap-4 mb-2">
            <h6>${label}</h6>
            <span class="text-slate-500 dark:text-zink-200">${count.toLocaleString()}</span>
          </div>
          <div class="w-full h-3.5 rounded bg-slate-200 dark:bg-zink-600">
            <div class="h-3.5 rounded ${colors[k]||'bg-slate-500'}" style="width:${pct}%"></div>
          </div>
        </div>`;
            }).join('');
        }

        function renderLists(lists) {
            const ul = byId('listsContainer');
            if (!ul) return;
            if (!lists || !lists.length) {
                ul.innerHTML = `<li class="text-slate-500 dark:text-zink-200">لا توجد بيانات قوائم.</li>`;
                return;
            }
            const tot = lists.reduce((s, i) => s + (parseInt(i.votes) || 0), 0) || 1;
            ul.innerHTML = lists.map(l => {
                const votes = parseInt(l.votes) || 0;
                const pct = Math.round((votes / tot) * 1000) / 10;
                const logo = l.logo_path ? `{{ asset('storage') }}/${l.logo_path}` :
                    'https://via.placeholder.com/40?text=Logo';
                return `
        <li class="flex items-center gap-3">
          <div class="flex items-center justify-center rounded-md size-10 overflow-hidden bg-slate-100 border border-slate-200 shrink-0">
            <img src="${logo}" alt="Logo" class="w-full h-full object-cover">
          </div>
          <div class="grow min-w-0">
            <div class="flex items-center gap-2">
              <h6 class="grow truncate">${l.name} <span class="text-xs text-slate-500">— رقم ${l.number}</span></h6>
              <p class="text-slate-500 dark:text-zink-200">${votes.toLocaleString()}</p>
              <div class="w-14 ltr:text-right rtl:text-left text-slate-600 dark:text-zink-100">${pct}%</div>
            </div>
            <div class="mt-2 h-2 w-full rounded bg-slate-100 dark:bg-zink-600">
              <div class="h-2 rounded bg-custom-500 dark:bg-custom-500/80 transition-all" style="width:${pct}%"></div>
            </div>
          </div>
        </li>`;
            }).join('');
        }

        function renderIndependents(inds) {
            const ul = byId('indsContainer');
            if (!ul) return;
            if (!inds || !inds.length) {
                ul.innerHTML = `<li class="text-slate-500 dark:text-zink-200">لا توجد بيانات للمستقلّين.</li>`;
                return;
            }
            const tot = inds.reduce((s, i) => s + (parseInt(i.votes) || 0), 0) || 1;
            ul.innerHTML = inds.map(c => {
                const votes = parseInt(c.votes) || 0,
                    pct = Math.round((votes / tot) * 1000) / 10;
                const avatar = (c.photo_path || c.avatar_path) ?
                    `{{ asset('storage') }}/${c.photo_path||c.avatar_path}` :
                    'https://via.placeholder.com/40?text=ID';
                const code = c.code ? `<span class="text-xs text-slate-500">— كود ${c.code}</span>` : '';
                return `
        <li class="flex items-center gap-3">
          <div class="flex items-center justify-center rounded-md size-10 overflow-hidden bg-slate-100 border border-slate-200 shrink-0">
            <img src="${avatar}" alt="Candidate" class="w-full h-full object-cover">
          </div>
          <div class="grow min-w-0">
            <div class="flex items-center gap-2">
              <h6 class="grow truncate">${c.name || 'مرشّح مستقل'} ${code}</h6>
              <p class="text-slate-500 dark:text-zink-200">${votes.toLocaleString()}</p>
              <div class="w-14 ltr:text-right rtl:text-left text-slate-600 dark:text-zink-100">${pct}%</div>
            </div>
            <div class="mt-2 h-2 w-full rounded bg-slate-100 dark:bg-zink-600">
              <div class="h-2 rounded bg-custom-500 dark:bg-custom-500/80 transition-all" style="width:${pct}%"></div>
            </div>
          </div>
        </li>`;
            }).join('');
        }

        function updateDashboard(s) {
            if (byId('totalVotes')) byId('totalVotes').textContent = (s.total ?? 0).toLocaleString();
            if (byId('percentageValue')) byId('percentageValue').textContent = (s.percentage ?? 0) + '%';
            if (byId('votesLast10Min')) byId('votesLast10Min').textContent = (s.votesLast10Min ?? 0);
            if (byId('percentDelta')) {
                byId('percentDelta').textContent = (s.percentDelta >= 0 ? '+' : '') + (s.percentDelta ?? 0) + '%';
                byId('percentDelta').className = s.percentageColorClass || 'text-slate-500';
            }

            if (treemapChart && s.sortedLists) {
                treemapChart.updateSeries([{
                    data: makeTreemapFromLists(s.sortedLists)
                }]);
            }

            if (indsBarChart && s.independents) {
                const labels = s.independents.map(i => {
                    const name = (i.name || '—').trim();
                    const short = name.length > 22 ? (name.slice(0, 22) + '…') : name;
                    return `${short} — رقم ${i.number ?? '؟'}`;
                });
                const votes = s.independents.map(i => parseInt(i.votes || 0));
                indsBarChart.updateOptions({
                    xaxis: {
                        categories: labels
                    }
                }, false, true);
                indsBarChart.updateSeries([{
                    name: 'عدد الأصوات',
                    data: votes
                }]);
            }

            if (genderBarChart && s.listsGenderCats && s.listMaleData && s.listFemaleData) {
                genderBarChart.updateOptions({
                    xaxis: {
                        categories: s.listsGenderCats
                    }
                }, false, true);
                genderBarChart.updateSeries([{
                        name: 'ذكر',
                        data: s.listMaleData
                    },
                    {
                        name: 'أنثى',
                        data: s.listFemaleData
                    }
                ]);
            }

            if (radialVotersChart && typeof s.percentage !== 'undefined') {
                radialVotersChart.updateSeries([s.percentage]);
                radialVotersChart.updateOptions({
                    plotOptions: {
                        radialBar: {
                            dataLabels: {
                                name: {
                                    formatter: () => `النسبة: ${s.percentage}%`
                                },
                                value: {
                                    formatter: () => (s.totalVoters ?? 0).toLocaleString('ar-EG')
                                }
                            }
                        }
                    }
                }, false, true);
            }

            if (donutTopCategories && s.combinedSeries && s.combinedLabels) {
                donutTopCategories.updateOptions({
                    labels: s.combinedLabels
                }, false, true);
                donutTopCategories.updateSeries(s.combinedSeries);
            }

            if (hourlyChart && s.hourLabels && s.hourSeries) {
                hourlyChart.updateOptions({
                    xaxis: {
                        categories: s.hourLabels
                    }
                }, false, true);
                hourlyChart.updateSeries([{
                    name: 'الأصوات',
                    data: s.hourSeries
                }]);
            }

            if (agesChart && s.ageCats && s.ageTotal) {
                agesChart.updateOptions({
                    xaxis: {
                        categories: s.ageCats
                    }
                }, false, true);
                agesChart.updateSeries([{
                    name: 'إجمالي الأصوات',
                    data: s.ageTotal
                }]);
            }

            renderResidencyBars(s.residencyCounts || {}, s.residencyLabels || {}, s.totalResidencyVotes || 0);

            renderLists(s.sortedLists || []);
            renderIndependents(s.independents || []);
        }

        let pollingId = null;
        async function tick() {
            try {
                updateDashboard(await fetchStats());
            } catch (e) {
                console.error(e);
            }
        }

        function startPolling() {
            tick();
            pollingId = setInterval(tick, 5000);
        }
        startPolling();
        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                if (pollingId) clearInterval(pollingId);
            } else startPolling();
        });
    </script>

</body>

</html>
