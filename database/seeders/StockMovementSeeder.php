<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Database\Seeder;

class StockMovementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userIds = User::orderBy('id')->pluck('id');

        // 商品コード => [入庫数, 出庫数（なしは null）]
        $movements = [
            'ITM-0001' => [50, 46],
            'ITM-0002' => [30, 10],
            'ITM-0003' => [20, 5],
            'ITM-0004' => [40, 15],
            'ITM-0005' => [60, 20],
            'ITM-0006' => [30, null],
            'ITM-0007' => [50, 42],
            'ITM-0008' => [5, 5],
            'ITM-0009' => [10, 3],
            'ITM-0010' => [100, 30],
            'ITM-0011' => [30, 8],
            'ITM-0012' => [12, 10],
            'ITM-0013' => [50, null],
            'ITM-0014' => [20, 5],
            'ITM-0015' => [48, 12],
            'ITM-0016' => [10, 2],
            'ITM-0017' => [30, null],
            'ITM-0018' => [15, 5],
            'ITM-0019' => [20, null],
            'ITM-0020' => [10, 4],
        ];

        foreach ($movements as $itemCode => [$inQuantity, $outQuantity]) {
            $item = Item::where('item_code', $itemCode)->firstOrFail();

            $this->createMovement($item, $userIds[0], StockMovement::TYPE_IN, $inQuantity, '初期入庫', now()->subDays(10));

            if ($outQuantity !== null) {
                $this->createMovement($item, $userIds[1], StockMovement::TYPE_OUT, $outQuantity, null, now()->subDays(3));
            }

            // 履歴から在庫数を計算する（入庫の合計 − 出庫の合計）
            $inTotal = $item->stockMovements()->where('type', StockMovement::TYPE_IN)->sum('quantity');
            $outTotal = $item->stockMovements()->where('type', StockMovement::TYPE_OUT)->sum('quantity');

            $item->stock = $inTotal - $outTotal;
            $item->save();

        }
    }

    private function createMovement(Item $item, int $userId, string $type, int $quantity, ?string $note, $date): void
    {
        $movement = new StockMovement([
            'item_id' => $item->id,
            'user_id' => $userId,
            'type' => $type,
            'quantity' => $quantity,
            'note' => $note,
        ]);
        $movement->created_at = $date;
        $movement->updated_at = $date;
        $movement->save();
    }
}
