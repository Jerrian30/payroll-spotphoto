<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('inventory_item_id')
                ->constrained('inventory_items')
                ->restrictOnDelete();

            $table->foreignId('supplier_id')
                ->nullable()
                ->constrained('suppliers')
                ->nullOnDelete();

            $table->string('transaction_code')->unique();

            $table->enum('type', ['in', 'out']);

            $table->decimal('quantity', 15, 3);

            $table->decimal('unit_price', 15, 2)->default(0);

            $table->decimal('total_price', 15, 2)->default(0);

            $table->date('transaction_date');

            $table->string('description')->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['inventory_item_id', 'transaction_date']);
            $table->index(['type', 'transaction_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_transactions');
    }
};
