<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

class EventFactory extends Factory
{
    protected $model = Event::class;

    public function definition(): array
    {
        $date = $this->faker->date();
        $description = 'An event which occured on the day ' . $date;

        return [
            'date' => $date,
            'description' => $description,
        ];
    }
}
