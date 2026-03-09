<?php

namespace App\Console\Commands;

use App\Models\Event;
use Illuminate\Console\Command;

class ImportEventData extends Command
{
    protected $signature = 'events:import {file}';

    protected $description = 'Import events from a CSV file';

    public function handle()
    {
        //
    }
}
