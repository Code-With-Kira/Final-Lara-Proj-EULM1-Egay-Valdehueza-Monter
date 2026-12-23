
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_batches', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')
                ->constrained('products')
                ->restrictOnDelete();

            $table->foreignId('purchase_item_id')
                ->nullable()
                ->constrained('purchase_items')
                ->restrictOnDelete();

            $table->string('batch_number', 100);

            $table->date('manufacturing_date')->nullable();
            $table->date('expiration_date')->nullable();

            $table->decimal('quantity_received', 15, 3);
            $table->decimal('quantity_remaining', 15, 3);

            $table->decimal('unit_cost', 15, 4);

            $table->string('status', 20)->default('available');

            $table->timestampsTz();

            $table->unique(
                ['product_id', 'batch_number'],
                'product_batches_product_batch_unique'
            );

            $table->index('expiration_date');
            $table->index('status');
            $table->index('product_id');
        });

        DB::statement("
            ALTER TABLE product_batches
            ADD CONSTRAINT product_batches_received_check
            CHECK (quantity_received > 0)
        ");

        DB::statement("
            ALTER TABLE product_batches
            ADD CONSTRAINT product_batches_remaining_check
            CHECK (
                quantity_remaining >= 0
                AND quantity_remaining <= quantity_received
            )
        ");

        DB::statement("
            ALTER TABLE product_batches
            ADD CONSTRAINT product_batches_unit_cost_check
            CHECK (unit_cost >= 0)
        ");

        DB::statement("
            ALTER TABLE product_batches
            ADD CONSTRAINT product_batches_status_check
            CHECK (
                status IN (
                    'available',
                    'depleted',
                    'expired',
                    'quarantined',
                    'written_off'
                )
            )
        ");

        DB::statement("
            ALTER TABLE product_batches
            ADD CONSTRAINT product_batches_date_check
            CHECK (
                expiration_date IS NULL
                OR manufacturing_date IS NULL
                OR expiration_date >= manufacturing_date
            )
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('product_batches');
    }
};
