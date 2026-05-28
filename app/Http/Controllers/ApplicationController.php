<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Listing;
use App\Models\Application;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    public function store(Request $request, Listing $listing) {
        if (Auth::user()->role !== 'student') {
            abort(403, 'Only students can apply.');
        }

        $request->validate([
            'cover_letter' => 'nullable|string',
        ]);

        // Check if already applied
        if ($listing->applications()->where('user_id', Auth::id())->exists()) {
            return back()->with('error', 'You have already applied for this listing.');
        }

        $listing->applications()->create([
            'user_id' => Auth::id(),
            'cover_letter' => $request->cover_letter,
        ]);

        return back()->with('success', 'Application submitted successfully.');
    }

    public function index(Listing $listing) {
        if (Auth::id() !== $listing->company_id) {
            abort(403);
        }
        $applications = $listing->applications()->with('user')->get();
        return view('applications.index', compact('listing', 'applications'));
    }

    public function updateStatus(Request $request, Application $application) {
        if (Auth::id() !== $application->listing->company_id) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:pending,accepted,rejected',
        ]);

        $application->update(['status' => $request->status]);

        return back()->with('success', 'Application status updated.');
    }
}
