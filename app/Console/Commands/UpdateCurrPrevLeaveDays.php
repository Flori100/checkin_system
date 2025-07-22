<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class UpdateCurrPrevLeaveDays extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'leaves:curr-prev-leave-update';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Updates current year and previous year leave days';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $users = User::all();

        foreach($users as $user){
            $prev = $user->leave_days_current;

            $user->leave_days_current = 22;
            $user->leave_days_previous = $prev;

            $user->save();
        }

        $this->info("Happy New Year! Updated current and previous leave year days");
    }
}
