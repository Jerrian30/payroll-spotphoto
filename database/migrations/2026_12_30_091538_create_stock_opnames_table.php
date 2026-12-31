
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_opnames', function (Blueprint $table) {
            $table->id();

            $table->foreignId('business_unit_id')
                ->constrained('business_units')
                ->cascadeOnDelete();

            $table->date('opname_date');

            $table->string('opname_code')->unique();

            $table->string('status')->default('draft');

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->unique([
                'business_unit_id',
                'opname_date'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_opnames');
    }
};
