@extends('layouts.app')

@php
    $logos = [
        'Google' => 'https://upload.wikimedia.org/wikipedia/commons/c/c1/Google_%22G%22_logo.svg',
        'Meta' => 'https://upload.wikimedia.org/wikipedia/commons/7/7b/Meta_Platforms_Inc._logo.svg',
        'Apple' => 'https://upload.wikimedia.org/wikipedia/commons/f/fa/Apple_logo_black.svg',
        'Amazon' => 'https://upload.wikimedia.org/wikipedia/commons/a/a9/Amazon_logo.svg',
        'Netflix' => 'https://upload.wikimedia.org/wikipedia/commons/0/08/Netflix_2015_logo.svg'
    ];
@endphp

@section('content')
<div class="scroll-animate" style="position: relative; overflow: hidden; padding: 8rem 0; text-align: center; border-radius: 12px; background: var(--bg-surface); margin-top: 1rem;">
    <div style="position: relative; z-index: 10;">
        <h1 style="font-size: 4.25rem; margin-bottom: 1.5rem; line-height: 1.1; letter-spacing: -0.04em;">Your next big opportunity awaits.</h1>
        <p style="font-size: 1.25rem; color: var(--text-muted); margin: 0 auto 2.5rem; max-width: 600px;">Discover top internships and projects matched to your skills. Connect with innovative companies today on {{ config('app.name') }}.</p>
        <div class="flex justify-center gap-1">
            <a href="{{ route('listings.index') }}" class="btn" style="padding: 0.8rem 2rem; font-size: 1.05rem;">Browse Opportunities</a>
            <a href="{{ route('register') }}" class="btn btn-outline" style="padding: 0.8rem 2rem; font-size: 1.05rem; background: white;">Create Profile</a>
        </div>
    </div>
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 0; opacity: 0.08; width: 100%; pointer-events: none;">
        <img src="{{ asset('images/hero.png') }}" alt="Hero Illustration" style="width: 100%; max-width: 900px; object-fit: contain;">
    </div>
</div>

<div class="mt-4 mb-4 text-center scroll-animate" style="padding-top: 4rem; padding-bottom: 4rem;">
    <p class="text-muted" style="font-weight: 500; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 2.5rem;">Trusted by industry leaders</p>
    <div class="flex justify-center items-center gap-2" style="opacity: 0.9;">
        <img src="https://upload.wikimedia.org/wikipedia/commons/c/c1/Google_%22G%22_logo.svg" alt="Google" style="height: 30px;">
        <img src="https://upload.wikimedia.org/wikipedia/commons/7/7b/Meta_Platforms_Inc._logo.svg" alt="Meta" style="height: 20px; margin-left: 2.5rem;">
        <img src="https://upload.wikimedia.org/wikipedia/commons/f/fa/Apple_logo_black.svg" alt="Apple" style="height: 34px; margin-left: 2.5rem;">
        <img src="https://upload.wikimedia.org/wikipedia/commons/a/a9/Amazon_logo.svg" alt="Amazon" style="height: 30px; margin-left: 2.5rem;">
        <img src="https://upload.wikimedia.org/wikipedia/commons/0/08/Netflix_2015_logo.svg" alt="Netflix" style="height: 28px; margin-left: 2.5rem;">
    </div>
</div>

<div class="mt-4 mb-4 scroll-animate" style="padding-top: 2rem;">
    <h2 class="text-center mb-4" style="font-size: 2.25rem;">How it works</h2>
    <div class="grid grid-3 text-center">
        <div class="glass-card scroll-animate">
            <div style="width: 40px; height: 40px; background: var(--bg-hover); color: var(--text-main); border: 1px solid var(--border-color); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; font-weight: 600; margin: 0 auto 1.5rem;">1</div>
            <h3 style="margin-bottom: 0.5rem; font-size: 1.1rem;">Create Your Profile</h3>
            <p style="color: var(--text-muted); font-size: 0.95rem;">Sign up as a student or company and fill out your details and preferences.</p>
        </div>
        <div class="glass-card scroll-animate" style="transition-delay: 100ms;">
            <div style="width: 40px; height: 40px; background: var(--bg-hover); color: var(--text-main); border: 1px solid var(--border-color); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; font-weight: 600; margin: 0 auto 1.5rem;">2</div>
            <h3 style="margin-bottom: 0.5rem; font-size: 1.1rem;">Smart Matching</h3>
            <p style="color: var(--text-muted); font-size: 0.95rem;">Browse curated internships and projects that align with your unique skill set.</p>
        </div>
        <div class="glass-card scroll-animate" style="transition-delay: 200ms;">
            <div style="width: 40px; height: 40px; background: var(--bg-hover); color: var(--text-main); border: 1px solid var(--border-color); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; font-weight: 600; margin: 0 auto 1.5rem;">3</div>
            <h3 style="margin-bottom: 0.5rem; font-size: 1.1rem;">Connect & Grow</h3>
            <p style="color: var(--text-muted); font-size: 0.95rem;">Submit applications, review candidates, and kickstart your professional journey.</p>
        </div>
    </div>
</div>

<div class="mt-4 scroll-animate" style="padding-top: 4rem;">
    <h2 class="text-center mb-4" style="font-size: 2.25rem;">Featured Opportunities</h2>
    <div class="grid grid-3">
        @foreach($listings as $index => $listing)
            <div class="glass-card flex flex-col justify-between scroll-animate" style="transition-delay: {{ $index * 50 }}ms;">
                <div>
                    <div class="flex justify-between items-center mb-2">
                        <span class="badge badge-{{ $listing->type }}">{{ ucfirst($listing->type) }}</span>
                        <span class="badge badge-{{ $listing->status }}">{{ ucfirst($listing->status) }}</span>
                    </div>
                    <h3 style="margin-bottom: 0.5rem; font-size: 1.1rem;">{{ $listing->title }}</h3>
                    <div class="flex items-center gap-1 mb-2">
                        <img src="{{ $logos[$listing->company->name] ?? 'https://ui-avatars.com/api/?name='.urlencode($listing->company->name).'&background=f1f1ef&color=37352f&rounded=true' }}" 
                             alt="{{ $listing->company->name }} Logo" 
                             style="width: 24px; height: 24px; border-radius: 4px; object-fit: contain;">
                        <p style="color: var(--text-main); font-weight: 500; font-size: 0.9rem; margin: 0;">{{ $listing->company->name }}</p>
                    </div>
                    <p class="mb-1" style="color: var(--text-muted); font-size: 0.9rem;">
                        {{ Str::limit($listing->description, 100) }}
                    </p>
                </div>
                <a href="{{ route('listings.show', $listing) }}" class="btn btn-outline" style="width: 100%; margin-top: 1rem;">View Details</a>
            </div>
        @endforeach
    </div>
    <div class="text-center mt-4">
        <a href="{{ route('listings.index') }}" class="btn">View All Opportunities</a>
    </div>
</div>
@endsection
