<!doctype html>
<html lang="en" class="light scroll-smooth group" data-layout="vertical" data-sidebar="light" data-sidebar-size="lg" data-mode="light" data-topbar="light" data-skin="default" data-navbar="sticky" data-content="fluid" dir="ltr">

<head>
<meta charset="utf-8">
<title>{{ config('app.name', 'Laravel') }}</title>
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta content="Minimal Admin & Dashboard Template" name="description">
    <meta content="StarCode Kh" name="author">
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('dashboardassets/assets/images/favicon.ico') }}">
    <!-- Layout config Js -->
    <script src="{{ asset('dashboardassets/assets/js/layout.js') }}"></script>

    <!-- Icons CSS -->
    
    <!-- StarCode CSS -->
    
    <link rel="stylesheet" href="{{ asset('dashboardassets/assets/css/starcode2.css') }}">

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    {{ config('app.name', 'Laravel') }}
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                     <a class="nav-link" href="{{route('users.index')}}">Users</a>
                    </li>
                    <li class="nav-item">
                     <a class="nav-link" href="{{route('roles.index')}}">Roles</a>
                    </li>
                    <li class="nav-item">
                     <a class="nav-link" href="{{route('permissions.index')}}">Permissions</a>
                    </li>
                    </ul>

                    <!-- Right Side Of Navbar -->
                   <!-- <ul class="navbar-nav ms-auto">
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul> -->


                </div>
            </div>
        </nav>

        <main class="py-4">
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

<!--<script src='assets/libs/choices.js/public/assets/scripts/choices.min.js'></script>
<script src="assets/libs/%40popperjs/core/umd/popper.min.js"></script>
<script src="assets/libs/tippy.js/tippy-bundle.umd.min.js"></script>
<script src="assets/libs/simplebar/simplebar.min.js"></script>
<script src="assets/libs/prismjs/prism.js"></script>
<script src="assets/libs/lucide/umd/lucide.js"></script>
<script src="assets/js/starcode.bundle.js"></script>
-->


<!--apexchart js-->
<!--
    <script src="assets/libs/apexcharts/apexcharts.min.js"></script>
-->
<script src="{{ asset('dashboardassets/assets/libs/apexcharts/apexcharts.min.js') }}"></script>


<!--dashboard ecommerce init js-->
<!--
<script src="assets/js/pages/dashboards-ecommerce.init.js"></script>
-->

<script src="{{ asset('dashboardassets/assets/js/pages/dashboards-ecommerce.init.js') }}"></script>

<!-- App js -->
<script src="{{ asset('dashboardassets/assets/js/app.js') }}"></script>
<!-- <script src="assets/js/app.js"></script> -->
</body>
</html>
