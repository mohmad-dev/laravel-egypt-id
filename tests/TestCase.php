<?php

declare(strict_types=1);

namespace MohmadDev\EgyptId\Tests;

use MohmadDev\EgyptId\EgyptIdServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            EgyptIdServiceProvider::class,
        ];
    }
}
