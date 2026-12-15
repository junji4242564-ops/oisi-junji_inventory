<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::pluck('id', 'name');
        $suppliers = Supplier::pluck('id', 'name');

        // [商品名, カテゴリ, 仕入先, 単価, 発注点]
        $items = [
            ['ボールペン(黒)', '文房具', '東京文具商事', 120, 10],
            ['ボールペン(赤)', '文房具', '東京文具商事', 120, 10],
            ['シャープペンシル', '文房具', '東京文具商事', 300, 5],
            ['消しゴム', '文房具', '東京文具商事', 80, 10],
            ['A4ノート', '文房具', '東京文具商事', 150, 20],
            ['付箋', '文房具', '東京文具商事', 200, 10],
            ['コピー用紙A4', 'OA用品', '大阪オフィスサプライ', 500, 10],
            ['トナー（黒）', 'OA用品', '大阪オフィスサプライ', 8000, 3],
            ['USBメモリ 32GB', 'OA用品', '大阪オフィスサプライ', 1200, 5],
            ['クリアファイル', 'OA用品', '大阪オフィスサプライ', 50, 30],
            ['ティッシュペーパー', '日用品', '名古屋生活用品', 300, 10],
            ['ハンドソープ', '日用品', '名古屋生活用品', 400, 5],
            ['紙コップ', '日用品', '名古屋生活用品', 250, 10],
            ['ゴミ袋 45L', '日用品', '名古屋生活用品', 350, 10],
            ['ミネラルウォーター', '食品', '名古屋生活用品', 100, 24],
            ['インスタントコーヒー', '食品', '名古屋生活用品', 800, 5],
            ['のど飴', '食品', '名古屋生活用品', 200, 10],
            ['洗剤', '清掃用品', '名古屋生活用品', 450, 5],
            ['雑巾', '清掃用品', '名古屋生活用品', 150, 10],
            ['アルコールスプレー', '清掃用品', '大阪オフィスサプライ', 600, 5],
        ];

        foreach ($items as $index => $item) {
            Item::create([
                'item_code' => sprintf('ITM-%04d', $index + 1),
                'name' => $item[0],
                'category_id' => $categories[$item[1]],
                'supplier_id' => $suppliers[$item[2]],
                'price' => $item[3],
                'reorder_point' => $item[4],
            ]);
        }
    }
}
