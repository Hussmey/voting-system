@extends('layouts.app')

@section('content')

@php
    $permissionsPerColumn = 12;
    $totalPermissions = $role->permissions->count();
    $numberOfColumns = ceil($totalPermissions / $permissionsPerColumn);
@endphp

<body class="text-base bg-body-bg text-body font-public dark:text-zink-100 dark:bg-zink-800 group-data-[skin=bordered]:bg-body-bordered group-data-[skin=bordered]:dark:bg-zink-700">
<div class="group-data-[sidebar-size=sm]:min-h-sm group-data-[sidebar-size=sm]:relative">

<div class="relative min-h-screen group-data-[sidebar-size=sm]:min-h-sm">

<div class="group-data-[sidebar-size=lg]:ltr:md:ml-vertical-menu group-data-[sidebar-size=lg]:rtl:md:mr-vertical-menu group-data-[sidebar-size=md]:ltr:ml-vertical-menu-md group-data-[sidebar-size=md]:rtl:mr-vertical-menu-md group-data-[sidebar-size=sm]:ltr:ml-vertical-menu-sm group-data-[sidebar-size=sm]:rtl:mr-vertical-menu-sm pt-[calc(theme('spacing.header')_*_1)] pb-[calc(theme('spacing.header')_*_0.8)] px-4 group-data-[navbar=bordered]:pt-[calc(theme('spacing.header')_*_1.3)] group-data-[navbar=hidden]:pt-0 group-data-[layout=horizontal]:mx-auto group-data-[layout=horizontal]:max-w-screen-2xl group-data-[layout=horizontal]:px-0 group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:ltr:md:ml-auto group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:rtl:md:mr-auto group-data-[layout=horizontal]:md:pt-[calc(theme('spacing.header')_*_1.6)] group-data-[layout=horizontal]:px-3 group-data-[layout=horizontal]:group-data-[navbar=hidden]:pt-[calc(theme('spacing.header')_*_0.9)]">
    
<div class="container-fluid group-data-[content=boxed]:max-w-boxed mx-auto">

<div class="flex flex-col gap-2 py-4 md:flex-row md:items-center print:hidden">
    <div class="grow">
        <h5 class="text-16">List show</h5>
    </div>
    <ul class="flex items-center gap-2 text-sm font-normal shrink-0">
        <li class="relative before:content-['\ea54'] before:font-remix ltr:before:-right-1 rtl:before:-left-1 before:absolute before:text-[18px] before:-top-[3px] ltr:pr-4 rtl:pl-4 before:text-slate-400 dark:text-zink-200">
            <a href="#!" class="text-slate-400 dark:text-zink-200">Users</a>
        </li>
        <li class="text-slate-700 dark:text-zink-100">
            List View
        </li>
    </ul>
</div>

<!-- Add Back Button -->
<div class="mb-4">
    <a href="{{ url()->previous() }}" class="btn btn-primary">Back</a>
</div>

<div class="mt-1 -ml-3 -mr-3 rounded-none card">
    <div class="card-body">
        <h4 class="mb-4 text-center ">{{ $role->name }}</h4>

        <div class="divide-y divide-slate-200 dark:divide-zink-500">
            <h3 class="mb-4">الصلاحيات</h3>
            <div class="grid gap-3 pb-3 mt-10" style="grid-template-columns: repeat({{ $numberOfColumns }}, minmax(0, 1fr));">
                @foreach($role->permissions as $index => $permission)
                    <div class="flex items-center gap-3">
                        <div class="flex items-center justify-center rounded-full size-12 bg-slate-100 dark:bg-zinc-600">
                            <i data-lucide="shield" class="size-5 text-slate-500 dark:text-zinc-200"></i>
                        </div>
                        <div>
                            <h6 class="text-lg">{{ $permission->name }}</h6>
                        </div>
                    </div>
                    @if(($index + 1) % $permissionsPerColumn === 0)
                        </div><div class="grid gap-3 pb-3 mt-10">
                    @endif
                @endforeach
            </div>
        </div>
    </div>
</div>
</div>
<!-- container-fluid -->
</div>
<!-- End Page-content -->
</div>

</div>
@endsection
