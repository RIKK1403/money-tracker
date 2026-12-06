<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Gaji / Honor', 'type' => 'income'],
            ['name' => 'Project / Freelance', 'type' => 'income'],
            ['name' => 'Makan & Minum', 'type' => 'expense'],
            ['name' => 'Transportasi & Bensin', 'type' => 'expense'],
            ['name' => 'Tagihan & Internet', 'type' => 'expense'],
            ['name' => 'Kebutuhan Harian', 'type' => 'expense'],
            ['name' => 'Tabungan & Investasi', 'type' => 'expense'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate($category);
        }
    }
}