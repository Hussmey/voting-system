@extends('layouts.app')


@section('content')

    <body
        class="text-base bg-body-bg text-body font-public dark:text-zink-100 dark:bg-zink-800 group-data-[skin=bordered]:bg-body-bordered group-data-[skin=bordered]:dark:bg-zink-700">
        <div class="group-data-[sidebar-size=sm]:min-h-sm group-data-[sidebar-size=sm]:relative">


            <div class="relative min-h-screen group-data-[sidebar-size=sm]:min-h-sm">

                <div
                    class="group-data-[sidebar-size=lg]:ltr:md:ml-vertical-menu group-data-[sidebar-size=lg]:rtl:md:mr-vertical-menu group-data-[sidebar-size=md]:ltr:ml-vertical-menu-md group-data-[sidebar-size=md]:rtl:mr-vertical-menu-md group-data-[sidebar-size=sm]:ltr:ml-vertical-menu-sm group-data-[sidebar-size=sm]:rtl:mr-vertical-menu-sm pt-[calc(theme('spacing.header')_*_1)] pb-[calc(theme('spacing.header')_*_0.8)] px-4 group-data-[navbar=bordered]:pt-[calc(theme('spacing.header')_*_1.3)] group-data-[navbar=hidden]:pt-0 group-data-[layout=horizontal]:mx-auto group-data-[layout=horizontal]:max-w-screen-2xl group-data-[layout=horizontal]:px-0 group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:ltr:md:ml-auto group-data-[layout=horizontal]:group-data-[sidebar-size=lg]:rtl:md:mr-auto group-data-[layout=horizontal]:md:pt-[calc(theme('spacing.header')_*_1.6)] group-data-[layout=horizontal]:px-3 group-data-[layout=horizontal]:group-data-[navbar=hidden]:pt-[calc(theme('spacing.header')_*_0.9)]">
                    <div class="container-fluid group-data-[content=boxed]:max-w-boxed mx-auto">

                        <div class="flex flex-col gap-2 py-4 md:flex-row md:items-center print:hidden">
                            <div class="grow">
                                <h5 class="text-16">create List</h5>
                            </div>
                            <ul class="flex items-center gap-2 text-sm font-normal shrink-0">
                                <li
                                    class="relative before:content-['\ea54'] before:font-remix ltr:before:-right-1 rtl:before:-left-1  before:absolute before:text-[18px] before:-top-[3px] ltr:pr-4 rtl:pl-4 before:text-slate-400 dark:text-zink-200">
                                    <a href="#!" class="text-slate-400 dark:text-zink-200">HR Management</a>
                                </li>
                                <li class="text-slate-700 dark:text-zink-100">
                                    Employee List
                                </li>
                            </ul>
                        </div>
                        <div class="card" id="employeeTable">
                            <div class="card-body">
                                <h1 class="text-xl font-bold mb-4">إنشاء استطلاع</h1>

                                <form method="POST" action="{{ route('surveys.store') }}"
                                    class="bg-white rounded-2xl shadow p-6 grid gap-4">
                                    @csrf

                                    <div>
                                        <label class="block mb-1 font-medium">العنوان</label>
                                        <input name="title" value="{{ old('title') }}"
                                            class="w-full rounded-lg border-gray-300" required>
                                        @error('title')
                                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="block mb-1 font-medium">الوصف</label>
                                        <textarea name="description" class="w-full rounded-lg border-gray-300" rows="3">{{ old('description') }}</textarea>
                                        @error('description')
                                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="grid sm:grid-cols-3 gap-4">
                                        <div>
                                            <label class="block mb-1 font-medium">الحد الأقصى للمستقلين</label>
                                            <input type="number" min="1" name="max_independents"
                                                value="{{ old('max_independents', 2) }}"
                                                class="w-full rounded-lg border-gray-300" required>
                                            @error('max_independents')
                                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div>
                                            <label class="block mb-1 font-medium">الحالة</label>
                                            <select name="status" class="w-full rounded-lg border-gray-300">
                                                <option value="draft" @selected(old('status') === 'draft')>مسودة</option>
                                                <option value="open" @selected(old('status') === 'open')>مفتوح</option>
                                                <option value="closed"@selected(old('status') === 'closed')>مغلق</option>
                                            </select>
                                            <p class="text-xs text-gray-500 mt-1">لن يقبل التصويت إلا إذا كانت الحالة
                                                "مفتوح".</p>
                                        </div>
                                    </div>

                                    <div class="grid md:grid-cols-2 gap-6">
                                        <div>
                                            <div class="font-semibold mb-2">اختر القوائم المشاركة</div>
                                            <div class="bg-gray-50 rounded-lg p-3 max-h-80 overflow-auto space-y-2">
                                                @foreach ($lists as $l)
                                                    <label class="flex items-center gap-2">
                                                        <input type="checkbox" name="lists[]" value="{{ $l->id }}"
                                                            {{ in_array($l->id, old('lists', [])) ? 'checked' : '' }}>
                                                        <span>{{ $l->name }} — رقم {{ $l->number }}</span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>

                                        <div>
                                            <div class="font-semibold mb-2">اختر المستقلين المشاركين</div>
                                            <div class="bg-gray-50 rounded-lg p-3 max-h-80 overflow-auto space-y-2">
                                                @foreach ($independents as $i)
                                                    <label class="flex items-center gap-2">
                                                        <input type="checkbox" name="independents[]"
                                                            value="{{ $i->id }}"
                                                            {{ in_array($i->id, old('independents', [])) ? 'checked' : '' }}>
                                                        <span>{{ $i->name }} — رقم {{ $i->number }}</span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>

                                    <div class="flex gap-2">
                                        <button class="px-4 py-2 bg-blue-600 text-white rounded-lg">حفظ</button>
                                        <a class="px-4 py-2 bg-gray-100 rounded-lg"
                                            href="{{ route('surveys.index') }}">رجوع</a>
                                    </div>
                                </form>
                            </div>
                        </div>

                    </div>
                    <!-- container-fluid -->
                </div>
                <!-- End Page-content -->

                <footer
                    class="ltr:md:left-vertical-menu rtl:md:right-vertical-menu group-data-[sidebar-size=md]:ltr:md:left-vertical-menu-md group-data-[sidebar-size=md]:rtl:md:right-vertical-menu-md group-data-[sidebar-size=sm]:ltr:md:left-vertical-menu-sm group-data-[sidebar-size=sm]:rtl:md:right-vertical-menu-sm absolute right-0 bottom-0 px-4 h-14 group-data-[layout=horizontal]:ltr:left-0  group-data-[layout=horizontal]:rtl:right-0 left-0 border-t py-3 flex items-center dark:border-zink-600">
                    <div
                        class="group-data-[layout=horizontal]:mx-auto group-data-[layout=horizontal]:max-w-screen-2xl w-full">
                        <div
                            class="grid items-center grid-cols-1 text-center lg:grid-cols-2 text-slate-400 dark:text-zink-200 ltr:lg:text-left rtl:lg:text-right">
                            <div>
                                <script>
                                    document.write(new Date().getFullYear())
                                </script> StarCode Kh
                            </div>
                            <div class="hidden lg:block">
                                <div class="ltr:text-right rtl:text-left">
                                    Design & Develop by StarCode Kh
                                </div>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
    @endsection
