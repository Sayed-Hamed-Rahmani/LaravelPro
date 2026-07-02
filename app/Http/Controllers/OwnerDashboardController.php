<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

class OwnerDashboardController extends Controller
{
    public function index()
    {
        $properties = Property::latest()->get();

        $stats = [
            'total' => Property::count(),
            'active' => Property::where('is_active', true)->count(),
            'available' => Property::where('availability_status', 'available')->count(),
            'rented' => Property::where('availability_status', 'rented')->count(),
            'sold' => Property::where('availability_status', 'sold')->count(),
        ];

        return view('owner.dashboard', compact('properties', 'stats'));
    }

    public function update(Request $request, Property $property)
    {
        $validated = $request->validate($this->rules());
        $validated['is_active'] = $request->boolean('is_active');
        $property->update($validated);

        return redirect()->route('owner.dashboard')->with('success', 'ملک ویرایش شد.');
    }

    public function toggleStatus(Property $property)
    {
        $property->update([
            'is_active' => ! $property->is_active,
        ]);

        return back()->with('success', 'وضعیت فعال/غیرفعال تغییر کرد.');
    }

    public function destroy(Property $property)
    {
        $property->delete();

        return back()->with('success', 'ملک حذف شد.');
    }

    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'listing_type' => ['required', 'in:rent,sale'],
            'availability_status' => ['required', 'in:available,rented,sold'],
            'district' => ['nullable', 'string', 'max:120'],
            'address' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'deposit_amount' => ['nullable', 'numeric', 'min:0'],
            'bedrooms' => ['required', 'integer', 'min:1', 'max:20'],
            'bathrooms' => ['required', 'integer', 'min:1', 'max:20'],
            'area_sq_m' => ['nullable', 'integer', 'min:10'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'description' => ['nullable', 'string'],
            'owner_name' => ['required', 'string', 'max:255'],
            'owner_phone' => ['required', 'string', 'max:40'],
            'owner_whatsapp' => ['nullable', 'string', 'max:40'],
            'image_url' => ['nullable', 'url'],
        ];
    }
}
