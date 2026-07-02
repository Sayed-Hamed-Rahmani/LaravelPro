<?php

namespace Database\Factories;

use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Property>
 */
class PropertyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $listingType = fake()->randomElement(['rent', 'sale']);
        $status = fake()->randomElement(['available', 'rented', 'sold']);

        return [
            'title' => fake()->randomElement(['خانه ویلایی', 'آپارتمان', 'خانه حویلی', 'ملک تجاری']).' '.fake()->numberBetween(1, 40),
            'listing_type' => $listingType,
            'availability_status' => $status,
            'is_active' => fake()->boolean(85),
            'district' => fake()->randomElement(['ناحیه 1', 'ناحیه 2', 'ناحیه 3', 'ناحیه 4', 'ناحیه 5']),
            'address' => fake()->streetAddress(),
            'price' => $listingType === 'sale'
                ? fake()->numberBetween(1500000, 12000000)
                : fake()->numberBetween(7000, 55000),
            'deposit_amount' => $listingType === 'rent'
                ? fake()->numberBetween(50000, 700000)
                : null,
            'bedrooms' => fake()->numberBetween(1, 6),
            'bathrooms' => fake()->numberBetween(1, 4),
            'area_sq_m' => fake()->numberBetween(60, 600),
            'latitude' => fake()->latitude(34.25, 34.40),
            'longitude' => fake()->longitude(62.10, 62.30),
            'description' => fake()->paragraph(),
            'owner_name' => fake()->name(),
            'owner_phone' => '07'.fake()->numberBetween(10000000, 99999999),
            'owner_whatsapp' => '93'.fake()->numberBetween(700000000, 799999999),
            'image_url' => 'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&w=800&q=80',
        ];
    }
}
