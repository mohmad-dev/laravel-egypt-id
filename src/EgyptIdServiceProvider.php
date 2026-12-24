<?php

declare(strict_types=1);

namespace MohmadDev\EgyptId;

use Illuminate\Support\ServiceProvider;

class EgyptIdServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(EgyptId::class, static fn (): EgyptId => new EgyptId());
    }
}
