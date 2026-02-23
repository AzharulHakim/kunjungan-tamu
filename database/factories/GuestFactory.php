<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class GuestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => substr($this->faker->name(), 0, 25), // Limit to 25 chars as per UI validation
            'instansi' => substr($this->faker->company(), 0, 25), // Limit to 25 chars
            'address' => substr($this->faker->address(), 0, 50), // Limit to 50 chars
            'phone' => '08' . $this->faker->numerify('##########'), // 12 digits, consistent format
            'purpose' => $this->faker->sentence(3),
            'photo_path' => 'guest_photos/dummy.jpg', // We will ensure this file exists
            'created_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
        ];
    }
}
