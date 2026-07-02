@extends('layouts.app')

@php
    $statusLabels = ['available' => 'موجود', 'rented' => 'اجاره‌رفته', 'sold' => 'فروخته‌شده'];
@endphp

@section('content')
    <div class="card">
        <h2>{{ $property->title }}</h2>
        @if($property->image_url)
            <img src="{{ $property->image_url }}" style="width:100%;max-height:360px;object-fit:cover;border-radius:10px" alt="property">
        @endif
        <p>نوع: {{ $property->listing_type === 'sale' ? 'فروش' : 'رهن و کرایه' }}</p>
        <p>وضعیت: {{ $statusLabels[$property->availability_status] ?? $property->availability_status }}</p>
        <p>آدرس: {{ $property->district }} - {{ $property->address }}</p>
        <p>قیمت: {{ number_format((float) $property->price) }}</p>
        @if($property->deposit_amount)
            <p>رهن: {{ number_format((float) $property->deposit_amount) }}</p>
        @endif
        <p>اتاق: {{ $property->bedrooms }} | حمام: {{ $property->bathrooms }} | مساحت: {{ $property->area_sq_m }} متر</p>
        <p>{{ $property->description }}</p>
        <p>مالک: {{ $property->owner_name }}</p>
        <a class="btn btn-secondary" href="tel:{{ $property->owner_phone }}">تماس تلفنی</a>
        @if($property->owner_whatsapp)
            <a class="btn btn-primary" target="_blank" href="https://wa.me/{{ preg_replace('/\D+/', '', $property->owner_whatsapp) }}">تماس واتساپ</a>
        @endif
    </div>

    @if($property->latitude && $property->longitude)
        <div class="card" style="margin-top:12px">
            <h3>نقشه ملک</h3>
            <div id="map" style="height:380px;border-radius:12px"></div>
        </div>
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>
            const map = L.map('map').setView([{{ $property->latitude }}, {{ $property->longitude }}], 14);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {maxZoom: 19}).addTo(map);
            L.marker([{{ $property->latitude }}, {{ $property->longitude }}]).addTo(map);
        </script>
    @endif
@endsection
