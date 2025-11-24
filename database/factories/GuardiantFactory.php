<?php

namespace Database\Factories;

use App\Models\Guardiant;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Guardiant>
 */
class GuardiantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $exist = fake()->boolean();
        return [
            'student_id' => Student::whereNotIn('id', Guardiant::whereNotNull('student_id')->pluck('student_id'))->inRandomOrder()->first()->id,
            'name' => fake()->name(),
            'phone' => fake()->randomElement(['6289636055420', '6283120855539', '628156508128', '6288238679494']),
            'code' => $exist ? fake()->uuid() : null
        ];
    }
}
