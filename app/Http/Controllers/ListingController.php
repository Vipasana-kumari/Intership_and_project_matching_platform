<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Listing;
use Illuminate\Support\Facades\Auth;

class ListingController extends Controller
{
    public function index(Request $request) {
        $query = Listing::with('company');
        
        if ($request->has('search') && $request->search != '') {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%')
                  ->orWhere('requirements', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->has('type') && in_array($request->type, ['internship', 'project'])) {
            $query->where('type', $request->type);
        }

        if ($request->has('sort') && $request->sort == 'oldest') {
            $query->oldest();
        } else {
            $query->latest();
        }

        $listings = $query->paginate(9)->withQueryString();
        return view('listings.index', compact('listings'));
    }

    public function show(Listing $listing) {
        $listing->load('company');
        return view('listings.show', compact('listing'));
    }

    public function create() {
        if (Auth::user()->role !== 'company') {
            abort(403);
        }
        return view('listings.create');
    }

    public function store(Request $request) {
        if (Auth::user()->role !== 'company') {
            abort(403);
        }

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|in:internship,project',
            'location' => 'nullable|string|max:255',
            'requirements' => 'nullable|string',
        ]);

        Auth::user()->listings()->create($data);

        return redirect()->route('dashboard')->with('success', 'Listing created successfully.');
    }
}
