@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>仕入先一覧</h1>
        <a href="{{ route('suppliers.create') }}" class="btn btn-primary">＋ 新規登録</a>
    </div>

    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>仕入先名</th>
                <th>電話番号</th>
                <th>メールアドレス</th>
                <th class="text-end">商品数</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($suppliers as $supplier)
                <tr>
                    <td>{{ $supplier->name }}</td>
                    <td>{{ $supplier->phone }}</td>
                    <td>{{ $supplier->email }}</td>
                    <td class="text-end">{{ $supplier->items_count }}</td>
                    <td>
                        <a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-sm btn-primary">編集</a>
                        <form method="POST" action="{{ route('suppliers.destroy', $supplier) }}" class="d-inline"
                              onsubmit="return confirm('「{{ $supplier->name }}」を削除しますか？');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">削除</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection