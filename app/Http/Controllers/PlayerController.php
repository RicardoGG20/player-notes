<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class PlayerController extends Controller
{
    public function index(): View
    {
        return view('players.index', [
            'players' => User::query()->orderBy('name')->get(),
        ]);
    }

    public function show(User $user): View
    {
        return view('players.show', [
            'player' => $user,
        ]);
    }
}
