@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>商品一覧</h1>
        <a href="{{ route('items.create') }}" class="btn btn-primary">＋ 新規登録</a>
    </div>

    <div class="card mb-4">
        <div class="card-header fw-bold">検索</div>
        <div class="card-body">
            <form method="GET" action="{{ route('items.index') }}">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label for="keyword" class="form-label">商品名</label>
                        <input type="text" id="keyword" name="keyword" value="{{ request('keyword') }}" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label for="category_id" class="form-label">カテゴリ</label>
                        <select id="category_id" name="category_id" class="form-select">
                            <option value="">すべて</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="supplier_id" class="form-label">仕入先</label>
                        <select id="supplier_id" name="supplier_id" class="form-select">
                            <option value="">すべて</option>
                            @foreach ($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" @selected(request('supplier_id') == $supplier->id)>
                                    {{ $supplier->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="form-check">
                        <input type="checkbox" id="low_stock" name="low_stock" value="1" class="form-check-input"
                               @checked(request()->boolean('low_stock'))>
                        <label for="low_stock" class="form-check-label">在庫が少ない商品のみ</label>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary">検索</button>
                        <a href="{{ route('items.index') }}" class="btn btn-outline-secondary">クリア</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if ($items->isEmpty())
        <p class="text-muted">該当する商品がありません。</p>
    @else
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>画像</th>
                    <th>商品コード</th>
                    <th>商品名</th>
                    <th>カテゴリ</th>
                    <th>仕入先</th>
                    <th class="text-end">単価</th>
                    <th class="text-end">在庫数</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($items as $item)
                    <tr class="{{ $item->isLowStock() ? 'table-danger' : '' }}">
                        <td>
                            @if ($item->image_path)
                                <img src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->name }}" width="50">
                            @else
                                <span class="text-muted small">No Image</span>
                            @endif
                        </td>
                        <td>{{ $item->item_code }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->category->name }}</td>
                        <td>{{ $item->supplier->name }}</td>
                        <td class="text-end">{{ number_format($item->price) }}円</td>
                        <td class="text-end">
                            @if ($item->isLowStock())
                                <span class="text-danger fw-bold">⚠ {{ $item->stock }}</span>
                            @else
                                {{ $item->stock }}
                            @endif
                        </td>
                        <td class="text-nowrap">
                            <a href="{{ route('items.show', $item) }}" class="btn btn-sm btn-primary">詳細</a>
                            <form method="POST" action="{{ route('items.destroy', $item) }}" class="d-inline"
                                  onsubmit="return confirm('「{{ $item->name }}」を本当に削除しますか？');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">削除</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $items->links() }}
    @endif
</div>
@endsection