<?php

namespace Amdevhub\ConfigWriter\Tests;

use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app)
    {
        return [
            \Amdevhub\ConfigWriter\ConfigWriterServiceProvider::class,
        ];
    }
}
