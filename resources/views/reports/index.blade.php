@extends('layouts.app')
@section('title', __('التقارير'))
@section('heading', __('تقارير الموارد البشرية'))
@section('content')
<div class="mb-6 flex flex-wrap items-end justify-between gap-4">
    <p class="text-sm text-slate-500">{{ __('تقارير الحضور وسجل دورات الرواتب.') }}</p>
    <form method="GET" action="{{ route('reports.index') }}" class="flex flex-wrap items-end gap-3">
        <label class="text-sm font-medium">{{ __('من') }}<input type="date" name="from" value="{{ $from }}" max="{{ now()->toDateString() }}" required class="mt-1 block rounded-xl border border-slate-200 px-3 py-2.5"></label>
        <label class="text-sm font-medium">{{ __('إلى') }}<input type="date" name="to" value="{{ $to }}" max="{{ now()->toDateString() }}" required class="mt-1 block rounded-xl border border-slate-200 px-3 py-2.5"></label>
        <button class="rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-teal-700">{{ __('تطبيق') }}</button>
    </form>
</div>
<section class="mb-8">
    <div class="mb-4"><h2 class="text-lg font-bold">{{ __('ملخص الحضور') }}</h2><p class="text-xs text-slate-500">{{ $from }} — {{ $to }}</p></div>
    <div class="mb-5 grid grid-cols-2 gap-3 xl:grid-cols-4">
        @foreach(['present' => __('حاضر'), 'late' => __('متأخر'), 'absent' => __('غائب'), 'leave' => __('إجازة')] as $status => $label)
            <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm"><p class="text-sm text-slate-500">{{ $label }}</p><p class="mt-2 text-2xl font-bold">{{ number_format($summary[$status]) }}</p></article>
        @endforeach
    </div>
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[800px] text-right text-sm">
                <thead class="bg-slate-50 text-xs font-semibold text-slate-500"><tr><th class="px-4 py-3">{{ __('الموظف') }}</th><th class="px-4 py-3">{{ __('القسم') }}</th><th class="px-4 py-3">{{ __('أيام مسجلة') }}</th><th class="px-4 py-3">{{ __('حاضر') }}</th><th class="px-4 py-3">{{ __('متأخر') }}</th><th class="px-4 py-3">{{ __('غائب') }}</th><th class="px-4 py-3">{{ __('إجازة') }}</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                @forelse($attendance as $row)
                    <tr><td class="px-4 py-3 font-semibold">{{ $row->employee->full_name }}</td><td class="px-4 py-3">{{ $row->employee->department->name }}</td><td class="px-4 py-3">{{ $row->recorded_days }}</td><td class="px-4 py-3 text-emerald-700">{{ $row->present_days }}</td><td class="px-4 py-3 text-amber-700">{{ $row->late_days }}</td><td class="px-4 py-3 text-rose-700">{{ $row->absent_days }}</td><td class="px-4 py-3">{{ $row->leave_days }}</td></tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-10 text-center text-slate-500">{{ __('لا توجد سجلات حضور لهذه الفترة.') }}</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
<section>
    <div class="mb-4"><h2 class="text-lg font-bold">{{ __('تقارير الرواتب') }}</h2><p class="text-xs text-slate-500">{{ __('آخر ست دورات رواتب مسجلة') }}</p></div>
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] text-right text-sm">
                <thead class="bg-slate-50 text-xs font-semibold text-slate-500"><tr><th class="px-4 py-3">{{ __('الدورة') }}</th><th class="px-4 py-3">{{ __('الحالة') }}</th><th class="px-4 py-3">{{ __('الإجمالي') }}</th><th class="px-4 py-3">{{ __('الصافي') }}</th><th class="px-4 py-3"></th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                @forelse($payrollRuns as $run)
                    <tr><td class="px-4 py-3">{{ $run->month }}/{{ $run->year }}</td><td class="px-4 py-3">{{ __(['draft' => 'مسودة', 'approved' => 'معتمدة', 'paid' => 'مدفوعة'][$run->status] ?? $run->status) }}</td><td class="px-4 py-3">{{ number_format($run->total_gross, 2) }}</td><td class="px-4 py-3 font-semibold">{{ number_format($run->total_net, 2) }}</td><td class="px-4 py-3"><a class="text-teal-700 hover:text-teal-900" href="{{ route('payroll.show', $run) }}">{{ __('عرض') }} ←</a></td></tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-slate-500">{{ __('لا توجد دورات رواتب بعد.') }}</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection
