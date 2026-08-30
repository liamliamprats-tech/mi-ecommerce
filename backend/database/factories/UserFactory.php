<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition()
    {
        $first = $this->faker->firstName();
        $last = $this->faker->lastName();

        return [
            'first_name' => $first,
            'last_name' => $last,
            'email' => $this->faker->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => bcrypt('password'), // password
            'remember_token' => Str::random(10),
            'role' => 'client',
        ];
    }

    public function admin()
    {
        return $this->state(function (array $attributes) {
            return ['role' => 'admin'];
        });
    }
}
