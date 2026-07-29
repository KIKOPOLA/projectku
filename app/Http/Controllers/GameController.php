<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GameController extends Controller
{
    public function index()
    {
        return view('game.index');
    }

    public function state()
    {
        $user = Auth::user();
        $user->load(['items.item', 'characters.character']);

        return response()->json([
            'user' => $user,
        ]);
    }
}
