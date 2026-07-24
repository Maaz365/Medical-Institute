<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $query = Application::with('program');

        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('application_number', 'like', "%{$search}%")
                    ->orWhere('full_name', 'like', "%{$search}%")
                    ->orWhereHas('program', function ($program) use ($search) {
                        $program->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $applications = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $total = Application::count();
        $pending = Application::where('status', 'Pending')->count();
        $approved = Application::where('status', 'Approved')->count();
        $rejected = Application::where('status', 'Rejected')->count();
        $pendingApplications = Application::where('status', 'Pending')->count();

        return view('admin.applications.index', compact(
            'applications',
            'total',
            'pending',
            'approved',
            'rejected',
            'pendingApplications'
        ));
    }

    public function show(Application $application)
    {
        $application->load(['program', 'student']);
        $pendingApplications = Application::where('status', 'Pending')->count();
        return view('admin.applications.show', compact('application', 'pendingApplications'));
    }

    public function update(Request $request, Application $application) {}

    public function destroy(Application $application) {}

    public function approve(Application $application)
    {
        if ($application->status !== 'Pending') {
            return back()->with('error', 'This application has already been processed.');
        }

        // Check if a student already exists
        $student = User::where('email', $application->email)->first();

        if (!$student) {

            $student = User::create([
                'name'     => $application->full_name,
                'email'    => $application->email,
                'password' => Hash::make(Str::random(40)), // temporary random password
                'role'     => 'student',
                'status'   => 'active',
            ]);

            // Generate password reset token
            $token = Password::createToken($student);

            // Send password setup email
            $student->sendPasswordResetNotification($token);
        }

        $application->update([
            'status'           => 'Approved',
            'student_user_id'  => $student->id,
            'rejection_reason' => null,
        ]);

        return redirect()
            ->route('admin.applications.show', $application)
            ->with('success', 'Application approved successfully. A password setup email has been sent to the student.');
    }

    public function reject(Request $request, Application $application)
    {
        if ($application->status !== 'pending') {
            return back()->with('error', 'This application has already been processed.');
        }

        $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        $application->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
        ]);

        return redirect()
            ->route('admin.applications.show', $application)
            ->with('success', 'Application rejected successfully.');
    }
}
