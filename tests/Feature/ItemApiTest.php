<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Item;
use App\Models\Category;
use Tests\TestCase;

class ItemApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $user = \App\Models\User::factory()->create(['role' => 'admin']);
        $this->actingAs($user);
        Category::factory()->create(['id' => 1]);
    }

    public function test_can_create_item()
    {
        $response = $this->postJson('/api/v1/items', [
            'name' => 'Kabel Test',
            'price' => 50000,
            'quantity' => 10,
            'category_id' => 1
        ]);
        $response->assertStatus(201);
    }

    public function test_can_get_items()
    {
        $response = $this->getJson('/api/v1/items');
        $response->assertStatus(200);
    }

    public function test_can_update_item()
    {
        $item = Item::factory()->create(['category_id' => 1]);
        $response = $this->putJson('/api/v1/items/' . $item->id, [
            'name' => 'Kabel Update',
            'price' => 75000,
            'quantity' => 5,
            'category_id' => 1
        ]);
        $response->assertStatus(200);
    }

    public function test_can_delete_item()
    {
        $item = Item::factory()->create(['category_id' => 1]);
        // Sesuaikan endpoint sesuai route Anda (biasanya delete via admin role)
        $response = $this->deleteJson('/api/v1/items/' . $item->id);
        $response->assertStatus(200);
    }
}