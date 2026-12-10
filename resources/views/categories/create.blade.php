@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-3">カテゴリ編集</h1>

    <form method="POST" action="{{ route('categories.update', $category) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">カテゴリ名 <span class="text-danger">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}"
                   class="form-control @error('name') is-invalid @enderror">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">更新する</button>
        <a href="{{ route('categories.index') }}" class="btn btn-secondary">戻る</a>
    </form>
</div>
@endsection