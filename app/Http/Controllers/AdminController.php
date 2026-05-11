<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        if (!Auth::check()) {
            return view('admin.login');
        }

        return view('admin.dashboard', [
            'projects' => Project::latest()->get(),
            'experiences' => Experience::orderBy('start_date', 'desc')->get(),
        ]);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Ensure user exists (for local dev convenience as requested)
        if ($credentials['email'] === 'gilangy538@gmail.com' && $credentials['password'] === '01#ShirasagiNoHimegimi') {
            $user = User::where('email', $credentials['email'])->first();
            if (!$user) {
                $user = User::create([
                    'name' => 'Gilang',
                    'email' => $credentials['email'],
                    'password' => Hash::make($credentials['password']),
                ]);
            }
            Auth::login($user);
            return redirect()->route('dashboard');
        }

        return back()->withErrors(['email' => 'Access Denied. Identity mismatch.']);
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }
    public function saveExperience(Request $request)
    {
        $data = $request->validate([
            'id' => 'nullable|exists:experiences,id',
            'company' => 'required|array',
            'position' => 'required|array',
            'description' => 'required|array',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date',
        ]);

        if ($request->id) {
            $experience = Experience::find($request->id);
            $experience->update($data);
        } else {
            Experience::create($data);
        }

        return back()->with('success', 'Transmission Received.');
    }

    public function saveProject(Request $request)
    {
        $request->validate([
            'id' => 'nullable|exists:projects,id',
            'title' => 'required|array',
            'description' => 'required|array',
            'category' => 'required|array',
            'image' => 'nullable|image|max:5120',
            'link' => 'nullable|url',
        ]);

        $data = $request->only(['title', 'description', 'category', 'link']);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('projects', 'public');
            $data['image'] = Storage::url($path);
        }

        if ($request->id) {
            $project = Project::find($request->id);
            $project->update($data);
        } else {
            Project::create($data);
        }

        return back()->with('success', 'Project Data Synchronized.');
    }

    public function deleteExperience(Experience $experience)
    {
        $experience->delete();
        return back();
    }

    public function deleteProject(Project $project)
    {
        $project->delete();
        return back();
    }
}
