<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\UserCharacter;

class TeamController extends Controller
{
    public function setTeam(Request $request)
    {
        $request->validate([
            'team' => 'array|max:5',
            'team.*' => 'integer|exists:user_characters,id',
        ]);

        return DB::transaction(function () use ($request) {
            $userId = Auth::id();

            UserCharacter::where('user_id', $userId)->update([
                'is_in_team' => false,
                'team_position' => null
            ]);

            if ($request->team) {
                foreach ($request->team as $index => $userCharacterId) {
                    $uc = UserCharacter::where('id', $userCharacterId)
                        ->where('user_id', $userId)
                        ->lockForUpdate()
                        ->first();
                    if ($uc) {
                        $uc->update([
                            'is_in_team' => true,
                            'team_position' => $index + 1
                        ]);
                    }
                }
            }

            return response()->json(['success' => true, 'message' => 'Team updated successfully!']);
        });
    }

    public function sellCharacter(Request $request)
    {
        $request->validate(['user_character_id' => 'required|integer|exists:user_characters,id']);

        return DB::transaction(function () use ($request) {
            $userId = Auth::id();

            $uc = UserCharacter::with('character')
                ->where('id', $request->user_character_id)
                ->where('user_id', $userId)
                ->lockForUpdate()
                ->first();

            if (!$uc) {
                return response()->json(['success' => false, 'message' => 'Character not found.'], 404);
            }

            $sellPrices = [1 => 10, 2 => 25, 3 => 50, 4 => 100, 5 => 200];
            $price = $sellPrices[$uc->character->rarity] ?? 10;

            $characterName = $uc->character->name;
            $uc->delete();

            User::lockForUpdate()->find($userId)->increment('money', $price);

            return response()->json([
                'success' => true,
                'message' => "Sold {$characterName} for {$price} gold!"
            ]);
        });
    }
}
