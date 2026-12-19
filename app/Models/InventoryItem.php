<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'sku',
        'item_type',
        'unit',
        'current_stock',
        'reorder_level',
        'unit_cost',
        'last_restocked_at',
    ];

    protected $appends = ['stock_status'];

    protected function casts(): array
    {
        return [
            'current_stock' => 'decimal:2',
            'reorder_level' => 'decimal:2',
            'unit_cost' => 'decimal:2',
            'last_restocked_at' => 'datetime',
        ];
    }

    public function getStockStatusAttribute(): string
    {
        if ((float) $this->current_stock <= 0) {
            return 'out_of_stock';
        }

        if ((float) $this->current_stock <= (float) $this->reorder_level) {
            return 'low_stock';
        }

        return 'in_stock';
    }

    public function movements()
    {
        return $this->hasMany(InventoryMovement::class);
    }

    public function restockItems()
    {
        return $this->hasMany(RestockItem::class);
    }
}