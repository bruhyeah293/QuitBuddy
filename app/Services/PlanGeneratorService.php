<?php

namespace App\Services;

use App\Models\Plan;
use App\Models\User;

class PlanGeneratorService
{
    /**
     * Generate a 14-day quit plan for a user.
     * Linearly decreases from baseline cigarettes to 0.
     */
    public function generate(User $user, int $baselineCigarettes = 14, int $days = 14): void
    {
        // Enforce minimum of 2 days so the linear-decrease formula never
        // divides by zero (denominator = $days - 1).
        $days = max(2, $days);

        // Remove existing plan
        Plan::where('user_id', $user->id)->delete();

        $plans = [];

        for ($day = 1; $day <= $days; $day++) {
            // Linear decrease: day 1 = baseline, day $days = 0
            $target = (int) round($baselineCigarettes * (1 - ($day - 1) / ($days - 1)));

            $plans[] = [
                'user_id'           => $user->id,
                'day_number'        => $day,
                'target_cigarettes' => max(0, $target),
                'created_at'        => now(),
                'updated_at'        => now(),
            ];
        }

        Plan::insert($plans);
    }
}
