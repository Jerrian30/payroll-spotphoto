
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_purchases', function (Blueprint $table) {
            $table->id();

            $table->foreignId('business_unit_id')
                ->constrained('business_units')
                ->restrictOnDelete();

            $table->foreignId('supplier_id')
                ->constrained('suppliers')
                ->restrictOnDelete();

            $table->string('purchase_code')->unique();
            $table->string('invoice_number')->nullable();
            $table->date('purchase_date');

            $table->decimal('total_amount', 15, 2)->default(0);

            $table->string('status')->default('draft');

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['business_unit_id', 'purchase_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_purchases');
    }
};
