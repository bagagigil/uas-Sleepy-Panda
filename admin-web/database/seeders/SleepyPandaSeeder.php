<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\SleepJournal;
use App\Models\InsomniaAlert;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class SleepyPandaSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Anthony',
            'email' => 'admin@sleepypanda.com',
            'password' => Hash::make('password'),
            'gender' => 'male',
            'phone' => '+62123456789',
            'status' => 'active',
            'avg_sleep_duration' => 7.5,
            'sleep_quality' => 85,
            'last_active' => now(),
        ]);

        // Create sample users
        $genders = ['male', 'female'];
        $statuses = ['active', 'inactive'];
        
        for ($i = 1; $i <= 50; $i++) {
            $gender = $genders[array_rand($genders)];
            $status = $statuses[array_rand($statuses)];
            
            $user = User::create([
                'name' => 'User ' . $i,
                'email' => 'user' . $i . '@example.com',
                'password' => Hash::make('password'),
                'gender' => $gender,
                'phone' => '+6212345678' . str_pad($i, 2, '0', STR_PAD_LEFT),
                'status' => $status,
                'avg_sleep_duration' => rand(5, 9) + (rand(0, 60) / 60),
                'sleep_quality' => rand(60, 95),
                'last_active' => Carbon::now()->subDays(rand(0, 30)),
            ]);

            // Create sleep journals for this user
            $startDate = Carbon::now()->subMonths(3);
            for ($j = 0; $j < 90; $j++) {
                $sleepDate = $startDate->copy()->addDays($j);
                $sleepTime = Carbon::createFromTime(rand(20, 23), rand(0, 59), 0);
                $wakeTime = $sleepTime->copy()->addHours(rand(6, 9))->addMinutes(rand(0, 59));
                $duration = $sleepTime->diffInMinutes($wakeTime);
                
                SleepJournal::create([
                    'user_id' => $user->id,
                    'sleep_date' => $sleepDate,
                    'sleep_time' => $sleepTime->format('H:i:s'),
                    'wake_time' => $wakeTime->format('H:i:s'),
                    'duration_minutes' => $duration,
                    'quality' => rand(70, 95),
                ]);
            }

            // Create some insomnia alerts for some users
            if (rand(1, 10) <= 3) {
                InsomniaAlert::create([
                    'user_id' => $user->id,
                    'hours_without_sleep' => rand(20, 40),
                    'avg_duration_minutes' => rand(60, 120),
                    'status_message' => 'Tidak Tidur selama ' . rand(20, 40) . ' jam terakhir',
                    'is_resolved' => rand(0, 1) === 1,
                    'alerted_at' => Carbon::now()->subDays(rand(0, 7))->subHours(rand(0, 23)),
                ]);
            }
        }
    }
}
