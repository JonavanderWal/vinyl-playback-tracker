<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // De tests hebben de gebouwde CSS en JavaScript (Vite) niet nodig.
        $this->withoutVite();
    }
}
