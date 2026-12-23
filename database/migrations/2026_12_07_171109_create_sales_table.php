
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();

            $table->foreignId('customer_id')
                ->nullable()
                ->constrained('customers')
                ->restrictOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('invoice_number', 50)->unique();

            $table->timestampTz('sale_date');

            $table->decimal('subtotal', 15, 2);
            $table->decimal('discount_amount', 15, 2)->default(0);
            $table->decimal('total_amount', 15, 2);

            $table->string('status', 20)->default('draft');

            $table->text('notes')->nullable();

            $table->timestampsTz();

            $table->index('sale_date');
            $table->index('status');
            $table->index('customer_id');
        });

        DB::statement("
            ALTER TABLE sales
            ADD CONSTRAINT sales_subtotal_check
            CHECK (subtotal >= 0)
        ");

        DB::statement("
            ALTER TABLE sales
            ADD CONSTRAINT sales_discount_check
            CHECK (
                discount_amount >= 0
                AND discount_amount <= subtotal
            )
        ");

        DB::statement("
            ALTER TABLE sales
            ADD CONSTRAINT sales_total_check
            CHECK (
                total_amount >= 0
                AND total_amount = subtotal - discount_amount
            )
        ");

        DB::statement("
            ALTER TABLE sales
            ADD CONSTRAINT sales_status_check
            CHECK (status IN ('draft', 'completed', 'cancelled'))
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
