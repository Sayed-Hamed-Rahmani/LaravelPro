<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        $query = Property::query()->where('is_active', true);

        if ($request->filled('q')) {
            $query->where(function ($builder) use ($request) {
                $builder
                    ->where('title', 'like', '%'.$request->q.'%')
                    ->orWhere('address', 'like', '%'.$request->q.'%')
                    ->orWhere('district', 'like', '%'.$request->q.'%');
            });
        }

        if ($request->filled('listing_type')) {
            $query->where('listing_type', $request->listing_type);
        }

        if ($request->filled('availability_status')) {
            $query->where('availability_status', $request->availability_status);
        }

        if ($request->filled('district')) {
            $query->where('district', $request->district);
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        $properties = $query->latest()->paginate(9)->withQueryString();

        return view('properties.index', compact('properties'));
    }

    public function create()
    {
        return view('properties.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());
        $validated['is_active'] = true;

        Property::create($validated);

        return redirect()->route('properties.index')->with('success', 'ملک با موفقیت ثبت شد.');
    }

    public function show(Property $property)
    {
        abort_unless($property->is_active, 404);

        return view('properties.show', compact('property'));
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
