<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function show(string $date)
    {
        $seed = $this->getSeedFromDate($date);

        if ($seed == -1) {
            return response('', 400);
        }

        $events = Event::query()
            ->orderByRaw("md5(id::text || ?)", [$seed])
            ->limit(5)
            ->get();

        return view('game.show', compact('events'));
    }

    private function getSeedFromDate(string $date) {
        $today = intval(date('Ymd'));

        if ($date == 'today') {
            $seed = $today;
        } else {
            if (intval($date) <= intval($today)) {
                $seed = $date;
            } else {
                $seed = -1;
            }
        }

        return $seed;
    }

        return view('game.show', compact('events'));
    }
}
