@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-3">仕入先編集</h1>

    <form method="POST" action="{{ route('suppliers.update', $supplier) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">仕入先名 <span class="text-danger">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name', $supplier->name) }}"
                   class="form-control @error('name') is-invalid @enderror">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="phone" class="form-label">電話番号</label>
            <input type="text" id="phone" name="phone" value="{{ old('phone', $supplier->phone) }}"
                   class="form-control @error('phone') is-invalid @enderror">
            @error('phone')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">メールアドレス</label>
            <input type="text" id="email" name="email" value="{{ old('email', $supplier->email) }}"
                   class="form-control @error('email') is-invalid @enderror">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="address" class="form-label">住所</label>
            <input type="text" id="address" name="address" value="{{ old('address', $supplier->address) }}"
                   class="form-control @error('address') is-invalid @enderror">
            @error('address')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">更新する</button>
        <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">戻る</a>
    </form>
</div>
@endsection