
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();

            $table->foreignId('unit_id')
                ->constrained('units')
                ->restrictOnDelete();

            $table->string('sku')->unique();

            $table->string('name');
            $table->text('description')->nullable();

            $table->decimal('selling_price', 15, 2);
            $table->decimal('reorder_level', 15, 3)->default(0);

            $table->boolean('requires_expiration')->default(false);

            $table->string('status', 20)->default('active');

            $table->timestampsTz();

            $table->index('name');
            $table->index('status');
        });
        DB::statement("
    ALTER TABLE products
    ADD CONSTRAINT products_selling_price_check
    CHECK (selling_price >= 0)
");

        DB::statement("
    ALTER TABLE products
    ADD CONSTRAINT products_reorder_level_check
    CHECK (reorder_level >= 0)
");
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
