<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MakesShopData;
use Tests\TestCase;

class PagesTest extends TestCase
{
    use RefreshDatabase, MakesShopData;

    public function test_public_pages_open()
    {
        $product = $this->makeProduct();

        $urls = ['/', '/shop', '/about', '/contact', '/login', '/register', '/forgot-password', '/product/' . $product->slug];

        foreach ($urls as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_an_unknown_page_shows_the_404_page()
    {
        $this->get('/this-page-does-not-exist')->assertNotFound();
    }
}
