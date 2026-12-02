<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        if (! User::where('email', 'test@example.com')->exists()) {
            User::factory()->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);
        }

        if (! User::where('email', 'admin@smktidwiguna.sch.id')->exists()) {
            User::factory()->create([
                'name' => 'Admin SMK TI Dwiguna',
                'email' => 'admin@smktidwiguna.sch.id',
                'password' => 'password',
                'email_verified_at' => now(),
            ]);
        }

        $this->call(GallerySeeder::class);
    }
}
