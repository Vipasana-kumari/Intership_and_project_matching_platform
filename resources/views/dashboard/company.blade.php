@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-4">
    <div>
        <h1 style="margin-bottom: 0.5rem;">Company Dashboard</h1>
        <p class="text-muted">Welcome back, {{ Auth::user()->name }}! Manage your listings.</p>
    </div>
    <a href="{{ route('listings.create') }}" class="btn">Post New Listing</a>
</div>

@php
    $totalListings = $listings->count();
    $totalApplications = $listings->sum('applications_count');
@endphp

<div class="grid grid-2 mb-4">
    <div class="stat-card">
        <span class="text-muted" style="font-weight: 500; text-transform: uppercase; font-size: 0.85rem;">Active Listings</span>
        <span class="stat-value">{{ $totalListings }}</span>
    </div>
    <div class="stat-card">
        <span class="text-muted" style="font-weight: 500; text-transform: uppercase; font-size: 0.85rem;">Total Applications Received</span>
        <span class="stat-value">{{ $totalApplications }}</span>
    </div>
</div>

<h2 class="mb-2">Your Listings</h2>

@if($listings->isEmpty())
    <div class="glass-card text-center">
        <p>You haven't posted any listings yet.</p>
        <a href="{{ route('listings.create') }}" class="btn mt-1">Create One Now</a>
    </div>
@else
    <div class="grid grid-2">
        @foreach($listings as $listing)
            <div class="glass-card">
                <div class="flex justify-between items-center mb-1">
                    <h3>{{ $listing->title }}</h3>
                    <span class="badge badge-{{ $listing->status }}">{{ ucfirst($listing->status) }}</span>
                </div>
                <div class="flex gap-1 mb-1" style="font-size: 0.9rem;">
                    <span class="badge badge-{{ $listing->type }}">{{ ucfirst($listing->type) }}</span>
                    <span class="text-muted">{{ $listing->applications_count }} Applications</span>
                </div>
                <div class="flex gap-1 mt-2">
                    <a href="{{ route('listings.show', $listing) }}" class="btn btn-outline" style="flex: 1;">View</a>
                    <a href="{{ route('applications.index', $listing) }}" class="btn" style="flex: 1;">Manage Applications</a>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
