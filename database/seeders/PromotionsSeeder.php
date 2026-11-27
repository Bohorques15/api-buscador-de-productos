<?php

namespace Database\Seeders;

use App\Models\Promotion;
use App\Shared\Enum\PromotionEnum;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PromotionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $tweets = [
            [
                PromotionEnum::TWEET_TEXT => "Disfruta estos maravillosos combos del mes de #julio en #Chvr \b¡Visita nuestro abasto en la UD 321 de Puerto Ordaz! #CiudadGuayana",
                PromotionEnum::TWEET_ID => 1685959129888628736,
                PromotionEnum::TWEET_MEDIA => [
                    [
                        "media_url" => "https://pbs.twimg.com/media/F2W63hjXQAEEjXG?format=jpg&name=large",
                        "media_type" => "IMAGE",
                        "created_at" => "2023-07-31T06:22:00Z"
                    ]
                ],
                PromotionEnum::TWEET_USER => makeSlug("Vendo CHVR"),
                PromotionEnum::TWEET_GEOLOCATION => [
                    8.24679802795818,
                    -62.81941151784473
                ]
            ],
            [
                PromotionEnum::TWEET_TEXT => "Si eres de los que tiene pendiente recorrer el país, este es tu momento. 🛫<br>Ahora mostrando tu historial de viajes podrás obtener hasta un 5% de descuento en tus boletos aéreos con Rutaca. 🫰🏼<br><br>Olvídate de las excusas y recorre Venezuela con Ridery y Rutaca 😉",
                PromotionEnum::TWEET_ID => 971680318,
                PromotionEnum::TWEET_MEDIA => [],
                PromotionEnum::TWEET_USER => makeSlug("Ridery"),
                PromotionEnum::TWEET_GEOLOCATION => [
                    8.293234380350102,
                    -62.72951840038201
                ]
            ],
            [
                PromotionEnum::TWEET_TEXT => "PROMO HAMBURGUESAS 🍔 <br> 3 Hamburguesas + 2 Bebidas  <br> Por tan solo 15$",
                PromotionEnum::TWEET_ID => 187168038,
                PromotionEnum::TWEET_MEDIA => [
                    [
                        "media_url" => asset('462168351_546418424468240_1863243661470808603_n.jpeg'),
                        "media_type" => "IMAGE",
                        "created_at" => "2024-10-07T16:22:00Z"
                    ]
                ],
                PromotionEnum::TWEET_USER => makeSlug("286 zona gourmet"),
                PromotionEnum::TWEET_GEOLOCATION => [
                    8.293234380350102,
                    -62.72951840038201
                ]
            ],
            [
                PromotionEnum::TWEET_TEXT => "PROMO SHAWARMAS 🌯 <br> 3 Shawarmas + 2 Bebidas  <br> Por tan solo 15$",
                PromotionEnum::TWEET_ID => 168032,
                PromotionEnum::TWEET_MEDIA => [
                    [
                        "media_url" => asset('462320951_2268574570160999_409184256629748528_ns.jpeg'),
                        "media_type" => "IMAGE",
                        "created_at" => "2024-10-07T16:22:00Z"
                    ]
                ],
                PromotionEnum::TWEET_USER => makeSlug("286 zona gourmet"),
                PromotionEnum::TWEET_GEOLOCATION => [
                    8.293234380350102,
                    -62.72951840038201
                ]
            ]
        ];

        foreach ($tweets as $key => $tweet) {
            $model = Promotion::updateOrCreate([
                PromotionEnum::TWEET_ID => $tweet[PromotionEnum::TWEET_ID]
            ], [
                PromotionEnum::TWEET_TEXT => $tweet[PromotionEnum::TWEET_TEXT],
                PromotionEnum::TWEET_MEDIA => json_encode($tweet[PromotionEnum::TWEET_MEDIA]),
                PromotionEnum::TWEET_USER => $tweet[PromotionEnum::TWEET_USER],
                PromotionEnum::TWEET_GEOLOCATION => json_encode($tweet[PromotionEnum::TWEET_GEOLOCATION]),

            ]);
        }
    }
}
