<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\DeveloperProfile;
use App\Models\Job;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function store(Request $request, Job $job)
    {
        $credentialApply = $request->boolean('credential_apply');

        if (! auth()->user()->isFreelancer() && ! $credentialApply) {
            return back()->with('error', 'Only developers can apply to jobs.');
        }

        if ($credentialApply) {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'subject' => 'required|string|max:255',
                'description' => 'required|string',
                'cv' => 'required|file|mimes:pdf,doc,docx|max:2048',
            ]);

            auth()->user()->update([
                'name' => $request->input('name'),
                'email' => $request->input('email'),
            ]);
        } else {
            $request->validate([
                'cover_letter' => 'nullable|string',
            ]);
        }

        $profile = DeveloperProfile::firstOrCreate(
            ['user_id' => auth()->id()],
            [
                'headline' => 'Developer profile',
                'status' => 'published',
            ]
        );

        if ($credentialApply) {
            $profile->update([
                'headline' => $request->input('subject'),
                'summary' => $request->input('description'),
            ]);

            if ($request->hasFile('cv')) {
                $path = $request->file('cv')->store('cvs', 'public');
                $profile->update(['portfolio_url' => asset('storage/' . $path)]);
            }
        }

        if (Application::where('job_id', $job->id)->where('developer_profile_id', $profile->id)->exists()) {
            return back()->with('warning', 'You have already applied to this job.');
        }

        $application = new Application([
            'job_id' => $job->id,
            'developer_profile_id' => $profile->id,
            'cover_letter' => $credentialApply ? $request->input('description') : $request->input('cover_letter'),
            'status' => 'pending',
        ]);

        $application->save();

        return back()->with('success', 'Your application was submitted successfully.');
    }

    public function updateStatus(Request $request, Application $application)
    {
        if (! auth()->user()->isEnterprise()) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:pending,review,interview,accepted,rejected',
        ]);

        $application->update(['status' => $request->status]);

        return back()->with('success', 'Application status updated.');
    }
}
