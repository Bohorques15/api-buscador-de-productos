<?php

namespace Tests\Feature\Helpers;

use Tests\TestCase;


class CustomHelpersTest extends TestCase
{
    public function testNormalizaFunction()
    {
        $originalString = 'Álvaro';
        $normalizedString = normaliza($originalString);

        $this->assertEquals('alvaro', $normalizedString);
    }

    public function testMakeSlugFunction()
    {
        $inputString = 'Álvaro es un experto en Laravel 9';
        $expectedSlug = 'alvaro_es_un_experto_en_laravel_9';

        $slug = makeSlug($inputString);

        $this->assertEquals($expectedSlug, $slug);
    }
}
