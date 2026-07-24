<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\News;
use App\Models\Program;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{

    public function globalSearch(Request $request)
    {
        $search = trim($request->search);

        // Search application number
        $application = Application::where('application_number', 'like', "%{$search}%")->first();

        if ($application) {
            return redirect()->route('admin.applications.show', $application);
        }

        // Search program
        $program = Program::where('name', 'like', "%{$search}%")->first();

        if ($program) {
            return redirect()->route('admin.programs.index', ['search' => $search]);
        }

        // Search user
        $user = User::where('name', 'like', "%{$search}%")->first();

        if ($user) {
            return redirect()->route('admin.students.index', ['search' => $search]);
        }

        // Search news
        $news = News::where('title', 'like', "%{$search}%")->first();

        if ($news) {
            return redirect()->route('admin.news.index', ['search' => $search]);
        }

        return back()->with('error', 'No results found.');
    }
    public function dashboard()
    {
        $programStatistics = Program::withCount('applications')
            ->orderByDesc('applications_count')
            ->take(4)
            ->get();
        $totalApplications = Application::count();
        foreach ($programStatistics as $program) {
            $program->percentage = $totalApplications
                ? round(($program->applications_count / $totalApplications) * 100)
                : 0;
        }
        $monthlyApplications = [];
        for ($month = 1; $month <= 12; $month++) {
            $monthlyApplications[] = Application::whereYear('created_at', date('Y'))
                ->whereMonth('created_at', $month)->count();
        }
        $recentApplications = Application::with('program')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', [
            'totalApplications' => Application::count(),
            'pendingApplications' => Application::where('status', 'Pending')->count(),
            'approvedApplications' => Application::where('status', 'Approved')->count(),
            'rejectedApplications' => Application::where('status', 'Rejected')->count(),
            'totalPrograms' => Program::count(),
            'totalStudents' => User::where('role', 'student')->count(),
            'programStatistics' => $programStatistics,
            'monthlyApplications' => $monthlyApplications,
            'recentApplications' => $recentApplications,
        ]);
    }
}
