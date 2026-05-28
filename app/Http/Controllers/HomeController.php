<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Listing;

class HomeController extends Controller
{
    public function index() {
        $listings = Listing::with('company')->latest()->take(6)->get();
        return view('home', compact('listings'));
    }
}
