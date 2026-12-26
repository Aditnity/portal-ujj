<?php

namespace Tests\Feature;

use Tests\TestCase;

class DatabaseTestGuardTest extends TestCase
{
    public function test_lingkungan_pengujian_memakai_database_terpisah(): void
    {
        $this->assertSame('sqlite', config('database.default'));
        $this->assertSame(':memory:', config('database.connections.sqlite.database'));
        $this->assertNotSame('portal_ujj', config('database.connections.'.config('database.default').'.database'));
    }
}
