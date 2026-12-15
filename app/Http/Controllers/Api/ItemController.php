<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $items = Item::with('category')
            ->when($request->boolean('low_stock'), function ($query) {
                $query->whereColumn('stock', '<=', 'reorder_point');
            })
            ->orderBy('stock')
            ->orderBy('item_code')
            ->get();

        $data = $items->map(function (Item $item) {
            return [
                'id' => $item->id,
                'item_code' => $item->item_code,
                'name' => $item->name,
                'category' => $item->category->name,
                'stock' => $item->stock,
                'reorder_point' => $item->reorder_point,
                'is_low_stock' => $item->isLowStock(),
            ];
        });

        return response()->json(['data' => $data], 200, [], JSON_UNESCAPED_UNICODE);
    }
}
