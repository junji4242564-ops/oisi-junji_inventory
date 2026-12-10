@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>カテゴリ一覧</h1>
        <a href="{{ route('categories.create') }}" class="btn btn-primary">＋ 新規登録</a>
    </div>

    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>カテゴリ名</th>
                <th class="text-end">商品数</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categories as $category)
                <tr>
                    <td>{{ $category->name }}</td>
                    <td class="text-end">{{ $category->items_count }}</td>
                    <td>
                        <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-primary">編集</a>
                        <form method="POST" action="{{ route('categories.destroy', $category) }}" class="d-inline"
                              onsubmit="return confirm('「{{ $category->name }}」を削除しますか？');">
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