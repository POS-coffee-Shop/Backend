<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RestockItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'restock_id',
        'inventory_item_id',
        'previous_stock',
        'quantity_added',
        'unit_cost',
        'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'previous_stock' => 'decimal:2',
            'quantity_added' => 'decimal:2',
            'unit_cost' => 'decimal:2',
            'subtotal' => 'decimal:2',
        ];
    }

    public function restock()
    {
        return $this->belongsTo(Restock::class);
    }

    public function inventoryItem()
    {
        return $this->belongsTo(InventoryItem::class);
    }
}