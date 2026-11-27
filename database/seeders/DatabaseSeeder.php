<?php

namespace Database\Seeders;

use App\Models\User;
use Faker\Factory as Faker;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $faker = Faker::create();
        User::firstOrCreate([
            'email' => "test@test.com",
        ],[
            'first_name' => $faker->name,
            'last_name' => $faker->name,
            'gender' => "male",
            'email_verified_at' => now(),
            'password' => bcrypt("123123123"),
            'remember_token' => Str::random(10),
        ]);
        $this->call([
            CategoriesSeeder::class,
            EnterpriseSeeder::class,
            PromotionsSeeder::class,
        ]);
    }
}
