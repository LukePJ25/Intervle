<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function show(string $date)
    {
        if ($date == 'today') {
            $seed = intval(date('Ymd'));
        } else {
            $seed = $date;
        }

        $events = Event::query()
            ->orderByRaw("md5(id::text || ?)", [$seed])
            ->limit(5)
            ->get();

        return view('game.show', compact('events'));
    }
}
