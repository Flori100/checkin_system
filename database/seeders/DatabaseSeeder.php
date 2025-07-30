<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Team;
use App\UserRole;
use Illuminate\Support\Arr;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Florjon Allkaj',
            'email' => 'florjonallkaj1@gmail.com',
            'role' => UserRole::Admin->value,
            'google_id' => '112172507774330782395',
            'avatar' => 'https://lh3.googleusercontent.com/a/ACg8ocIoBSZnT-X9s1vLLcE-uM94b0EC5WYvYebKhb5vJm4f5mU0vQ=s96-c',
            'ip_address' => '127.0.0.1',
            'leave_days_current' => 0,
            'leave_days_previous' => 0,
        ]);

        User::factory()->create([
            'name' => 'Florjon Allkaj',
            'email' => 'florionallkaj@gmail.com',
            'role' => UserRole::Worker->value,
            'google_id' => '118112755402666564896',
            'avatar' => 'https://lh3.googleusercontent.com/a/ACg8ocJNqUrGdquOZFmw5LDTE62HpsRrjerR8L1tGyeJ-oYgjyLhNwk=s96-c',
            'ip_address' => '127.0.0.1',
        ]);

        User::factory()->create([
            'name' => 'Test Account',
            'email' => 'rifloallkaj@gmail.com',
            'role' => UserRole::Manager->value,
            'google_id' => '112859606945248794386',
            'avatar' => 'https://lh3.googleusercontent.com/a/ACg8ocKeGNi4igmeC4EL_aGbC2HIJJ_MW8GrzjNr9U29h4HfHQUDcg=s96-c',
            'ip_address' => '127.0.0.1',
        ]);


        $this->call([
            TeamSeeder::class,
            UserSeeder::class,
            CheckinSeeder::class,
            LeaveRequestSeeder::class,
        ]);
    }
}
