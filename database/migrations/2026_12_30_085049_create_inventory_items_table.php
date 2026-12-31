
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('business_unit_id')
                ->constrained('business_units')
                ->cascadeOnDelete();

            $table->foreignId('inventory_category_id')
                ->constrained('inventory_categories')
                ->restrictOnDelete();

            $table->string('item_code');
            $table->string('name');
            $table->string('unit', 30);

            $table->decimal('current_stock', 15, 3)->default(0);
            $table->decimal('minimum_stock', 15, 3)->default(0);
            $table->decimal('safety_stock', 15, 3)->default(0);

            $table->decimal('last_purchase_price', 15, 2)->default(0);

            $table->boolean('is_active')->default(true);
            $table->text('description')->nullable();

            $table->timestamps();

            $table->unique(['business_unit_id', 'item_code']);
            $table->index(['business_unit_id', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_items');
    }
};
