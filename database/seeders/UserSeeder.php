<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Team;
use App\Models\User;
use App\UserRole;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teamA = Team::where('name', 'Team A')->first();
        $teamB = Team::where('name', 'Team B')->first();

        User::factory()->count(3)->create([
            'role' => UserRole::Worker->value,
             'team_id' => $teamA->id,
        ]);

        User::factory()->create([
            'role' => UserRole::Worker->value,
            'team_id' => null,
        ]);

        $managerA = User::factory()->create([
            'role' => UserRole::Manager->value,
            'team_id' => $teamA->id,
        ]);

        $teamA->manager_id = $managerA->id;
        $teamA->save();
        

        $managerB = User::factory()->create([
            'role' => UserRole::Manager->value,
            'team_id' => $teamB->id,
        ]);

        $teamB->manager_id = $managerB->id;
        $teamB->save();

         User::factory()->create([
            'role' => 'hr',
            'team_id' => null,
        ]);
    }
}
