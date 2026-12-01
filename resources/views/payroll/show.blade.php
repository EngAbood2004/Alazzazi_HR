@extends('layouts.app')
@section('title', __('تفاصيل دورة الرواتب'))
@section('heading', __('تفاصيل الرواتب'))
@section('content')
<div class="mb-6 flex flex-wrap items-end justify-between gap-4">
    <div><a href="{{ route('payroll.index') }}" class="text-sm font-medium text-teal-700">{{ __('→ جميع الدورات') }}</a><h2 class="mt-2 text-xl font-bold">{{ __('دورة :period', ['period' => $run->month.'/'.$run->year]) }}</h2></div>
    <a href="{{ route('payroll.export', $run) }}" class="rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">{{ __('تصدير Excel') }}</a>
    @if($run->status === 'draft' && auth()->user()->hasPermissionTo('payroll.manage'))
        <form method="POST" action="{{ route('payroll.approve', $run) }}">@csrf<button class="rounded-xl bg-emerald-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800">{{ __('اعتماد الدورة') }}</button></form>
    @endif
</div>
<section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[1000px] text-right text-sm">
            <thead class="bg-slate-50 text-xs font-semibold text-slate-500"><tr><th class="px-4 py-3">{{ __('الموظف') }}</th><th class="px-4 py-3">{{ __('الأساسي') }}</th><th class="px-4 py-3">{{ __('البدلات') }}</th><th class="px-4 py-3">{{ __('الإجمالي') }}</th><th class="px-4 py-3">{{ __('الضمان') }}</th><th class="px-4 py-3">{{ __('الضريبة') }}</th><th class="px-4 py-3">{{ __('خصومات أخرى') }}</th><th class="px-4 py-3">{{ __('الصافي') }}</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
            @forelse($run->payslips as $slip)
                <tr>
                    <td class="px-4 py-4 font-medium">{{ $slip->employee->full_name }}</td><td class="px-4 py-4">{{ number_format($slip->basic_salary, 2) }}</td><td class="px-4 py-4">{{ number_format($slip->allowances, 2) }}</td><td class="px-4 py-4">{{ number_format($slip->gross, 2) }}</td><td class="px-4 py-4">{{ number_format($slip->social_security, 2) }}</td><td class="px-4 py-4">{{ number_format($slip->income_tax, 2) }}</td><td class="px-4 py-4">{{ number_format($slip->other_deductions, 2) }}</td><td class="px-4 py-4 font-bold text-slate-900">{{ number_format($slip->net, 2) }}</td>
                </tr>
            @empty
                <tr><td class="px-4 py-12 text-center text-slate-500" colspan="8">{{ __('لا توجد مسيرات ضمن هذه الدورة.') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
