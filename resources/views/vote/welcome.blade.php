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
    <link rel="shortcut icon" href="{{ asset('dashboardassets/assets/images/yefren.png') }}">
    <script src="{{ asset('dashboardassets/assets/js/layout.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('dashboardassets/assets/css/starcode2.css') }}">
</head>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap');

    body {
        font-family: 'Cairo', sans-serif;
    }

    .gradient-bg {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .card-hover {
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .card-hover:hover {
        transform: translateY(-10px) scale(1.02);
    }

    .btn-primary {
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        box-shadow: 0 10px 25px rgba(79, 70, 229, 0.3);
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #4338ca 0%, #6d28d9 100%);
        box-shadow: 0 15px 35px rgba(79, 70, 229, 0.4);
        transform: translateY(-2px);
    }

    .btn-secondary {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3);
    }

    .btn-secondary:hover {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        box-shadow: 0 15px 35px rgba(16, 185, 129, 0.4);
        transform: translateY(-2px);
    }

    .btn-outline {
        border: 2px solid #e5e7eb;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
    }

    .btn-outline:hover {
        border-color: #10b981;
        background: rgba(16, 185, 129, 0.1);
        transform: translateY(-2px);
    }

    .floating-elements {
        position: absolute;
        width: 100%;
        height: 100%;
        overflow: hidden;
        pointer-events: none;
    }

    .floating-element {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
        animation: float 6s ease-in-out infinite;
    }

    @keyframes float {

        0%,
        100% {
            transform: translateY(0px) rotate(0deg);
        }

        50% {
            transform: translateY(-20px) rotate(180deg);
        }
    }

    .icon-bounce {
        animation: bounce 2s infinite;
    }

    @keyframes bounce {

        0%,
        20%,
        53%,
        80%,
        100% {
            transform: translateY(0);
        }

        40%,
        43% {
            transform: translateY(-15px);
        }

        70% {
            transform: translateY(-7px);
        }
    }
</style>

<body
    class="flex items-center justify-center min-h-screen py-16 bg-cover bg-auth-pattern dark:bg-auth-pattern-dark font-public">

    <div class="mb-0 border-none shadow-none lg:w-[500px] card bg-white/70 dark:bg-zink-500/70">
        <div class="!px-10 !py-12 card-body">
            <div id="countDownText">
                <div>
                    <div class="mt-8">
                        <div class="flex items-center justify-between mt-14">
                            <div data-countdown="Oct 30, 2025" class="flex flex-wrap gap-3 countdownlist"></div>
                        </div>
                    </div>

                    <div class="mt-10 text-center">
                        <h5 class="mb-2">مرحباً بك في الاستفتاء
                            الالكتروني لمدينة يفرن</h5>
                        <p class="mb-5 text-slate-500 dark:text-zink-200">شكرا لانكم كنتو جزء من الاستفتاء الالكتروني😊
                        </p>
                        {{--
                        @if ($alreadyVoted)
                            <a type="button" href="{{ route('dashboard.voting.show', $survey) }}"
                                class="text-sky-500 btn bg-sky-100 hover:text-white hover:bg-sky-600 focus:text-white focus:bg-sky-600 focus:ring focus:ring-sky-100 active:text-white active:bg-sky-600 active:ring active:ring-sky-100 dark:bg-sky-500/20 dark:text-sky-400 dark:hover:bg-sky-500 dark:hover:text-white dark:focus:bg-sky-500 dark:focus:text-white dark:active:bg-sky-500 dark:active:text-white dark:ring-sky-400/20">عرض
                                النتائج الحالية</a>
                        @else
                            <a type="button" href="{{ route('public-survey.show', $survey) }}"
                                class="text-custom-500 btn bg-custom-100 hover:text-white hover:bg-custom-600 focus:text-white focus:bg-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:ring active:ring-custom-100 dark:bg-custom-500/20 dark:text-custom-500 dark:hover:bg-custom-500 dark:hover:text-white dark:focus:bg-custom-500 dark:focus:text-white dark:active:bg-custom-500 dark:active:text-white dark:ring-custom-400/20">الدهاب
                                للاستفتاء</a>

                            <a type="button" href="{{ route('dashboard.voting.show', $survey) }}"
                                class="text-sky-500 btn bg-sky-100 hover:text-white hover:bg-sky-600 focus:text-white focus:bg-sky-600 focus:ring focus:ring-sky-100 active:text-white active:bg-sky-600 active:ring active:ring-sky-100 dark:bg-sky-500/20 dark:text-sky-400 dark:hover:bg-sky-500 dark:hover:text-white dark:focus:bg-sky-500 dark:focus:text-white dark:active:bg-sky-500 dark:active:text-white dark:ring-sky-400/20">عرض
                                النتائج الحالية</a>
                        @endif
                         --}}
                    </div>

                </div>
            </div>
        </div>
    </div>
    <footer
        class="ltr:md:left-vertical-menu rtl:md:right-vertical-menu group-data-[sidebar-size=md]:ltr:md:left-vertical-menu-md group-data-[sidebar-size=md]:rtl:md:right-vertical-menu-md group-data-[sidebar-size=sm]:ltr:md:left-vertical-menu-sm group-data-[sidebar-size=sm]:rtl:md:right-vertical-menu-sm absolute right-0 bottom-0 px-4 h-14 group-data-[layout=horizontal]:ltr:left-0 group-data-[layout=horizontal]:rtl:right-0 left-0 border-t py-3 flex items-center dark:border-zink-600">
        <div class="group-data-[layout=horizontal]:mx-auto group-data-[layout=horizontal]:max-w-screen-2xl w-full">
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

</body>


</html>
