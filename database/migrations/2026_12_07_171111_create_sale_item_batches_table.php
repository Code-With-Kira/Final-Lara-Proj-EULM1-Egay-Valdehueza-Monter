
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sale_item_batches', function (Blueprint $table) {
            $table->id();

            $table->foreignId('sale_item_id')
                ->constrained('sale_items')
                ->restrictOnDelete();

            $table->foreignId('product_batch_id')
                ->constrained('product_batches')
                ->restrictOnDelete();

            $table->decimal('quantity', 15, 3);

            $table->timestampsTz();

            $table->unique(
                ['sale_item_id', 'product_batch_id'],
                'sale_item_batches_item_batch_unique'
            );

            $table->index('product_batch_id');
        });

        DB::statement("
            ALTER TABLE sale_item_batches
            ADD CONSTRAINT sale_item_batches_quantity_check
            CHECK (quantity > 0)
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('sale_item_batches');
    }
};
