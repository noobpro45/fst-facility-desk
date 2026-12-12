<?php

namespace Database\Factories;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => UserRole::Pelapor,
            'identity_number' => fake()->numerify('24060123######'),
            'phone' => fake()->numerify('0812########'),
            'unit_or_department' => fake()->randomElement([
                'S1 Informatika',
                'S1 Matematika',
                'S1 Fisika',
                'S1 Kimia',
                'S1 Biologi',
                'S1 Statistika',
            ]),
            'preferred_locale' => 'id',
            'is_active' => true,
            'remember_token' => Str::random(10),
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => UserRole::Admin,
            'unit_or_department' => 'Subbagian Umum & Sarpras FST',
        ]);
    }

    public function petugas(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => UserRole::Petugas,
            'unit_or_department' => 'Tim Pemeliharaan Fasilitas FST',
        ]);
    }

    public function pelapor(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => UserRole::Pelapor,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
