<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    /**
     * SAFETY: tests wipe their database. They refuse to run unless it is a "*_test"
     * database, so the real shop data can never be touched.
     */
    public function createApplication()
    {
        $app = parent::createApplication();

        $connection = $app['config']->get('database.default');
        $database = (string) $app['config']->get("database.connections.{$connection}.database");

        if (! str_ends_with($database, '_test') && $database !== ':memory:') {
            throw new RuntimeException(
                "Refusing to run tests on database [{$database}]. Create a database whose name ends with _test and set it in phpunit.xml."
            );
        }

        return $app;
    }
}