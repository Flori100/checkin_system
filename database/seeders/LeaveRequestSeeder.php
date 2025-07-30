<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\LeaveRequest;
use App\UserRole;
use App\LeaveStatus;

class LeaveRequestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $workers = User::where('role', UserRole::Worker->value)->get();
        $managers = User::where('role', UserRole::Manager->value)->get();
        $hrs = User::where('role', UserRole::HR->value)->get();

        foreach($workers as $worker){
            if(rand(0, 1)) {
                LeaveRequest::factory()->count(rand(1, 2))->create([
                    'user_id' => $worker->id,
                    'status' => collect([LeaveStatus::Pending->value, LeaveStatus::Approved->value, LeaveStatus::Rejected->value])->random(),
                ]);
            }
        }

        foreach($managers as $manager){
            if ($manager->id % 2 === 0) {
                LeaveRequest::factory()->create([
                    'user_id' => $manager->id,
                    'status' => collect([LeaveStatus::Pending->value, LeaveStatus::Approved->value, LeaveStatus::Rejected->value])->random(),
                ]);
            }
        }

        foreach ($hrs as $hr) {
            LeaveRequest::factory()->count(rand(1, 2))->create([
                'user_id' => $hr->id,
                'status' => collect([LeaveStatus::Pending->value, LeaveStatus::Approved->value, LeaveStatus::Rejected->value])->random(),
            ]);
        }

        $targetManager = User::where('role', UserRole::Manager->value)
            ->whereHas('team', function ($q) {
                $q->whereHas('workers', function ($subQ) {
                    $subQ->where('role', 'worker');
                });
            })
            ->first();

        if ($targetManager) {
            $teamWorkers = User::where('team_id', $targetManager->team_id)
                                ->where('role', 'worker')
                                ->get();

            foreach ($teamWorkers as $worker) {
                LeaveRequest::where('user_id', $worker->id)->delete(); // wipe their requests
            }
        }
    }
}
