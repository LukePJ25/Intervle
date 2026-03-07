<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function show()
    {
        $events = $events = Event::inRandomOrder()->limit(5)->get();

        return view('game.show', compact('events'));
    }
}
