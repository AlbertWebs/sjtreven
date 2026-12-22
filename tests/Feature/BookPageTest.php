<?php

namespace Tests\Feature;

use Tests\TestCase;

class BookPageTest extends TestCase
{
    public function test_unreleased_books_redirect_to_the_homepage(): void
    {
        $this->get('/books/the-human-reset')
            ->assertStatus(302)
            ->assertRedirect(route('home'));

        $this->get('/books/connected-but-lonely')
            ->assertStatus(302)
            ->assertRedirect(route('home'));
    }

    public function test_released_books_have_public_detail_pages(): void
    {
        $this->get('/books/he-never-said-a-word')
            ->assertOk()
            ->assertSee('He Never Said a Word');

        $this->get('/books/the-legend-of-ndike')
            ->assertOk()
            ->assertSee('The Legend of Ndike');
    }

    public function test_unknown_book_returns_not_found(): void
    {
        $this->get('/books/unknown-book')->assertNotFound();
    }
}
