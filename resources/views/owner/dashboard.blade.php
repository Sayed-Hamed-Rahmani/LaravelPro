@extends('layouts.app')

@php
    $statusLabels = ['available' => 'موجود', 'rented' => 'اجاره‌رفته', 'sold' => 'فروخته‌شده'];
@endphp

@section('content')
    <h2>داشبورد مدیریت مالک</h2>
    <div class="stats">
        <div class="stat"><strong>{{ $stats['total'] }}</strong><div>کل املاک</div></div>
        <div class="stat"><strong>{{ $stats['active'] }}</strong><div>فعال</div></div>
        <div class="stat"><strong>{{ $stats['available'] }}</strong><div>موجود</div></div>
        <div class="stat"><strong>{{ $stats['rented'] }}</strong><div>اجاره‌رفته</div></div>
        <div class="stat"><strong>{{ $stats['sold'] }}</strong><div>فروخته‌شده</div></div>
    </div>

    <div class="card">
        <h3>لیست کامل املاک</h3>
        <table style="width:100%;border-collapse:collapse;font-size:14px">
            <thead><tr><th>عنوان</th><th>نوع</th><th>وضعیت</th><th>فعال</th><th>عملیات</th></tr></thead>
            <tbody>
            @foreach($properties as $property)
                <tr style="border-top:1px solid #e2e8f0">
                    <td>{{ $property->title }}</td>
                    <td>{{ $property->listing_type === 'sale' ? 'فروش' : 'رهن و کرایه' }}</td>
                    <td>{{ $statusLabels[$property->availability_status] ?? $property->availability_status }}</td>
                    <td>{{ $property->is_active ? 'فعال' : 'غیرفعال' }}</td>
                    <td>
                        <button class="btn btn-primary" onclick="openModal({{ $property->id }})">ویرایش</button>
                        <form method="POST" action="{{ route('owner.properties.toggle', $property) }}" style="display:inline">
                            @csrf @method('PATCH')
                            <button class="btn btn-secondary">{{ $property->is_active ? 'غیرفعال‌کردن' : 'فعال‌کردن' }}</button>
                        </form>
                        <form method="POST" action="{{ route('owner.properties.destroy', $property) }}" style="display:inline" onsubmit="return confirm('حذف شود؟')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger">حذف</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    @foreach($properties as $property)
        <div id="modal-{{ $property->id }}" class="modal" onclick="closeByBackdrop(event, {{ $property->id }})">
            <div class="modal-content">
                <h3>ویرایش ملک: {{ $property->title }}</h3>
                <form method="POST" action="{{ route('owner.properties.update', $property) }}">
                    @csrf @method('PUT')
                    <div class="row">
                        <div><label>عنوان</label><input name="title" value="{{ $property->title }}" required></div>
                        <div><label>ناحیه</label><input name="district" value="{{ $property->district }}"></div>
                        <div><label>نوع</label>
                            <select name="listing_type">
                                <option value="rent" @selected($property->listing_type==='rent')>رهن و کرایه</option>
                                <option value="sale" @selected($property->listing_type==='sale')>فروش</option>
                            </select>
                        </div>
                        <div><label>وضعیت</label>
                            <select name="availability_status">
                                <option value="available" @selected($property->availability_status==='available')>موجود</option>
                                <option value="rented" @selected($property->availability_status==='rented')>اجاره‌رفته</option>
                                <option value="sold" @selected($property->availability_status==='sold')>فروخته‌شده</option>
                            </select>
                        </div>
                        <div><label>قیمت</label><input type="number" name="price" value="{{ $property->price }}" required></div>
                        <div><label>رهن</label><input type="number" name="deposit_amount" value="{{ $property->deposit_amount }}"></div>
                        <div><label>اتاق</label><input type="number" name="bedrooms" value="{{ $property->bedrooms }}" required></div>
                        <div><label>حمام</label><input type="number" name="bathrooms" value="{{ $property->bathrooms }}" required></div>
                        <div><label>متراژ</label><input type="number" name="area_sq_m" value="{{ $property->area_sq_m }}"></div>
                        <div><label>آدرس</label><input name="address" value="{{ $property->address }}" required></div>
                        <div><label>Lat</label><input type="number" step="any" name="latitude" value="{{ $property->latitude }}"></div>
                        <div><label>Lng</label><input type="number" step="any" name="longitude" value="{{ $property->longitude }}"></div>
                        <div><label>مالک</label><input name="owner_name" value="{{ $property->owner_name }}" required></div>
                        <div><label>تلفن</label><input name="owner_phone" value="{{ $property->owner_phone }}" required></div>
                        <div><label>واتساپ</label><input name="owner_whatsapp" value="{{ $property->owner_whatsapp }}"></div>
                        <div><label>تصویر</label><input name="image_url" value="{{ $property->image_url }}"></div>
                        <div>
                            <label>حالت نمایش</label>
                            <select name="is_active">
                                <option value="1" @selected($property->is_active)>فعال</option>
                                <option value="0" @selected(!$property->is_active)>غیرفعال</option>
                            </select>
                        </div>
                    </div>
                    <div style="margin-top:10px">
                        <label>توضیحات</label>
                        <textarea name="description" rows="3">{{ $property->description }}</textarea>
                    </div>
                    <div style="margin-top:10px">
                        <button class="btn btn-primary">ذخیره</button>
                        <button type="button" class="btn btn-secondary" onclick="closeModal({{ $property->id }})">بستن</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach

    <script>
        function openModal(id){document.getElementById('modal-'+id).style.display='flex';}
        function closeModal(id){document.getElementById('modal-'+id).style.display='none';}
        function closeByBackdrop(event,id){if(event.target.id==='modal-'+id){closeModal(id);}}
    </script>
@endsection
