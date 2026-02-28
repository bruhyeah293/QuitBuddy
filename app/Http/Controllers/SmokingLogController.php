<?php

namespace App\Http\Controllers;

use App\Models\SmokingLog;
use App\Services\PlanGeneratorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SmokingLogController extends Controller
{
    public function __construct(private PlanGeneratorService $planGenerator) {}

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'cigarettes_count' => ['required', 'integer', 'min:0', 'max:200'],
            'date'             => ['sometimes', 'date', 'before_or_equal:today'],
        ]);

        $user = Auth::user();
        $date = $validated['date'] ?? now()->toDateString();

        // Upsert log for this date
        SmokingLog::updateOrCreate(
            ['user_id' => $user->id, 'date' => $date],
            ['cigarettes_count' => $validated['cigarettes_count']]
        );

        // If user has no plan, generate one based on this count as baseline
        if ($user->plans()->count() === 0) {
            $baseline = max($validated['cigarettes_count'], 1);
            $this->planGenerator->generate($user, $baseline);
        }

        return redirect()->route('dashboard')
            ->with('success', 'Smoking log saved! Keep going — you\'re doing great!');
    }
}
