<?php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProjectFactory extends Factory
{
    public function definition(): array
    {
        $colors = ['#1D9E75', '#378ADD', '#EF9F27', '#D4537E', '#7F77DD', '#D85A30'];

        return [
            'user_id'     => \App\Models\User::factory(),
            'name'        => $this->faker->bs(),
            'description' => $this->faker->sentence(10),
            'color'       => $this->faker->randomElement($colors),
        ];
    }
}
