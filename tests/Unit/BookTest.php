<?php

namespace Tests\Unit;

use PHPUnit\Framework\Attributes\Test;
use App\Models\Book;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function an_author_id_is_recorded()
    {
        Book::create([
            'title' => 'Cool Title 1',
            'author_id' => 1,
        ]);

        $this->assertCount(1, Book::all());
    }
}
