<?php

namespace Database\Seeders;

use Database\Seeders\Development\DevelopmentSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        if (app()->environment('local')) {
            $this->call(DevelopmentSeeder::class);
        }
    }
}
