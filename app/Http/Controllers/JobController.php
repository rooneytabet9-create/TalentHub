<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;

class JobController extends Controller
{
    /**
     * Display a listing of published jobs with filters for public view
     */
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
            ->when($request->filled('speciality'), fn($query) => $query->where('speciality', $request->speciality))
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
            ->paginate(15);

        return view('RMS.jobs', compact('jobs', 'departments'));
    }

    /**
     * Show the form for creating a new job posting
     */
    public function create()
    {
        $this->ensureEnterprise();

        return view('RMS.create');
    }

    /**
     * Store a newly created job posting in the database
     */
    public function store(Request $request)
    {
        $this->ensureEnterprise();

        $validated = $this->validateJobData($request);

        $job = new Job($validated);
        $job->enterprise_id = auth()->user()->enterprise->id;
        $job->save();

        return redirect()->route('admin.enterprises.index')
            ->with('success', 'Job posting created successfully.');
    }

    /**
     * Display the specified job posting
     */
    public function show(Job $job)
    {
        return view('RMS.job', compact('job'));
    }

    /**
     * Show the form for editing the specified job posting
     */
    public function edit(Job $job)
    {
        $this->authorizeJob($job);

        return view('RMS.edit', compact('job'));
    }

    /**
     * Update the specified job posting in the database
     */
    public function update(Request $request, Job $job)
    {
        $this->authorizeJob($job);

        $validated = $this->validateJobData($request);

        $job->update($validated);

        return redirect()->route('admin.enterprises.index')
            ->with('success', 'Job posting updated successfully.');
    }

    /**
     * Remove the specified job posting from the database
     */
    public function destroy(Job $job)
    {
        $this->authorizeJob($job);

        $job->delete();

        return redirect()->route('admin.enterprises.index')
            ->with('success', 'Job posting deleted successfully.');
    }

    /**
     * Validate job posting data with comprehensive rules
     */
    private function validateJobData(Request $request)
    {
        return $request->validate([
            'title' => 'required|string|max:255|min:5',
            'speciality' => 'required|string|max:150|min:3',
            'employment_type' => 'required|string|in:full-time,part-time,contract',
            'description' => 'required|string|min:20',
            'requirements' => 'required|string|min:20',
            'salary_min' => 'nullable|numeric|min:0|regex:/^\d+(\.\d{1,2})?$/',
            'salary_max' => 'nullable|numeric|min:0|regex:/^\d+(\.\d{1,2})?$/|gte:salary_min',
            'deadline' => 'nullable|date|after:today',
            'status' => 'required|string|in:Draft,Pending Approval,Published',
            'department' => 'nullable|string|max:150',
            'location' => 'nullable|string|max:150',
            'benefits' => 'nullable|string|max:1000',
        ], [
            'title.required' => 'Job title is required.',
            'title.min' => 'Job title must be at least 5 characters.',
            'title.max' => 'Job title cannot exceed 255 characters.',
            'speciality.required' => 'Speciality/Field is required.',
            'speciality.min' => 'Speciality must be at least 3 characters.',
            'employment_type.required' => 'Employment type must be selected.',
            'employment_type.in' => 'Employment type must be full-time, part-time, or contract.',
            'description.required' => 'Job description is required.',
            'description.min' => 'Job description must be at least 20 characters.',
            'requirements.required' => 'Job requirements are required.',
            'requirements.min' => 'Requirements must be at least 20 characters.',
            'salary_max.gte' => 'Maximum salary must be greater than or equal to minimum salary.',
            'deadline.after' => 'Application deadline must be a future date.',
            'status.required' => 'Job status is required.',
            'status.in' => 'Job status must be Draft, Pending Approval, or Published.',
        ]);
    }

    /**
     * Verify that the authenticated user is an enterprise
     */
    private function ensureEnterprise()
    {
        if (!auth()->check() || !auth()->user()->isEnterprise()) {
            abort(403, 'Only enterprise users can create job postings.');
        }

        if (!auth()->user()->enterprise) {
            abort(403, 'Please complete your enterprise profile before creating job postings.');
        }
    }

    /**
     * Authorize that the authenticated user owns the job
     */
    private function authorizeJob(Job $job)
    {
        $this->ensureEnterprise();

        if ($job->enterprise_id !== auth()->user()->enterprise->id) {
            abort(403, 'You are not authorized to perform this action.');
        }
    }
}
