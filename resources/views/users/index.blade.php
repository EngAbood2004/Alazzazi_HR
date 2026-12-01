@extends('layouts.app')
@section('title', __('المستخدمون'))
@section('heading', __('إدارة المستخدمين'))
@section('content')
<div class="mb-6">
    <p class="text-sm text-slate-500">{{ __('أنشئ حسابات فريقك وحدد الأدوار التي تتحكم بما يمكن لكل شخص الوصول إليه.') }}</p>
</div>
<section class="mb-8 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm md:p-6">
    <h2 class="mb-5 text-lg font-bold">{{ __('إضافة مستخدم') }}</h2>
    <form method="POST" action="{{ route('users.store') }}" class="grid gap-4 md:grid-cols-2">
        @csrf
        <label class="text-sm font-medium">{{ __('الاسم') }}
            <input name="name" value="{{ old('name') }}" required class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5">
        </label>
        <label class="text-sm font-medium">{{ __('البريد الإلكتروني') }}
            <input type="email" name="email" value="{{ old('email') }}" required class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5">
        </label>
        <label class="text-sm font-medium">{{ __('كلمة مرور مؤقتة (12 حرفاً على الأقل)') }}
            <input type="password" name="password" required minlength="12" class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5">
        </label>
        <label class="text-sm font-medium">{{ __('تأكيد كلمة المرور') }}
            <input type="password" name="password_confirmation" required minlength="12" class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5">
        </label>
        <fieldset class="md:col-span-2">
            <legend class="mb-2 text-sm font-medium">{{ __('الأدوار') }}</legend>
            <div class="flex flex-wrap gap-3">
                @foreach($roles as $role)
                    <label class="flex items-center gap-2 rounded-xl border border-slate-200 px-3 py-2 text-sm"><input type="checkbox" name="role_ids[]" value="{{ $role->id }}" @checked(in_array($role->id, old('role_ids', [])))>{{ __($role->label) }}</label>
                @endforeach
            </div>
        </fieldset>
        <button class="w-fit rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-teal-700">{{ __('إنشاء الحساب') }}</button>
    </form>
</section>
<section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="border-b border-slate-100 px-5 py-4"><h2 class="font-bold">{{ __('حسابات النظام') }}</h2></div>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[700px] text-right text-sm">
            <thead class="bg-slate-50 text-slate-500"><tr><th class="px-5 py-3 font-medium">{{ __('المستخدم') }}</th><th class="px-5 py-3 font-medium">{{ __('البريد الإلكتروني') }}</th><th class="px-5 py-3 font-medium">{{ __('الأدوار') }}</th><th class="px-5 py-3 font-medium">{{ __('تحديث الأدوار') }}</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
            @foreach($users as $user)
                <tr>
                    <td class="px-5 py-4 font-semibold">{{ $user->name }}</td>
                    <td class="px-5 py-4 text-slate-500">{{ $user->email }}</td>
                    <td class="px-5 py-4"><div class="flex flex-wrap gap-1">@foreach($user->roles as $role)<span class="rounded-full bg-teal-50 px-2.5 py-1 text-xs text-teal-800">{{ __($role->label) }}</span>@endforeach</div></td>
                    <td class="px-5 py-4">
                        @if(! $user->hasRole('super_admin'))
                            <form method="POST" action="{{ route('users.update', $user) }}" class="flex items-center gap-3">
                                @csrf @method('PUT')
                                <div class="flex flex-wrap gap-2">@foreach($roles as $role)<label class="flex items-center gap-1 text-xs"><input type="checkbox" name="role_ids[]" value="{{ $role->id }}" @checked($user->roles->contains('id', $role->id))>{{ __($role->label) }}</label>@endforeach</div>
                                <button class="shrink-0 rounded-lg border border-slate-200 px-3 py-1.5 text-xs hover:bg-slate-50">{{ __('حفظ') }}</button>
                            </form>
                        @else
                            <span class="text-xs text-slate-400">{{ __('مدير النظام') }}</span>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="border-t border-slate-100 p-4">{{ $users->links() }}</div>
</section>
@endsection
