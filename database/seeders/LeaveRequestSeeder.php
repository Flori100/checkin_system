<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\LeaveRequest;
use App\UserRole;

class LeaveRequestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::whereIn('role', [UserRole::Worker->value, UserRole::Manager->value])->get();

        foreach($users as $user){
            LeaveRequest::factory()->count(rand(1,3))->create([
                'user_id' => $user->id,
            ]);
        }
    }
}
