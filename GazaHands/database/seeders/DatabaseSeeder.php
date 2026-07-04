<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@sawaed.ps',
            'password' => Hash::make('111222'),
            'role' => 'admin',
        ]);
         User::create([
            'name' => 'organization',
            'email' => 'organization@sawaed.ps',
            'password' => Hash::make('333444'),
            'role' => 'organization',
        ]);
         User::create([
            'name' => 'supplier',
            'email' => 'supplier@sawaed.ps',
            'password' => Hash::make('555666'),
            'role' => 'supplier',
        ]);
        User::create([
            'name'=>'worker1',
            'email'=>'worker@sawaed.ps',
            'password' => Hash::make('777888'),
            'role' => 'worker',
        ]);

    }
}
