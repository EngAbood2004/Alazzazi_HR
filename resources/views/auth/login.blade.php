<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('تسجيل الدخول') }} | {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: "IBM Plex Sans Arabic", sans-serif; }</style>
</head>
<body class="grid min-h-screen place-items-center bg-slate-950 p-5">
    <main class="w-full max-w-md rounded-3xl bg-white p-8 shadow-2xl">
        <div class="mb-8 text-center">
            <div class="mx-auto mb-4 grid h-14 w-14 place-items-center rounded-2xl bg-teal-400 text-2xl font-bold text-slate-950">A</div>
            <h1 class="text-2xl font-bold text-slate-900">{{ __('مرحباً بعودتك') }}</h1>
            <p class="mt-2 text-sm text-slate-500">{{ __('سجّل الدخول إلى منصة :app', ['app' => config('app.name')]) }}</p>
        </div>
        @if($errors->any())<div role="alert" class="mb-5 rounded-xl bg-rose-50 p-3 text-sm text-rose-700">{{ $errors->first() }}</div>@endif
        <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
            @csrf
            <label class="block text-sm font-medium">{{ __('البريد الإلكتروني') }}
                <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10">
            </label>
            <label class="block text-sm font-medium">{{ __('كلمة المرور') }}
                <input type="password" name="password" required autocomplete="current-password" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10">
            </label>
            <label class="flex items-center gap-2 text-sm text-slate-600"><input type="checkbox" name="remember" value="1" class="rounded border-slate-300"> {{ __('تذكرني') }}</label>
            <button class="w-full rounded-xl bg-slate-900 px-4 py-3 font-semibold text-white transition hover:bg-teal-700">{{ __('تسجيل الدخول') }}</button>
        </form>
    </main>
</body>
</html>
