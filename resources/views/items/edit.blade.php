@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-3">商品編集</h1>

    <form method="POST" action="{{ route('items.update', $item) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">商品コード</label>
            <p class="form-control-plaintext fw-bold">{{ $item->item_code }}</p>
        </div>

        <div class="mb-3">
            <label for="name" class="form-label">商品名 <span class="text-danger">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name', $item->name) }}"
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
                    <option value="{{ $category->id }}" @selected(old('category_id', $item->category_id) == $category->id)>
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
                    <option value="{{ $supplier->id }}" @selected(old('supplier_id', $item->supplier_id) == $supplier->id)>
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
            <input type="number" id="price" name="price" value="{{ old('price', $item->price) }}"
                   class="form-control @error('price') is-invalid @enderror">
            @error('price')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="reorder_point" class="form-label">発注点 <span class="text-danger">*</span></label>
            <input type="number" id="reorder_point" name="reorder_point" value="{{ old('reorder_point', $item->reorder_point) }}"
                   class="form-control @error('reorder_point') is-invalid @enderror">
            @error('reorder_point')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">説明</label>
            <textarea id="description" name="description" rows="4"
                      class="form-control @error('description') is-invalid @enderror">{{ old('description', $item->description) }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            
        </div>

                <div class="mb-3">
            <label for="image" class="form-label">商品画像</label>
            @if ($item->image_path)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->name }}" width="150" class="border">
                    <div class="form-text">現在の画像（新しい画像を選ぶと置き換わります）</div>
                </div>
            @endif
            <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png"
                   class="form-control @error('image') is-invalid @enderror">
            <div class="form-text">jpg・jpeg・png、2MB まで。選ばなければ今の画像のままです。</div>
            @error('image')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <p class="text-muted small">※ 現在の在庫数：{{ $item->stock }}個（在庫数は入出庫でのみ変更できます）</p>

        <button type="submit" class="btn btn-primary">更新する</button>
        <a href="{{ route('items.show', $item) }}" class="btn btn-secondary">戻る</a>
    </form>
</div>
@endsection