<?php

use App\Http\Controllers\Admin\AboutSettingController;
use App\Http\Controllers\Admin\AdmissionRequirementController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\Admin\ApplicationController as AdminApplicationController;
use App\Http\Controllers\Admin\ContactSettingController;
use App\Http\Controllers\Admin\HomepageSettingController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Admin\StudentController as AdminStudentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\StudentController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutSettingController::class, 'index'])->name('about');


Route::get('/programs', [HomeController::class, 'featuredPrograms'])->name('programs');
Route::get('/programs/{program}', [HomeController::class, 'showProgram'])->name('programs.show');

Route::get('/news', function () {
    return view('news.index');
})->name('news');

Route::get('settings/contact', [ContactSettingController::class, 'index'])->name('contact');

Route::get('/admissions', [HomeController::class, 'requirements'])->name('admissions');

Route::get('/dashboard', function () {
    return view('layouts.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/search', [AdminController::class, 'globalSearch'])->name('globalSearch');

        Route::resource('/applications', AdminApplicationController::class);
        Route::post('/applications/{application}/approve', [AdminApplicationController::class, 'approve'])->name('applications.approve');
        Route::post('/applications/{application}/reject', [AdminApplicationController::class, 'reject'])->name('applications.reject');

        Route::resource('/programs', ProgramController::class);
        Route::resource('/news', NewsController::class);
        // Route::resource('students', AdminStudentController::class);
        Route::resource('/students', AdminStudentController::class)->except(['create', 'store', 'destroy']);
        Route::patch('/students/{student}/toggle-status', [AdminStudentController::class, 'toggleStatus'])
            ->name('students.toggle-status');

        Route::resource('admission-requirements', AdmissionRequirementController::class)->names('requirements');

        // settings
        Route::get('/settings/homepage', [HomepageSettingController::class, 'edit'])->name('settings.homepage');
        Route::put('/settings/homepage', [HomepageSettingController::class, 'update'])->name('settings.homepage.update');
        Route::get('/settings/about', [AboutSettingController::class, 'edit'])->name('settings.about.edit');
        Route::put('/settings/about', [AboutSettingController::class, 'update'])->name('settings.about.update');
        Route::get('/settings/contact', [ContactSettingController::class, 'edit'])->name('settings.contact.edit');
        Route::put('/settings/contact', [ContactSettingController::class, 'update'])->name('settings.contact.update');
    });

Route::middleware(['auth', 'student'])
    ->prefix('student')
    ->name('student.')
    ->group(function () {

        Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
        Route::get('/my-profile', [ProfileController::class, 'profile'])->name('my-profile');
        Route::get('/my-program', [StudentController::class, 'myProgram'])->name('my-program');

        //  RESET PASSWORD
        Route::get('/change-password', [PasswordController::class, 'edit'])->name('change-password');
        Route::put('/change-password', [PasswordController::class, 'update'])->name('change-password.update');

        // Student Announcements
        Route::get('/announcements', [StudentController::class, 'announcements'])->name('announcements');
        Route::get('/announcements/{news}', [StudentController::class, 'showAnnouncement'])->name('announcements.show');
    });



Route::get('/apply', [ApplicationController::class, 'create'])->name('applications.create');
Route::post('/apply', [ApplicationController::class, 'store'])->name('applications.store');
Route::get('/application/success/{number}', [ApplicationController::class, 'success'])->name('applications.success');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
