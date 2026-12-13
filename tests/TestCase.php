<?php

namespace Aldhi88\StarterKit\Tests;

use Aldhi88\StarterKit\Providers\Starter\StarterInstallerServiceProvider;
use Livewire\Blaze\BlazeServiceProvider;
use Livewire\LivewireServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;
use PowerComponents\Partials\PartialsServiceProvider;
use PowerComponents\Turbine\Providers\TurbineServiceProvider;

abstract class TestCase extends Orchestra
{
    /** @return list<class-string> */
    protected function getPackageProviders($app): array
    {
        return [
            LivewireServiceProvider::class,
            BlazeServiceProvider::class,
            PartialsServiceProvider::class,
            TurbineServiceProvider::class,
            StarterInstallerServiceProvider::class,
        ];
    }
}
