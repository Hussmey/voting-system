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

<body>
    <div id="app">
        @if (!Request::is('login') && !Request::is('register'))
            @include('layouts-landing.navbar')
            @include('layouts-shares.navbar')
            @include('layouts-shares.sidebar')
            @include('layouts-shares.themescustomizer')
        @endif

        <main>
            @yield('content')
        </main>
    </div>

    <script src="{{ asset('dashboardassets/assets/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>
    <script src="{{ asset('dashboardassets/assets/libs/%40popperjs/core/umd/popper.min.js') }}"></script>
    <script src="{{ asset('dashboardassets/assets/libs/tippy.js/tippy-bundle.umd.min.js') }}"></script>
    <script src="{{ asset('dashboardassets/assets/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('dashboardassets/assets/libs/prismjs/prism.js') }}"></script>
    <script src="{{ asset('dashboardassets/assets/libs/lucide/umd/lucide.js') }}"></script>
    <script src="{{ asset('dashboardassets/assets/js/starcode.bundle.js') }}"></script>
    <script src="{{ asset('dashboardassets/assets/libs/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('dashboardassets/assets/js/pages/dashboards-ecommerce.init.js') }}"></script>
    <script src="{{ asset('dashboardassets/assets/js/app.js') }}"></script>
    <script src="{{ asset('dashboardassets/assets/js/appwork.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>



    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var timerInterval;
                Swal.fire({
                    title: 'Good job!',
                    text: '{{ session('success') }}',
                    icon: 'success',
                    timer: 3000,
                    timerProgressBar: true,
                    showCloseButton: true,
                    customClass: {
                        confirmButton: 'text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20'
                    },
                    buttonsStyling: false,

                    willClose: function() {
                        clearInterval(timerInterval);
                    }
                }).then(function(result) {
                    if (result.dismiss === Swal.DismissReason.timer) {
                        console.log('I was closed by the timer');
                    }
                });
            });
        </script>
    @endif

    @if ($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'Error!',
                    text: '{{ $errors->first() }}',
                    icon: 'error',
                    showCancelButton: false,
                    customClass: {
                        confirmButton: 'text-white btn bg-custom-500 border-custom-500 hover:text-white hover:bg-custom-600 hover:border-custom-600 focus:text-white focus:bg-custom-600 focus:border-custom-600 focus:ring focus:ring-custom-100 active:text-white active:bg-custom-600 active:border-custom-600 active:ring active:ring-custom-100 dark:ring-custom-400/20'
                    },
                    buttonsStyling: false,
                    showCloseButton: true
                });
            });
        </script>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            setAttrItemAndTag("dir", "rtl");
            updateActiveBtn("diractionTwo");
        });
    </script>
</body>

</html>
