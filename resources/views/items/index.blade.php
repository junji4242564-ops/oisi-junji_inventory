@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>商品一覧</h1>
        <a href="{{ route('items.create') }}" class="btn btn-primary">＋ 新規登録</a>
    </div>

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
</div>
@endsection