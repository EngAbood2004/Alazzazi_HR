<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('لوحة التحكم')) | {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: "IBM Plex Sans Arabic", sans-serif; }
        [x-cloak] { display: none !important; }
        html[data-theme="dark"] body { background: #0b1220; color: #e2e8f0; }
        html[data-theme="dark"] .bg-white { background-color: #111c2f; }
        html[data-theme="dark"] .bg-slate-50, html[data-theme="dark"] .bg-slate-100 { background-color: #172338; }
        html[data-theme="dark"] .bg-slate-200 { background-color: #26364d; }
        html[data-theme="dark"] .text-slate-900, html[data-theme="dark"] .text-slate-800, html[data-theme="dark"] .text-slate-700 { color: #e2e8f0; }
        html[data-theme="dark"] .text-slate-600, html[data-theme="dark"] .text-slate-500, html[data-theme="dark"] .text-slate-400 { color: #9aabc2; }
        html[data-theme="dark"] [class*="border-slate-"] { border-color: #304158; }
        html[data-theme="dark"] input, html[data-theme="dark"] select { background-color: #0b1220; color: #e2e8f0; border-color: #304158; }
        html[data-theme="dark"] .bg-emerald-50 { background-color: #12362f; }
        html[data-theme="dark"] .bg-teal-50 { background-color: #123b3b; }
        html[data-theme="dark"] .bg-rose-50 { background-color: #401f2b; }
        html[data-theme="dark"] .bg-amber-50 { background-color: #3d321a; }
        html[data-theme="dark"] .bg-indigo-50 { background-color: #242748; }
        html[dir="ltr"] #sidebar { left: 0; right: auto; }
        html[dir="ltr"] .text-right { text-align: left; }
        html[dir="ltr"] .text-left { text-align: right; }
    </style>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">
@php($currentUser = auth()->user())
<div class="min-h-screen lg:flex">
    <aside id="sidebar" class="fixed inset-y-0 right-0 z-40 flex w-72 -translate-x-full flex-col bg-slate-950 text-slate-200 transition-transform duration-200 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0">
        <div class="flex h-20 items-center gap-3 border-b border-white/10 px-6">
            <div class="grid h-11 w-11 place-items-center rounded-2xl bg-teal-400 text-lg font-bold text-slate-950">A</div>
            <div><p class="text-lg font-bold text-white">{{ config('app.name') }}</p><p class="text-xs text-slate-400">إدارة الموارد البشرية</p></div>
        </div>
        <nav class="flex-1 space-y-1 overflow-y-auto px-4 py-6">
            <p class="mb-3 px-3 text-xs font-semibold tracking-wider text-slate-500">{{ __('الرئيسية') }}</p>
            @if($currentUser->hasPermissionTo('dashboard.view'))
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm {{ request()->routeIs('dashboard') ? 'bg-teal-400/15 font-semibold text-teal-300' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <span>◫</span> {{ __('لوحة التحكم') }}
                </a>
            @endif
            @if($currentUser->hasPermissionTo('employees.view'))
                <a href="{{ route('employees.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm {{ request()->routeIs('employees.*') ? 'bg-teal-400/15 font-semibold text-teal-300' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <span>♙</span> {{ __('الموظفون') }}
                </a>
            @endif
            @if($currentUser->hasPermissionTo('payroll.view'))
                <a href="{{ route('payroll.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm {{ request()->routeIs('payroll.*') ? 'bg-teal-400/15 font-semibold text-teal-300' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <span>▤</span> {{ __('الرواتب') }}
                </a>
            @endif
            @if($currentUser->hasPermissionTo('attendance.view'))
                <a href="{{ route('attendance.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm {{ request()->routeIs('attendance.*') ? 'bg-teal-400/15 font-semibold text-teal-300' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <span>◷</span> {{ __('تسجيل الحضور') }}
                </a>
            @endif
            @if($currentUser->hasPermissionTo('reports.view'))
                <a href="{{ route('reports.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm {{ request()->routeIs('reports.*') ? 'bg-teal-400/15 font-semibold text-teal-300' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <span>▥</span> {{ __('التقارير') }}
                </a>
            @endif
            @if($currentUser->hasPermissionTo('organizations.view'))
                <a href="{{ route('organizations.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm {{ request()->routeIs('organizations.*') ? 'bg-teal-400/15 font-semibold text-teal-300' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <span>⌖</span> {{ __('المؤسسات والجمعيات') }}
                </a>
            @endif
            @if($currentUser->hasPermissionTo('users.manage') || $currentUser->hasPermissionTo('roles.manage'))
                <p class="mb-3 mt-8 px-3 text-xs font-semibold tracking-wider text-slate-500">{{ __('الإدارة') }}</p>
                @if($currentUser->hasPermissionTo('users.manage'))
                    <a href="{{ route('users.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm {{ request()->routeIs('users.*') ? 'bg-teal-400/15 font-semibold text-teal-300' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                        <span>♧</span> {{ __('المستخدمون') }}
                    </a>
                @endif
                @if($currentUser->hasPermissionTo('roles.manage'))
                    <a href="{{ route('roles.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm {{ request()->routeIs('roles.*') ? 'bg-teal-400/15 font-semibold text-teal-300' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                        <span>⚿</span> {{ __('الأدوار والصلاحيات') }}
                    </a>
                @endif
            @endif
        </nav>
        <div class="border-t border-white/10 p-4">
            <div class="mb-3 flex items-center gap-3 px-2">
                <div class="grid h-10 w-10 place-items-center rounded-full bg-slate-800 font-semibold text-teal-300">{{ mb_substr($currentUser->name, 0, 1) }}</div>
                <div class="min-w-0"><p class="truncate text-sm font-semibold text-white">{{ $currentUser->name }}</p><p class="truncate text-xs text-slate-400">{{ $currentUser->email }}</p></div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full rounded-xl px-3 py-2 text-right text-sm text-slate-400 hover:bg-white/5 hover:text-white">{{ __('تسجيل الخروج') }}</button>
            </form>
        </div>
    </aside>
    <div id="sidebarBackdrop" class="fixed inset-0 z-30 hidden bg-slate-950/50 lg:hidden"></div>
    <div class="min-w-0 flex-1">
        <header class="sticky top-0 z-20 flex h-20 items-center justify-between border-b border-slate-200 bg-white/90 px-5 backdrop-blur md:px-8">
            <div class="flex items-center gap-3">
                <button id="sidebarToggle" type="button" class="grid h-10 w-10 place-items-center rounded-xl border border-slate-200 text-slate-600 lg:hidden" aria-label="فتح القائمة">☰</button>
                <div><p class="text-xs text-slate-500">{{ __('نظام الموارد البشرية') }}</p><h1 class="text-lg font-bold text-slate-900">@yield('heading', __('لوحة التحكم'))</h1></div>
            </div>
            <div class="flex items-center gap-2">
                <button id="themeToggle" type="button" class="grid h-10 w-10 place-items-center rounded-xl border border-slate-200 text-lg hover:bg-slate-50" aria-label="{{ __('تبديل السمة') }}" title="{{ __('تبديل السمة') }}">◐</button>
                <form method="POST" action="{{ route('language.update') }}">
                    @csrf
                    <label class="sr-only" for="localeSelect">{{ __('اللغة') }}</label>
                    <select id="localeSelect" name="locale" onchange="this.form.submit()" class="h-10 rounded-xl border border-slate-200 bg-white px-2 text-sm">
                        <option value="ar" @selected(app()->getLocale() === 'ar')>العربية</option>
                        <option value="en" @selected(app()->getLocale() === 'en')>English</option>
                    </select>
                </form>
                <div class="hidden text-sm text-slate-500 sm:block">{{ now()->locale(app()->getLocale())->translatedFormat(app()->getLocale() === 'ar' ? 'l، j F Y' : 'l, F j, Y') }}</div>
            </div>
        </header>
        <main class="mx-auto max-w-[1500px] p-5 md:p-8">
            @if(session('ok'))
                <div role="status" class="mb-6 flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800"><span class="font-bold">✓</span>{{ session('ok') }}</div>
            @endif
            @if($errors->any())
                <div role="alert" class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ $errors->first() }}</div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
<script>
    const savedTheme = localStorage.getItem('theme') || 'light';
    document.documentElement.dataset.theme = savedTheme;
    document.getElementById('themeToggle').addEventListener('click', () => {
        const nextTheme = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
        document.documentElement.dataset.theme = nextTheme;
        localStorage.setItem('theme', nextTheme);
    });
    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    document.getElementById('sidebarToggle').addEventListener('click', () => {
        sidebar.classList.toggle('-translate-x-full');
        backdrop.classList.toggle('hidden');
    });
    backdrop.addEventListener('click', () => {
        sidebar.classList.add('-translate-x-full');
        backdrop.classList.add('hidden');
    });
</script>
</body>
</html>
