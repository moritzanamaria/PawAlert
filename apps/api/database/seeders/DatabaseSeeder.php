<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database with demo data for local development.
     * All demo accounts use the password "password".
     */
    public function run(): void
    {
        $this->call(LookupSeeder::class);
        User::factory()->admin()->create([
            'name' => 'PawAlert Admin',
            'email' => 'admin@pawalert.test',
        ]);

        User::factory()->organization()->create([
            'name' => 'Demo Animal Shelter',
            'email' => 'shelter@pawalert.test',
        ]);

        User::factory()->create([
            'name' => 'Demo User',
            'email' => 'user@pawalert.test',
        ]);

        User::factory(10)->create();
    }
}
