<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Sunlit\Foundation\Setup\SetupState;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Most tests run against an installed app; SetupTest starts from a fresh one.
        app(SetupState::class)->markComplete();
    }
}
