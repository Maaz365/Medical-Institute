<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdmissionRequirement;
use App\Models\Application;
use Illuminate\Http\Request;

class AdmissionRequirementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $requirements = AdmissionRequirement::orderBy('sort_order')->paginate(10);
        $pendingApplications = Application::where('status', 'Pending')->count();

        return view(
            'admin.requirements.index',
            compact('requirements', 'pendingApplications')
        );
    }

    public function create()
    {
        $pendingApplications = Application::where('status', 'Pending')->count();

        return view(
            'admin.requirements.create',
            compact('pendingApplications')
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|max:255',
            'sort_order' => 'required|integer',
            'status' => 'required|boolean',
        ]);

        AdmissionRequirement::create($data);

        return redirect()
            ->route('admin.requirements.index')
            ->with('success', 'Requirement added successfully.');
    }

    public function edit(AdmissionRequirement $admission_requirement)
    {
        $pendingApplications = Application::where('status', 'Pending')->count();

        return view(
            'admin.requirements.edit',
            compact('admission_requirement', 'pendingApplications')
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AdmissionRequirement $admission_requirement)
    {
        $data = $request->validate([
            'title' => 'required|max:255',
            'sort_order' => 'required|integer',
            'status' => 'required|boolean',
        ]);

        $admission_requirement->update($data);

        return redirect()
            ->route('admin.requirements.index')
            ->with('success', 'Requirement updated successfully.');
    }

    public function destroy(AdmissionRequirement $admission_requirement)
    {
        $admission_requirement->delete();

        return back()->with('success', 'Requirement deleted successfully.');
    }
}
