<?php

namespace Database\Seeders;

use App\Models\Budget;
use App\Models\Transaction;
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
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $categories = $user->categories()->createMany([
            ['slug' => 'salary', 'name' => 'Salary', 'type' => 'income', 'icon' => 'briefcase', 'color' => '#16a34a'],
            ['slug' => 'freelance', 'name' => 'Freelance', 'type' => 'income', 'icon' => 'laptop', 'color' => '#0d9488'],
            ['slug' => 'housing', 'name' => 'Rent & Housing', 'type' => 'expense', 'icon' => 'home', 'color' => '#2a78d6'],
            ['slug' => 'food', 'name' => 'Food & Groceries', 'type' => 'expense', 'icon' => 'utensils', 'color' => '#eb6834'],
            ['slug' => 'transport', 'name' => 'Transport', 'type' => 'expense', 'icon' => 'car', 'color' => '#1baf7a'],
            ['slug' => 'utilities', 'name' => 'Utilities & Bills', 'type' => 'expense', 'icon' => 'zap', 'color' => '#eda100'],
        ]);

        foreach ($categories as $category) {
            Transaction::factory()
                ->count(5)
                ->for($user)
                ->for($category)
                ->create(['type' => $category->type]);
        }

        foreach ($categories->where('type', 'expense') as $category) {
            Budget::factory()->for($user)->for($category)->create();
        }
    }
}
