@extends('layouts.app')
@section('title', $organization->exists ? __('تعديل جهة') : __('إضافة مؤسسة'))
@section('heading', $organization->exists ? __('تعديل جهة') : __('إضافة مؤسسة'))
@section('content')
@php($isNew = ! $organization->exists)
<div class="mb-6"><a href="{{ route('organizations.index') }}" class="text-sm font-medium text-teal-700">{{ __('← العودة إلى الجهات') }}</a></div>
<form method="POST" action="{{ $isNew ? route('organizations.store') : route('organizations.update', $organization) }}" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    @csrf
    @if(! $isNew) @method('PUT') @endif
    <div class="border-b border-slate-100 px-5 py-4"><h2 class="font-bold">{{ $isNew ? __('بيانات الجهة') : $organization->name }}</h2></div>
    <div class="grid gap-5 p-5 md:grid-cols-2 md:p-6">
        <label class="text-sm font-medium">{{ __('اسم المؤسسة أو الجمعية') }} *
            <input name="name" value="{{ old('name', $organization->name) }}" required maxlength="180" class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5">
        </label>
        <label class="text-sm font-medium">{{ __('نوع الجهة') }}
            <select name="type" required class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5">
                @foreach(['institution' => 'مؤسسة', 'association' => 'جمعية', 'company' => 'شركة', 'other' => 'أخرى'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('type', $organization->type ?? 'institution') === $value)>{{ __($label) }}</option>
                @endforeach
            </select>
        </label>
        <label class="text-sm font-medium">{{ __('رقم الهاتف') }}
            <input type="tel" name="phone" value="{{ old('phone', $organization->phone) }}" maxlength="40" class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5">
        </label>
        <label class="text-sm font-medium">{{ __('البريد الإلكتروني') }}
            <input type="email" name="email" value="{{ old('email', $organization->email) }}" maxlength="255" class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5">
        </label>
        <label class="text-sm font-medium">{{ __('الموقع الإلكتروني') }}
            <input type="url" name="website" value="{{ old('website', $organization->website) }}" placeholder="https://" class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5">
        </label>
        <label class="text-sm font-medium">{{ __('العنوان') }}
            <input name="address" value="{{ old('address', $organization->address) }}" maxlength="255" class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5">
        </label>
        <div class="md:col-span-2">
            <div class="mb-3 flex flex-wrap items-center justify-between gap-3">
                <div><h3 class="font-semibold">{{ __('الموقع على الخريطة') }}</h3><p class="mt-1 text-xs text-slate-500">{{ __('استخدم GPS أو انقر على الخريطة لتحديد الموقع.') }}</p></div>
                <button id="locateMe" type="button" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold hover:bg-slate-50">{{ __('تحديد موقعي عبر GPS') }}</button>
            </div>
            <div id="organizationPickerMap" class="h-72 rounded-xl border border-slate-200"></div>
        </div>
        <label class="text-sm font-medium">{{ __('خط العرض') }}
            <input id="latitude" type="number" name="latitude" value="{{ old('latitude', $organization->latitude) }}" step="any" min="-90" max="90" class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5">
        </label>
        <label class="text-sm font-medium">{{ __('خط الطول') }}
            <input id="longitude" type="number" name="longitude" value="{{ old('longitude', $organization->longitude) }}" step="any" min="-180" max="180" class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5">
        </label>
        <label class="text-sm font-medium md:col-span-2">{{ __('ملاحظات التواصل') }}
            <textarea name="notes" rows="3" maxlength="5000" class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2.5">{{ old('notes', $organization->notes) }}</textarea>
        </label>
    </div>
    <div class="flex justify-end gap-3 border-t border-slate-100 bg-slate-50/70 px-5 py-4">
        <a href="{{ route('organizations.index') }}" class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold">{{ __('إلغاء') }}</a>
        <button class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-teal-700">{{ __('حفظ البيانات') }}</button>
    </div>
</form>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
    const latitudeField = document.getElementById('latitude');
    const longitudeField = document.getElementById('longitude');
    const initialLatitude = Number(latitudeField.value) || 31.95;
    const initialLongitude = Number(longitudeField.value) || 35.91;
    const pickerMap = L.map('organizationPickerMap').setView([initialLatitude, initialLongitude], latitudeField.value && longitudeField.value ? 14 : 6);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap'
    }).addTo(pickerMap);
    let locationMarker = null;
    const setCoordinates = (latitude, longitude) => {
        latitudeField.value = latitude.toFixed(7);
        longitudeField.value = longitude.toFixed(7);
        if (locationMarker) locationMarker.setLatLng([latitude, longitude]);
        else locationMarker = L.marker([latitude, longitude]).addTo(pickerMap);
    };
    if (latitudeField.value && longitudeField.value) setCoordinates(initialLatitude, initialLongitude);
    pickerMap.on('click', (event) => setCoordinates(event.latlng.lat, event.latlng.lng));
    document.getElementById('locateMe').addEventListener('click', () => {
        if (!navigator.geolocation) {
            alert(@json(__('المتصفح لا يدعم تحديد الموقع.')));
            return;
        }
        navigator.geolocation.getCurrentPosition(
            (position) => {
                const latitude = position.coords.latitude;
                const longitude = position.coords.longitude;
                setCoordinates(latitude, longitude);
                pickerMap.setView([latitude, longitude], 15);
            },
            () => alert(@json(__('تعذر تحديد الموقع. تحقق من إذن GPS أو اختره من الخريطة.'))),
            { enableHighAccuracy: true, timeout: 10000 }
        );
    });
</script>
@endsection
