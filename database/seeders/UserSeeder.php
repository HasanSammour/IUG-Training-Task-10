<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user (NO PRODUCTS)
        $admin = user::factory()->admin()->create([
            'password' => bcrypt('password'),
        ]);

        // Create 5 regular users
        $regularUsers = User::factory()
            ->count(5)
            ->regular()
            ->create();

        $this->command->info('✅ Users created:');
        $this->command->info("   - Admin: {$admin->email} (password: password) - NO PRODUCTS");
        
        foreach ($regularUsers as $user) {
            $this->command->info("   - Regular: {$user->email} (password: password)");
        }
    }
}
