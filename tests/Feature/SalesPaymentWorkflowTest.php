<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SalesPaymentWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_sale_completion_uses_fefo_and_excludes_expired_batches(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $product = $this->createProduct();

        $expired = ProductBatch::create([
            'product_id' => $product->id,
            'batch_number' => 'EXPIRED',
            'expiration_date' => today()->subDay(),
            'quantity_received' => 20,
            'quantity_remaining' => 20,
            'unit_cost' => 10,
            'status' => 'available',
        ]);

        $later = ProductBatch::create([
            'product_id' => $product->id,
            'batch_number' => 'LATER',
            'expiration_date' => today()->addDays(30),
            'quantity_received' => 10,
            'quantity_remaining' => 10,
            'unit_cost' => 10,
            'status' => 'available',
        ]);

        $earlier = ProductBatch::create([
            'product_id' => $product->id,
            'batch_number' => 'EARLIER',
            'expiration_date' => today()->addDays(10),
            'quantity_received' => 10,
            'quantity_remaining' => 10,
            'unit_cost' => 10,
            'status' => 'available',
        ]);

        $sale = $this->createDraftSale($user, $product, 15);

        Payment::create([
            'sale_id' => $sale->id,
            'user_id' => $user->id,
            'amount' => 150,
            'payment_method' => 'cash',
            'status' => 'confirmed',
            'payment_date' => today(),
        ]);

        $response = $this->actingAs($user)->post(route('sales.complete', $sale));

        $response->assertRedirect(route('sales.show', $sale));
        $this->assertSame('completed', $sale->fresh()->status);
        $this->assertSame('0.000', $earlier->fresh()->quantity_remaining);
        $this->assertSame('5.000', $later->fresh()->quantity_remaining);
        $this->assertSame('20.000', $expired->fresh()->quantity_remaining);

        $this->assertDatabaseHas('sale_item_batches', [
            'sale_item_id' => $sale->saleItems()->first()->id,
            'product_batch_id' => $earlier->id,
            'quantity' => 10,
        ]);
    }

    public function test_sale_completion_rejects_insufficient_eligible_stock(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $product = $this->createProduct();

        $batch = ProductBatch::create([
            'product_id' => $product->id,
            'batch_number' => 'ONLY-BATCH',
            'expiration_date' => today()->addDays(10),
            'quantity_received' => 5,
            'quantity_remaining' => 5,
            'unit_cost' => 10,
            'status' => 'available',
        ]);

        $sale = $this->createDraftSale($user, $product, 10);

        Payment::create([
            'sale_id' => $sale->id,
            'user_id' => $user->id,
            'amount' => 100,
            'payment_method' => 'cash',
            'status' => 'confirmed',
            'payment_date' => today(),
        ]);

        $response = $this->actingAs($user)->post(route('sales.complete', $sale));

        $response->assertSessionHasErrors('stock');
        $this->assertSame('draft', $sale->fresh()->status);
        $this->assertSame('5.000', $batch->fresh()->quantity_remaining);
    }

    public function test_confirmed_payments_cannot_exceed_a_sale_total(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $product = $this->createProduct();
        $sale = $this->createDraftSale($user, $product, 5);

        $first = Payment::create([
            'sale_id' => $sale->id,
            'user_id' => $user->id,
            'amount' => 30,
            'payment_method' => 'cash',
            'status' => 'pending',
            'payment_date' => today(),
        ]);

        $second = Payment::create([
            'sale_id' => $sale->id,
            'user_id' => $user->id,
            'amount' => 25,
            'payment_method' => 'cash',
            'status' => 'pending',
            'payment_date' => today(),
        ]);

        $this->actingAs($user)->patch(route('payments.update', $first), [
            'amount' => 30,
            'payment_method' => 'cash',
            'reference_number' => null,
            'payment_date' => today()->toDateString(),
            'notes' => null,
            'status' => 'confirmed',
        ]);

        $response = $this->actingAs($user)->patch(route('payments.update', $second), [
            'amount' => 25,
            'payment_method' => 'cash',
            'reference_number' => null,
            'payment_date' => today()->toDateString(),
            'notes' => null,
            'status' => 'confirmed',
        ]);

        $response->assertSessionHasErrors('amount');
        $this->assertSame('confirmed', $first->fresh()->status);
        $this->assertSame('pending', $second->fresh()->status);
    }

    private function createProduct(): Product
    {
        $category = Category::create([
            'name' => 'Test Category',
            'status' => 'active',
        ]);

        $unit = Unit::create([
            'name' => 'Kilogram',
            'abbreviation' => 'kg',
            'status' => 'active',
        ]);

        return Product::create([
            'category_id' => $category->id,
            'unit_id' => $unit->id,
            'sku' => 'SKU-' . uniqid(),
            'name' => 'Test Product',
            'selling_price' => 10,
            'reorder_level' => 2,
            'requires_expiration' => true,
            'status' => 'active',
        ]);
    }

    private function createDraftSale(User $user, Product $product, float $quantity): Sale
    {
        $sale = Sale::create([
            'user_id' => $user->id,
            'invoice_number' => 'INV-' . uniqid(),
            'sale_date' => now(),
            'subtotal' => $quantity * 10,
            'discount_amount' => 0,
            'total_amount' => $quantity * 10,
            'status' => 'draft',
        ]);

        SaleItem::create([
            'sale_id' => $sale->id,
            'product_id' => $product->id,
            'quantity' => $quantity,
            'unit_price' => 10,
            'subtotal' => $quantity * 10,
        ]);

        return $sale;
    }
}
