<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutSetting;
use App\Models\Application;
use Illuminate\Http\Request;

class AboutSettingController extends Controller
{

    public function index()
    {
        $about = AboutSetting::first();
        return view('about.index', compact('about'));
    }
    
    public function edit()
    {
        $about = AboutSetting::first();

        if (!$about) {

            $about = AboutSetting::create([

                'hero_title' => 'About Our Institute',
                'hero_subtitle' => 'Building Future Healthcare Professionals Through Excellence',

                'story_title' => 'Building Healthcare Leaders for Tomorrow',
                'story_description' => 'Write your story here...',

                'mission_title' => 'Our Mission',
                'mission_description' => 'Mission description',

                'vision_title' => 'Our Vision',
                'vision_description' => 'Vision description',

                'future_title' => 'Faculty of Medicine',
                'future_description' => 'Future medicine description',

                'future2_title' => 'Faculty of Stomatology',
                'future2_description' => 'Future stomatology description',

                'cta_title' => 'Ready to Shape Your Future?',
                'cta_description' => 'Join our institute today.',
            ]);
        }

        $pendingApplications = Application::where('status', 'Pending')->count();

        return view('admin.settings.about', compact(
            'about',
            'pendingApplications'
        ));
    }

    public function update(Request $request)
    {
        $about = AboutSetting::first();

        $data = $request->validate([

            'hero_title' => 'required',
            'hero_subtitle' => 'required',

            'story_title' => 'required',
            'story_description' => 'required',

            'years' => 'required',
            'graduates' => 'required',
            'faculty' => 'required',
            'satisfaction' => 'required',

            'mission_title' => 'required',
            'mission_description' => 'required',

            'vision_title' => 'required',
            'vision_description' => 'required',

            'future_title' => 'required',
            'future_description' => 'required',

            'future2_title' => 'required',
            'future2_description' => 'required',

            'cta_title' => 'required',
            'cta_description' => 'required',

            'cta_button_text' => 'required',
            'cta_button_link' => 'nullable',

            'hero_image' => 'nullable|image',
            'story_image' => 'nullable|image',
        ]);

        if ($request->hasFile('hero_image')) {
            $data['hero_image'] = $request->hero_image->store('about', 'public');
        }

        if ($request->hasFile('story_image')) {
            $data['story_image'] = $request->story_image->store('about', 'public');
        }

        $about->update($data);

        return back()->with('success', 'About page updated successfully.');
    }
}
