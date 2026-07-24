<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProgramController extends Controller
{
    public function index()
    {
        $programs = Program::latest()->paginate(9);

        $totalPrograms = Program::count();
        $openPrograms = Program::where('is_open', true)->count();
        $closedPrograms = Program::where('is_open', false)->count();
        $pendingApplications = Application::where('status', 'Pending')->count();


        return view('admin.programs.index', compact(
            'programs',
            'totalPrograms',
            'openPrograms',
            'closedPrograms',
            'pendingApplications'
        ));
    }

    public function create()
    {
        $pendingApplications = Application::where('status', 'Pending')->count();
        return view('admin.programs.create', compact('pendingApplications'));
    }

    public function store(Request $request)
    {

        $data = $request->validate([
            'name' => 'required|max:255',
            'description' => 'required',
            'duration' => 'required|max:100',
            'study_mode' => 'required|max:100',
            'image' => 'required',
            'is_open' => 'required|boolean',
        ]);

        $data['image'] = $request->file('image')->store('programs', 'public');

        Program::create($data);

        return redirect()
            ->route('admin.programs.index')
            ->with('success', 'Program created successfully.');
    }

    public function show(Program $program)
    {
        $pendingApplications = Application::where('status', 'Pending')->count();
        return view('admin.programs.show', compact('program', 'pendingApplications'));
    }

    public function edit(Program $program)
    {
        $pendingApplications = Application::where('status', 'Pending')->count();
        return view('admin.programs.edit', compact('program', 'pendingApplications'));
    }

    public function update(Request $request, Program $program)
    {
        $data = $request->validate([
            'name' => 'required|max:255',
            'description' => 'required',
            'duration' => 'required|max:100',
            'study_mode' => 'required|max:100',
            'is_open' => 'required|boolean',
            'image' => 'nullable|image',
        ]);

        if ($request->hasFile('image')) {

            if ($program->image && Storage::disk('public')->exists($program->image)) {
                Storage::disk('public')->delete($program->image);
            }

            $data['image'] = $request->file('image')->store('programs', 'public');
        }

        $program->update($data);

        return redirect()
            ->route('admin.programs.index')
            ->with('success', 'Program updated successfully.');
    }

    public function destroy(Program $program)
    {
        if (
            $program->image &&
            Storage::disk('public')->exists($program->image)
        ) {

            Storage::disk('public')->delete($program->image);
        }

        $program->delete();

        return redirect()
            ->route('admin.programs.index')
            ->with('success', 'Program deleted successfully.');
    }
}
