<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'username' => $this->faker->unique()->userName(),
            'password' => bcrypt('password'),
            'role' => 'mahasiswa',
            'nidn' => null,
            'no_bp' => $this->faker->numerify('210109###'),
            'remember_token' => Str::random(10),
        ];
    }
}
