@extends('layouts.app')

@php
    $statusLabels = ['available' => 'موجود', 'rented' => 'اجاره‌رفته', 'sold' => 'فروخته‌شده'];
    $statusClass = ['available' => 'b-green', 'rented' => 'b-yellow', 'sold' => 'b-red'];
@endphp

@section('content')
    <div class="card" style="margin-bottom:12px">
        <h2>بازار املاک هرات</h2>
        <form method="GET" class="row">
            <div><input name="q" placeholder="جستجو..." value="{{ request('q') }}"></div>
            <div>
                <select name="listing_type">
                    <option value="">همه نوع‌ها</option>
                    <option value="rent" @selected(request('listing_type')==='rent')>رهن و کرایه</option>
                    <option value="sale" @selected(request('listing_type')==='sale')>فروش</option>
                </select>
            </div>
            <div>
                <select name="availability_status">
                    <option value="">همه وضعیت‌ها</option>
                    <option value="available" @selected(request('availability_status')==='available')>موجود</option>
                    <option value="rented" @selected(request('availability_status')==='rented')>اجاره‌رفته</option>
                    <option value="sold" @selected(request('availability_status')==='sold')>فروخته‌شده</option>
                </select>
            </div>
            <div><input name="district" placeholder="ناحیه" value="{{ request('district') }}"></div>
            <div><input type="number" name="min_price" placeholder="حداقل قیمت" value="{{ request('min_price') }}"></div>
            <div><input type="number" name="max_price" placeholder="حداکثر قیمت" value="{{ request('max_price') }}"></div>
            <div><button class="btn btn-primary">اعمال فیلتر</button></div>
        </form>
    </div>

    <div class="grid">
        @forelse($properties as $property)
            <div class="card">
                @if($property->image_url)
                    <img src="{{ $property->image_url }}" style="width:100%;height:170px;object-fit:cover;border-radius:10px" alt="property">
                @endif
                <h3>{{ $property->title }}</h3>
                <div>{{ $property->district }} - {{ $property->address }}</div>
                <div style="margin:8px 0">
                    <span class="badge {{ $statusClass[$property->availability_status] ?? 'b-green' }}">
                        {{ $statusLabels[$property->availability_status] ?? $property->availability_status }}
                    </span>
                </div>
                <div>قیمت: {{ number_format((float) $property->price) }}</div>
                <div style="margin-top:10px">
                    <a class="btn btn-primary" href="{{ route('properties.show', $property) }}">جزئیات</a>
                    <a class="btn btn-secondary" href="tel:{{ $property->owner_phone }}">تماس</a>
                    @if($property->owner_whatsapp)
                        <a class="btn btn-secondary" target="_blank" href="https://wa.me/{{ preg_replace('/\D+/', '', $property->owner_whatsapp) }}">واتساپ</a>
                    @endif
                </div>
            </div>
        @empty
            <div class="card">هیچ ملکی پیدا نشد.</div>
        @endforelse
    </div>
    <div style="margin-top:12px">{{ $properties->links() }}</div>
@endsection
