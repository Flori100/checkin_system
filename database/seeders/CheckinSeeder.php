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
        $users = User::all();

        foreach ($users as $user) {
            if (rand(0, 1)) {
                Checkin::factory()->count(rand(1, 3))->create([
                    'user_id' => $user->id,
                ]);
            }
        }
    }
}
