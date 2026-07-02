<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductEmailTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_email_can_be_stored_when_creating_a_product(): void
    {
        $category = Category::create(['name' => 'Computer Science']);

        $response = $this->post(route('products.store'), [
            'name' => 'Alice Johnson',
            'category_id' => $category->id,
            'email' => 'alice@example.com',
        ]);

        $response->assertRedirect(route('products.index'));
        $this->assertDatabaseHas('products', [
            'email' => 'alice@example.com',
        ]);
    }
}
