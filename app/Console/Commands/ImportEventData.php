<?php

namespace App\Console\Commands;

use App\Models\Event;
use Illuminate\Console\Command;

class ImportEventData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'events:import {file}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import events from a CSV file';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        //
    }
}
