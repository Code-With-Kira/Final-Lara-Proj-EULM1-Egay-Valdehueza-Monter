
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('purchase_id')
                ->constrained('purchases')
                ->restrictOnDelete();

            $table->foreignId('product_id')
                ->constrained('products')
                ->restrictOnDelete();

            $table->decimal('quantity', 15, 3);
            $table->decimal('unit_cost', 15, 4);
            $table->decimal('subtotal', 15, 2);

            $table->timestampsTz();

            $table->index('purchase_id');
            $table->index('product_id');
        });

        DB::statement("
            ALTER TABLE purchase_items
            ADD CONSTRAINT purchase_items_quantity_check
            CHECK (quantity > 0)
        ");

        DB::statement("
            ALTER TABLE purchase_items
            ADD CONSTRAINT purchase_items_unit_cost_check
            CHECK (unit_cost >= 0)
        ");

        DB::statement("
            ALTER TABLE purchase_items
            ADD CONSTRAINT purchase_items_subtotal_check
            CHECK (subtotal >= 0)
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_items');
    }
};
