@extends('layouts.app')

@php
    $logos = [
        'Google' => 'https://upload.wikimedia.org/wikipedia/commons/c/c1/Google_%22G%22_logo.svg',
        'Meta' => 'https://upload.wikimedia.org/wikipedia/commons/7/7b/Meta_Platforms_Inc._logo.svg',
        'Apple' => 'https://upload.wikimedia.org/wikipedia/commons/f/fa/Apple_logo_black.svg',
        'Amazon' => 'https://upload.wikimedia.org/wikipedia/commons/a/a9/Amazon_logo.svg',
        'Netflix' => 'https://upload.wikimedia.org/wikipedia/commons/0/08/Netflix_2015_logo.svg'
    ];
    
    $companyLogo = $logos[$listing->company->name] ?? 'https://ui-avatars.com/api/?name='.urlencode($listing->company->name).'&background=f1f1ef&color=37352f&rounded=true';
@endphp

@section('content')
<div class="mb-4" style="padding-top: 1rem;">
    <a href="{{ route('listings.index') }}" style="color: var(--text-muted); font-weight: 500; font-size: 0.95rem;">&larr; Back to Listings</a>
</div>

<div class="grid" style="grid-template-columns: 2.5fr 1fr; gap: 2.5rem;">
    <!-- Main Content Area -->
    <div class="glass-card" style="position: relative; overflow: hidden; padding: 3rem; min-height: 500px;">
        
        <!-- MASSIVE BACKGROUND LOGO -->
        <div style="position: absolute; top: 10%; right: -5%; width: 60%; height: 80%; opacity: 0.04; pointer-events: none; z-index: 0; background-image: url('{{ $companyLogo }}'); background-size: contain; background-repeat: no-repeat; background-position: right center; filter: grayscale(100%);"></div>

        <div style="position: relative; z-index: 10;">
            <div class="flex items-center gap-1 mb-2">
                <img src="{{ $companyLogo }}" alt="{{ $listing->company->name }} Logo" style="width: 32px; height: 32px; object-fit: contain;">
                <span style="font-weight: 600; font-size: 1.1rem; color: var(--text-muted);">{{ $listing->company->name }}</span>
            </div>

            <div class="flex justify-between items-start mb-4">
                <h1 style="color: var(--text-heading); font-size: 2.75rem; line-height: 1.1; margin-bottom: 1rem; max-width: 80%;">{{ $listing->title }}</h1>
            </div>
            
            <div class="flex gap-2 mb-4" style="border-top: 1px solid var(--border-color); border-bottom: 1px solid var(--border-color); padding: 1rem 0; font-size: 0.95rem;">
                <div class="flex items-center gap-1" style="color: var(--text-muted);">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                    {{ $listing->location ?? 'Remote' }}
                </div>
                <div class="flex items-center gap-1" style="color: var(--text-muted);">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
                    {{ ucfirst($listing->type) }}
                </div>
                <div class="flex items-center gap-1" style="color: var(--text-muted);">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                    Posted {{ $listing->created_at->diffForHumans() }}
                </div>
            </div>

            <div style="background: var(--bg-hover); padding: 1rem 1.5rem; border-radius: 8px; border: 1px solid var(--border-color); margin-bottom: 2.5rem; display: flex; align-items: flex-start; gap: 1rem;">
                @if($listing->type === 'internship')
                    <div style="background: rgba(15, 171, 118, 0.1); padding: 0.75rem; border-radius: 8px; border: 1px solid rgba(15, 171, 118, 0.2); color: #0fab76;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg>
                    </div>
                @else
                    <div style="background: rgba(139, 92, 246, 0.1); padding: 0.75rem; border-radius: 8px; border: 1px solid rgba(139, 92, 246, 0.2); color: #8b5cf6;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path></svg>
                    </div>
                @endif
                
                <div>
                    <h4 style="margin-bottom: 0.25rem; color: var(--text-heading); font-size: 1.05rem;">
                        {{ $listing->type === 'internship' ? 'Student Internship' : 'Short-Term Project' }}
                    </h4>
                    <p style="color: var(--text-muted); font-size: 0.9rem; margin: 0; line-height: 1.5;">
                        @if($listing->type === 'internship')
                            This is a dedicated internship program designed for students. It typically involves full-time or part-time work over a fixed duration (usually 3-6 months), providing mentorship and real-world experience at {{ $listing->company->name }}.
                        @else
                            This is a project-based engagement. You will be tasked with completing specific deliverables or solving a distinct problem for {{ $listing->company->name }}. Perfect for building your portfolio with high-impact work.
                        @endif
                    </p>
                </div>
            </div>

            <div style="margin-top: 3rem;">
                <h3 style="color: var(--text-heading); font-size: 1.25rem; margin-bottom: 1rem; letter-spacing: -0.02em;">About the Role</h3>
                <p style="color: var(--text-muted); font-size: 1.05rem; line-height: 1.7; white-space: pre-line; margin-bottom: 3rem;">{{ $listing->description }}</p>

                @if($listing->requirements)
                    <h3 style="color: var(--text-heading); font-size: 1.25rem; margin-bottom: 1rem; letter-spacing: -0.02em;">Required Skills & Languages</h3>
                    <div style="background: var(--bg-hover); padding: 1.5rem; border-radius: 8px; border: 1px solid var(--border-color);">
                        <p style="color: var(--text-main); font-size: 1rem; line-height: 1.7; white-space: pre-line; font-weight: 500; margin: 0;">{{ $listing->requirements }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Sidebar Sticky -->
    <div>
        @auth
            @if(Auth::user()->role === 'student')
                @if($listing->status === 'open')
                    <div class="glass-card sticky" style="top: 100px;">
                        <h3 class="mb-1" style="color: var(--text-heading); font-size: 1.25rem;">Apply Now</h3>
                        <p class="text-muted mb-2" style="font-size: 0.9rem;">Submit your profile and cover letter to {{ $listing->company->name }}.</p>
                        
                        <form method="POST" action="{{ route('applications.store', $listing) }}">
                            @csrf
                            <div class="form-group">
                                <label class="form-label">Cover Letter (Optional)</label>
                                <textarea name="cover_letter" class="form-control" rows="5" placeholder="Why are you a great fit for this role? Mention your relevant experience." style="resize: vertical; min-height: 120px;"></textarea>
                            </div>
                            <button type="submit" class="btn" style="width: 100%; padding: 0.75rem;">Submit Application</button>
                        </form>
                    </div>
                @else
                    <div class="alert alert-error sticky" style="top: 100px;">This listing is currently closed.</div>
                @endif
            @elseif(Auth::id() === $listing->company_id)
                <div class="glass-card text-center sticky" style="top: 100px;">
                    <h3 style="color: var(--text-heading); margin-bottom: 1rem;">Manage Listing</h3>
                    <p class="text-muted mb-2" style="font-size: 0.9rem;">Review candidates who have applied.</p>
                    <a href="{{ route('applications.index', $listing) }}" class="btn" style="width: 100%;">View Applications</a>
                </div>
            @endif
        @else
            <div class="glass-card text-center sticky" style="top: 100px;">
                <h3 style="color: var(--text-heading); margin-bottom: 1rem;">Interested?</h3>
                <p class="mb-2 text-muted" style="font-size: 0.9rem;">Sign in to apply for this opportunity and connect with {{ $listing->company->name }}.</p>
                <a href="{{ route('login') }}" class="btn" style="width: 100%; margin-bottom: 0.5rem;">Log In to Apply</a>
                <a href="{{ route('register') }}" class="btn btn-outline" style="width: 100%;">Create Account</a>
            </div>
        @endauth
    </div>
</div>
@endsection
