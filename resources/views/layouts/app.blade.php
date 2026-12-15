<!doctype html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>在庫管理システム</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="d-flex flex-column min-vh-100">
    <header>
        <nav class="navbar navbar-expand navbar-dark" style="background-color: #0d3b5e;">
            <div class="container">
                <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">在庫管理システム</a>

                @auth
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">ダッシュボード</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('items.index') }}">商品</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('movements.index') }}">入出庫履歴</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('categories.index') }}">カテゴリ</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('suppliers.index') }}">仕入先</a></li>
                    </ul>

                    <div class="d-flex align-items-center">
                        <span class="text-white me-3">{{ Auth::user()->name }}さん</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm">ログアウト</button>
                        </form>
                    </div>
                @endauth
            </div>
        </nav>
    </header>

    <main class="flex-grow-1 py-4">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success">✓ {{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
        </div>

        @yield('content')
    </main>

    <footer class="bg-light text-center text-muted small py-3">
        © 2026 在庫管理システム
    </footer>
    @stack('scripts')
</body>
</html>