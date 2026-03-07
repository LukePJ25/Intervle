<?php

namespace Database\Seeders\Development;

use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run()
    {
        Event::factory()->count(20)->create();
    }
}
