<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;
use App\Models\News;

class StudentController extends Controller
{
    public function dashboard()
    {
        $student = auth()->user();

        $application = Application::where('email', $student->email)
            ->latest()
            ->first();

        $news = News::where('status', 'published')
            ->latest()
            ->take(5)
            ->get();
        $pendingApplications = Application::where('status', 'Pending')->count();

        return view('student.dashboard', compact(
            'student',
            'application',
            'news',
            'pendingApplications'
        ));
    }
    
    public function myProgram()
    {
        $user = auth()->user();
        $application = Application::with('program')
            ->where('student_user_id', $user->id)
            ->firstOrFail();
        $pendingApplications = Application::where('status', 'Pending')->count();

        return view('student.my-program', compact('application', 'pendingApplications'));
    }

    public function announcements(Request $request)
    {
        $announcements = News::where('status', 'published')
            ->when($request->search, function ($query) use ($request) {
                $query->where('title', 'like', '%' . $request->search . '%');
            })
            ->latest()
            ->paginate(6)
            ->withQueryString();
        $pendingApplications = Application::where('status', 'Pending')->count();

        return view('student.announcements.index', compact('announcements', 'pendingApplications'));
    }

    public function showAnnouncement(News $news)
    {
        abort_if($news->status !== 'published', 404);

        $latestNews = News::where('status', 'published')
            ->where('id', '!=', $news->id)
            ->latest()
            ->take(4)
            ->get();
        $pendingApplications = Application::where('status', 'Pending')->count();

        return view('student.announcements.show', compact('news', 'latestNews', 'pendingApplications'));
    }
}
