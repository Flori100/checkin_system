<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Checkin;
use App\UserRole;

class CheckinSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::whereIn('role', [UserRole::Manager->value, UserRole::Worker->value])->get();

        foreach($users as $user){
            Checkin::factory()->count(5)->create([
                'user_id' => $user->id,
            ]);
        }
    }
}
