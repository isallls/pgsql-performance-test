<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Membuat nama kategori palsu (contoh: "Digital Marketing")
        $name = $this->faker->unique()->words(2, true);

        return [
            'name' => ucfirst($name), // Huruf depan besar
            'slug' => Str::slug($name), // Menjadi "digital-marketing"
            'description' => $this->faker->sentence(10), // Deskripsi random
        ];
    }
}
