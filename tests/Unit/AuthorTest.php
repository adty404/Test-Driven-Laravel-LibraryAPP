<?php

namespace Tests\Unit;

use PHPUnit\Framework\Attributes\Test;
use App\Models\Author;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function only_name_is_required_to_create_an_author()
    {
        Author::firstOrCreate([
            'name' => 'Aditya GG',
        ]);

        $this->assertCount(1, Author::all());
    }
}
