@extends('layouts.app')
@section('title', __('الرواتب'))
@section('heading', __('إدارة الرواتب'))
@section('content')
<div class="mb-6"><p class="text-sm text-slate-500">{{ __('دورات الرواتب ومراجعة المستحقات قبل الاعتماد.') }}</p></div>
@if(auth()->user()->hasPermissionTo('payroll.manage'))
    <section class="mb-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <h2 class="mb-4 font-bold">{{ __('إنشاء دورة رواتب') }}</h2>
        <form method="POST" action="{{ route('payroll.generate') }}" class="flex flex-wrap items-end gap-4">
            @csrf
            <label class="text-sm font-medium">{{ __('الشهر') }}
                <input type="number" name="month" min="1" max="12" value="{{ old('month', now()->month) }}" required class="mt-2 block w-28 rounded-xl border border-slate-200 px-3 py-2.5">
            </label>
            <label class="text-sm font-medium">{{ __('السنة') }}
                <input type="number" name="year" min="2000" max="2100" value="{{ old('year', now()->year) }}" required class="mt-2 block w-32 rounded-xl border border-slate-200 px-3 py-2.5">
            </label>
            <button class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-teal-700">{{ __('توليد الرواتب') }}</button>
        </form>
    </section>
@endif
<section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="border-b border-slate-100 px-5 py-4"><h2 class="font-bold">{{ __('دورات الرواتب') }}</h2></div>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[650px] text-right text-sm">
            <thead class="bg-slate-50 text-xs font-semibold text-slate-500"><tr><th class="px-5 py-3">{{ __('الدورة') }}</th><th class="px-5 py-3">{{ __('الحالة') }}</th><th class="px-5 py-3">{{ __('الإجمالي') }}</th><th class="px-5 py-3">{{ __('الصافي') }}</th><th class="px-5 py-3">{{ __('التفاصيل') }}</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
            @forelse($runs as $run)
                <tr class="hover:bg-slate-50/70">
                    <td class="px-5 py-4 font-semibold">{{ $run->month }}/{{ $run->year }}</td>
                    <td class="px-5 py-4"><span class="rounded-full px-2.5 py-1 text-xs {{ $run->status === 'approved' ? 'bg-emerald-50 text-emerald-700' : ($run->status === 'paid' ? 'bg-indigo-50 text-indigo-700' : 'bg-amber-50 text-amber-700') }}">{{ __(['draft' => 'مسودة', 'approved' => 'معتمدة', 'paid' => 'مدفوعة'][$run->status] ?? $run->status) }}</span></td>
                    <td class="px-5 py-4">{{ number_format($run->total_gross, 2) }}</td>
                    <td class="px-5 py-4 font-semibold">{{ number_format($run->total_net, 2) }}</td>
                    <td class="px-5 py-4"><a class="font-medium text-teal-700 hover:text-teal-900" href="{{ route('payroll.show', $run) }}">{{ __('عرض التفاصيل ←') }}</a></td>
                </tr>
            @empty
                <tr><td class="px-5 py-14 text-center text-slate-500" colspan="5">{{ __('لا توجد دورات رواتب بعد.') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
