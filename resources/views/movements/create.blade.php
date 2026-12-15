@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-3">入出庫登録</h1>

    <div class="card mb-4">
        <div class="card-body">
            <div class="fw-bold">{{ $item->item_code }}　{{ $item->name }}</div>
            <div>現在の在庫：<span class="fs-5 fw-bold">{{ $item->stock }}</span>個</div>
        </div>
    </div>

    <form method="POST" action="{{ route('items.movements.store', $item) }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">区分 <span class="text-danger">*</span></label>
            <div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input @error('type') is-invalid @enderror" type="radio" name="type" id="type_in"
                           value="{{ \App\Models\StockMovement::TYPE_IN }}" @checked(old('type', 'in') === 'in')>
                    <label class="form-check-label" for="type_in">入庫</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input @error('type') is-invalid @enderror" type="radio" name="type" id="type_out"
                           value="{{ \App\Models\StockMovement::TYPE_OUT }}" @checked(old('type') === 'out')>
                    <label class="form-check-label" for="type_out">出庫</label>
                </div>
            </div>
            @error('type')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="quantity" class="form-label">数量 <span class="text-danger">*</span></label>
            <input type="number" id="quantity" name="quantity" value="{{ old('quantity') }}"
                   class="form-control @error('quantity') is-invalid @enderror">
            @error('quantity')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="note" class="form-label">メモ</label>
            <input type="text" id="note" name="note" value="{{ old('note') }}"
                   class="form-control @error('note') is-invalid @enderror">
            @error('note')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <p class="text-muted small">※ 日時は登録した時刻が自動で記録されます。担当者はログイン中のユーザーです。</p>

        <button type="submit" class="btn btn-primary">登録する</button>
        <a href="{{ route('items.show', $item) }}" class="btn btn-secondary">キャンセル</a>
    </form>
</div>
@endsection