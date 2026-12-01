@extends('layouts.app')
@section('title', __('المؤسسات والجمعيات'))
@section('heading', __('دليل المؤسسات والجمعيات'))
@section('content')
<div class="mb-6 flex flex-wrap items-end justify-between gap-4">
    <p class="text-sm text-slate-500">{{ __('بيانات التواصل والمواقع الجغرافية للجهات الشريكة.') }}</p>
    @if(auth()->user()->hasPermissionTo('organizations.manage'))
        <a href="{{ route('organizations.create') }}" class="rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-teal-700">+ {{ __('إضافة مؤسسة') }}</a>
    @endif
</div>
<section class="mb-6 overflow-hidden rounded-2xl border border-slate-200 bg-white p-3 shadow-sm">
    <div id="organizationsMap" class="h-[380px] w-full rounded-xl md:h-[460px]" role="application" aria-label="{{ __('خريطة مواقع المؤسسات') }}"></div>
</section>
<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <h2 class="text-lg font-bold">{{ __('الجهات المسجلة') }} <span class="text-sm font-normal text-slate-400">({{ $organizations->count() }})</span></h2>
    <form method="GET" action="{{ route('organizations.index') }}" class="flex gap-2">
        <input name="search" value="{{ request('search') }}" placeholder="{{ __('ابحث بالاسم أو العنوان') }}" class="w-64 max-w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
        <button class="rounded-xl bg-white px-4 py-2.5 text-sm font-semibold shadow-sm ring-1 ring-slate-200">{{ __('بحث') }}</button>
    </form>
</div>
<div class="grid gap-4 lg:grid-cols-2 2xl:grid-cols-3">
    @forelse($organizations as $organization)
        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
            <div class="flex items-start justify-between gap-3">
                <div><span class="mb-2 inline-flex rounded-full bg-teal-50 px-2.5 py-1 text-xs font-medium text-teal-800">{{ __(['institution' => 'مؤسسة', 'association' => 'جمعية', 'company' => 'شركة', 'other' => 'أخرى'][$organization->type]) }}</span><h3 class="text-lg font-bold text-slate-900">{{ $organization->name }}</h3></div>
                @if(auth()->user()->hasPermissionTo('organizations.manage'))
                    <a href="{{ route('organizations.edit', $organization) }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold hover:bg-slate-50">{{ __('تعديل') }}</a>
                @endif
            </div>
            @if($organization->address)<p class="mt-3 text-sm text-slate-500">⌖ {{ $organization->address }}</p>@endif
            <div class="mt-4 flex flex-wrap gap-2">
                @if($organization->phone)<a href="tel:{{ $organization->phone }}" class="rounded-lg bg-slate-50 px-3 py-2 text-xs font-medium text-slate-700">{{ __('اتصال') }} · {{ $organization->phone }}</a>@endif
                @if($organization->email)<a href="mailto:{{ $organization->email }}" class="rounded-lg bg-slate-50 px-3 py-2 text-xs font-medium text-slate-700">{{ __('بريد إلكتروني') }}</a>@endif
                @if($organization->website)<a href="{{ $organization->website }}" target="_blank" rel="noopener noreferrer" class="rounded-lg bg-slate-50 px-3 py-2 text-xs font-medium text-teal-700">{{ __('الموقع الإلكتروني') }} ↗</a>@endif
                @if($organization->latitude !== null && $organization->longitude !== null)
                    <a href="https://www.google.com/maps/dir/?api=1&amp;destination={{ $organization->latitude }},{{ $organization->longitude }}" target="_blank" rel="noopener noreferrer" class="rounded-lg bg-teal-50 px-3 py-2 text-xs font-semibold text-teal-800">{{ __('الاتجاهات') }} ↗</a>
                @endif
            </div>
            @if($organization->notes)<p class="mt-4 border-t border-slate-100 pt-3 text-sm leading-6 text-slate-500">{{ $organization->notes }}</p>@endif
            @if(auth()->user()->hasPermissionTo('organizations.manage'))
                <form method="POST" action="{{ route('organizations.destroy', $organization) }}" class="mt-4 border-t border-slate-100 pt-3" onsubmit="return confirm(@js(__('هل أنت متأكد من حذف هذه الجهة؟')))">
                    @csrf @method('DELETE')
                    <button class="text-xs font-medium text-rose-600 hover:text-rose-800">{{ __('حذف') }}</button>
                </form>
            @endif
        </article>
    @empty
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-500 lg:col-span-2 2xl:col-span-3">{{ __('لا توجد جهات مسجلة بعد.') }}</div>
    @endforelse
</div>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
    const organizations = @json($organizations->filter(fn ($organization) => $organization->latitude !== null && $organization->longitude !== null)->map(fn ($organization) => [
        'name' => $organization->name,
        'address' => $organization->address,
        'latitude' => $organization->latitude,
        'longitude' => $organization->longitude,
    ])->values());
    const map = L.map('organizationsMap').setView([20, 0], 2);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);
    const bounds = [];
    organizations.forEach((organization) => {
        const latitude = Number(organization.latitude);
        const longitude = Number(organization.longitude);
        const marker = L.marker([latitude, longitude]).addTo(map);
        const popup = document.createElement('div');
        const name = document.createElement('strong');
        name.textContent = organization.name;
        popup.appendChild(name);
        if (organization.address) {
            const address = document.createElement('p');
            address.textContent = organization.address;
            popup.appendChild(address);
        }
        const directions = document.createElement('a');
        directions.href = `https://www.google.com/maps/dir/?api=1&destination=${latitude},${longitude}`;
        directions.target = '_blank';
        directions.rel = 'noopener noreferrer';
        directions.textContent = @json(__('الاتجاهات'));
        popup.appendChild(directions);
        marker.bindPopup(popup);
        bounds.push([latitude, longitude]);
    });
    if (bounds.length) map.fitBounds(bounds, { padding: [24, 24], maxZoom: 14 });
</script>
@endsection
