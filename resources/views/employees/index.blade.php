@extends('layouts.app')
@section('title', __('الموظفون'))
@section('heading', __('إدارة الموظفين'))
@section('content')
<div class="mb-6 flex flex-wrap items-end justify-between gap-4">
    <div><p class="text-sm text-slate-500">{{ __('سجل الموظفين وبياناتهم الوظيفية والمالية.') }}</p><p class="mt-1 text-xs text-slate-400">{{ __(':count موظف', ['count' => $employees->total()]) }}</p></div>
    @if(auth()->user()->hasPermissionTo('employees.create'))
        <a href="{{ route('employees.create') }}" class="rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-teal-700">+ {{ __('تسجيل موظف') }}</a>
    @endif
</div>
<section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <form method="GET" action="{{ route('employees.index') }}" class="flex flex-wrap gap-3 border-b border-slate-100 p-4">
        <input name="search" value="{{ request('search') }}" placeholder="{{ __('ابحث بالاسم أو الرقم الوظيفي') }}" class="min-w-[220px] flex-1 rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none focus:border-teal-500">
        <button class="rounded-xl bg-slate-100 px-4 py-2.5 text-sm font-semibold hover:bg-slate-200">{{ __('بحث') }}</button>
        @if(request('search'))<a href="{{ route('employees.index') }}" class="rounded-xl px-3 py-2.5 text-sm text-slate-500 hover:bg-slate-50">{{ __('مسح') }}</a>@endif
    </form>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[850px] text-right text-sm">
            <thead class="bg-slate-50 text-xs font-semibold text-slate-500">
                <tr><th class="px-5 py-3">{{ __('الرقم الوظيفي') }}</th><th class="px-5 py-3">{{ __('الموظف') }}</th><th class="px-5 py-3">{{ __('القسم') }}</th><th class="px-5 py-3">{{ __('المسمى الوظيفي') }}</th><th class="px-5 py-3">{{ __('الراتب الأساسي') }}</th><th class="px-5 py-3">{{ __('الحالة') }}</th><th class="px-5 py-3">{{ __('الإجراءات') }}</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
            @forelse($employees as $employee)
                <tr class="transition hover:bg-slate-50/70">
                    <td class="px-5 py-4 font-medium text-slate-600">{{ $employee->employee_no }}</td>
                    <td class="px-5 py-4"><p class="font-semibold text-slate-900">{{ $employee->full_name }}</p><p class="mt-0.5 text-xs text-slate-500">{{ $employee->email }}</p></td>
                    <td class="px-5 py-4">{{ $employee->department->name }}</td>
                    <td class="px-5 py-4">{{ $employee->job_title }}</td>
                    <td class="px-5 py-4 font-medium">{{ number_format($employee->basic_salary, 2) }}</td>
                    <td class="px-5 py-4">
                        @php($statusClasses = ['active' => 'bg-emerald-50 text-emerald-700', 'on_leave' => 'bg-amber-50 text-amber-700', 'terminated' => 'bg-slate-100 text-slate-600'])
                        @php($statusLabels = ['active' => __('نشط'), 'on_leave' => __('في إجازة'), 'terminated' => __('منتهي')])
                        <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $statusClasses[$employee->status] ?? 'bg-slate-100 text-slate-600' }}">{{ $statusLabels[$employee->status] ?? $employee->status }}</span>
                    </td>
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">
                            @if(auth()->user()->hasPermissionTo('employees.update'))
                                <a href="{{ route('employees.edit', $employee) }}" class="font-medium text-teal-700 hover:text-teal-900">{{ __('تعديل') }}</a>
                            @endif
                            @if(auth()->user()->hasPermissionTo('employees.delete'))
                                <form method="POST" action="{{ route('employees.destroy', $employee) }}">
                                    @csrf @method('DELETE')
                                    <button class="font-medium text-rose-600 hover:text-rose-800" onclick="return confirm(@js(__('هل أنت متأكد من حذف هذا الموظف؟')))">{{ __('حذف') }}</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td class="px-5 py-14 text-center text-slate-500" colspan="7">{{ __('لا يوجد موظفون مطابقون للبحث.') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="border-t border-slate-100 p-4">{{ $employees->links() }}</div>
</section>
@endsection
