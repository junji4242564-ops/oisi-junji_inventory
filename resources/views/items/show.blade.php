@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>商品詳細</h1>
        <div>
            <a href="{{ route('items.edit', $item) }}" class="btn btn-primary">編集</a>
            <a href="{{ route('items.index') }}" class="btn btn-outline-secondary">一覧へ戻る</a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-3">
            @if ($item->image_path)
                <img src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->name }}" class="img-fluid border">
            @else
                <div class="border bg-light d-flex align-items-center justify-content-center text-muted" style="height: 180px;">
                    No Image
                </div>
            @endif
        </div>

        <div class="col-md-9">
            <table class="table table-borderless">
                <tr>
                    <th style="width: 120px;">商品コード</th>
                    <td>{{ $item->item_code }}</td>
                </tr>
                <tr>
                    <th>商品名</th>
                    <td>{{ $item->name }}</td>
                </tr>
                <tr>
                    <th>カテゴリ</th>
                    <td>{{ $item->category->name }}</td>
                </tr>
                <tr>
                    <th>仕入先</th>
                    <td>{{ $item->supplier->name }}</td>
                </tr>
                <tr>
                    <th>単価</th>
                    <td>{{ number_format($item->price) }}円</td>
                </tr>
                <tr>
                    <th>在庫数</th>
                    <td>
                        @if ($item->isLowStock())
                            <span class="text-danger fw-bold">
                                {{ $item->stock }}個 ⚠ 要発注（発注点：{{ $item->reorder_point }}個）
                            </span>
                        @else
                            {{ $item->stock }}個（発注点：{{ $item->reorder_point }}個）
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>説明</th>
                    <td style="white-space: pre-line;">{{ $item->description }}</td>
                </tr>
            </table>
        </div>
    </div>

    <div class="text-end mb-4">
        <a href="{{ route('items.movements.create', $item) }}" class="btn btn-primary">入庫・出庫を登録する</a>
    </div>

    <h2 class="h5">この商品の入出庫履歴 <small class="text-muted">（新しい順・最新10件）</small></h2>

    @if ($movements->isEmpty())
        <p class="text-muted">入出庫の履歴はまだありません。</p>
    @else
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>日時</th>
                    <th>区分</th>
                    <th class="text-end">数量</th>
                    <th>担当者</th>
                    <th>メモ</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($movements as $movement)
                    <tr>
                        <td>{{ $movement->created_at->format('Y/m/d H:i') }}</td>
                        <td>
                            @if ($movement->type === \App\Models\StockMovement::TYPE_IN)
                                <span class="badge bg-success">入庫</span>
                            @else
                                <span class="badge bg-danger">出庫</span>
                            @endif
                        </td>
                        <td class="text-end">{{ $movement->quantity }}</td>
                        <td>{{ $movement->user->name }}</td>
                        <td>{{ $movement->note }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection