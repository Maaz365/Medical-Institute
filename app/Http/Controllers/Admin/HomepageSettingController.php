<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\HomepageSetting;
use App\Models\News;
use App\Models\Program;
use Illuminate\Http\Request;

class HomepageSettingController extends Controller
{

    public function index()
    {
        $homepage = HomepageSetting::first();
        return view('home', compact('homepage'));
    }
    public function edit()
    {
        $homepage = HomepageSetting::first();

        if (!$homepage) {

            $homepage = HomepageSetting::create([
                'hero_title' => '',
                'hero_subtitle' => '',
                'about_title' => '',
                'about_description' => '',
                'video_title' => '',
                'video_description' => '',
                'cta_title' => '',
                'cta_description' => '',
            ]);
        }
        $pendingApplications = Application::where('status', 'Pending')->count();

        return view('admin.settings.homepage', compact('homepage', 'pendingApplications'));
    }

    public function update(Request $request)
    {
        $homepage = HomepageSetting::first();

        $data = $request->validate([

            'hero_title' => 'required',
            'hero_subtitle' => 'required',
            'hero_button_text' => 'required',
            'hero_button_link' => 'nullable',

            'about_title' => 'required',
            'about_description' => 'required',

            'video_title' => 'required',
            'video_description' => 'required',

            'cta_title' => 'required',
            'cta_description' => 'required',
            'cta_button_text' => 'required',
            'cta_button_link' => 'nullable',

            'hero_image' => 'nullable|image',
            'about_image' => 'nullable|image',
            'video_poster' => 'nullable|image',
            'video_file' => 'nullable|mimes:mp4,mov,avi',
        ]);

        if ($request->hasFile('hero_image')) {

            $data['hero_image'] = $request
                ->file('hero_image')
                ->store('homepage', 'public');
        }

        if ($request->hasFile('about_image')) {

            $data['about_image'] = $request
                ->file('about_image')
                ->store('homepage', 'public');
        }

        if ($request->hasFile('video_poster')) {

            $data['video_poster'] = $request
                ->file('video_poster')
                ->store('homepage', 'public');
        }

        if ($request->hasFile('video_file')) {

            $data['video_file'] = $request
                ->file('video_file')
                ->store('homepage', 'public');
        }

        $homepage->update($data);

        return back()->with('success', 'Homepage updated successfully.');
    }
}
