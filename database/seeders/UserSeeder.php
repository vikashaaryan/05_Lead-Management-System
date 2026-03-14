<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Solution 1: Disable foreign key checks (quick fix)
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        
        // Truncate the table
        User::truncate();
        
        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // Alternative Solution 2: If you want to preserve related data
        // User::query()->delete(); // This will work with foreign keys if onDelete('cascade') is set
        
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'leader_id' => null,
            'email_verified_at' => now(),
        ]);

        $leader1 = User::create([
            'name' => 'Sarah Johnson',
            'email' => 'sarah@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'team_leader',
            'leader_id' => null,
            'email_verified_at' => now(),
        ]);

        $leader2 = User::create([
            'name' => 'David Clark',
            'email' => 'david@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'team_leader',
            'leader_id' => null,
            'email_verified_at' => now(),
        ]);

        // Sales team under Sarah (leader1)
        User::create([
            'name' => 'Mike Ross',
            'email' => 'mike@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'sales',
            'leader_id' => $leader1->id,
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Emma Watson',
            'email' => 'emma@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'sales',
            'leader_id' => $leader1->id,
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'John Smith',
            'email' => 'john@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'sales',
            'leader_id' => $leader1->id,
            'email_verified_at' => now(),
        ]);

        // Sales team under David (leader2)
        User::create([
            'name' => 'Lisa Ray',
            'email' => 'lisa@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'sales',
            'leader_id' => $leader2->id,
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Alex Brown',
            'email' => 'alex@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'sales',
            'leader_id' => $leader2->id,
            'email_verified_at' => now(),
        ]);

        // Optional: Add a test user without verified email
        User::create([
            'name' => 'Test User',
            'email' => 'test@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'sales',
            'leader_id' => $leader1->id,
            'email_verified_at' => null, // Unverified email
        ]);

        $this->command->info('Users seeded successfully!');
    }
}