<?php

namespace Database\Factories;

use App\Models\GalleryAlbum;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<GalleryAlbum>
 */
class GalleryAlbumFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = $this->faker->sentence(3);

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.$this->faker->unique()->numberBetween(1, 9999),
            'category' => $this->faker->randomElement(config('gallery.categories')),
            'description' => $this->faker->paragraph(),
            'cover_image' => '/images/'.$this->faker->randomElement([
                'hero-students.jpg',
                'school-building.jpg',
                'computer-lab.jpg',
                'sports.jpg',
                'library.jpg',
            ]),
            'event_date' => $this->faker->dateTimeBetween('-2 years', 'now'),
            'is_published' => true,
            'sort_order' => $this->faker->numberBetween(0, 100),
        ];
    }
}
