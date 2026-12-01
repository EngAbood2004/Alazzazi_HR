@extends('layouts.app')
@section('title', __('تسجيل الحضور'))
@section('heading', __('تسجيل الحضور'))
@section('content')
<div class="mb-6 flex flex-wrap items-end justify-between gap-4">
    <div><p class="text-sm text-slate-500">{{ __('سجّل حالة الدوام ووقت الدخول والخروج لكل موظف.') }}</p></div>
    <form method="GET" action="{{ route('attendance.index') }}" class="flex items-end gap-3">
        <label class="text-sm font-medium">{{ __('التاريخ') }}
            <input type="date" name="date" value="{{ $date }}" max="{{ now()->toDateString() }}" required class="mt-1 block rounded-xl border border-slate-200 bg-white px-3 py-2.5">
        </label>
        <button class="rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-teal-700">{{ __('عرض') }}</button>
    </form>
</div>
@php
    $attendanceLabels = ['present' => __('حاضر'), 'late' => __('متأخر'), 'absent' => __('غائب'), 'leave' => __('إجازة')];
    $attendanceColors = ['present' => 'bg-emerald-50 text-emerald-700', 'late' => 'bg-amber-50 text-amber-700', 'absent' => 'bg-rose-50 text-rose-700', 'leave' => 'bg-indigo-50 text-indigo-700'];
    $counts = $records->countBy('status');
@endphp
<div class="mb-5 grid grid-cols-2 gap-3 lg:grid-cols-4">
    @foreach($attendanceLabels as $status => $label)
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm"><p class="text-sm text-slate-500">{{ $label }}</p><p class="mt-2 text-2xl font-bold">{{ $counts->get($status, 0) }}</p></div>
    @endforeach
</div>
<section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="border-b border-slate-100 px-5 py-4"><h2 class="font-bold">{{ __('سجل يوم') }} {{ \Illuminate\Support\Carbon::parse($date)->translatedFormat('j F Y') }}</h2></div>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[1050px] text-right text-sm">
            <thead class="bg-slate-50 text-xs font-semibold text-slate-500"><tr><th class="px-4 py-3">{{ __('الموظف') }}</th><th class="px-4 py-3">{{ __('القسم') }}</th><th class="px-4 py-3">{{ __('الحالة') }}</th><th class="px-4 py-3">{{ __('وقت الدخول') }}</th><th class="px-4 py-3">{{ __('وقت الخروج') }}</th><th class="px-4 py-3">{{ __('ملاحظات') }}</th><th class="px-4 py-3">{{ __('إجراء') }}</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
            @forelse($employees as $employee)
                @php($record = $records->get($employee->id))
                <tr>
                    <td class="px-4 py-3"><p class="font-semibold">{{ $employee->full_name }}</p><p class="text-xs text-slate-500">{{ $employee->employee_no }}</p></td>
                    <td class="px-4 py-3">{{ $employee->department->name }}</td>
                    <td class="px-3 py-2">
                        @if(auth()->user()->hasPermissionTo('attendance.manage'))
                            <form id="attendance-{{ $employee->id }}" method="POST" action="{{ route('attendance.save', $employee) }}">
                                @csrf
                                <input type="hidden" name="attendance_date" value="{{ $date }}">
                                <select name="status" required class="w-32 rounded-lg border border-slate-200 px-2 py-2">
                                    <option value="">{{ __('اختر الحالة') }}</option>
                                    @foreach($attendanceLabels as $value => $label)<option value="{{ $value }}" @selected(old('status', $record?->status) === $value)>{{ $label }}</option>@endforeach
                                </select>
                            </form>
                        @else
                            <span class="rounded-full px-2.5 py-1 text-xs {{ $record ? ($attendanceColors[$record->status] ?? '') : 'bg-slate-100 text-slate-500' }}">{{ $record ? $attendanceLabels[$record->status] : __('غير مسجل') }}</span>
                        @endif
                    </td>
                    <td class="px-3 py-2">@if(auth()->user()->hasPermissionTo('attendance.manage'))<input form="attendance-{{ $employee->id }}" type="time" name="check_in" value="{{ old('check_in', $record ? substr($record->check_in, 0, 5) : '') }}" class="w-28 rounded-lg border border-slate-200 px-2 py-2">@else{{ $record?->check_in ? substr($record->check_in, 0, 5) : '—' }}@endif</td>
                    <td class="px-3 py-2">@if(auth()->user()->hasPermissionTo('attendance.manage'))<input form="attendance-{{ $employee->id }}" type="time" name="check_out" value="{{ old('check_out', $record ? substr($record->check_out, 0, 5) : '') }}" class="w-28 rounded-lg border border-slate-200 px-2 py-2">@else{{ $record?->check_out ? substr($record->check_out, 0, 5) : '—' }}@endif</td>
                    <td class="px-3 py-2">@if(auth()->user()->hasPermissionTo('attendance.manage'))<input form="attendance-{{ $employee->id }}" name="notes" value="{{ old('notes', $record?->notes) }}" maxlength="500" class="w-36 rounded-lg border border-slate-200 px-2 py-2">@else{{ $record?->notes ?? '—' }}@endif</td>
                    <td class="px-3 py-2">@if(auth()->user()->hasPermissionTo('attendance.manage'))<button form="attendance-{{ $employee->id }}" class="rounded-lg bg-slate-900 px-3 py-2 text-xs font-semibold text-white hover:bg-teal-700">{{ __('حفظ') }}</button>@else<span class="text-xs text-slate-400">{{ __('عرض فقط') }}</span>@endif</td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-5 py-12 text-center text-slate-500">{{ __('لا يوجد موظفون نشطون لتسجيل حضورهم.') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
