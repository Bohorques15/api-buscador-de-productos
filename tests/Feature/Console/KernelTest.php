<?php

namespace Tests\Feature\Console;

use Tests\TestCase;

class KernelFeatureTest extends TestCase
{
    public function testScheduleCommand()
    {
        $this->artisan('schedule:run')
            ->assertExitCode(0);
    }
}
