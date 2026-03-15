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

@php $max = $survey->max_independents; @endphp


<style>
    .radio-input {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
        font-family: inherit;
    }

    .radio-input input[type="radio"] {
        display: none;
    }

    .radio-input label {
        position: relative;
        display: flex;
        align-items: center;
        gap: 14px;
        width: 100%;
        border: 2px solid #e2e8f0;
        background: #fff;
        border-radius: 16px;
        padding: 14px 14px 14px 44px;
        transition: all .25s ease;
        box-shadow: 0 6px 16px rgba(0, 0, 0, .04);
        min-height: 110px;
        overflow: hidden;
    }

    .radio-input label::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, #667eea, #764ba2);
        opacity: 0;
        transition: opacity .25s ease;
        z-index: 0;
    }

    .radio-circle {
        position: absolute;
        top: 10px;
        inset-inline-end: 10px;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        border: 2px solid #cbd5e1;
        background: #fff;
        transition: all .25s ease;
        z-index: 2;
    }

    .radio-circle::after {
        content: "";
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%) scale(0);
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #fff;
        transition: transform .2s ease;
    }

    .content-wrapper {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 12px;
        flex: 1;
    }

    .logo-container {
        width: 64px;
        height: 64px;
        border-radius: 12px;
        overflow: hidden;
        flex-shrink: 0;
        background: #f3f4f6;
        box-shadow: 0 3px 10px rgba(0, 0, 0, .06);
    }

    .logo-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .text-content {
        flex: 1;
        min-width: 0;
    }

    .name-text {
        font-size: 16px;
        font-weight: 700;
        color: #1f2937;
        line-height: 1.35;
        margin: 2px 0;
        word-break: break-word;
        overflow-wrap: break-word;
    }

    .number-text {
        font-size: 13px;
        font-weight: 600;
        color: #6b7280;
        line-height: 1.2;
        word-break: break-word;
    }


    .radio-input label:hover {
        transform: translateY(-2px);
        border-color: #667eea;
        box-shadow: 0 12px 22px rgba(102, 126, 234, .15);
    }

    .radio-input input[type="radio"]:checked+label::before {
        opacity: 1;
    }

    .radio-input input[type="radio"]:checked+label {
        border-color: #667eea;
        transform: translateY(-4px);
        box-shadow: 0 16px 34px rgba(102, 126, 234, .25);
    }

    .radio-input input[type="radio"]:checked+label .name-text {
        color: #fff;
    }

    .radio-input input[type="radio"]:checked+label .number-text {
        color: rgba(255, 255, 255, .9);
    }

    .radio-input input[type="radio"]:checked+label .radio-circle {
        border-color: #fff;
        background: transparent;
    }

    .radio-input input[type="radio"]:checked+label .radio-circle::after {
        transform: translate(-50%, -50%) scale(1);
    }

    @keyframes ripple {
        0% {
            transform: scale(0);
            opacity: 1
        }

        100% {
            transform: scale(4);
            opacity: 0
        }
    }

    .radio-input input[type="radio"]:checked+label .radio-circle::before {
        content: "";
        position: absolute;
        inset: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, .35);
        animation: ripple .6s ease-out;
    }

    @media (max-width: 768px) {
        .radio-input label {
            flex-direction: column;
            align-items: center;
            text-align: center;
            padding: 18px 14px 14px 14px;
        }

        .radio-circle {
            top: 10px;
            inset-inline-end: 10px;
        }

        .logo-container {
            width: 72px;
            height: 72px;
            margin-bottom: 8px;
        }
    }

    @media (max-width: 640px) {
        .name-text {
            font-size: 14px;
            text-align: center;
        }

        .number-text {
            font-size: 12px;
            text-align: center;
        }
    }

    @media (max-width: 400px) {

        .name-text,
        .number-text {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    }

    @media (max-width: 640px) {
        .radio-input {
            grid-template-columns: 1fr;
        }
    }

    .stepper {
        --c-line: #e5e7eb;
        --c-active: #4f46e5;
        --c-done: #4f46e5;
        --dot-size: 36px;
        display: flex;
        gap: 0;
        align-items: center;
    }

    .step-indicator {
        display: flex;
        align-items: center;
        gap: .5rem;
        position: relative;
        min-width: 0;
        padding-inline-end: .75rem;
    }

    .step-indicator::after {
        content: "";
        height: 4px;
        background: var(--c-line);
        border-radius: 999px;
        flex: 1;
        display: block;
        margin-inline: .75rem;
    }

    .step-indicator:last-child::after {
        content: none;
    }

    .step-indicator>span:first-child {
        width: var(--dot-size);
        height: var(--dot-size);
        border-radius: 9999px;
        background: #fff;
        border: 3px solid var(--c-line);
        color: #6b7280;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        box-shadow: 0 2px 6px rgba(0, 0, 0, .06);
        transition: all .25s ease;
    }

    .step-indicator>span:nth-child(2) {
        color: #374151;
        font-weight: 600;
        white-space: nowrap;
        text-overflow: ellipsis;
        overflow: hidden;
        max-width: 8rem;
    }

    .step-indicator.is-done>span:first-child {
        background: #fff;
        border-color: var(--c-done);
        color: var(--c-done);
    }

    .step-indicator.is-done::after {
        background: var(--c-done);
    }

    .step-indicator.is-active>span:first-child {
        background: var(--c-active);
        border-color: var(--c-active);
        color: #fff;
        box-shadow: 0 0 0 6px rgba(79, 70, 229, .15);
        transform: translateY(-2px);
    }

    .step-indicator.is-active>span:nth-child(2) {
        color: var(--c-active);
    }

    .step-indicator:hover>span:first-child {
        transform: translateY(-1px);
    }

    @media (max-width: 640px) {
        .step-indicator>span:nth-child(2) {
            max-width: 5.5rem;
            font-size: .55rem;
        }

        .step-indicator>span:first-child {
            --dot-size: 32px;
        }

        .rf-btn-refresh {
            font-size: 0.59rem;
        }
    }

    .rf-btn-refresh {
        color: #fff;
        background: #e01d1d;
        font-weight: 600;
        border-radius: 12px;
        font-size: 0.70rem;
        padding: .5rem .50rem;
        display: inline-flex;
        align-items: center;
        gap: .3rem;
        border: none;
        cursor: pointer;
        transition: background .2s ease, transform .1s ease;
        box-shadow: 0 6px 16px rgba(0, 0, 0, .08);
    }

    .rf-btn-refresh:hover {
        background: #111827;
    }

    .rf-btn-refresh:active {
        transform: translateY(1px);
    }

    .rf-btn-refresh .rf-icon {
        width: 1.2rem;
        height: 1.2rem;
        fill: #fff !important;
        margin-inline-end: .4rem;
    }

    :where([dir="rtl"]) .rf-btn-refresh .rf-icon {
        margin-inline-end: 0;
        margin-inline-start: .2rem;
    }

    @keyframes rf-spin {
        from {
            transform: rotate(0)
        }

        to {
            transform: rotate(360deg)
        }
    }

    .rf-btn-refresh .rf-icon.rf-spin {
        animation: rf-spin .55s linear;
    }

    .dark .rf-btn-refresh {
        background: #111827;
    }

    .dark .rf-btn-refresh:hover {
        background: #0b1020;
    }

    .vote-success-container {
        position: relative;
        width: 100%;
        display: flex;
        justify-content: center;
    }

    .vote-success-box {
        background: linear-gradient(to bottom right, #10b981, #059669);
        color: white;
        border-radius: 1.5rem;
        padding: 2rem 1.5rem;
        text-align: center;
        max-width: 360px;
        box-shadow: 0 8px 25px rgba(16, 185, 129, .25);
        animation: vote-fadeUp .6s ease-out both;
    }

    .vote-icon-box {
        width: 70px;
        height: 70px;
        margin: 0 auto 1rem;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        animation: vote-pop .5s ease-out both .15s;
    }

    .vote-check-icon {
        width: 40px;
        height: 40px;
        stroke: #10b981;
        stroke-width: 3;
        fill: none;
    }

    .vote-title {
        font-size: 1.4rem;
        font-weight: 700;
        margin-bottom: .3rem;
    }

    .vote-message {
        font-size: .95rem;
        opacity: .9;
    }

    .vote-confetti {
        position: absolute;
        width: 300px;
        height: 60%;
        overflow: hidden;
        top: 0;
    }

    .vote-confetti-piece {
        position: absolute;
        width: 10px;
        height: 20px;
        background-color: hsl(39, 100%, 56%);
        top: 0;
        opacity: 0;
        animation: vote-makeItRain 3000ms infinite linear;
    }

    .vote-confetti-piece:nth-child(odd) {
        background-color: hsl(0, 100%, 67%);
    }

    .vote-confetti-piece:nth-child(3n) {
        background-color: hsl(166, 100%, 37%);
    }

    .vote-confetti-piece:nth-child(4n) {
        background-color: #c33764;
    }

    .vote-confetti-piece:nth-child(5n) {
        background-color: #b06ab3;
    }

    .vote-confetti-piece:nth-child(1) {
        left: 5%;
        transform: rotate(-10deg);
        animation-delay: 182ms;
        animation-duration: 2000ms;
    }

    .vote-confetti-piece:nth-child(2) {
        left: 10%;
        transform: rotate(20deg);
        animation-delay: 161ms;
        animation-duration: 2076ms;
    }

    .vote-confetti-piece:nth-child(3) {
        left: 15%;
        transform: rotate(-51deg);
        animation-delay: 481ms;
        animation-duration: 2103ms;
    }

    .vote-confetti-piece:nth-child(4) {
        left: 20%;
        transform: rotate(61deg);
        animation-delay: 334ms;
        animation-duration: 1008ms;
    }

    .vote-confetti-piece:nth-child(5) {
        left: 25%;
        transform: rotate(-52deg);
        animation-delay: 302ms;
        animation-duration: 1776ms;
    }

    .vote-confetti-piece:nth-child(6) {
        left: 30%;
        transform: rotate(38deg);
        animation-delay: 180ms;
        animation-duration: 1168ms;
    }

    .vote-confetti-piece:nth-child(7) {
        left: 35%;
        transform: rotate(11deg);
        animation-delay: 395ms;
        animation-duration: 1200ms;
    }

    .vote-confetti-piece:nth-child(8) {
        left: 40%;
        transform: rotate(49deg);
        animation-delay: 14ms;
        animation-duration: 1887ms;
    }

    .vote-confetti-piece:nth-child(9) {
        left: 45%;
        transform: rotate(-72deg);
        animation-delay: 149ms;
        animation-duration: 1805ms;
    }

    .vote-confetti-piece:nth-child(10) {
        left: 50%;
        transform: rotate(10deg);
        animation-delay: 351ms;
        animation-duration: 2059ms;
    }

    .vote-confetti-piece:nth-child(11) {
        left: 55%;
        transform: rotate(4deg);
        animation-delay: 307ms;
        animation-duration: 1132ms;
    }

    .vote-confetti-piece:nth-child(12) {
        left: 60%;
        transform: rotate(42deg);
        animation-delay: 464ms;
        animation-duration: 1776ms;
    }

    .vote-confetti-piece:nth-child(13) {
        left: 65%;
        transform: rotate(-72deg);
        animation-delay: 429ms;
        animation-duration: 1818ms;
    }

    .vote-confetti-piece:nth-child(14) {
        left: 70%;
        transform: rotate(35deg);
        animation-delay: 220ms;
        animation-duration: 1518ms;
    }

    .vote-confetti-piece:nth-child(15) {
        left: 75%;
        transform: rotate(-20deg);
        animation-delay: 320ms;
        animation-duration: 1718ms;
    }

    .vote-confetti-piece:nth-child(16) {
        left: 80%;
        transform: rotate(15deg);
        animation-delay: 120ms;
        animation-duration: 1918ms;
    }

    .vote-confetti-piece:nth-child(17) {
        left: 85%;
        transform: rotate(-33deg);
        animation-delay: 250ms;
        animation-duration: 2018ms;
    }

    .vote-confetti-piece:nth-child(18) {
        left: 90%;
        transform: rotate(45deg);
        animation-delay: 300ms;
        animation-duration: 2118ms;
    }

    .vote-confetti-piece:nth-child(19) {
        left: 95%;
        transform: rotate(-15deg);
        animation-delay: 150ms;
        animation-duration: 2218ms;
    }

    .vote-confetti-piece:nth-child(20) {
        left: 98%;
        transform: rotate(60deg);
        animation-delay: 100ms;
        animation-duration: 2318ms;
    }


    @keyframes vote-fadeUp {
        from {
            opacity: 0;
            transform: translateY(15px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes vote-pop {
        0% {
            transform: scale(.6);
            opacity: 0;
        }

        70% {
            transform: scale(1.1);
            opacity: 1;
        }

        100% {
            transform: scale(1);
        }
    }

    @keyframes vote-makeItRain {
        from {
            opacity: 0;
        }

        50% {
            opacity: 1;
        }

        to {
            transform: translateY(250px);
        }
    }
</style>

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
                            <h5 class="text-16">استفتاء جديد</h5>
                        </div>
                        <ul class="flex items-center gap-2 text-sm font-normal shrink-0">
                            <li
                                class="relative before:content-['\ea54'] before:font-remix ltr:before:-right-1 rtl:before:-left-1  before:absolute before:text-[18px] before:-top-[3px] ltr:pr-4 rtl:pl-4 before:text-slate-400 dark:text-zink-200">
                                <a href="#!" class="text-slate-400 dark:text-zink-200"></a>
                            </li>
                            <li class="text-slate-700 dark:text-zink-100">

                            </li>
                        </ul>
                    </div>
                    <div class="bg-white rounded-2xl shadow p-6">
                        <div class="flex items-start justify-between gap-4 mb-4">
                            <div>
                                <h1 class="text-2xl font-bold">{{ $survey->title }}</h1>
                                <p class="text-gray-600 mt-1">{{ $survey->description }}</p>
                            </div>
                            <button type="button" class="rf-btn-refresh" onclick="rfRefreshPage(this)"
                                aria-label="تحديث الصفحة">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" class="rf-icon">
                                    <path
                                        d="M11.534 7h3.932a.25.25 0 0 1 .192.41l-1.966 2.36a.25.25 0 0 1-.384 0l-1.966-2.36a.25.25 0 0 1 .192-.41zm-11 2h3.932a.25.25 0 0 0 .192-.41L2.692 6.23a.25.25 0 0 0-.384 0L.342 8.59A.25.25 0 0 0 .534 9z">
                                    </path>
                                    <path fill-rule="evenodd"
                                        d="M8 3c-1.552 0-2.94.707-3.857 1.818a.5.5 0 1 1-.771-.636A6.002 6.002 0 0 1 13.917 7H12.9A5.002 5.002 0 0 0 8 3zM3.1 9a5.002 5.002 0 0 0 8.757 2.182.5.5 0 1 1 .771.636A6.002 6.002 0 0 1 2.083 9H3.1z">
                                    </path>
                                </svg>
                                <span>تحديث الصفحة</span>
                            </button>
                        </div>

                        @if (!empty($justVoted) && $justVoted)
                            <div class="vote-confetti">
                                @for ($i = 0; $i < 20; $i++)
                                    <div class="vote-confetti-piece"></div>
                                @endfor
                            </div>

                            <div class="vote-success-box">
                                <div class="vote-icon-box">
                                    <svg viewBox="0 0 24 24" class="vote-check-icon">
                                        <path d="M20 6L9 17l-5-5" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                </div>
                                <h3 class="vote-title">تم تسجيل صوتك!</h3>
                                <p class="vote-message">{{ session('ok') ?? 'شكرًا لمشاركتك في التصويت 🎉' }}</p>
                            </div>

                            <div class="flex items-center justify-center mt-4">
                                <a href="{{ route('dashboard.voting.show', $survey) }}"
                                    class="inline-flex items-center gap-2 text-custom-500 btn bg-custom-100 hover:text-white hover:bg-custom-600 focus:text-white focus:bg-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:ring active:ring-custom-100 dark:bg-custom-500/20 dark:text-custom-500 dark:hover:bg-custom-500 dark:hover:text-white dark:focus:bg-custom-500 dark:focus:text-white dark:active:bg-custom-500 dark:active:text-white dark:ring-custom-400/20">

                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3 12l2-2m0 0l7-7 7 7m-9 2v8m4-8v8m5-8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2m-14 0h2a2 2 0 002-2v-6a2 2 0 00-2-2H3z" />
                                    </svg>

                                    الذهاب إلى لوحة التحكم
                                </a>
                            </div>
                    </div>
                @elseif(!empty($alreadyVoted) && $alreadyVoted)
                    <div class="flex justify-center  bg-gray-50">
                        <div
                            class="relative flex w-80 flex-col rounded-xl bg-white text-gray-700 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-slate-200">

                            <div
                                class="relative mx-4 -mt-6 h-40 overflow-hidden rounded-xl shadow-lg bg-yellow-500 flex items-center justify-center">
                                <svg viewBox="0 0 24 24" fill="currentColor"
                                    class="w-20 h-20 text-white transform transition-transform group-hover:scale-110 duration-300">
                                    <path
                                        d="M12 2L1 21h22L12 2zm0 3.83L19.17 19H4.83L12 5.83zM11 16h2v2h-2zm0-6h2v4h-2z">
                                    </path>
                                </svg>
                            </div>

                            <div class="p-6">
                                <h5 class="mb-2 text-xl font-semibold text-gray-900">
                                    المعذرة
                                </h5>
                                <p class="text-base text-gray-700">
                                    لقد قمت بالتصويت بالفعل في هذا الاستطلاع.
                                </p>
                            </div>

                            <div class="p-6 pt-0">
                                <a type="button" href="{{ route('dashboard.voting.show', $survey) }}"
                                    class="w-full text-yellow-500 bg-yellow-100 btn hover:text-white hover:bg-yellow-600 focus:text-white focus:bg-yellow-600 focus:ring focus:ring-yellow-100 active:text-white active:bg-yellow-600 active:ring active:ring-yellow-100 dark:bg-yellow-500/20 dark:text-yellow-400 dark:hover:bg-yellow-500 dark:hover:text-white dark:focus:bg-yellow-500 dark:focus:text-white dark:active:bg-yellow-500 dark:active:text-white dark:ring-yellow-400/20">
                                    العودة للرئيسية
                                </a>
                            </div>
                        </div>
                    </div>
                @else
                    <div id="wizard">
                        <ol class="stepper mb-6 text-sm">
                            <li class="step-indicator flex items-center me-4" data-step="1">
                                <span
                                    class="w-6 h-6 rounded-full flex items-center justify-center bg-blue-600 text-white">1</span>
                                <span class="ms-2 font-medium">بيانات عامة</span>
                            </li>
                            <li class="step-indicator flex items-center me-4 opacity-50" data-step="2">
                                <span class="w-6 h-6 rounded-full flex items-center justify-center bg-gray-200">2</span>
                                <span class="ms-2">اختيار قائمة</span>
                            </li>
                            <li class="step-indicator flex items-center opacity-50" data-step="3">
                                <span
                                    class="w-6 h-6 rounded-full flex items-center justify-center bg-gray-200">3</span>
                                <span class="ms-2">اختيار مستقل</span>
                            </li>
                        </ol>

                        <form id="voteForm" method="POST" action="{{ route('public-survey.store', $survey) }}"
                            class="grid gap-6">
                            @csrf

                            <section class="wizard-step" data-step="1">
                                <div class="space-y-5">

                                    <div>
                                        <label for="gender"
                                            class="block mb-2 text-sm font-medium text-gray-700">الجنس</label>
                                        <select id="gender" name="gender"
                                            class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500
                                                    disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300
                                                    dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500
                                                    dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800
                                                    placeholder:text-slate-400 dark:placeholder:text-zink-200"
                                            data-choices data-choices-search-false required>
                                            <option value="">اختر الجنس</option>
                                            <option value="male">ذكر</option>
                                            <option value="female">أنثى</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label for="age_range"
                                            class="block mb-2 text-sm font-medium text-gray-700">الفئة
                                            العمرية</label>
                                        <select id="age_range" name="age_range"
                                            class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500
                                                            disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300
                                                            dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500
                                                            dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800
                                                            placeholder:text-slate-400 dark:placeholder:text-zink-200"
                                            data-choices data-choices-search-false required>
                                            <option value="">اختر الفئة العمرية</option>
                                            <option value="lt18">أقل من 18</option>
                                            <option value="18_30">من 18 إلى 30</option>
                                            <option value="30_45">من 30 إلى 45</option>
                                            <option value="45_65">من 45 إلى 65</option>
                                            <option value="gt60">أكثر من 65</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label for="residency" class="block mb-2 text-sm font-medium text-gray-700">هل
                                            أنت من سكان
                                            يفرن؟</label>
                                        <select id="residency" name="residency"
                                            class="form-input border-slate-200 dark:border-zink-500 focus:outline-none focus:border-custom-500
                                                        disabled:bg-slate-100 dark:disabled:bg-zink-600 disabled:border-slate-300
                                                        dark:disabled:border-zink-500 dark:disabled:text-zink-200 disabled:text-slate-500
                                                        dark:text-zink-100 dark:bg-zink-700 dark:focus:border-custom-800
                                                        placeholder:text-slate-400 dark:placeholder:text-zink-200"
                                            data-choices data-choices-search-false required>
                                            <option value="">اختر الإجابة</option>
                                            <option value="y_y">أنا من يفرن وأسكن يفرن</option>
                                            <option value="y_n">أنا من يفرن وأسكن خارج يفرن</option>
                                            <option value="n_y">أنا لست من يفرن وأسكن يفرن</option>
                                            <option value="n_n">أنا لست من يفرن ولا أسكن يفرن</option>
                                        </select>
                                    </div>

                                </div>
                            </section>

                            @isset($lists)
                                @if ($lists->count())
                                    <section class="wizard-step hidden" data-step="2">
                                        <div class="text-sm text-gray-500 mb-2">يمكن ترك اختيار القائمة فارغًا.
                                        </div>

                                        <div class="radio-input">
                                            @foreach ($lists as $l)
                                                <input type="radio" name="master_list_id"
                                                    id="list-{{ $l->id }}" value="{{ $l->id }}">
                                                <label for="list-{{ $l->id }}">
                                                    <div class="radio-circle"></div>
                                                    <div class="content-wrapper">
                                                        <div class="logo-container">
                                                            <img src="{{ $l->logo_path ? asset('storage/' . $l->logo_path) : 'https://via.placeholder.com/64?text=Logo' }}"
                                                                alt="قائمة {{ $l->name }}">
                                                        </div>
                                                        <div class="text-content">
                                                            <div class="name-text">{{ $l->name }}</div>
                                                            <div class="number-text">رقم {{ $l->number }}</div>
                                                        </div>
                                                    </div>
                                                </label>
                                            @endforeach
                                        </div>

                                        @error('master_list_id')
                                            <p class="text-red-600 text-sm mt-2 text-center">{{ $message }}</p>
                                        @enderror
                                    </section>
                                @endif
                            @endisset

                            @isset($inds)
                                @if ($inds->count())
                                    <section class="wizard-step hidden" data-step="3">
                                        <div class="text-sm text-gray-500 mb-2">اختر مستقل واحد فقط.</div>

                                        <div class="radio-input">
                                            @foreach ($inds as $i)
                                                <input type="radio" name="independent_id" id="ind-{{ $i->id }}"
                                                    value="{{ $i->id }}">
                                                <label for="ind-{{ $i->id }}">
                                                    <div class="radio-circle"></div>
                                                    <div class="content-wrapper">
                                                        <div class="logo-container">
                                                            <img src="{{ $i->photo_path ? asset('storage/' . $i->photo_path) : 'https://via.placeholder.com/64?text=IMG' }}"
                                                                alt="المستقل {{ $i->name }}">
                                                        </div>
                                                        <div class="text-content">
                                                            <div class="name-text">{{ $i->name }}</div>
                                                            <div class="number-text">رقم {{ $i->number }}</div>
                                                        </div>
                                                    </div>
                                                </label>
                                            @endforeach
                                        </div>

                                        @error('independent_id')
                                            <p class="text-red-600 text-sm mt-2 text-center">{{ $message }}</p>
                                        @enderror
                                    </section>
                                @endif
                            @endisset

                            <div class="flex items-center justify-between mt-2">
                                <div class="ms-2 flex items-center gap-2">
                                    <button type="button" id="nextBtn"
                                        class="text-custom-500 btn bg-custom-100 hover:text-white hover:bg-custom-600 focus:text-white focus:bg-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:ring active:ring-custom-100 dark:bg-custom-500/20 dark:text-custom-500 dark:hover:bg-custom-500 dark:hover:text-white dark:focus:bg-custom-500 dark:focus:text-white dark:active:bg-custom-500 dark:active:text-white dark:ring-custom-400/20">التالي</button>
                                    <button type="submit" id="submitBtn"
                                        class="text-custom-500 btn bg-custom-100 hover:text-white hover:bg-custom-600 focus:text-white focus:bg-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:ring active:ring-custom-100 dark:bg-custom-500/20 dark:text-custom-500 dark:hover:bg-custom-500 dark:hover:text-white dark:focus:bg-custom-500 dark:focus:text-white dark:active:bg-custom-500 dark:active:text-white dark:ring-custom-400/20">إرسال
                                        التصويت</button>

                                </div>
                                <button type="button" id="prevBtn"
                                    class="text-slate-500 btn bg-slate-100 hover:text-white hover:bg-slate-600 focus:text-white focus:bg-slate-600 focus:ring focus:ring-slate-100 active:text-white active:bg-slate-600 active:ring active:ring-slate-100 dark:bg-slate-500/20 dark:text-slate-400 dark:hover:bg-slate-500 dark:hover:text-white dark:focus:bg-slate-500 dark:focus:text-white dark:active:bg-slate-500 dark:active:text-white dark:ring-slate-400/20">رجوع</button>

                            </div>
                        </form>
                    </div>

                    <script>
                        (function() {
                            let step = 1;
                            const steps = document.querySelectorAll('.wizard-step');
                            const indicators = document.querySelectorAll('.step-indicator');
                            const prevBtn = document.getElementById('prevBtn');
                            const nextBtn = document.getElementById('nextBtn');
                            const submitBtn = document.getElementById('submitBtn');
                            const form = document.getElementById('voteForm');

                            function showStep(n) {
                                steps.forEach(s => s.classList.toggle('hidden', +s.dataset.step !== n));

                                indicators.forEach(i => {
                                    const stepNum = +i.dataset.step;

                                    i.classList.toggle('is-active', stepNum === n);
                                    i.classList.toggle('is-done', stepNum < n);

                                    i.classList.toggle('opacity-50', stepNum > n);

                                    const badge = i.querySelector('span.w-6');
                                    if (badge) {
                                        badge.classList.toggle('bg-blue-600', stepNum === n);
                                        badge.classList.toggle('bg-gray-200', stepNum !== n);
                                        badge.classList.toggle('text-white', stepNum === n);
                                    }
                                });

                                prevBtn.classList.toggle('hidden', n === 1);
                                nextBtn.classList.toggle('hidden', n === steps.length);
                                submitBtn.classList.toggle('hidden', n !== steps.length);
                            }

                            function validateStep(n) {
                                if (n === 1) {
                                    const g = form.querySelector('select[name="gender"]')?.value?.trim();
                                    const a = form.querySelector('select[name="age_range"]')?.value?.trim();
                                    const r = form.querySelector('select[name="residency"]')?.value?.trim();
                                    if (!g || !a || !r) {
                                        alert('يرجى تعبئة الحقول الثلاثة: النوع، العمر، الإقامة.');
                                        return false;
                                    }
                                }
                                if (n === 3) {
                                    const ind = form.querySelector('input[name="independent_id"]:checked');
                                    if (!ind) {
                                        alert('الرجاء اختيار مستقل واحد.');
                                        return false;
                                    }
                                }
                                return true;
                            }

                            nextBtn.addEventListener('click', () => {
                                if (!validateStep(step)) return;
                                step = Math.min(step + 1, steps.length);
                                showStep(step);
                                window.scrollTo({
                                    top: 0,
                                    behavior: 'smooth'
                                });
                            });

                            prevBtn.addEventListener('click', () => {
                                step = Math.max(step - 1, 1);
                                showStep(step);
                                window.scrollTo({
                                    top: 0,
                                    behavior: 'smooth'
                                });
                            });

                            showStep(step);
                        })();
                    </script>
                    @endif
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

    <script>
        function rfRefreshPage(btn) {
            const svg = btn.querySelector('.rf-icon');
            svg.classList.add('rf-spin');
            setTimeout(() => {
                window.location.reload();
            }, 300);
        }
    </script>

</body>

</html>
