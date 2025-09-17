<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash; // <-- Important: Import the Hash facade
use App\Models\User; // <-- Important: Import the User model
use App\Models\Branch; // <-- Important: Import the Branch model

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get the first branch from the database.
        // This assumes you have already run your BranchSeeder.
        $branch = Branch::first();

        // If a branch exists, create a test user for it.
        if ($branch) {
            User::create([
                'branch_id' => $branch->id,
                'username' => 'testuser',
                'password' => Hash::make('password'), // <-- This is the crucial part!
            ]);

            // Output a success message to the console
            $this->command->info('User "testuser" created successfully for branch "' . $branch->name . '".');

        } else {
            // Output a message if no branches are found
            $this->command->info('No branches found. Please seed the branches table first.');
        }
    }
}

