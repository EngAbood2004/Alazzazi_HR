@extends('layouts.app')
@section('title', __('الأدوار والصلاحيات'))
@section('heading', __('الأدوار والصلاحيات'))
@section('content')
<div class="mb-6"><p class="text-sm text-slate-500">{{ __('أنشئ أدواراً مخصصة واربطها بصلاحيات دقيقة. تُطبّق الصلاحيات على الصفحات والعمليات، لا على إظهار الروابط فقط.') }}</p></div>
<section class="mb-8 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm md:p-6">
    <h2 class="mb-5 text-lg font-bold">{{ __('إنشاء دور مخصص') }}</h2>
    <form method="POST" action="{{ route('roles.store') }}" class="space-y-4">
        @csrf
        <div class="grid gap-4 md:grid-cols-2">
            <label class="text-sm font-medium">{{ __('اسم الدور الظاهر') }}
                <input name="label" value="{{ old('label') }}" required class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5">
            </label>
            <label class="text-sm font-medium">{{ __('معرّف الدور (بالإنجليزية)') }}
                <input name="name" value="{{ old('name') }}" required pattern="[A-Za-z0-9_-]+" class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5">
            </label>
        </div>
        <fieldset>
            <legend class="mb-2 text-sm font-medium">{{ __('الصلاحيات') }}</legend>
            <div class="grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($permissions as $permission)
                    <label class="flex items-center gap-2 rounded-xl border border-slate-100 px-3 py-2 text-sm"><input type="checkbox" name="permissions[]" value="{{ $permission->id }}">{{ $permission->label }}</label>
                @endforeach
            </div>
        </fieldset>
        <button class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-teal-700">{{ __('إنشاء الدور') }}</button>
    </form>
</section>
<div class="grid gap-5 xl:grid-cols-2">
    @foreach($roles as $role)
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <form method="POST" action="{{ route('roles.update', $role) }}" class="space-y-4">
                @csrf @method('PUT')
                <div class="flex items-start justify-between gap-4">
                    <div class="flex-1">
                        <label class="text-xs font-medium text-slate-500">{{ __('اسم الدور') }}
                            <input name="label" value="{{ $role->label }}" required class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-base font-semibold text-slate-900">
                        </label>
                        <p class="mt-1 text-xs text-slate-400">{{ $role->name }} · {{ $role->users()->count() }} مستخدم</p>
                    </div>
                    <button class="shrink-0 rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold hover:bg-slate-50">{{ __('حفظ التعديلات') }}</button>
                </div>
                <div class="grid gap-2 sm:grid-cols-2">
                    @foreach($permissions as $permission)
                        <label class="flex items-center gap-2 rounded-lg bg-slate-50 px-3 py-2 text-sm"><input type="checkbox" name="permissions[]" value="{{ $permission->id }}" @checked($role->permissions->contains('id', $permission->id))>{{ __($permission->label) }}</label>
                    @endforeach
                </div>
            </form>
        </section>
    @endforeach
</div>
@endsection
