<?php

namespace Database\Seeders;

use App\Http\Repositories\CategoryRepository;
use App\Models\Category;
use App\Models\User;
use App\Shared\Enum\CategoryEnum;
use Faker\Factory as Faker;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CategoriesSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run(CategoryRepository $categoryRepository)
    {
        $categories = ["Gastronomía", "Entretenimiento", "Salud", "Servicios Básicos"];
        foreach ($categories as $key => $category) {
            Category::firstOrCreate([
                CategoryEnum::SLUG => makeSlug($category)
            ], [
                CategoryEnum::NAME => $category,
            ]);
        }
    }
}
