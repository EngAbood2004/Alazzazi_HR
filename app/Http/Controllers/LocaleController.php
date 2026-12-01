<?php

namespace App\Http\Controllers;

use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class LocaleController
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->session()->get('locale', 'ar');
        App::setLocale(in_array($locale, ['ar', 'en'], true) ? $locale : 'ar');

        return $next($request);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate(['locale' => ['required', 'in:ar,en']]);
        $request->session()->put('locale', $data['locale']);

        return back();
    }
}
