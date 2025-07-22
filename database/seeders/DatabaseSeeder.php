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
        User::factory()->count(3)->create([
            'role' => UserRole::HR->value,
        ]);

        User::factory()->count(5)->create([
            'role' => UserRole::Manager->value,
        ]);

        User::factory()->count(10)->create([
            'role' => UserRole::Worker->value,
        ]);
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
            'name' => 'Jori Allkaj',
            'email' => 'joriallkaj@gmail.com',
            'role' => UserRole::HR->value,
            'google_id' => '105828992241318265144',
            'avatar' => 'https://lh3.googleusercontent.com/a/ACg8ocJ83wKLSGn6i6j-e74mYhI0euh_wrl5sYqQLtIy4A2se7n1vw=s96-c',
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

        Team::factory()->count(4)->create([
            'manager_id' => Arr::random([1, 2, 3, 4]),
        ]);


        // $this->call([
        //     TeamSeeder::class,
        //     UserSeeder::class,
        //     LeaveRequestSeeder::class,
        //     CheckinSeeder::class,
        //     HistoryLogSeeder::class,
        // ]);

        // User::factory()->create([
        //     'name' => 'Manager Mark',
        //     'email' => 'manager@example.com',
        //     'role' => UserRole::Manager->value,
        //     'google_id' => 'manager-google-id',
        //     'team_id' => Team::first()?->id,
        //     'leave_days_current' => 15,
        //     'leave_days_previous' => 5,
        // ]);

        // User::factory()->create([
        //     'name' => 'Worker Wendy',
        //     'email' => 'worker@example.com',
        //     'role' => UserRole::Worker->value,
        //     'google_id' => 'worker-google-id',
        //     'team_id' => Team::first()?->id,
        //     'leave_days_current' => 20,
        //     'leave_days_previous' => 0,
        // ]);
    }
}
