<?php

namespace App\Http\Controllers;

use App\Models\AdmissionRequirement;
use App\Models\HomepageSetting;
use App\Models\News;
use App\Models\Program;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $homepage = HomepageSetting::first();
        $programs = Program::where('is_open', 1)
            ->latest()
            ->take(4)
            ->get();
        $news = News::latest()
            ->take(3)
            ->get();

        return view('pages.home', compact(
            'homepage',
            'programs',
            'news',
        ));
    }

    public function featuredPrograms()
    {
        $featuredPrograms = Program::where('is_open', 1)
            ->latest()
            ->get();

        return view('programs.index', compact('featuredPrograms'));
    }

    public function requirements()
    {
        $requirements = AdmissionRequirement::where('status', 1)
            ->orderBy('sort_order')
            ->get();
        return view('admissions.index', compact('requirements'));
    }

    public function showProgram(Program $program)
    {
        return view('programs.show', compact('program'));
    }
}
