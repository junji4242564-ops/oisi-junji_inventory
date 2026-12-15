<?php

namespace App\Services;

use App\Models\Item;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockMovementService
{
    /**
     * 入出庫を登録し、在庫数を更新する
     *
     * @return array{before: int, after: int}
     */
    public function register(Item $item, User $user, string $type, int $quantity, ?string $note): array
    {
        return DB::transaction(function () use ($item, $user, $type, $quantity, $note) {
            // 商品の行をロックして、最新の在庫数を読み直す（R11）
            $lockedItem = Item::whereKey($item->id)->lockForUpdate()->firstOrFail();

            $before = $lockedItem->stock;

            // 出庫数が在庫数より多ければ登録しない（R04）
            if ($type === StockMovement::TYPE_OUT && $quantity > $before) {
                throw ValidationException::withMessages([
                    'quantity' => "在庫が不足しています（現在の在庫：{$before}個）",
                ]);
            }

            // 在庫数を増減する（R02・R03）
            $lockedItem->stock = $type === StockMovement::TYPE_IN
                ? $before + $quantity
                : $before - $quantity;
            $lockedItem->save();

            // 履歴を登録する。担当者はログイン中のユーザー（R05）
            $lockedItem->stockMovements()->create([
                'user_id' => $user->id,
                'type' => $type,
                'quantity' => $quantity,
                'note' => $note,
            ]);

            return ['before' => $before, 'after' => $lockedItem->stock];
        });
    }
}
