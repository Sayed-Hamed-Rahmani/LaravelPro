@extends('layouts.app')

@section('content')
    <div class="card">
        <h2>ثبت خانه و ملک</h2>
        <form method="POST" action="{{ route('properties.store') }}">
            @csrf
            <div class="row">
                <div><label>عنوان</label><input name="title" value="{{ old('title') }}" required></div>
                <div><label>ناحیه</label><input name="district" value="{{ old('district') }}"></div>
                <div>
                    <label>نوع</label>
                    <select name="listing_type" required>
                        <option value="rent">رهن و کرایه</option>
                        <option value="sale">فروش</option>
                    </select>
                </div>
                <div>
                    <label>وضعیت ملک</label>
                    <select name="availability_status" required>
                        <option value="available">موجود</option>
                        <option value="rented">اجاره‌رفته</option>
                        <option value="sold">فروخته‌شده</option>
                    </select>
                </div>
                <div><label>قیمت</label><input type="number" name="price" value="{{ old('price') }}" required></div>
                <div><label>مبلغ رهن (اختیاری)</label><input type="number" name="deposit_amount" value="{{ old('deposit_amount') }}"></div>
                <div><label>تعداد اتاق</label><input type="number" name="bedrooms" value="{{ old('bedrooms',1) }}" required></div>
                <div><label>تعداد حمام</label><input type="number" name="bathrooms" value="{{ old('bathrooms',1) }}" required></div>
                <div><label>مساحت (متر مربع)</label><input type="number" name="area_sq_m" value="{{ old('area_sq_m') }}"></div>
                <div><label>آدرس</label><input name="address" value="{{ old('address') }}" required></div>
                <div><label>عرض جغرافیایی</label><input type="number" step="any" name="latitude" value="{{ old('latitude') }}"></div>
                <div><label>طول جغرافیایی</label><input type="number" step="any" name="longitude" value="{{ old('longitude') }}"></div>
                <div><label>نام مالک</label><input name="owner_name" value="{{ old('owner_name') }}" required></div>
                <div><label>تلفن مالک</label><input name="owner_phone" value="{{ old('owner_phone') }}" required></div>
                <div><label>واتساپ مالک</label><input name="owner_whatsapp" value="{{ old('owner_whatsapp') }}"></div>
                <div><label>لینک تصویر</label><input name="image_url" value="{{ old('image_url') }}"></div>
            </div>
            <div style="margin-top:10px">
                <label>توضیحات</label>
                <textarea name="description" rows="4">{{ old('description') }}</textarea>
            </div>
            <button class="btn btn-primary" style="margin-top:12px">ثبت ملک</button>
        </form>
    </div>
@endsection
