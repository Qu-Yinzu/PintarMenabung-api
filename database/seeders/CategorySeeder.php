<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Salary', 'type' => 'INCOME', 'icon' => 'wallet'],
            ['name' => 'Bonus', 'type' => 'INCOME', 'icon' => 'gift'],
            ['name' => 'Food', 'type' => 'EXPENSE', 'icon' => 'food'],
            ['name' => 'Transportation', 'type' => 'EXPENSE', 'icon' => 'car'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
