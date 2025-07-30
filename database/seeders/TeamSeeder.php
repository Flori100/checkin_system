<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Team;

class TeamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Team::create(['name' => 'Team A']);
        Team::create(['name' => 'Team B']);
        Team::create(['name' => 'Team C']);
        Team::create(['name' => 'Team D']);
    }
}
