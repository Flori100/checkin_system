<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class RemovePrevYearLeaveDays extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'leaves:prev-leave-update';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Make previous year leaves equal to 0 on March 1';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $users = User::all();

        foreach($users as $user){
            $user->leave_days_previous = 0;

            $user->save();
        }

        $this->info("Updated leave days left from previous year to 0. March 1, " . now()->year);
    }
}
