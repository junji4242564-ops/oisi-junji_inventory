<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreItemRequest;
use App\Models\Category;
use App\Models\Item;
use App\Models\Supplier;
use App\Http\Requests\UpdateItemRequest;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::with(['category', 'supplier'])
            ->orderBy('item_code')
            ->paginate(10);

        return view('items.index', compact('items'));
    }

    public function create()
    {
        $categories = Category::orderBy('id')->get();
        $suppliers = Supplier::orderBy('id')->get();

        return view('items.create', compact('categories', 'suppliers'));
    }

    public function store(StoreItemRequest $request)
    {
        Item::create($request->validated());

        return redirect()->route('items.index')->with('success', '商品を登録しました');
    }

    public function show(Item $item)
    {
        $item->load(['category', 'supplier']);

        $movements = $item->stockMovements()
            ->with('user')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->take(10)
            ->get();

        return view('items.show', compact('item', 'movements'));
    }

    public function edit(Item $item)
    {
        //
    }

    public function update(Item $item)
    {
        //
    }

    public function destroy(Item $item)
    {
        if ($item->stockMovements()->exists()) {
            return redirect()->route('items.index')
                ->with('error', '入出庫履歴があるため削除できません');
        }

        if ($item->image_path) {
            Storage::disk('public')->delete($item->image_path);
        }

        $item->delete();

        return redirect()->route('items.index')->with('success', '商品を削除しました');
    }
}