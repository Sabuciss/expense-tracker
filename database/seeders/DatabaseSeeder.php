<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Expense;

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
        Category::factory()->count(3)->create();
        Expense::factory()->count(10)->create();
    }
}
