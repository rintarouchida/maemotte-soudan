<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // フロントをビルドしていなくても、テストを実行できるようにする
        $this->withoutVite();
    }
}
