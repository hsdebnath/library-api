<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::factory()->admin()->create([
            'name' => 'Admin User',
            'email' => 'admin@library.com',
            'password' => bcrypt('password'),
        ]);

        // Create regular member
        User::factory()->create([
            'name' => 'John Doe',
            'email' => 'member@library.com',
            'password' => bcrypt('password'),
        ]);

        // Create additional members
        User::factory(3)->create();

        // Create books
        Book::factory(30)->create();

        $this->command->info('Database seeded successfully!');
    }
}
