<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreItemRequest;
use App\Models\Category;
use App\Models\Item;
use App\Models\Supplier;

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
        //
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
        //
    }
}