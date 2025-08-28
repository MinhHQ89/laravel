<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

/**
 * User Seeder - Creates sample users for testing
 * 
 * This seeder creates 5 sample users with English names,
 * valid email addresses, and international phone numbers.
 * Data matches exactly with crud_simple sample data.
 * 
 * Purpose: Provide test data for CRUD operations
 */
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Creates 5 sample users with the following data:
     * - English names matching crud_simple
     * - Unique email addresses matching crud_simple
     * - International phone numbers matching crud_simple
     * - Default password for all users
     * - Sequential timestamps for consistent ordering
     * 
     * @return void
     */
    public function run()
    {
        // Sample users data - Matching crud_simple exactly
        $users = [
            [
                'name' => 'John Doe',
                'email' => 'john.doe@example.com',
                'phone' => '+1234567890',
                'password' => Hash::make('password123'),
                'created_at' => now()->subDays(5),
                'updated_at' => now()->subDays(5)
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane.smith@example.com',
                'phone' => '+0987654321',
                'password' => Hash::make('password123'),
                'created_at' => now()->subDays(4),
                'updated_at' => now()->subDays(4)
            ],
            [
                'name' => 'Bob Johnson',
                'email' => 'bob.johnson@example.com',
                'phone' => '+1122334455',
                'password' => Hash::make('password123'),
                'created_at' => now()->subDays(3),
                'updated_at' => now()->subDays(3)
            ],
            [
                'name' => 'Alice Brown',
                'email' => 'alice.brown@example.com',
                'phone' => '+5566778899',
                'password' => Hash::make('password123'),
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subDays(2)
            ],
            [
                'name' => 'Charlie Wilson',
                'email' => 'charlie.wilson@example.com',
                'phone' => '+9988776655',
                'password' => Hash::make('password123'),
                'created_at' => now()->subDays(1),
                'updated_at' => now()->subDays(1)
            ]
        ];

        // Create each user in the database
        foreach ($users as $userData) {
            User::create($userData);
        }

        // Output success message
        $this->command->info('5 sample users created successfully!');
    }
}
