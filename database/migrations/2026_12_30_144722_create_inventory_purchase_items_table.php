
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inventory_purchase_items', function (Blueprint $table) {
            $table->unique(
                ['inventory_purchase_id', 'inventory_item_id'],
                'purchase_item_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('inventory_purchase_items', function (Blueprint $table) {
            $table->dropUnique('purchase_item_unique');
        });
    }
};
