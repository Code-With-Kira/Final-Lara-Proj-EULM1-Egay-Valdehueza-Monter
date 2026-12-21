
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('sale_id')
                ->nullable()
                ->constrained('sales')
                ->restrictOnDelete();

            $table->foreignId('purchase_id')
                ->nullable()
                ->constrained('purchases')
                ->restrictOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->decimal('amount', 15, 2);

            $table->string('payment_method', 30);

            $table->string('reference_number', 100)->nullable();

            $table->string('status', 20)->default('pending');

            $table->timestampTz('payment_date');

            $table->text('notes')->nullable();

            $table->timestampsTz();

            $table->index('sale_id');
            $table->index('purchase_id');
            $table->index('user_id');
            $table->index('payment_method');
            $table->index('status');
            $table->index('payment_date');
        });

        DB::statement("
            ALTER TABLE payments
            ADD CONSTRAINT payments_amount_check
            CHECK (amount > 0)
        ");

        DB::statement("
            ALTER TABLE payments
            ADD CONSTRAINT payments_transaction_check
            CHECK (
                (
                    sale_id IS NOT NULL
                    AND purchase_id IS NULL
                )
                OR
                (
                    sale_id IS NULL
                    AND purchase_id IS NOT NULL
                )
            )
        ");

        DB::statement("
            ALTER TABLE payments
            ADD CONSTRAINT payments_method_check
            CHECK (
                payment_method IN (
                    'cash',
                    'gcash',
                    'maya',
                    'bank_transfer',
                    'card',
                    'other'
                )
            )
        ");

        DB::statement("
            ALTER TABLE payments
            ADD CONSTRAINT payments_status_check
            CHECK (
                status IN (
                    'pending',
                    'confirmed',
                    'cancelled'
                )
            )
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
