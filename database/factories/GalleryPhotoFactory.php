<?php

namespace Database\Factories;

use App\Models\GalleryAlbum;
use App\Models\GalleryPhoto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GalleryPhoto>
 */
class GalleryPhotoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'gallery_album_id' => GalleryAlbum::factory(),
            'image_path' => '/images/'.$this->faker->randomElement([
                'hero-students.jpg',
                'classroom.jpg',
                'study.jpg',
                'teamwork.jpg',
                'seminar.jpg',
                'art.jpg',
            ]),
            'caption' => $this->faker->optional()->sentence(4),
            'sort_order' => $this->faker->numberBetween(0, 100),
        ];
    }
}
