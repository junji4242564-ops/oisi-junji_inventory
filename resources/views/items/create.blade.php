@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-3">商品登録</h1>

    <form method="POST" action="{{ route('items.store') }}" enctype="multipart/form-data">

        <div class="mb-3">
            <label for="item_code" class="form-label">商品コード <span class="text-danger">*</span></label>
            <input type="text" id="item_code" name="item_code" value="{{ old('item_code') }}" placeholder="ITM-0021"
                   class="form-control @error('item_code') is-invalid @enderror">
            @error('item_code')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="name" class="form-label">商品名 <span class="text-danger">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name') }}"
                   class="form-control @error('name') is-invalid @enderror">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="category_id" class="form-label">カテゴリ <span class="text-danger">*</span></label>
            <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                <option value="">選択してください</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="supplier_id" class="form-label">仕入先 <span class="text-danger">*</span></label>
            <select id="supplier_id" name="supplier_id" class="form-select @error('supplier_id') is-invalid @enderror">
                <option value="">選択してください</option>
                @foreach ($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" @selected(old('supplier_id') == $supplier->id)>
                        {{ $supplier->name }}
                    </option>
                @endforeach
            </select>
            @error('supplier_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">単価（円） <span class="text-danger">*</span></label>
            <input type="number" id="price" name="price" value="{{ old('price') }}"
                   class="form-control @error('price') is-invalid @enderror">
            @error('price')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="reorder_point" class="form-label">発注点 <span class="text-danger">*</span></label>
            <input type="number" id="reorder_point" name="reorder_point" value="{{ old('reorder_point', 10) }}"
                   class="form-control @error('reorder_point') is-invalid @enderror">
            @error('reorder_point')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">説明</label>
            <textarea id="description" name="description" rows="4"
                      class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            
        </div>

                <div class="mb-3">
            <label for="image" class="form-label">商品画像</label>
            <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png"
                   class="form-control @error('image') is-invalid @enderror">
            <div class="form-text">jpg・jpeg・png、2MB まで</div>
            @error('image')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <p class="text-muted small">※ 在庫数は 0 で登録されます。在庫は入出庫で増減します。</p>

        <button type="submit" class="btn btn-primary">登録する</button>
        <a href="{{ route('items.index') }}" class="btn btn-secondary">戻る</a>
    </form>
</div>
@endsection