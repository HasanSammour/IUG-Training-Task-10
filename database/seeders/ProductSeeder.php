<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Get all REGULAR users only (exclude admin)
        $regularUsers = User::where('role', 'user')->get();
        
        if ($regularUsers->isEmpty()) {
            // Create a regular user if none exists
            $regularUser = User::factory()->regular()->create();
            $regularUsers = collect([$regularUser]);
        }

        // Get all categories
        $categories = Category::all();
        
        if ($categories->isEmpty()) {
            $this->command->warn('No categories found! Please run CategorySeeder first.');
            return;
        }

        // Copy default product images if they don't exist in storage
        if (!Storage::disk('public')->exists('default-products')) {
            $sourcePath = base_path('public/images/products');
            $destPath = storage_path('app/public/default-products');
        
            if (File::exists($sourcePath)) {
                File::copyDirectory($sourcePath, $destPath);
            }
        }

        // Create 50 products assigned to REGULAR users only
        $products = Product::factory()
            ->count(50)
            ->create([
                'user_id' => function() use ($regularUsers) {
                    return $regularUsers->random()->id;
                },
                'category_id' => function() use ($categories) {
                    return $categories->random()->id;
                },
            ]);
        
        
        // After creating products, reassign any null-owned ones
        Product::whereNull('user_id')->each(function($product) use ($regularUsers) {
            $product->update(['user_id' => $regularUsers->random()->id]);
        });


        $this->command->info("✅ {$products->count()} products created");
        $this->command->info("   - Assigned to REGULAR users only");
        $this->command->info("   - Admin user has NO products (as required)");
        
        // Show distribution
        $this->command->info("\n📊 Product Distribution:");
        foreach ($regularUsers as $user) {
            $count = Product::where('user_id', $user->id)->count();
            $this->command->info("   {$user->name}: {$count} products");
        }
    }
}