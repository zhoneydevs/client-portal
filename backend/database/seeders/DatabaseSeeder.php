<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'manager@example.com'],
            [
                'name' => 'Project Manager',
                'password' => Hash::make('password'),
                'role' => 'manager',
            ]
        );
        User::updateOrCreate(
            ['email' => 'client@example.com'],
            [
                'name' => 'Client User',
                'password' => Hash::make('password'),
                'role' => 'client',
            ]
        );
        // Mock employees for assignee dropdown
        $employees = [
            ['email' => 'alice@example.com', 'name' => 'Alice Dev'],
            ['email' => 'bob@example.com', 'name' => 'Bob QA'],
            ['email' => 'carol@example.com', 'name' => 'Carol Design'],
        ];
        foreach ($employees as $e) {
            User::updateOrCreate(
                ['email' => $e['email']],
                [
                    'name' => $e['name'],
                    'password' => Hash::make('password'),
                    'role' => 'client',
                ]
            );
        }
    }
}
