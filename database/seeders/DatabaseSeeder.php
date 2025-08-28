<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * 
     * This method calls all the individual seeders to populate
     * the database with sample data for testing and development.
     *
     * @return void
     */
    public function run()
    {
        // Call UserSeeder to create sample users
        $this->call([
            UserSeeder::class,
        ]);
    }
}
