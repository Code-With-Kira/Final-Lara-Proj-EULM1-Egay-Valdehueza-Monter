
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();

            $table->foreignId('supplier_id')
                ->constrained('suppliers')
                ->restrictOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('purchase_number', 50)->unique();

            $table->date('purchase_date');

            $table->decimal('subtotal', 15, 2);
            $table->decimal('discount_amount', 15, 2)->default(0);
            $table->decimal('total_amount', 15, 2);

            $table->string('status', 20)->default('draft');

            $table->text('notes')->nullable();

            $table->timestampTz('received_at')->nullable();

            $table->timestampsTz();

            $table->index('purchase_date');
            $table->index('status');
            $table->index('supplier_id');
        });

        DB::statement("
            ALTER TABLE purchases
            ADD CONSTRAINT purchases_subtotal_check
            CHECK (subtotal >= 0)
        ");

        DB::statement("
            ALTER TABLE purchases
            ADD CONSTRAINT purchases_discount_check
            CHECK (
                discount_amount >= 0
                AND discount_amount <= subtotal
            )
        ");

        DB::statement("
            ALTER TABLE purchases
            ADD CONSTRAINT purchases_total_check
            CHECK (
                total_amount >= 0
                AND total_amount = subtotal - discount_amount
            )
        ");

        DB::statement("
            ALTER TABLE purchases
            ADD CONSTRAINT purchases_status_check
            CHECK (status IN ('draft', 'ordered', 'received', 'cancelled'))
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('purchases');
    }
};
