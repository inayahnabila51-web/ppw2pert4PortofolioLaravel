<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Matikan Vite di test, supaya tidak perlu `npm run build`
        $this->withoutVite();
    }
}