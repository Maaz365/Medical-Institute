<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{

    public function profile()
    {
        $user = auth()->user();

        $application = Application::where('student_user_id', $user->id)
            ->with('program')
            ->first();

        $pendingApplications = Application::where('status', 'Pending')->count();

        return view('student.profile', compact(
            'user',
            'application',
            'pendingApplications'
        ));
    }

    public function edit(Request $request)
    {
        $pendingApplications = Application::where('status', 'Pending')->count();

        return view('profile.edit', [
            'user' => $request->user(),
            'pendingApplications' => $pendingApplications,
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        $user->fill($request->validated());

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')
            ->with('status', 'profile-updated');
    }
}
