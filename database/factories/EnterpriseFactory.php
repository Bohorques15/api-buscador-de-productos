<?php

namespace Database\Factories;

use Illuminate\Support\Str;
use App\Shared\Enum\EnterpriseEnum;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class EnterpriseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            EnterpriseEnum::NAME => $this->faker->name(),
            EnterpriseEnum::LATITUDE => "8.295204350398734",
            EnterpriseEnum::LONGITUDE => "-62.73709595833801",
            EnterpriseEnum::X_URL => "https://x.com/plazameru",
            EnterpriseEnum::DESCRIPTION => "Hotel con Arquitectura única en el Corazón financiero y economico de Guayana.<br>Contacto: Tlf. (0286) 9650911 Whatsapp +584140940666 Contacto@hotelplazameru.com",
            EnterpriseEnum::LOGO => "https://pbs.twimg.com/profile_images/686377357825839104/DwYf8PoU_400x400.png",
            EnterpriseEnum::CONFIG_URL => "https://t.co/f1rJ9qhY2u",
            EnterpriseEnum::ADDRESS => "Edif Hotel Plaza Meru, 8050 Carrera Churum Merú, Ciudad Guayana 8050, Bolívar, Venezuela",
            EnterpriseEnum::BANNER => "https://pbs.twimg.com/profile_banners/718626042/1401035795/1500x500",
            EnterpriseEnum::BUSSINESS_TYPE => "Hoteles y alojamiento",
            EnterpriseEnum::USER_NAME => "@plazameru",
            EnterpriseEnum::SLUG => makeSlug($this->faker->name()),
        ];
    }

}
