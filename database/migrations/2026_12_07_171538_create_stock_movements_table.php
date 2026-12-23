
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')
                ->constrained('products')
                ->restrictOnDelete();

            $table->foreignId('product_batch_id')
                ->constrained('product_batches')
                ->restrictOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('purchase_item_id')
                ->nullable()
                ->constrained('purchase_items')
                ->restrictOnDelete();

            $table->foreignId('sale_item_batch_id')
                ->nullable()
                ->constrained('sale_item_batches')
                ->restrictOnDelete();

            $table->string('movement_type', 30);

            $table->decimal('quantity', 15, 3);
            $table->decimal('previous_stock', 15, 3);
            $table->decimal('new_stock', 15, 3);

            $table->text('reason')->nullable();

            $table->timestampTz('movement_date');

            $table->timestampsTz();

            $table->index('product_id');
            $table->index('product_batch_id');
            $table->index('user_id');
            $table->index('movement_type');
            $table->index('movement_date');
        });

        DB::statement("
            ALTER TABLE stock_movements
            ADD CONSTRAINT stock_movements_quantity_check
            CHECK (quantity > 0)
        ");

        DB::statement("
            ALTER TABLE stock_movements
            ADD CONSTRAINT stock_movements_stock_check
            CHECK (
                previous_stock >= 0
                AND new_stock >= 0
            )
        ");

        DB::statement("
            ALTER TABLE stock_movements
            ADD CONSTRAINT stock_movements_type_check
            CHECK (
                movement_type IN (
                    'purchase_in',
                    'sale_out',
                    'adjustment_in',
                    'adjustment_out',
                    'opening_stock',
                    'return_in',
                    'write_off'
                )
            )
        ");

        DB::statement("
            ALTER TABLE stock_movements
            ADD CONSTRAINT stock_movements_source_check
            CHECK (
                (
                    movement_type = 'purchase_in'
                    AND purchase_item_id IS NOT NULL
                    AND sale_item_batch_id IS NULL
                )
                OR
                (
                    movement_type = 'sale_out'
                    AND sale_item_batch_id IS NOT NULL
                    AND purchase_item_id IS NULL
                )
                OR
                (
                    movement_type IN (
                        'adjustment_in',
                        'adjustment_out',
                        'opening_stock',
                        'return_in',
                        'write_off'
                    )
                    AND purchase_item_id IS NULL
                    AND sale_item_batch_id IS NULL
                )
            )
        ");

        DB::statement("
            ALTER TABLE stock_movements
            ADD CONSTRAINT stock_movements_balance_check
            CHECK (
                (
                    movement_type IN (
                        'purchase_in',
                        'adjustment_in',
                        'opening_stock',
                        'return_in'
                    )
                    AND new_stock = previous_stock + quantity
                )
                OR
                (
                    movement_type IN (
                        'sale_out',
                        'adjustment_out',
                        'write_off'
                    )
                    AND new_stock = previous_stock - quantity
                )
            )
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
