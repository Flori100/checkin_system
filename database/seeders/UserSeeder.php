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
        $teams = Team::all();

        foreach($teams as $team){
            $manager = User::factory()->create([
                'role' => UserRole::Manager->value,
                'team_id' => $team->id,
            ]);

            $team->update(['manager_id' => $manager->id]);

            User::factory()->count(5)->create([
                'role' => UserRole::Worker->value,
                'team_id' => $team->id,
            ]);
        }

        User::factory()->count(2)->create([
            'role' => UserRole::HR->value,
            'team_id' => null
        ]);
    }
}
