<?php

namespace Database\Seeders;

use App\Models\Plan;
use App\Models\Setting;
use App\Models\SmokingLog;
use App\Models\User;
use App\Services\PlanGeneratorService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        // Create demo user
        $user = User::updateOrCreate(
            ['email' => 'demo@quitbuddy.com'],
            [
                'name'     => 'Demo User',
                'password' => Hash::make('password'),
            ]
        );

        // Create default settings
        Setting::updateOrCreate(
            ['user_id' => $user->id],
            [
                'price_per_pack'      => 12.50,
                'cigarettes_per_pack' => 20,
            ]
        );

        // Generate 14-day decreasing plan (baseline = 14)
        $planGenerator = new PlanGeneratorService();
        $planGenerator->generate($user, 14, 14);

        // Generate 14 days of smoking logs with decreasing counts
        // Day 1 (14 days ago) = 14 cigarettes, Day 14 (today) = ~1 or 0
        SmokingLog::where('user_id', $user->id)->delete();

        $logs = [];
        for ($i = 13; $i >= 0; $i--) {
            $day = 14 - $i; // day 1 to 14
            $date = Carbon::today()->subDays($i)->toDateString();

            // Slightly randomized decreasing count to look realistic
            $base = (int) round(14 * (1 - ($day - 1) / 13));
            $variation = rand(-1, 1);
            $count = max(0, $base + $variation);

            $logs[] = [
                'user_id'          => $user->id,
                'date'             => $date,
                'cigarettes_count' => $count,
                'created_at'       => now(),
                'updated_at'       => now(),
            ];
        }

        SmokingLog::insert($logs);

        $this->command->info('Demo user created: demo@quitbuddy.com / password');
    }
}
