<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\DeveloperProfile;
use App\Models\Job;
use Illuminate\Http\Request;

class RmsController extends Controller
{
    public function index()
    {
        return view('RMS.index');
    }

    public function dashboard(Request $request)
      {
        $user = auth()->user();

        if ($user && $user->isEnterprise()) {
            return redirect()->route('admin.enterprises.index');
        }

        $departments = Job::whereNotNull('department')
            ->where('department', '<>', '')
            ->distinct()
            ->pluck('department');

        $jobs = Job::with('enterprise')
            ->where('status', 'Published')
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where(function ($query) use ($request) {
                    $query->where('title', 'like', '%'.$request->q.'%')
                          ->orWhere('description', 'like', '%'.$request->q.'%');
                });
            })
            ->when($request->filled('department'), fn($query) => $query->where('department', $request->department))
            ->when($request->filled('remote'), function ($query) use ($request) {
                if ($request->remote === 'yes') {
                    return $query->where('location', 'like', '%Remote%');
                }

                return $query->where('location', 'not like', '%Remote%');
            })
            ->when($request->filled('employment_type'), fn($query) => $query->where('employment_type', $request->employment_type))
            ->when($request->filled('posted_from'), fn($query) => $query->whereDate('created_at', '>=', $request->posted_from))
            ->when($request->filled('deadline_to'), fn($query) => $query->whereDate('deadline', '<=', $request->deadline_to))
            ->when($request->filled('min_price'), fn($query) => $query->where('salary_min', '>=', $request->min_price))
            ->when($request->filled('max_price'), fn($query) => $query->where('salary_max', '<=', $request->max_price))
            ->orderBy('created_at', 'desc')
            ->get();

        $applications = Application::with(['job.enterprise', 'developerProfile.user'])
            ->whereHas('developerProfile', fn ($query) => $query->where('user_id', $user->id))
            ->get();

        $metrics = [
            'available_jobs' => $jobs->count(),
            'applied' => $applications->count(),
            'pending' => $applications->where('status', 'pending')->count(),
            'rejected' => $applications->where('status', 'rejected')->count(),
            'accepted' => $applications->where('status', 'accepted')->count(),
        ];

        return view('RMS.dashboard', compact('jobs', 'applications', 'metrics', 'departments'));
    }
    public function enterpriseDashboard()

    {
        $user = auth()->user();

        if (! $user || ! $user->isEnterprise()) {
            abort(403);
        }

        if (! $user->enterprise) {
            $user->enterprise()->create([
                'name' => $user->name,
                'email' => $user->email,
                'status' => 'active',
            ]);
            $user->refresh();
        }

        $enterpriseId = $user->enterprise->id;

        $jobs = Job::with('applications')
            ->where('enterprise_id', $enterpriseId)
            ->orderBy('created_at', 'desc')
            ->get();

        $applications = Application::with(['job.enterprise', 'developerProfile.user'])
            ->whereHas('job', fn ($query) => $query->where('enterprise_id', $enterpriseId))
            ->get();

        $recentApplicants = $applications->sortByDesc('created_at')->take(6);

        $statusCounts = [
            'pending' => $applications->where('status', 'pending')->count(),
            'review' => $applications->where('status', 'review')->count(),
            'interview' => $applications->where('status', 'interview')->count(),
            'accepted' => $applications->where('status', 'accepted')->count(),
            'rejected' => $applications->where('status', 'rejected')->count(),
        ];

        $metrics = [
            'open_jobs' => $jobs->count(),
            'total_applications' => $applications->count(),
            'published_jobs' => $jobs->where('status', 'Published')->count(),
            'recent_applicants' => $recentApplicants->count(),
        ];

        return view('admin.enterprises.dashboard', compact(
            'jobs',
            'applications',
            'recentApplicants',
            'statusCounts',
            'metrics'
        ));
    }

    public function jobs()
    {
        $user = auth()->user();

        if ($user && $user->isEnterprise() && $user->enterprise) {
            $jobs = Job::with(['enterprise', 'applications'])
                ->where('enterprise_id', $user->enterprise->id)
                ->orderBy('created_at', 'desc')
                ->get();
        } else {
            $jobs = Job::with(['enterprise', 'applications'])
                ->where('status', 'Published')
                ->orderBy('created_at', 'desc')
                ->get();
        }

        return view('RMS.jobs', compact('jobs'));
    }

    public function createJob()
    {
        return view('RMS.create');
    }

    public function candidates()
    {
        if (auth()->check() && auth()->user()->isEnterprise()) {
            $profiles = DeveloperProfile::with('user')->get();
        } else {
            $profiles = DeveloperProfile::with('user')
                ->where('user_id', auth()->id())
                ->get();
        }

        return view('RMS.candidates', compact('profiles'));
    }

    public function applications()
    {
        if (auth()->check() && auth()->user()->isEnterprise()) {
            $enterpriseId = auth()->user()->enterprise?->id;
            $applications = Application::with(['job.enterprise', 'developerProfile.user'])
                ->whereHas('job', fn ($query) => $query->where('enterprise_id', $enterpriseId))
                ->get();
        } else {
            $applications = Application::with(['job.enterprise', 'developerProfile.user'])
                ->whereHas('developerProfile', fn ($query) => $query->where('user_id', auth()->id()))
                ->get();
        }

        return view('RMS.applications', compact('applications'));
    }

    public function interviews(Request $request)
    {
        $user = auth()->user();

        $query = Application::with(['job.enterprise', 'developerProfile.user']);

        if ($user && $user->isEnterprise() && $user->enterprise) {
            $query->whereHas('job', fn ($q) => $q->where('enterprise_id', $user->enterprise->id));
        } else {
            $query->whereHas('developerProfile', fn ($q) => $q->where('user_id', $user->id));
        }

        // Only interview-stage applications
        $query->whereIn('status', ['interview', 'pending', 'accepted']);

        // Search by job title or candidate name
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->whereHas('job', fn ($j) => $j->where('title', 'like', "%{$search}%"))
                  ->orWhereHas('developerProfile.user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
            });
        }

        // Filter by status
        if ($request->filled('status') && in_array($request->status, ['interview', 'pending', 'accepted'])) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        // Filter by department
        if ($request->filled('department')) {
            $query->whereHas('job', fn ($j) => $j->where('department', $request->department));
        }

        $interviews = $query->orderBy('created_at', 'desc')->get();

        $departments = \App\Models\Job::whereNotNull('department')
            ->where('department', '<>', '')
            ->distinct()
            ->pluck('department');

        $counts = [
            'all'      => $interviews->count(),
            'pending'  => $interviews->where('status', 'pending')->count(),
            'interview'=> $interviews->where('status', 'interview')->count(),
            'accepted' => $interviews->where('status', 'accepted')->count(),
        ];

        return view('RMS.interviews', compact('interviews', 'departments', 'counts'));
    }

    public function offers()
    {
        return view('RMS.offers');
    }

    public function reports()
    {
        return view('RMS.reports');
    }

    public function enterpriseApplicants()
    {
        $user = auth()->user();
        if (!$user || !$user->isEnterprise()) {
            abort(403);
        }

        if (!$user->enterprise) {
            $user->enterprise()->create([
                'name' => $user->name,
                'email' => $user->email,
                'status' => 'active',
            ]);
            $user->refresh();
        }

        $enterpriseId = $user->enterprise->id;

        $applications = Application::with(['job.enterprise', 'developerProfile.user'])
            ->whereHas('job', fn ($query) => $query->where('enterprise_id', $enterpriseId))
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.enterprises.applicants', compact('applications'));
    }

    public function enterpriseInterviews()
    {
        $user = auth()->user();
        if (!$user || !$user->isEnterprise()) {
            abort(403);
        }

        return view('admin.enterprises.interviews');
    }

    public function enterpriseReports()
    {
        $user = auth()->user();
        if (!$user || !$user->isEnterprise()) {
            abort(403);
        }

        return view('admin.enterprises.reports');
    }
}
