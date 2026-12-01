@extends('layouts.app')
@section('title', __('لوحة التحكم'))
@section('heading', __('نظرة عامة'))
@section('content')
<div class="mb-7 flex flex-wrap items-end justify-between gap-4">
    <div><p class="text-sm text-slate-500">{{ __('ملخص سريع لأهم مؤشرات فريقك.') }}</p><h2 class="mt-1 text-2xl font-bold text-slate-900">{{ __('أهلاً، :name', ['name' => auth()->user()->name]) }}</h2></div>
    @if(auth()->user()->hasPermissionTo('employees.create'))
        <a href="{{ route('employees.create') }}" class="rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700">+ {{ __('تسجيل موظف') }}</a>
    @endif
</div>
<div class="mb-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
    <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex items-start justify-between"><p class="text-sm font-medium text-slate-500">{{ __('الموظفون النشطون') }}</p><span class="grid h-10 w-10 place-items-center rounded-xl bg-teal-50 text-lg text-teal-700">♙</span></div>
        <p class="mt-4 text-3xl font-bold tracking-tight text-slate-900">{{ number_format($totalEmployees) }}</p>
        <p class="mt-1 text-xs text-slate-400">{{ __('إجمالي القوى العاملة النشطة') }}</p>
    </article>
    <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex items-start justify-between"><p class="text-sm font-medium text-slate-500">{{ __('كتلة الرواتب الشهرية') }}</p><span class="grid h-10 w-10 place-items-center rounded-xl bg-indigo-50 text-lg text-indigo-700">▤</span></div>
        <p class="mt-4 text-3xl font-bold tracking-tight text-slate-900">{{ number_format($monthlyPayroll, 2) }}</p>
        <p class="mt-1 text-xs text-slate-400">{{ __('الأساسي والبدلات للموظفين النشطين') }}</p>
    </article>
    <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex items-start justify-between"><p class="text-sm font-medium text-slate-500">{{ __('في إجازة') }}</p><span class="grid h-10 w-10 place-items-center rounded-xl bg-amber-50 text-lg text-amber-700">◷</span></div>
        <p class="mt-4 text-3xl font-bold tracking-tight text-slate-900">{{ number_format($onLeave) }}</p>
        <p class="mt-1 text-xs text-slate-400">{{ __('موظفون مسجلون في إجازة') }}</p>
    </article>
</div>
<div class="grid gap-5 xl:grid-cols-2">
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="mb-4"><h2 class="font-bold text-slate-900">{{ __('توزيع الموظفين حسب القسم') }}</h2><p class="mt-1 text-xs text-slate-500">{{ __('الموظفون النشطون حالياً') }}</p></div>
        <div class="h-72"><canvas id="dept"></canvas></div>
    </section>
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="mb-4"><h2 class="font-bold text-slate-900">{{ __('ملخص الرواتب') }}</h2><p class="mt-1 text-xs text-slate-500">{{ __('آخر ست دورات رواتب') }}</p></div>
        <div class="h-72"><canvas id="payroll"></canvas></div>
    </section>
</div>
<script>
    Chart.defaults.font.family = '"IBM Plex Sans Arabic", sans-serif';
    Chart.defaults.color = '#64748b';
    new Chart(document.getElementById('dept'), {
        type: 'doughnut',
        data: { labels: @json($deptLabels), datasets: [{ data: @json($deptCounts), backgroundColor: ['#0f766e', '#6366f1', '#f59e0b', '#ec4899', '#14b8a6'], borderWidth: 0 }] },
        options: { maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } }, cutout: '68%' }
    });
    new Chart(document.getElementById('payroll'), {
        type: 'bar',
        data: {
            labels: @json($runLabels),
            datasets: [
                { label: 'الإجمالي', data: @json($runGross), backgroundColor: '#0f766e', borderRadius: 6 },
                { label: 'الصافي', data: @json($runNet), backgroundColor: '#99f6e4', borderRadius: 6 }
            ]
        },
        options: { maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } }, scales: { y: { beginAtZero: true, grid: { color: '#f1f5f9' } }, x: { grid: { display: false } } } }
    });
</script>
@endsection
