<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('welcome', [
        'projects' => \App\Models\Project::latest()->get(),
        'experiences' => \App\Models\Experience::orderBy('start_date', 'desc')->get(),
    ]);
});

Route::get('/projects', function () {
    return view('projects.index', [
        'projects' => \App\Models\Project::latest()->get(),
    ]);
});

// Admin Dashboard Routes
Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
Route::post('/dashboard/login', [AdminController::class, 'login'])->name('admin.login');
Route::post('/dashboard/logout', [AdminController::class, 'logout'])->name('admin.logout');

Route::middleware('auth')->group(function() {
    Route::post('/admin/experience/save', [AdminController::class, 'saveExperience'])->name('admin.experience.save');
    Route::post('/admin/project/save', [AdminController::class, 'saveProject'])->name('admin.project.save');
    Route::delete('/admin/experience/{experience}', [AdminController::class, 'deleteExperience'])->name('admin.experience.delete');
    Route::delete('/admin/project/{project}', [AdminController::class, 'deleteProject'])->name('admin.project.delete');
});
