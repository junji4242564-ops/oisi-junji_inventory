@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-3">入出庫履歴</h1>

    @if ($movements->isEmpty())
        <p class="text-muted">入出庫の履歴はまだありません。</p>
    @else
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>日時</th>
                    <th>区分</th>
                    <th>商品コード</th>
                    <th>商品名</th>
                    <th class="text-end">数量</th>
                    <th>担当者</th>
                    <th>メモ</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($movements as $movement)
                    <tr>
                        <td class="text-nowrap">{{ $movement->created_at->format('Y/m/d H:i') }}</td>
                        <td>
                            @if ($movement->type === \App\Models\StockMovement::TYPE_IN)
                                <span class="badge bg-success">入庫</span>
                            @else
                                <span class="badge bg-danger">出庫</span>
                            @endif
                        </td>

                        <td>{{ $movement->item->item_code }}</td>
                        <td>
                            <a href="{{ route('items.show', $movement->item) }}">{{ $movement->item->name }}</a>
                        </td>
                        
                        <td class="text-end">{{ $movement->quantity }}</td>
                        <td>{{ $movement->user->name }}</td>
                        <td>{{ $movement->note }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $movements->links() }}
    @endif

    <p class="text-muted small">※ 入出庫履歴は編集・削除できません。間違えた場合は、逆の入出庫を登録して直してください。</p>
</div>
@endsection