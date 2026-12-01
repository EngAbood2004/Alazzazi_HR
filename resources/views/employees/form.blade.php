@extends('layouts.app')
@section('title', $employee->exists ? __('تعديل بيانات الموظف') : __('تسجيل موظف جديد'))
@section('heading', $employee->exists ? __('تعديل بيانات الموظف') : __('تسجيل موظف جديد'))
@section('content')
@php
    $isNew = ! $employee->exists;
    $fields = [
        ['employee_no', __('الرقم الوظيفي'), 'text', true],
        ['full_name', __('الاسم الكامل'), 'text', true],
        ['email', __('البريد الإلكتروني'), 'email', true],
        ['phone', __('رقم الهاتف'), 'tel', false],
        ['job_title', __('المسمى الوظيفي'), 'text', true],
        ['hired_at', __('تاريخ التعيين'), 'date', true],
        ['basic_salary', __('الراتب الأساسي'), 'number', true],
        ['allowances', __('البدلات'), 'number', false],
        ['other_deductions', __('خصومات أخرى'), 'number', false],
    ];
@endphp
<div class="mb-6">
    <a href="{{ route('employees.index') }}" class="text-sm font-medium text-teal-700 hover:text-teal-900">{{ __('← العودة إلى الموظفين') }}</a>
    <p class="mt-2 text-sm text-slate-500">{{ __('البيانات المعلّمة مطلوبة.') }}</p>
</div>
<form method="POST" action="{{ $isNew ? route('employees.store') : route('employees.update', $employee) }}" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    @csrf
    @if(! $isNew) @method('PUT') @endif
    <div class="border-b border-slate-100 px-5 py-4"><h2 class="font-bold">{{ $isNew ? __('البيانات الوظيفية') : __('تعديل: :name', ['name' => $employee->full_name]) }}</h2></div>
    <div class="grid gap-5 p-5 md:grid-cols-2 md:p-6">
        @foreach($fields as [$name, $label, $type, $required])
            <label class="block text-sm font-medium text-slate-700">{{ $label }} @if($required)<span class="text-rose-500">*</span>@endif
                <input name="{{ $name }}" type="{{ $type }}" @if($type === 'number') min="0" step="0.01" @endif
                       value="{{ old($name, $name === 'hired_at' ? $employee->hired_at : $employee->$name) }}"
                       @required($required)
                       class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 outline-none transition focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10">
            </label>
        @endforeach
        <label class="block text-sm font-medium text-slate-700">{{ __('القسم') }} <span class="text-rose-500">*</span>
            <select name="department_id" required class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 outline-none focus:border-teal-500">
                <option value="">{{ __('اختر القسم') }}</option>
                @foreach($departments as $department)
                    <option value="{{ $department->id }}" @selected(old('department_id', $employee->department_id) == $department->id)>{{ $department->name }}</option>
                @endforeach
            </select>
        </label>
        <label class="block text-sm font-medium text-slate-700">{{ __('الحالة الوظيفية') }}
            <select name="status" required class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5 outline-none focus:border-teal-500">
                @foreach(['active' => __('نشط'), 'on_leave' => __('في إجازة'), 'terminated' => __('منتهي')] as $value => $text)
                    <option value="{{ $value }}" @selected(old('status', $employee->status ?? 'active') === $value)>{{ $text }}</option>
                @endforeach
            </select>
        </label>
    </div>
    <div class="flex justify-end gap-3 border-t border-slate-100 bg-slate-50/70 px-5 py-4">
        <a href="{{ route('employees.index') }}" class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold">{{ __('إلغاء') }}</a>
        <button class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-teal-700">{{ __('حفظ البيانات') }}</button>
    </div>
</form>
@endsection
