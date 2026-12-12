<?php

namespace Database\Factories;

use App\Models\Location;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Location>
 */
class LocationFactory extends Factory
{
    protected $model = Location::class;

    public function definition(): array
    {
        $buildingCode = fake()->randomElement(['A', 'B', 'C', 'D']);
        $floorNumber = fake()->numberBetween(1, 4);
        $roomNumber = fake()->unique()->numberBetween(101, 499);

        return [
            'code' => sprintf('FST-%s-%d', $buildingCode, $roomNumber),
            'building' => sprintf('Gedung %s FST', $buildingCode),
            'floor' => sprintf('Lantai %d', $floorNumber),
            'room' => sprintf('Ruang %s-%d', $buildingCode, $roomNumber),
            'latitude' => fake()->latitude(-6.3080000, -6.3040000),
            'longitude' => fake()->longitude(106.7510000, 106.7550000),
            'description' => fake()->sentence(),
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn () => ['is_active' => false]);
    }
}
