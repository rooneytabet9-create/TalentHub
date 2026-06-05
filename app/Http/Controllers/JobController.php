<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index(Request $request)
    {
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

        return view('RMS.jobs', compact('jobs', 'departments'));
    }

    public function create()
    {
        return view('RMS.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'department' => 'nullable|string|max:150',
            'location' => 'nullable|string|max:150',
            'employment_type' => 'nullable|string|max:150',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'benefits' => 'nullable|string',
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|min:0',
            'deadline' => 'nullable|date',
            'status' => 'required|string|in:Draft,Pending Approval,Published',
        ]);

        $job = new Job($validated);

        if (auth()->check() && auth()->user()->isEnterprise() && auth()->user()->enterprise) {
            $job->enterprise_id = auth()->user()->enterprise->id;
        }

        $job->save();

        return redirect()->route('jobs')->with('success', 'Job posting created successfully.');
    }

    public function show(Job $job)
    {
        return view('RMS.job', compact('job'));
    }
}
