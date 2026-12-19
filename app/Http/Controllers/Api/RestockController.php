<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreRestockRequest;
use App\Models\InventoryItem;
use App\Models\InventoryMovement;
use App\Models\Restock;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RestockController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = min((int) $request->query('per_page', 15), 100);

        $restocks = Restock::with(['supplier:id,name', 'receiver:id,name'])
            ->withCount('items')
            ->latest('received_at')
            ->paginate($perPage);

        return response()->json(['restocks' => $restocks], 200);
    }

    public function store(StoreRestockRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $restock = DB::transaction(function () use ($request, $validated) {
            $receivedAt = $validated['received_at'] ?? now();
            $reference = $validated['purchase_reference']
                ?? $this->generatePurchaseReference();

            $restock = Restock::create([
                'supplier_id' => $validated['supplier_id'],
                'purchase_reference' => $reference,
                'received_by' => $request->user()->id,
                'received_at' => $receivedAt,
                'total_cost' => 0,
                'notes' => $validated['notes'] ?? null,
            ]);

            $totalCost = 0;

            foreach ($validated['items'] as $line) {
                $item = InventoryItem::whereKey($line['inventory_item_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $before = (float) $item->current_stock;
                $added = (float) $line['quantity_added'];
                $unitCost = (float) $line['unit_cost'];
                $subtotal = round($added * $unitCost, 2);
                $after = $before + $added;

                $restock->items()->create([
                    'inventory_item_id' => $item->id,
                    'previous_stock' => $before,
                    'quantity_added' => $added,
                    'unit_cost' => $unitCost,
                    'subtotal' => $subtotal,
                ]);

                $item->update([
                    'current_stock' => $after,
                    'unit_cost' => $unitCost,
                    'last_restocked_at' => $receivedAt,
                ]);

                InventoryMovement::create([
                    'inventory_item_id' => $item->id,
                    'user_id' => $request->user()->id,
                    'type' => 'restock',
                    'quantity_change' => $added,
                    'stock_before' => $before,
                    'stock_after' => $after,
                    'reference' => $reference,
                    'notes' => $validated['notes'] ?? null,
                ]);

                $totalCost += $subtotal;
            }

            $restock->update(['total_cost' => round($totalCost, 2)]);

            return $restock->load([
                'supplier:id,name',
                'receiver:id,name',
                'items.inventoryItem:id,name,sku,unit',
            ]);
        });

        return response()->json([
            'message' => 'Inventory restocked successfully.',
            'restock' => $restock,
        ], 201);
    }

    public function show(Restock $restock): JsonResponse
    {
        $restock->load([
            'supplier:id,name,contact_name,phone',
            'receiver:id,name',
            'items.inventoryItem:id,name,sku,unit',
        ]);

        return response()->json(['restock' => $restock], 200);
    }

    private function generatePurchaseReference(): string
    {
        $year = now()->format('Y');
        $nextNumber = Restock::whereYear('created_at', $year)->count() + 1;

        return sprintf('PO-%s-%03d', $year, $nextNumber);
    }
}