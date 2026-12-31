<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


class InventoryItem extends Model
{
    protected $fillable = [
        'business_unit_id',
        'inventory_category_id',
        'item_code',
        'name',
        'unit',
        'current_stock',
        'minimum_stock',
        'safety_stock',
        'last_purchase_price',
        'is_active',
        'description',
    ];

    protected $casts = [
        'current_stock' => 'decimal:3',
        'minimum_stock' => 'decimal:3',
        'safety_stock' => 'decimal:3',
        'last_purchase_price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function businessUnit(): BelongsTo
    {
        return $this->belongsTo(BusinessUnit::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(InventoryCategory::class, 'inventory_category_id');
    }

            public function transactions(): HasMany
        {
            return $this->hasMany(
                InventoryTransaction::class,
                'inventory_item_id'
            );
        }

        public function stockOpnameItems(): HasMany
    {
        return $this->hasMany(StockOpnameItem::class);
    }
}
