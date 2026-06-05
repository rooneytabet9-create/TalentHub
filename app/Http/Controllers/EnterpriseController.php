<?php

namespace App\Http\Controllers;

use App\Models\Enterprise;
use App\Models\User;
use Illuminate\Http\Request;

class EnterpriseController extends Controller
{
    /**
     * Display a listing of enterprises.
     */
    public function index()
    {
        $enterprises = Enterprise::with('user')->paginate(15);
        return view('admin.enterprises.index', compact('enterprises'));
    }

    /**
     * Show the form for creating a new enterprise.
     */
    public function create()
    {
        return view('admin.enterprises.create');
    }

    /**
     * Store a newly created enterprise in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:enterprises,email',
            'phone' => 'nullable|string|max:20',
            'website' => 'nullable|url',
            'description' => 'nullable|string',
            'industry' => 'nullable|string|max:100',
            'company_size' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Create a user account for the enterprise
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt('enterprise123'), // Default password
            'role' => 'enterprise',
        ]);

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('enterprises', 'public');
            $validated['logo'] = $logoPath;
        }

        $validated['user_id'] = $user->id;
        Enterprise::create($validated);

        return redirect()->route('admin.enterprises.index')->with('success', 'Enterprise created successfully');
    }

    /**
     * Display the specified enterprise.
     */
    public function show(Enterprise $enterprise)
    {
        return view('admin.enterprises.show', compact('enterprise'));
    }

    /**
     * Show the form for editing the specified enterprise.
     */
    public function edit(Enterprise $enterprise)
    {
        return view('admin.enterprises.edit', compact('enterprise'));
    }

    /**
     * Update the specified enterprise in storage.
     */
    public function update(Request $request, Enterprise $enterprise)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:enterprises,email,' . $enterprise->id,
            'phone' => 'nullable|string|max:20',
            'website' => 'nullable|url',
            'description' => 'nullable|string',
            'industry' => 'nullable|string|max:100',
            'company_size' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:active,inactive,suspended',
        ]);

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('enterprises', 'public');
            $validated['logo'] = $logoPath;
        }

        $enterprise->update($validated);

        // Update related user record
        $enterprise->user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return redirect()->route('admin.enterprises.show', $enterprise)->with('success', 'Enterprise updated successfully');
    }

    /**
     * Remove the specified enterprise from storage.
     */
    public function destroy(Enterprise $enterprise)
    {
        $user = $enterprise->user;
        $enterprise->delete();
        $user->delete();

        return redirect()->route('admin.enterprises.index')->with('success', 'Enterprise deleted successfully');
    }
}
