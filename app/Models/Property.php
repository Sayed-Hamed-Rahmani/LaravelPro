<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    /** @use HasFactory<\Database\Factories\PropertyFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'listing_type',
        'availability_status',
        'is_active',
        'district',
        'address',
        'price',
        'deposit_amount',
        'bedrooms',
        'bathrooms',
        'area_sq_m',
        'latitude',
        'longitude',
        'description',
        'owner_name',
        'owner_phone',
        'owner_whatsapp',
        'image_url',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'price' => 'decimal:2',
        'deposit_amount' => 'decimal:2',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
    ];
}
