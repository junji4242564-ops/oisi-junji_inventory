<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Models\Category;
use App\Models\Item;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->input('keyword');
        $categoryId = $request->input('category_id');
        $supplierId = $request->input('supplier_id');
        $lowStock = $request->boolean('low_stock');

        $items = Item::with(['category', 'supplier'])
            ->when($keyword, function ($query) use ($keyword) {
                $escaped = addcslashes($keyword, '%_\\');
                $query->where('name', 'like', '%' . $escaped . '%');
            })
            ->when($categoryId, function ($query) use ($categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->when($supplierId, function ($query) use ($supplierId) {
                $query->where('supplier_id', $supplierId);
            })
            ->when($lowStock, function ($query) {
                $query->whereColumn('stock', '<=', 'reorder_point');
            })
            ->orderBy('item_code')
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('id')->get();
        $suppliers = Supplier::orderBy('id')->get();

        return view('items.index', compact('items', 'categories', 'suppliers'));
    }

    public function create()
    {
        $categories = Category::orderBy('id')->get();
        $suppliers = Supplier::orderBy('id')->get();

        return view('items.create', compact('categories', 'suppliers'));
    }

    public function store(StoreItemRequest $request)
    {
        $data = $request->safe()->except('image');

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('items', 'public');
        }

        Item::create($data);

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
        $categories = Category::orderBy('id')->get();
        $suppliers = Supplier::orderBy('id')->get();

        return view('items.edit', compact('item', 'categories', 'suppliers'));
    }

    public function update(UpdateItemRequest $request, Item $item)
    {
        $data = $request->safe()->except('image');
        $oldImagePath = null;

        if ($request->hasFile('image')) {
            $oldImagePath = $item->image_path;
            $data['image_path'] = $request->file('image')->store('items', 'public');
        }

        $item->update($data);

        if ($oldImagePath) {
            Storage::disk('public')->delete($oldImagePath);
        }

        return redirect()->route('items.show', $item)->with('success', '商品を更新しました');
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