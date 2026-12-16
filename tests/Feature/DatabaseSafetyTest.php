<?php

namespace Tests\Feature;

use Tests\TestCase;

class DatabaseSafetyTest extends TestCase
{
    // এই টেস্ট পাস না করলে বাকি টেস্টগুলো চালাবেন না, নইলে আসল ডাটাবেস মুছে যেতে পারে
    public function test_tests_use_the_in_memory_database()
    {
        $this->assertSame('sqlite', config('database.default'));
        $this->assertSame(':memory:', config('database.connections.sqlite.database'));
    }
}
