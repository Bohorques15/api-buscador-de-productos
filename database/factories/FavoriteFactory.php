<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Enterprise;
use App\Shared\Enum\FavoriteEnum;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class FavoriteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            FavoriteEnum::USER_ID => User::factory()->create()->id,
            FavoriteEnum::ENTERPRISE_ID =>  Enterprise::factory()->create()->id,
        ];
    }

}
