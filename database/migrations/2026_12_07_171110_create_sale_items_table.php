
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sale_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('sale_id')
                ->constrained('sales')
                ->restrictOnDelete();

            $table->foreignId('product_id')
                ->constrained('products')
                ->restrictOnDelete();

            $table->decimal('quantity', 15, 3);
            $table->decimal('unit_price', 15, 4);
            $table->decimal('subtotal', 15, 2);

            $table->timestampsTz();

            $table->index('sale_id');
            $table->index('product_id');
        });

        DB::statement("
            ALTER TABLE sale_items
            ADD CONSTRAINT sale_items_quantity_check
            CHECK (quantity > 0)
        ");

        DB::statement("
            ALTER TABLE sale_items
            ADD CONSTRAINT sale_items_unit_price_check
            CHECK (unit_price >= 0)
        ");

        DB::statement("
            ALTER TABLE sale_items
            ADD CONSTRAINT sale_items_subtotal_check
            CHECK (subtotal >= 0)
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('sale_items');
    }
};
