<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class InventoryWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_supplier_crud_validation_and_role_authorization(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $staff = User::factory()->create(['role' => 'staff']);

        // Staff can create a supplier
        $this->actingAs($staff)
            ->post(route('suppliers.store'), [
                'supplier_code' => 'SUP-100',
                'name' => 'Agri Seeds Co.',
                'contact_person' => 'Maria Cruz',
                'email' => 'sales@agriseeds.test',
                'phone' => '09171234567',
                'address' => 'Cagayan de Oro',
                'notes' => 'Primary seed supplier',
                'status' => 'active',
            ])
            ->assertRedirect(route('suppliers.index'));

        $supplier = Supplier::where('supplier_code', 'SUP-100')->firstOrFail();

        // Duplicate supplier_code and invalid status are rejected
        $this->actingAs($staff)
            ->post(route('suppliers.store'), [
                'supplier_code' => 'SUP-100',
                'name' => 'Duplicate Supplier',
                'status' => 'archived',
            ])
            ->assertSessionHasErrors(['supplier_code', 'status']);

        // Index, show, edit, update work
        $this->actingAs($staff)
            ->get(route('suppliers.index', ['search' => 'Agri Seeds']))
            ->assertOk()
            ->assertSee('SUP-100');

        $this->actingAs($staff)
            ->get(route('suppliers.show', $supplier))
            ->assertOk()
            ->assertSee('Agri Seeds Co.');

        $this->actingAs($staff)
            ->put(route('suppliers.update', $supplier), [
                'supplier_code' => 'SUP-100',
                'name' => 'Agri Seeds Updated',
                'status' => 'inactive',
            ])
            ->assertRedirect(route('suppliers.index'));

        $this->assertSame('Agri Seeds Updated', $supplier->fresh()->name);
        $this->assertSame('inactive', $supplier->fresh()->status);

        // Staff cannot delete suppliers
        $this->actingAs($staff)
            ->delete(route('suppliers.destroy', $supplier))
            ->assertForbidden();

        // Admin cannot delete a supplier linked to a purchase
        Purchase::create([
            'supplier_id' => $supplier->id,
            'user_id' => $admin->id,
            'purchase_number' => 'PUR-LINK-001',
            'purchase_date' => today(),
            'subtotal' => 100,
            'discount_amount' => 0,
            'total_amount' => 100,
            'status' => 'draft',
        ]);

        $this->actingAs($admin)
            ->delete(route('suppliers.destroy', $supplier))
            ->assertRedirect(route('suppliers.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('suppliers', ['id' => $supplier->id]);

        // Admin can delete an unlinked supplier
        $unlinked = Supplier::create([
            'supplier_code' => 'SUP-101',
            'name' => 'Unused Supplier',
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->delete(route('suppliers.destroy', $unlinked))
            ->assertRedirect(route('suppliers.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('suppliers', ['id' => $unlinked->id]);
    }

    public function test_customer_crud_validation_and_sales_protection(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $staff = User::factory()->create(['role' => 'staff']);

        $this->actingAs($staff)
            ->post(route('customers.store'), [
                'customer_code' => 'CUST-100',
                'name' => 'Juan Dela Cruz',
                'email' => 'juan@farm.test',
                'phone' => '09181234567',
                'address' => 'Bukidnon',
                'status' => 'active',
            ])
            ->assertRedirect(route('customers.index'));

        $customer = Customer::where('customer_code', 'CUST-100')->firstOrFail();

        $this->actingAs($staff)
            ->post(route('customers.store'), [
                'customer_code' => 'CUST-100',
                'name' => 'Duplicate Customer',
                'status' => 'invalid_status',
            ])
            ->assertSessionHasErrors(['customer_code', 'status']);

        $this->actingAs($staff)
            ->get(route('customers.show', $customer))
            ->assertOk()
            ->assertSee('Juan Dela Cruz');

        $this->actingAs($staff)
            ->put(route('customers.update', $customer), [
                'customer_code' => 'CUST-100',
                'name' => 'Juan D. Cruz',
                'status' => 'active',
            ])
            ->assertRedirect(route('customers.index'));

        $this->assertSame('Juan D. Cruz', $customer->fresh()->name);

        // Staff cannot delete customers
        $this->actingAs($staff)
            ->delete(route('customers.destroy', $customer))
            ->assertForbidden();

        // Customer referenced by a sales record cannot be deleted
        DB::table('sales')->insert([
            'customer_id' => $customer->id,
            'user_id' => $admin->id,
            'invoice_number' => 'INV-LINK-001',
            'sale_date' => now(),
            'subtotal' => 200,
            'discount_amount' => 0,
            'total_amount' => 200,
            'status' => 'draft',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($admin)
            ->delete(route('customers.destroy', $customer))
            ->assertRedirect(route('customers.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('customers', ['id' => $customer->id]);

        // Unlinked customer can be deleted by Admin
        $unlinked = Customer::create([
            'customer_code' => 'CUST-101',
            'name' => 'Walk-in Test',
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->delete(route('customers.destroy', $unlinked))
            ->assertRedirect(route('customers.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('customers', ['id' => $unlinked->id]);
    }

    public function test_product_crud_displays_accurate_batch_derived_stock(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $staff = User::factory()->create(['role' => 'staff']);
        $category = Category::create(['name' => 'Fertilizers', 'status' => 'active']);
        $unit = Unit::create(['name' => 'Bag', 'abbreviation' => 'bag', 'status' => 'active']);

        // Reject negative price and invalid status
        $this->actingAs($staff)
            ->post(route('products.store'), [
                'category_id' => $category->id,
                'unit_id' => $unit->id,
                'sku' => 'FERT-001',
                'name' => 'Organic Fertilizer',
                'selling_price' => -10,
                'reorder_level' => -1,
                'requires_expiration' => 1,
                'status' => 'unknown',
            ])
            ->assertSessionHasErrors(['selling_price', 'reorder_level', 'status']);

        $this->actingAs($staff)
            ->post(route('products.store'), [
                'category_id' => $category->id,
                'unit_id' => $unit->id,
                'sku' => 'FERT-001',
                'name' => 'Organic Fertilizer',
                'selling_price' => 450.50,
                'reorder_level' => 5,
                'requires_expiration' => 1,
                'status' => 'active',
            ])
            ->assertRedirect(route('products.index'));

        $product = Product::where('sku', 'FERT-001')->firstOrFail();

        // Eligible batch (12.500), expired batch (20.000 — excluded), depleted batch (0.000 — excluded)
        ProductBatch::create([
            'product_id' => $product->id,
            'batch_number' => 'B-VALID',
            'expiration_date' => today()->addDays(45),
            'quantity_received' => 15,
            'quantity_remaining' => 12.5,
            'unit_cost' => 300,
            'status' => 'available',
        ]);

        ProductBatch::create([
            'product_id' => $product->id,
            'batch_number' => 'B-EXPIRED',
            'expiration_date' => today()->subDay(),
            'quantity_received' => 20,
            'quantity_remaining' => 20,
            'unit_cost' => 300,
            'status' => 'available',
        ]);

        ProductBatch::create([
            'product_id' => $product->id,
            'batch_number' => 'B-DEPLETED',
            'expiration_date' => today()->addDays(60),
            'quantity_received' => 5,
            'quantity_remaining' => 0,
            'unit_cost' => 300,
            'status' => 'depleted',
        ]);

        $this->assertEquals(12.5, $product->eligibleAvailableStock());

        $this->actingAs($staff)
            ->get(route('products.index'))
            ->assertOk()
            ->assertSee('FERT-001')
            ->assertSee('12.500');

        $this->actingAs($staff)
            ->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('12.500')
            ->assertSee('B-VALID');

        // Product with batches cannot be deleted by Admin; Staff gets 403
        $this->actingAs($staff)
            ->delete(route('products.destroy', $product))
            ->assertForbidden();

        $this->actingAs($admin)
            ->delete(route('products.destroy', $product))
            ->assertRedirect(route('products.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('products', ['id' => $product->id]);
    }

    public function test_purchase_creation_item_calculations_editing_and_cancellation(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $staff = User::factory()->create(['role' => 'staff']);
        $supplier = $this->createSupplier('SUP-P1');
        $productA = $this->createProduct('SKU-A', 'Corn Seeds');
        $productB = $this->createProduct('SKU-B', 'Rice Seeds');

        // Reject discount exceeding subtotal
        $this->actingAs($staff)
            ->post(route('purchases.store'), [
                'supplier_id' => $supplier->id,
                'purchase_date' => today()->toDateString(),
                'discount_amount' => 500,
                'items' => [
                    ['product_id' => $productA->id, 'quantity' => 2, 'unit_cost' => 100],
                ],
            ])
            ->assertSessionHasErrors('discount_amount');

        // Create purchase with two items and valid discount
        $this->actingAs($staff)
            ->post(route('purchases.store'), [
                'supplier_id' => $supplier->id,
                'purchase_date' => today()->toDateString(),
                'discount_amount' => 25.50,
                'notes' => 'Initial seasonal restock',
                'items' => [
                    ['product_id' => $productA->id, 'quantity' => 3, 'unit_cost' => 100.25],
                    ['product_id' => $productB->id, 'quantity' => 2.5, 'unit_cost' => 40],
                ],
            ])
            ->assertRedirect(route('purchases.index'));

        $purchase = Purchase::with('purchaseItems')->firstOrFail();

        // 3 * 100.25 = 300.75; 2.5 * 40 = 100.00; subtotal = 400.75; total = 375.25
        $this->assertSame('draft', $purchase->status);
        $this->assertSame('400.75', $purchase->subtotal);
        $this->assertSame('25.50', $purchase->discount_amount);
        $this->assertSame('375.25', $purchase->total_amount);
        $this->assertCount(2, $purchase->purchaseItems);

        // Update purchase items and promote status from draft to ordered
        $this->actingAs($staff)
            ->put(route('purchases.update', $purchase), [
                'supplier_id' => $supplier->id,
                'purchase_date' => today()->toDateString(),
                'status' => 'ordered',
                'discount_amount' => 10,
                'notes' => 'Confirmed order',
                'items' => [
                    ['product_id' => $productA->id, 'quantity' => 5, 'unit_cost' => 50],
                ],
            ])
            ->assertRedirect(route('purchases.show', $purchase));

        $purchase->refresh();
        $this->assertSame('ordered', $purchase->status);
        $this->assertSame('250.00', $purchase->subtotal);
        $this->assertSame('240.00', $purchase->total_amount);
        $this->assertCount(1, $purchase->purchaseItems);

        // Staff cannot cancel purchases
        $this->actingAs($staff)
            ->delete(route('purchases.destroy', $purchase))
            ->assertForbidden();

        // A purchase with payment records cannot be edited or cancelled
        DB::table('payments')->insert([
            'sale_id' => null,
            'purchase_id' => $purchase->id,
            'user_id' => $admin->id,
            'amount' => 100,
            'payment_method' => 'cash',
            'status' => 'pending',
            'payment_date' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($admin)
            ->get(route('purchases.edit', $purchase))
            ->assertRedirect(route('purchases.show', $purchase))
            ->assertSessionHas('error');

        $this->actingAs($admin)
            ->delete(route('purchases.destroy', $purchase))
            ->assertRedirect(route('purchases.index'))
            ->assertSessionHas('error');

        $this->assertSame('ordered', $purchase->fresh()->status);

        // An unpaid draft purchase can be cancelled by Admin
        $cancellable = Purchase::create([
            'supplier_id' => $supplier->id,
            'user_id' => $admin->id,
            'purchase_number' => 'PUR-CANCEL-001',
            'purchase_date' => today(),
            'subtotal' => 50,
            'discount_amount' => 0,
            'total_amount' => 50,
            'status' => 'draft',
        ]);

        $this->actingAs($admin)
            ->delete(route('purchases.destroy', $cancellable))
            ->assertRedirect(route('purchases.index'))
            ->assertSessionHas('success');

        $this->assertSame('cancelled', $cancellable->fresh()->status);
    }

    public function test_purchase_receiving_creates_a_batch_and_stock_movement_end_to_end(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $product = $this->createProduct('SKU-E2E', 'Hybrid Corn Seed', 5, true);
        $supplier = $this->createSupplier('SUP-001');

        // Before receiving, product has 0 stock and appears in low-stock alerts
        $this->actingAs($user)
            ->get(route('inventory-alerts.index'))
            ->assertOk()
            ->assertSee('SKU-E2E');

        $purchase = Purchase::create([
            'supplier_id' => $supplier->id,
            'user_id' => $user->id,
            'purchase_number' => 'PUR-TEST-001',
            'purchase_date' => today(),
            'subtotal' => 250,
            'discount_amount' => 0,
            'total_amount' => 250,
            'status' => 'ordered',
        ]);

        $item = PurchaseItem::create([
            'purchase_id' => $purchase->id,
            'product_id' => $product->id,
            'quantity' => 10,
            'unit_cost' => 25,
            'subtotal' => 250,
        ]);

        $this->actingAs($user)
            ->get(route('purchases.receive.create', $purchase))
            ->assertOk()
            ->assertSee('PUR-TEST-001');

        $response = $this->actingAs($user)->post(
            route('purchases.receive.store', $purchase),
            [
                'items' => [[
                    'purchase_item_id' => $item->id,
                    'batch_number' => 'BATCH-001',
                    'manufacturing_date' => today()->subDays(30)->toDateString(),
                    'expiration_date' => today()->addDays(60)->toDateString(),
                ]],
            ]
        );

        $response->assertRedirect(route('purchases.show', $purchase));

        $batch = ProductBatch::where('purchase_item_id', $item->id)->firstOrFail();
        $movement = StockMovement::where('purchase_item_id', $item->id)->firstOrFail();

        $this->assertSame('BATCH-001', $batch->batch_number);
        $this->assertSame('10.000', $batch->quantity_received);
        $this->assertSame('10.000', $batch->quantity_remaining);
        $this->assertSame('available', $batch->status);

        $this->assertSame('purchase_in', $movement->movement_type);
        $this->assertSame('10.000', $movement->quantity);
        $this->assertSame('0.000', $movement->previous_stock);
        $this->assertSame('10.000', $movement->new_stock);
        $this->assertSame($batch->id, $movement->product_batch_id);
        $this->assertNull($movement->sale_item_batch_id);

        $purchase->refresh();
        $this->assertSame('received', $purchase->status);
        $this->assertNotNull($purchase->received_at);

        // Batch-derived product stock updated and product cleared from low-stock alert
        $this->assertEquals(10.0, $product->eligibleAvailableStock());

        $this->actingAs($user)
            ->get(route('inventory-alerts.index', ['days' => '30']))
            ->assertOk()
            ->assertDontSee('SKU-E2E');

        // Batch details and stock movement details render cleanly with source purchase
        $this->actingAs($user)
            ->get(route('product-batches.show', $batch))
            ->assertOk()
            ->assertSee('BATCH-001')
            ->assertSee('PUR-TEST-001');

        $this->actingAs($user)
            ->get(route('stock-movements.show', $movement))
            ->assertOk()
            ->assertSee('Purchase In')
            ->assertSee('PUR-TEST-001');

        // Duplicate receiving attempt is blocked and never doubles stock
        $this->actingAs($user)
            ->post(route('purchases.receive.store', $purchase), [
                'items' => [[
                    'purchase_item_id' => $item->id,
                    'batch_number' => 'BATCH-001-DUP',
                    'expiration_date' => today()->addDays(60)->toDateString(),
                ]],
            ])
            ->assertSessionHasErrors('purchase');

        $this->assertSame(1, ProductBatch::where('product_id', $product->id)->count());
        $this->assertSame(1, StockMovement::where('product_id', $product->id)->count());
    }

    public function test_purchase_receiving_enforces_complete_receiving_and_date_validation(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $supplier = $this->createSupplier('SUP-RCV');
        $expiringProduct = $this->createProduct('SKU-EXP', 'Liquid Pesticide', 2, true);
        $nonExpiringProduct = $this->createProduct('SKU-TOOL', 'Hand Trowel', 2, false);

        // Draft purchase cannot be received
        $draftPurchase = Purchase::create([
            'supplier_id' => $supplier->id,
            'user_id' => $user->id,
            'purchase_number' => 'PUR-DRAFT-01',
            'purchase_date' => today(),
            'subtotal' => 100,
            'discount_amount' => 0,
            'total_amount' => 100,
            'status' => 'draft',
        ]);
        $draftItem = PurchaseItem::create([
            'purchase_id' => $draftPurchase->id,
            'product_id' => $nonExpiringProduct->id,
            'quantity' => 5,
            'unit_cost' => 20,
            'subtotal' => 100,
        ]);

        $this->actingAs($user)
            ->post(route('purchases.receive.store', $draftPurchase), [
                'items' => [[
                    'purchase_item_id' => $draftItem->id,
                    'batch_number' => 'DRAFT-B1',
                ]],
            ])
            ->assertSessionHasErrors('purchase');

        // Ordered purchase with 2 items
        $purchase = Purchase::create([
            'supplier_id' => $supplier->id,
            'user_id' => $user->id,
            'purchase_number' => 'PUR-ORD-02',
            'purchase_date' => today(),
            'subtotal' => 300,
            'discount_amount' => 0,
            'total_amount' => 300,
            'status' => 'ordered',
        ]);

        $item1 = PurchaseItem::create([
            'purchase_id' => $purchase->id,
            'product_id' => $expiringProduct->id,
            'quantity' => 4,
            'unit_cost' => 50,
            'subtotal' => 200,
        ]);
        $item2 = PurchaseItem::create([
            'purchase_id' => $purchase->id,
            'product_id' => $nonExpiringProduct->id,
            'quantity' => 5,
            'unit_cost' => 20,
            'subtotal' => 100,
        ]);

        // Partial receiving (only 1 of 2 items) is rejected
        $this->actingAs($user)
            ->post(route('purchases.receive.store', $purchase), [
                'items' => [[
                    'purchase_item_id' => $item1->id,
                    'batch_number' => 'PEST-01',
                    'expiration_date' => today()->addDays(90)->toDateString(),
                ]],
            ])
            ->assertSessionHasErrors('items');

        $this->assertSame('ordered', $purchase->fresh()->status);
        $this->assertSame(0, ProductBatch::count());

        // Missing expiration date for requires_expiration product is rejected and rolls back all items
        $this->actingAs($user)
            ->post(route('purchases.receive.store', $purchase), [
                'items' => [
                    [
                        'purchase_item_id' => $item2->id,
                        'batch_number' => 'TOOL-01',
                    ],
                    [
                        'purchase_item_id' => $item1->id,
                        'batch_number' => 'PEST-01',
                        'expiration_date' => null,
                    ],
                ],
            ])
            ->assertSessionHasErrors('items');

        $this->assertSame(0, ProductBatch::count());
        $this->assertSame(0, StockMovement::count());

        // Expiration date before manufacturing date is rejected
        $this->actingAs($user)
            ->post(route('purchases.receive.store', $purchase), [
                'items' => [
                    [
                        'purchase_item_id' => $item1->id,
                        'batch_number' => 'PEST-01',
                        'manufacturing_date' => today()->toDateString(),
                        'expiration_date' => today()->subDays(5)->toDateString(),
                    ],
                    [
                        'purchase_item_id' => $item2->id,
                        'batch_number' => 'TOOL-01',
                    ],
                ],
            ])
            ->assertSessionHasErrors('items');

        // Valid expiration date with omitted manufacturing_date succeeds cleanly
        $this->actingAs($user)
            ->post(route('purchases.receive.store', $purchase), [
                'items' => [
                    [
                        'purchase_item_id' => $item1->id,
                        'batch_number' => 'PEST-01',
                        'manufacturing_date' => null,
                        'expiration_date' => today()->addDays(90)->toDateString(),
                    ],
                    [
                        'purchase_item_id' => $item2->id,
                        'batch_number' => 'TOOL-01',
                        'manufacturing_date' => null,
                        'expiration_date' => null,
                    ],
                ],
            ])
            ->assertRedirect(route('purchases.show', $purchase));

        $this->assertSame('received', $purchase->fresh()->status);
        $this->assertSame(2, ProductBatch::count());
        $this->assertSame(2, StockMovement::count());
    }

    public function test_product_batches_and_stock_movements_filters(): void
    {
        $user = User::factory()->create(['role' => 'staff']);
        $product = $this->createProduct('SKU-FLT', 'Urea Fertilizer');

        $batch = ProductBatch::create([
            'product_id' => $product->id,
            'batch_number' => 'UREA-BATCH-77',
            'expiration_date' => today()->addDays(20),
            'quantity_received' => 15,
            'quantity_remaining' => 15,
            'unit_cost' => 100,
            'status' => 'available',
        ]);

        StockMovement::create([
            'product_id' => $product->id,
            'product_batch_id' => $batch->id,
            'user_id' => $user->id,
            'purchase_item_id' => null,
            'sale_item_batch_id' => null,
            'movement_type' => 'opening_stock',
            'quantity' => 15,
            'previous_stock' => 0,
            'new_stock' => 15,
            'reason' => 'Initial warehouse count',
            'movement_date' => now(),
        ]);

        // Filter with expiration_to alone (no expiration_from) succeeds
        $this->actingAs($user)
            ->get(route('product-batches.index', [
                'search' => 'UREA-BATCH-77',
                'status' => 'available',
                'expiration_to' => today()->addDays(30)->toDateString(),
            ]))
            ->assertOk()
            ->assertSee('UREA-BATCH-77');

        // Filter stock movements with date_to alone (no date_from) succeeds
        $this->actingAs($user)
            ->get(route('stock-movements.index', [
                'product_id' => $product->id,
                'movement_type' => 'opening_stock',
                'date_to' => today()->toDateString(),
            ]))
            ->assertOk()
            ->assertSee('UREA-BATCH-77')
            ->assertSee('Opening Stock');
    }

    public function test_inventory_alert_expiration_filter_and_low_stock_rules(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $product = $this->createProduct('SKU-ALRT', 'Bio Fungicide', 10, true);

        // Expiring in 8 days (5 units — still below reorder level of 10)
        ProductBatch::create([
            'product_id' => $product->id,
            'batch_number' => 'FILTER-TEST-BATCH',
            'expiration_date' => today()->addDays(8),
            'quantity_received' => 5,
            'quantity_remaining' => 5,
            'unit_cost' => 10,
            'status' => 'available',
        ]);

        // Already expired batch (50 units — must NOT prevent low-stock alert, must appear in expired table)
        ProductBatch::create([
            'product_id' => $product->id,
            'batch_number' => 'EXPIRED-ALERT-BATCH',
            'expiration_date' => today()->subDays(2),
            'quantity_received' => 50,
            'quantity_remaining' => 50,
            'unit_cost' => 10,
            'status' => 'available',
        ]);

        $this->actingAs($user)
            ->get(route('inventory-alerts.index', ['days' => '7']))
            ->assertOk()
            ->assertSee('within 7 days')
            ->assertSee('SKU-ALRT')
            ->assertSee('5.000')
            ->assertSee('EXPIRED-ALERT-BATCH')
            ->assertDontSee('FILTER-TEST-BATCH');

        $this->actingAs($user)
            ->get(route('inventory-alerts.index', ['days' => '15']))
            ->assertOk()
            ->assertSee('within 15 days')
            ->assertSee('FILTER-TEST-BATCH')
            ->assertSee('EXPIRED-ALERT-BATCH');
    }

    private function createSupplier(string $code): Supplier
    {
        return Supplier::create([
            'supplier_code' => $code,
            'name' => 'Supplier ' . $code,
            'status' => 'active',
        ]);
    }

    private function createProduct(
        string $sku = 'SKU-DEFAULT',
        string $name = 'Test Product',
        float $reorderLevel = 2,
        bool $requiresExpiration = true
    ): Product {
        $category = Category::firstOrCreate(
            ['name' => 'Test Category'],
            ['status' => 'active']
        );

        $unit = Unit::firstOrCreate(
            ['abbreviation' => 'kg'],
            ['name' => 'Kilogram', 'status' => 'active']
        );

        return Product::create([
            'category_id' => $category->id,
            'unit_id' => $unit->id,
            'sku' => $sku,
            'name' => $name,
            'selling_price' => 10,
            'reorder_level' => $reorderLevel,
            'requires_expiration' => $requiresExpiration,
            'status' => 'active',
        ]);
    }
}
