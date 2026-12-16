@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">ダッシュボード</h1>

    {{-- 在庫アラート（APIからfetchで取得して表示する） --}}
    <div class="card mb-4" id="low-stock-alert" data-api-url="{{ route('api.items.index', ['low_stock' => 1]) }}" data-item-base-url="{{ url('/items') }}">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span class="fw-bold">在庫アラート</span>
            <button type="button" id="refresh-low-stock" class="btn btn-sm btn-outline-primary">最新の情報に更新</button>
        </div>
        <div class="card-body">
            <p id="low-stock-message" class="text-muted mb-0"></p>
            <table class="table table-bordered mb-0" hidden>
                <thead class="table-light">
                    <tr>
                        <th>商品コード</th>
                        <th>商品名</th>
                        <th>カテゴリ</th>
                        <th class="text-end">在庫数</th>
                        <th class="text-end">発注点</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    {{-- 最近の入出庫（5件） --}}
    <div class="card">
        <div class="card-header fw-bold">最近の入出庫（5件）</div>
        <div class="card-body">
            @if ($recentMovements->isEmpty())
                <p class="text-muted mb-0">入出庫の履歴はまだありません。</p>
            @else
                <table class="table table-bordered mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>日時</th>
                            <th>区分</th>
                            <th>商品名</th>
                            <th class="text-end">数量</th>
                            <th>担当者</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentMovements as $movement)
                            <tr>
                                <td class="text-nowrap">{{ $movement->created_at->format('Y/m/d H:i') }}</td>
                                <td>
                                    @if ($movement->type === \App\Models\StockMovement::TYPE_IN)
                                        <span class="badge bg-success">入庫</span>
                                    @else
                                        <span class="badge bg-danger">出庫</span>
                                    @endif
                                </td>
                                <td>{{ $movement->item->name }}</td>
                                <td class="text-end">{{ $movement->quantity }}</td>
                                <td>{{ $movement->user->name }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
    @vite('resources/js/dashboard.js')
@endpush