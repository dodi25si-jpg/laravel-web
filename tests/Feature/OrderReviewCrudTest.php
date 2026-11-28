<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class OrderReviewCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Seluruh halaman CRUD admin wajib login sebagai Admin
        $this->actingAs(User::factory()->admin()->create());
    }

    private function seedBase(): array
    {
        $cat = Category::create(['name' => 'Makanan']);
        $product = Product::create(['category_id' => $cat->category_id, 'name' => 'Nasi Goreng', 'price' => 15000, 'stock' => 10]);
        $customer = Customer::create([
            'first_name' => 'Budi', 'last_name' => 'Santoso', 'birthday' => '2004-01-01',
            'gender' => 'Male', 'email' => 'budi@example.com', 'phone' => '081234567890',
        ]);

        return [$product, $customer];
    }

    public function test_order_crud_with_query_builder(): void
    {
        [$product, $customer] = $this->seedBase();

        // CREATE (total_price dihitung server: 15000 x 3)
        $this->post('/order', [
            'customer_id' => $customer->customer_id, 'product_id' => $product->product_id,
            'quantity' => 3, 'order_date' => '2026-11-02', 'status' => 'Pending',
        ])->assertRedirect(route('order.index'));
        $order = DB::table('orders')->first();
        $this->assertEquals(45000, $order->total_price);

        // READ
        $this->get('/order')->assertOk()->assertSee('Nasi Goreng')->assertSee('Budi');
        $this->get("/order/{$order->order_id}/edit")->assertOk();

        // UPDATE
        $this->put("/order/{$order->order_id}", [
            'customer_id' => $customer->customer_id, 'product_id' => $product->product_id,
            'quantity' => 1, 'order_date' => '2026-11-02', 'status' => 'Selesai',
        ])->assertRedirect(route('order.index'));
        $this->assertDatabaseHas('orders', ['order_id' => $order->order_id, 'status' => 'Selesai', 'total_price' => 15000]);

        // VALIDASI
        $this->post('/order', ['quantity' => 0])->assertSessionHasErrors(['customer_id', 'product_id', 'quantity', 'order_date', 'status']);

        // Produk yang sudah dipesan tidak boleh dihapus
        $this->delete("/product/{$product->product_id}")->assertSessionHas('error');
        $this->assertDatabaseHas('products', ['product_id' => $product->product_id]);

        // DELETE
        $this->delete("/order/{$order->order_id}")->assertRedirect(route('order.index'));
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_review_crud_with_eloquent(): void
    {
        [$product, $customer] = $this->seedBase();

        // CREATE
        $this->post('/review', [
            'customer_id' => $customer->customer_id, 'product_id' => $product->product_id,
            'rating' => 5, 'comment' => 'Enak sekali',
        ])->assertRedirect(route('review.index'));
        $review = Review::first();
        $this->assertSame('Budi', $review->customer->first_name); // relasi Eloquent
        $this->assertSame('Nasi Goreng', $review->product->name);
        $this->assertSame(1, $product->reviews()->count());

        // READ
        $this->get('/review')->assertOk()->assertSee('Nasi Goreng');
        $this->get("/review/{$review->review_id}/edit")->assertOk();

        // UPDATE
        $this->put("/review/{$review->review_id}", [
            'customer_id' => $customer->customer_id, 'product_id' => $product->product_id,
            'rating' => 3, 'comment' => 'Biasa saja',
        ])->assertRedirect(route('review.index'));
        $this->assertSame(3, $review->fresh()->rating);

        // VALIDASI rating 1-5
        $this->post('/review', [
            'customer_id' => $customer->customer_id, 'product_id' => $product->product_id, 'rating' => 9,
        ])->assertSessionHasErrors('rating');

        // DELETE
        $this->delete("/review/{$review->review_id}")->assertRedirect(route('review.index'));
        $this->assertSame(0, Review::count());
    }

    public function test_guest_home_shows_partials_with_data(): void
    {
        [$product, $customer] = $this->seedBase();
        DB::table('orders')->insert([
            'customer_id' => $customer->customer_id, 'product_id' => $product->product_id, 'quantity' => 2,
            'total_price' => 30000, 'status' => 'Selesai', 'order_date' => '2026-11-02',
            'created_at' => now(), 'updated_at' => now(),
        ]);
        Review::create(['customer_id' => $customer->customer_id, 'product_id' => $product->product_id, 'rating' => 4, 'comment' => 'Mantap rasanya']);

        $this->get('/')->assertOk()
            ->assertSee('Pesanan Terbaru')->assertSee('Rp 30.000')
            ->assertSee('Ulasan Pelanggan')->assertSee('Mantap rasanya');
    }

    public function test_guest_home_empty_state(): void
    {
        $this->get('/')->assertOk()->assertSee('Belum ada pesanan.')->assertSee('Belum ada ulasan.');
    }
}
