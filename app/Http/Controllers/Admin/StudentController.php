<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\User;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'student')
            ->with('application.program');

        // Search
        if ($request->search) {

            $query->where(function ($q) use ($request) {

                $q->where('name', 'like', "%{$request->search}%")
                    ->orWhere('email', 'like', "%{$request->search}%");
            });
        }

        // Status filter
        if ($request->status && $request->status !== 'all') {

            $query->where('status', $request->status);
        }

        // Program filter
        if ($request->program && $request->program !== 'all') {

            $query->whereHas('application', function ($q) use ($request) {

                $q->where('program_id', $request->program);
            });
        }

        $students = $query->latest()->paginate(10)->withQueryString();
        $studentQuery = User::where('role', 'student');

        return view('admin.students.index', [
            'students' => $students,
            'totalStudents' => (clone $studentQuery)->count(),

            'activeStudents' => (clone $studentQuery)
                ->where('status', 'active')
                ->count(),

            'inactiveStudents' => (clone $studentQuery)
                ->where('status', 'inactive')
                ->count(),

            'programs' => Program::orderBy('name')->get(),
            'pendingApplications' => Application::where('status', 'Pending')->count(),
        ]);
    }

    public function show(User $student)
    {
        $pendingApplications = Application::where('status', 'Pending')->count();
        $student->load('application.program');
        return view('admin.students.show', compact('student', 'pendingApplications'));
    }

    public function edit(User $student)
    {
        $student->load('application');
        $pendingApplications = Application::where('status', 'Pending')->count();

        return view('admin.students.edit', compact('student', 'pendingApplications'));
    }
    public function update(Request $request, User $student)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|unique:users,email,' . $student->id,
            'phone'   => 'required|max:30',
            'address' => 'required|max:255',
            'photo'   => 'nullable|image|max:2048',
        ]);

        //  Update Users Table
        $student->update([
            'name'  => $validated['name'],
            'email' => $validated['email'],
        ]);

        //  Update Applications Table
        if ($student->application) {

            $applicationData = [
                'full_name' => $validated['name'],
                'email'     => $validated['email'],
                'phone'     => $validated['phone'],
                'address'   => $validated['address'],
            ];

            if ($request->hasFile('photo')) {

                if (
                    $student->application->photo &&
                    Storage::disk('public')->exists($student->application->photo)
                ) {
                    Storage::disk('public')->delete($student->application->photo);
                }

                $applicationData['photo'] = $request
                    ->file('photo')
                    ->store('students', 'public');
            }

            $student->application->update($applicationData);
        }

        return redirect()
            ->route('admin.students.show', $student)
            ->with('success', 'Student updated successfully.');
    }
    public function toggleStatus(User $student)
    {
        $student->status =
            $student->status == 'active'
            ? 'inactive'
            : 'active';

        $student->save();

        return back()->with(
            'success',
            'Student status updated successfully.'
        );
    }
}
