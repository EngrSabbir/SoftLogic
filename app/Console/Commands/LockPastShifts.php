<?php

namespace App\Console\Commands;

use App\Models\Shift;
use Illuminate\Console\Command;

class LockPastShifts extends Command
{
    protected $signature = 'shifts:lock-past';
    protected $description = 'Lock all past shifts automatically';

    public function handle()
    {
        $count = Shift::lockPastShifts();
        $this->info("Locked {$count} past shifts.");
    }
}
