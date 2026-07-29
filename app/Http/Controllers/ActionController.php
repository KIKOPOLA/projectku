<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use App\Models\Item;
use App\Models\UserItem;

class ActionController extends Controller
{
    public function explore()
    {
        $userId = Auth::id();

        $lock = Cache::lock("explore_cooldown_{$userId}", 2);

        if (!$lock->get()) {
            return response()->json(['success' => false, 'message' => 'Please wait before exploring again.'], 429);
        }

        try {
            return DB::transaction(function () use ($userId) {
                $item = Item::inRandomOrder()->first();

                if ($item) {
                    $userItem = UserItem::where('user_id', $userId)
                        ->where('item_id', $item->id)
                        ->lockForUpdate()
                        ->first();

                    if ($userItem) {
                        $userItem->increment('quantity', 1);
                    } else {
                        UserItem::create([
                            'user_id' => $userId,
                            'item_id' => $item->id,
                            'quantity' => 1,
                        ]);
                    }

                    return response()->json([
                        'success' => true,
                        'message' => 'You found 1 ' . $item->name . '!',
                        'item' => $item
                    ]);
                }

                return response()->json(['success' => false, 'message' => 'You found nothing...']);
            });
        } finally {
            $lock->release();
        }
    }
}
