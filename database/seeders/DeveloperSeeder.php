<?php

namespace Database\Seeders;

use App\Models\Developer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DeveloperSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create default developer account
        Developer::firstOrCreate(
            ['email' => 'developer@apkmanager.com'],
            [
                'name' => 'Developer',
                'password' => Hash::make('developer123'),
            ]
        );

        $this->command->info('Default developer account created!');
        $this->command->info('Email: developer@apkmanager.com');
        $this->command->info('Password: developer123');
    }
}
