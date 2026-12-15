<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // 件数の表示（Showing ... results）を出さず、« 1 2 » のボタンだけにするため bootstrap-4 の見た目を使う
        Paginator::useBootstrapFour();
    }
}