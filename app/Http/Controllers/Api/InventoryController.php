<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\AdjustInventoryRequest;
use App\Http\Requests\Api\StoreInventoryItemRequest;
use App\Models\InventoryItem;
use App\Models\InventoryMovement;
use App\Models\Restock;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        // Summary KPIs for the top 4 cards
        $allItems = InventoryItem::all();
        $lowStockItems = $allItems->filter(fn ($item) => (float) $item->current_stock <= (float) $item->reorder_level);

        $lastRestock = Restock::latest('received_at')->first();
        $restockedThisWeek = Restock::where('received_at', '>=', now()->startOfWeek())->count();

        $summary = [
            'total_items' => $allItems->count(),
            'ingredients_count' => $allItems->where('item_type', 'ingredient')->count(),
            'supplies_count' => $allItems->where('item_type', 'supply')->count(),
            'low_stock_alerts' => $lowStockItems->count(),
            'low_stock_names' => $lowStockItems->pluck('name')->values(),
            'inventory_value' => round(
                $allItems->sum(fn ($item) => (float) $item->current_stock * (float) $item->unit_cost),
                2
            ),
            'restocked_this_week' => $restockedThisWeek,
            'last_delivery_at' => $lastRestock?->received_at?->toISOString(),
        ];

        // Filtered stock overview table
        $query = InventoryItem::query();

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($itemType = $request->query('item_type')) {
            $query->where('item_type', $itemType);
        }

        if ($stockLevel = $request->query('stock_level')) {
            if ($stockLevel === 'low_stock') {
                $query->whereColumn('current_stock', '<=', 'reorder_level')
                      ->where('current_stock', '>', 0);
            } elseif ($stockLevel === 'in_stock') {
                $query->whereColumn('current_stock', '>', 'reorder_level');
            } elseif ($stockLevel === 'out_of_stock') {
                $query->where('current_stock', '<=', 0);
            }
        }

        $perPage = min((int) $request->query('per_page', 15), 100);
        $items = $query->orderByRaw('current_stock <= reorder_level DESC')
                       ->orderBy('name')
                       ->paginate($perPage);

        return response()->json([
            'summary' => $summary,
            'items' => $items,
        ], 200);
    }

    public function store(StoreInventoryItemRequest $request): JsonResponse
    {
        $item = InventoryItem::create($request->validated());

        return response()->json([
            'message' => 'Inventory item created successfully.',
            'item' => $item,
        ], 201);
    }

    public function adjust(AdjustInventoryRequest $request, InventoryItem $inventoryItem): JsonResponse
    {
        $validated = $request->validated();

        $updatedItem = DB::transaction(function () use ($request, $inventoryItem, $validated) {
            $item = InventoryItem::whereKey($inventoryItem->id)->lockForUpdate()->firstOrFail();

            $before = (float) $item->current_stock;
            $qty = (float) $validated['quantity'];

            $after = match ($validated['mode']) {
                'add' => $before + $qty,
                'subtract' => max(0, $before - $qty),
                'set' => $qty,
            };

            $change = $after - $before;

            $item->update(['current_stock' => $after]);

            InventoryMovement::create([
                'inventory_item_id' => $item->id,
                'user_id' => $request->user()->id,
                'type' => $validated['type'] ?? 'adjustment',
                'quantity_change' => $change,
                'stock_before' => $before,
                'stock_after' => $after,
                'reference' => 'MANUAL-ADJ',
                'notes' => $validated['notes'] ?? null,
            ]);

            return $item->fresh();
        });

        return response()->json([
            'message' => 'Stock adjusted successfully.',
            'item' => $updatedItem,
        ], 200);
    }

    public function history(Request $request): JsonResponse
    {
        $query = InventoryMovement::with(['inventoryItem:id,name,sku,unit', 'user:id,name']);

        if ($itemId = $request->query('inventory_item_id')) {
            $query->where('inventory_item_id', $itemId);
        }

        if ($type = $request->query('type')) {
            $query->where('type', $type);
        }

        $perPage = min((int) $request->query('per_page', 20), 100);
        $movements = $query->latest()->paginate($perPage);

        return response()->json(['history' => $movements], 200);
    }
}