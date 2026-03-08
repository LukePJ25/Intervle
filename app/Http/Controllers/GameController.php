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

        $events = Event::dailyRandom($seed)->get();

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

    public function submit(Request $request, string $date)
    {
        $seed = $this->getSeedFromDate($date);

        if ($seed == -1) {
            return response('', 400);
        }

        $submitted = $request->input('order');

        $correct = Event::dailyRandomOrdered($seed)
            ->pluck('id')
            ->toArray();

        $results = [];

        foreach ($submitted as $index => $eventId) {
            $results[] = [
                'id' => $eventId,
                'correct' => ($correct[$index] ?? null) == $eventId
            ];
        }

        return response()->json([
            'correct_order' => $correct,
            'results' => $results
        ]);
    }
}
