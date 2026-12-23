<?php

namespace Tests;

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    public function createApplication(): Application
    {
        $app = parent::createApplication();
        if (! $app->environment('testing') || $app['db']->connection()->getDatabaseName() !== 'vibestories_test') {
            throw new \RuntimeException('Tests require the isolated vibestories_test database. Clear cached configuration before testing.');
        }

        return $app;
    }
}
