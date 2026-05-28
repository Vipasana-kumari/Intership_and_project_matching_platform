<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index() {
        $user = Auth::user();
        if ($user->role === 'student') {
            $applications = $user->applications()->with('listing.company')->latest()->get();
            return view('dashboard.student', compact('applications'));
        } elseif ($user->role === 'company') {
            $listings = $user->listings()->withCount('applications')->latest()->get();
            return view('dashboard.company', compact('listings'));
        }
        return redirect('/');
    }

    public function updateProfile(Request $request) {
        $user = Auth::user();

        $data = $request->validate([
            'job_role' => 'nullable|string|max:255',
            'linkedin_url' => 'nullable|url|max:255',
            'github_url' => 'nullable|url|max:255',
            'resume' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ]);

        if ($request->hasFile('resume')) {
            // Delete old resume if it exists
            if ($user->resume_path && \Storage::disk('public')->exists($user->resume_path)) {
                \Storage::disk('public')->delete($user->resume_path);
            }
            
            $path = $request->file('resume')->store('resumes', 'public');
            $data['resume_path'] = $path;
        }

        $user->update($data);

        return redirect()->back()->with('success', 'Profile updated successfully.');
    }
}
