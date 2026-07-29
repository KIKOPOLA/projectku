<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Item;
use App\Models\User;
use App\Models\UserItem;

class InventoryController extends Controller
{
    public function sell(Request $request)
    {
        $request->validate(['item_id' => 'required|integer', 'quantity' => 'required|integer|min:1']);

        return DB::transaction(function () use ($request) {
            $userId = Auth::id();

            $userItem = UserItem::where('user_id', $userId)
                ->where('item_id', $request->item_id)
                ->lockForUpdate()
                ->first();

            if (!$userItem || $userItem->quantity < $request->quantity) {
                return response()->json(['success' => false, 'message' => 'Not enough items.'], 400);
            }

            $item = Item::find($request->item_id);
            $totalEarned = $item->sell_price * $request->quantity;

            $userItem->decrement('quantity', $request->quantity);
            User::lockForUpdate()->find($userId)->increment('money', $totalEarned);

            return response()->json([
                'success' => true,
                'message' => "Sold {$request->quantity} {$item->name} for {$totalEarned} gold.",
                'earned' => $totalEarned
            ]);
        });
    }

    public function buy(Request $request)
    {
        $request->validate(['item_id' => 'required|integer', 'quantity' => 'required|integer|min:1']);

        return DB::transaction(function () use ($request) {
            $userId = Auth::id();
            $user = User::lockForUpdate()->find($userId);
            $item = Item::find($request->item_id);

            if (!$item) {
                return response()->json(['success' => false, 'message' => 'Item not found.'], 404);
            }

            $totalCost = $item->buy_price * $request->quantity;

            if ($user->money < $totalCost) {
                return response()->json(['success' => false, 'message' => 'Not enough gold.'], 400);
            }

            $user->decrement('money', $totalCost);

            $userItem = UserItem::where('user_id', $userId)
                ->where('item_id', $item->id)
                ->lockForUpdate()
                ->first();

            if ($userItem) {
                $userItem->increment('quantity', $request->quantity);
            } else {
                UserItem::create([
                    'user_id' => $userId,
                    'item_id' => $item->id,
                    'quantity' => $request->quantity,
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => "Bought {$request->quantity} {$item->name} for {$totalCost} gold."
            ]);
        });
    }
}
