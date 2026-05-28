@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h1 style="margin-bottom: 0.5rem; font-size: 2.25rem;">Student Dashboard</h1>
    <p class="text-muted">Welcome back, {{ Auth::user()->name }}! Manage your profile and applications here.</p>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="grid" style="grid-template-columns: 1.5fr 2.5fr; gap: 2rem;">
    <!-- LEFT: PROFILE SECTION -->
    <div>
        <div class="glass-card sticky" style="top: 100px;">
            <h3 style="margin-bottom: 1.5rem; font-size: 1.25rem; border-bottom: 1px solid var(--border-color); padding-bottom: 0.5rem;">Your Profile</h3>
            
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label class="form-label">Job Role / Headline</label>
                    <input type="text" name="job_role" class="form-control" value="{{ old('job_role', Auth::user()->job_role) }}" placeholder="e.g. Frontend Developer, Data Science Student">
                    @error('job_role')<div class="error-text">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">LinkedIn URL</label>
                    <input type="url" name="linkedin_url" class="form-control" value="{{ old('linkedin_url', Auth::user()->linkedin_url) }}" placeholder="https://linkedin.com/in/username">
                    @error('linkedin_url')<div class="error-text">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">GitHub URL</label>
                    <input type="url" name="github_url" class="form-control" value="{{ old('github_url', Auth::user()->github_url) }}" placeholder="https://github.com/username">
                    @error('github_url')<div class="error-text">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Resume (PDF/DOC)</label>
                    <input type="file" name="resume" class="form-control" style="padding: 0.4rem; background: transparent; border: 1px dashed var(--border-color);">
                    @error('resume')<div class="error-text">{{ $message }}</div>@enderror
                    
                    @if(Auth::user()->resume_path)
                        <div style="margin-top: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #0fab76;"><path d="M14 2H6a2 2 0 0 0-2 2v16c0 1.1.9 2 2 2h12a2 2 0 0 0 2-2V8l-6-6z"></path><path d="M14 3v5h5M16 13H8M16 17H8M10 9H8"></path></svg>
                            <a href="{{ Storage::url(Auth::user()->resume_path) }}" target="_blank" style="color: var(--text-main); font-size: 0.85rem; font-weight: 500;">View Current Resume</a>
                        </div>
                    @endif
                </div>

                <button type="submit" class="btn" style="width: 100%; margin-top: 1rem;">Update Profile</button>
            </form>
        </div>
    </div>

    <!-- RIGHT: APPLICATIONS SECTION -->
    <div>
        @php
            $total = $applications->count();
            $pending = $applications->where('status', 'pending')->count();
            $accepted = $applications->where('status', 'accepted')->count();
            $rejected = $applications->where('status', 'rejected')->count();
        @endphp

        <div class="grid grid-3 mb-4">
            <div class="stat-card">
                <span class="text-muted" style="font-weight: 500; text-transform: uppercase; font-size: 0.75rem;">Total Applications</span>
                <span class="stat-value" style="font-size: 1.5rem;">{{ $total }}</span>
            </div>
            <div class="stat-card" style="border-left: 4px solid #f59e0b;">
                <span class="text-muted" style="font-weight: 500; text-transform: uppercase; font-size: 0.75rem;">Pending</span>
                <span class="stat-value" style="font-size: 1.5rem;">{{ $pending }}</span>
            </div>
            <div class="stat-card" style="border-left: 4px solid #10b981;">
                <span class="text-muted" style="font-weight: 500; text-transform: uppercase; font-size: 0.75rem;">Accepted</span>
                <span class="stat-value" style="font-size: 1.5rem;">{{ $accepted }}</span>
            </div>
        </div>

        <h2 class="mb-2" style="font-size: 1.5rem; border-bottom: 1px solid var(--border-color); padding-bottom: 0.5rem;">Application History</h2>

        @if($applications->isEmpty())
            <div class="glass-card text-center">
                <p>You haven't applied to any internships or projects yet.</p>
                <a href="{{ route('listings.index') }}" class="btn mt-1">Browse Opportunities</a>
            </div>
        @else
            <div class="flex-col gap-1">
                @foreach($applications as $application)
                    <div class="glass-card flex items-center justify-between" style="padding: 1.25rem;">
                        <div>
                            <div class="flex items-center gap-1 mb-1">
                                <h3 style="font-size: 1.1rem; margin: 0;">{{ $application->listing->title }}</h3>
                                <span class="badge badge-{{ $application->status }}">{{ ucfirst($application->status) }}</span>
                            </div>
                            <p style="color: var(--text-main); font-weight: 500; margin-bottom: 0.25rem; font-size: 0.9rem;">{{ $application->listing->company->name }}</p>
                            <p class="text-muted" style="font-size: 0.8rem; margin: 0;">Applied on {{ $application->created_at->format('M d, Y') }}</p>
                        </div>
                        <a href="{{ route('listings.show', $application->listing) }}" class="btn btn-outline" style="padding: 0.5rem 1rem; font-size: 0.85rem;">View</a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
