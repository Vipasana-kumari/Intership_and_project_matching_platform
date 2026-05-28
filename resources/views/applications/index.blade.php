@extends('layouts.app')

@section('content')
<div class="mb-4">
    <a href="{{ route('dashboard') }}" style="color: var(--text-muted);">&larr; Back to Dashboard</a>
</div>

<div class="flex justify-between items-center mb-4">
    <div>
        <h1 style="color: white; margin-bottom: 0.5rem;">Applications for {{ $listing->title }}</h1>
        <p class="text-muted">Review candidates and update their status.</p>
    </div>
    <a href="{{ route('listings.show', $listing) }}" class="btn btn-outline">View Listing</a>
</div>

@if($applications->isEmpty())
    <div class="glass-card text-center">
        <p>No applications received yet.</p>
    </div>
@else
    <div class="grid grid-2">
        @foreach($applications as $application)
            <div class="glass-card">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <h3 style="color: white; margin-bottom: 0.25rem;">{{ $application->user->name }}</h3>
                        <p style="color: var(--primary); font-size: 0.9rem;">{{ $application->user->email }}</p>
                        <p class="text-muted mt-1" style="font-size: 0.8rem;">Applied: {{ $application->created_at->diffForHumans() }}</p>
                    </div>
                    <span class="badge badge-{{ $application->status }}">{{ ucfirst($application->status) }}</span>
                </div>
                
                @if($application->cover_letter)
                    <div class="mb-2" style="background: rgba(0,0,0,0.2); padding: 1rem; border-radius: 8px; font-size: 0.9rem;">
                        <p style="white-space: pre-line;">{{ $application->cover_letter }}</p>
                    </div>
                @endif

                <form method="POST" action="{{ route('applications.updateStatus', $application) }}" class="flex gap-1">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="form-control" style="padding: 0.5rem;">
                        <option value="pending" {{ $application->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="accepted" {{ $application->status == 'accepted' ? 'selected' : '' }}>Accept</option>
                        <option value="rejected" {{ $application->status == 'rejected' ? 'selected' : '' }}>Reject</option>
                    </select>
                    <button type="submit" class="btn">Update</button>
                </form>
            </div>
        @endforeach
    </div>
@endif
@endsection
