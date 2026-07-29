<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Character;
use App\Models\User;
use App\Models\UserCharacter;

class GachaController extends Controller
{
    public function pull(Request $request)
    {
        return DB::transaction(function () use ($request) {
            $user = User::lockForUpdate()->find(Auth::id());
            
            $cost = 100;

            if ($user->money < $cost) {
                return response()->json(['success' => false, 'message' => 'Not enough gold. Need 100 gold.'], 400);
            }

            $user->decrement('money', $cost);
            $user->increment('gacha_pity_count');

            $user->refresh();

            if ($user->gacha_pity_count >= 10) {
                $rarity = 5;
            } else {
                $roll = rand(1, 100);
                $rarity = 1;
                if ($roll <= 1) {
                    $rarity = 5;
                } elseif ($roll <= 5) {
                    $rarity = 4;
                } elseif ($roll <= 20) {
                    $rarity = 3;
                } elseif ($roll <= 50) {
                    $rarity = 2;
                }
            }

            if ($rarity == 5) {
                $user->gacha_pity_count = 0;
                $user->save();
            }

            $character = Character::where('rarity', $rarity)->inRandomOrder()->first();

            if (!$character) {
                $character = Character::inRandomOrder()->first();
            }

            UserCharacter::create([
                'user_id' => $user->id,
                'character_id' => $character->id,
                'level' => 1,
                'exp' => 0,
            ]);

            return response()->json([
                'success' => true,
                'message' => "You pulled a {$character->rarity}★ {$character->name}!",
                'character' => $character
            ]);
        });
    }
}
