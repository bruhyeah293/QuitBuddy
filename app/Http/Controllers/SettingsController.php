<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(): View
    {
        $user    = Auth::user();
        $setting = $user ? $user->setting : null;

        return view('settings.index', compact('setting'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'price_per_pack'      => ['required', 'numeric', 'min:0.01', 'max:999.99'],
            'cigarettes_per_pack' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $user = Auth::user();

        $user->setting()->updateOrCreate(
            ['user_id' => $user->id],
            $validated
        );

        return redirect()->route('settings.index')
            ->with('success', 'Settings saved successfully!');
    }
}
