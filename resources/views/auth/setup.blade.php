<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('إعداد النظام') }} | {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: "IBM Plex Sans Arabic", sans-serif; }</style>
</head>
<body class="grid min-h-screen place-items-center bg-slate-950 p-5">
    <main class="w-full max-w-lg rounded-3xl bg-white p-8 shadow-2xl">
        <div class="mb-7">
            <div class="mb-4 grid h-14 w-14 place-items-center rounded-2xl bg-teal-400 text-2xl font-bold text-slate-950">A</div>
            <p class="text-sm font-semibold text-teal-700">{{ __('خطوة واحدة للبدء') }}</p>
            <h1 class="mt-1 text-2xl font-bold text-slate-900">{{ __('إنشاء مدير النظام') }}</h1>
            <p class="mt-2 text-sm leading-6 text-slate-500">{{ __('هذا التسجيل متاح مرة واحدة فقط، لإنشاء أول حساب بصلاحيات كاملة.') }}</p>
        </div>
        @if($errors->any())<div role="alert" class="mb-5 rounded-xl bg-rose-50 p-3 text-sm text-rose-700">{{ $errors->first() }}</div>@endif
        <form method="POST" action="{{ route('setup.store') }}" class="space-y-5">
            @csrf
            <label class="block text-sm font-medium">{{ __('الاسم الكامل') }}
                <input name="name" value="{{ old('name') }}" required autocomplete="name" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10">
            </label>
            <label class="block text-sm font-medium">{{ __('البريد الإلكتروني') }}
                <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10">
            </label>
            <label class="block text-sm font-medium">{{ __('كلمة المرور') }} <span class="font-normal text-slate-500">{{ __('(12 حرفاً على الأقل)') }}</span>
                <input type="password" name="password" required minlength="12" autocomplete="new-password" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10">
            </label>
            <label class="block text-sm font-medium">{{ __('تأكيد كلمة المرور') }}
                <input type="password" name="password_confirmation" required minlength="12" autocomplete="new-password" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10">
            </label>
            <button class="w-full rounded-xl bg-slate-900 px-4 py-3 font-semibold text-white transition hover:bg-teal-700">{{ __('إنشاء المدير وبدء الاستخدام') }}</button>
        </form>
    </main>
</body>
</html>
