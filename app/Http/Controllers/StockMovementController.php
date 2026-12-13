<?php

namespace App\Http\Controllers;

use App\Http\Requests\StockMovementRequest;
use App\Models\Item;
use App\Models\StockMovement;
use App\Services\StockMovementService;
use Illuminate\Validation\ValidationException;

class StockMovementController extends Controller
{

    public function index()
    {
        $movements = StockMovement::with(['item', 'user'])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(20);

        return view('movements.index', compact('movements'));
    }

    public function create(Item $item)
    {
        return view('movements.create', compact('item'));
    }

    public function store(StockMovementRequest $request, Item $item, StockMovementService $service)
    {
        $data = $request->validated();

        try {
            $result = $service->register(
                $item,
                $request->user(),
                $data['type'],
                (int) $data['quantity'],
                $data['note'] ?? null,
            );
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()->with('error', '入出庫の登録に失敗しました。もう一度お試しください。');
        }

        $label = $data['type'] === StockMovement::TYPE_IN ? '入庫' : '出庫';

        return redirect()->route('items.show', $item)
            ->with('success', "{$label}を登録しました（在庫：{$result['before']}個 → {$result['after']}個）");
    }
}