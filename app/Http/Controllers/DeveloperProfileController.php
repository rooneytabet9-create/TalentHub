<?php

namespace App\Http\Controllers;

use App\Models\DeveloperProfile;
use Illuminate\Http\Request;

class DeveloperProfileController extends Controller
{
    public function edit()
    {
        $profile = DeveloperProfile::firstOrNew(['user_id' => auth()->id()]);

        return view('RMS.profile', compact('profile'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'headline' => 'nullable|string|max:255',
            'summary' => 'nullable|string',
            'skills' => 'nullable|string',
            'experience' => 'nullable|string',
            'education' => 'nullable|string',
            'portfolio_url' => 'nullable|url',
            'resume_text' => 'nullable|string',
        ]);

        $profile = DeveloperProfile::updateOrCreate(
            ['user_id' => auth()->id()],
            $validated
        );

        return redirect()->route('candidates')->with('success', 'Your CV profile has been saved.');
    }
}
