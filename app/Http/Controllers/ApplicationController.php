<?php

namespace App\Http\Controllers;

use App\Models\AboutSetting;
use App\Models\Application;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $query = Application::with('program');

        // Statistics
        $total = Application::count();
        $pending = Application::where('status', 'Pending')->count();
        $approved = Application::where('status', 'Approved')->count();
        $rejected = Application::where('status', 'Rejected')->count();

        return view('admin.applications.index', compact(
            'applications',
            'total',
            'pending',
            'approved',
            'rejected'
        ));
    }
    public function create()
    {
        $about = AboutSetting::first();
        $programs = Program::where('is_open', true)->get();
        return view('applications.create', compact('programs', 'about'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required',
            'father_name' => 'required',
            'gender' => 'required',
            'phone' => 'required',
            'program_id' => 'required',
            'photo' => 'required|image',
            'tazkira' => 'required',
            'transcript' => 'required',
        ]);

        $application = new Application();

        $application->application_number = 'APP-' . date('Y') . '-' . strtoupper(Str::random(6));

        $application->full_name = $request->full_name;
        $application->father_name = $request->father_name;
        $application->gender = $request->gender;
        $application->date_of_birth = $request->date_of_birth;
        $application->phone = $request->phone;
        $application->email = $request->email;
        $application->address = $request->address;

        $application->program_id = $request->program_id;
        $application->education_level = $request->education_level;
        $application->graduation_year = $request->graduation_year;

        if ($request->hasFile('photo')) {
            $application->photo = $request->file('photo')->store('applications/photos', 'public');
        }
        if ($request->hasFile('tazkira')) {
            $application->tazkira = $request->file('tazkira')->store('applications/tazkiras', 'public');
        }
        if ($request->hasFile('transcript')) {
            $application->transcript = $request->file('transcript')->store('applications/transcripts', 'public');
        }
        if ($request->hasFile('certificate')) {
            $application->certificate = $request->file('certificate')->store('applications/certificates', 'public');
        }

        $application->save();
        return redirect()->route('applications.success', $application->application_number);
    }

    public function success($number)
    {
        return view('applications.success', compact('number'));
    }
}
