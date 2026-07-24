<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\ContactSetting;
use Illuminate\Http\Request;

class ContactSettingController extends Controller
{
    public function index()
    {
        $contact = ContactSetting::first();
        return view('contact.index', compact('contact'));
    }

    public function edit()
    {
        $contact = ContactSetting::first();

        if (!$contact) {

            $contact = ContactSetting::create([

                'hero_badge' => 'Contact Our Institute',

                'hero_title' => "Let's Build Your Healthcare Career Together",

                'hero_description' => 'Whether you are applying for admission...',

                'phone' => '+93 731 247648',

                'email' => 'info@medicalinstitute.com',

                'location' => 'Kabul, Afghanistan',

                'form_badge' => 'Contact Form',

                'form_title' => "We'd Love To Hear From You",

                'form_description' => 'Fill out the form below...',

                'details_title' => 'Contact Information',

                'details_description' => 'Have questions? Reach us through any of the following methods.',

                'address' => 'Kabul, Baharistan',

                'office_days' => 'Saturday - Thursday',

                'office_hours' => '8:00 AM - 4:00 PM',

            ]);
        }

        $pendingApplications = Application::where('status', 'Pending')->count();
        return view('admin.settings.contact', compact('contact', 'pendingApplications'));
    }

    public function update(Request $request)
    {
        $contact = ContactSetting::first();

        $data = $request->validate([

            'hero_badge' => 'required',

            'hero_title' => 'required',

            'hero_description' => 'required',

            'phone' => 'required',

            'email' => 'required|email',

            'location' => 'required',

            'form_badge' => 'required',

            'form_title' => 'required',

            'form_description' => 'required',

            'details_title' => 'required',

            'details_description' => 'required',

            'address' => 'required',

            'office_days' => 'required',

            'office_hours' => 'required',

        ]);

        $contact->update($data);

        return back()->with('success', 'Contact page updated successfully.');
    }
}
