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
<div class="mb-4 scroll-animate" style="padding-top: 2rem;">
    <h1 style="font-size: 2.5rem; margin-bottom: 1rem;">Browse Opportunities</h1>
    <p class="text-muted" style="margin-bottom: 2rem; font-size: 1.1rem;">Find the perfect internship or project to accelerate your career.</p>
    
    <div class="glass-card" style="padding: 1rem 1.5rem; margin-bottom: 2rem;">
        <form method="GET" action="{{ route('listings.index') }}" class="flex items-center gap-1" style="width: 100%; flex-wrap: wrap;">
            <div class="flex items-center" style="flex: 1; min-width: 250px; border-right: 1px solid var(--border-color); padding-right: 1rem;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--text-muted); margin-right: 0.5rem;"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                <input type="text" name="search" placeholder="Search for 'React', 'Node', 'Software Management'..." class="form-control" value="{{ request('search') }}" style="border: none; background: transparent; padding: 0.5rem 0; font-size: 1rem; box-shadow: none;">
            </div>
            
            <div class="flex items-center gap-1" style="padding: 0 1rem;">
                <select name="type" class="form-control" style="border: none; background: transparent; font-weight: 500; color: var(--text-muted); box-shadow: none; cursor: pointer;">
                    <option value="">All Types</option>
                    <option value="internship" {{ request('type') == 'internship' ? 'selected' : '' }}>Internships</option>
                    <option value="project" {{ request('type') == 'project' ? 'selected' : '' }}>Projects</option>
                </select>
                
                <div style="width: 1px; height: 24px; background: var(--border-color); margin: 0 0.5rem;"></div>
                
                <select name="sort" class="form-control" style="border: none; background: transparent; font-weight: 500; color: var(--text-muted); box-shadow: none; cursor: pointer;">
                    <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest First</option>
                    <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest First</option>
                </select>
            </div>

            <button type="submit" class="btn" style="margin-left: auto;">Filter Results</button>
        </form>
    </div>
</div>

@if($listings->isEmpty())
    <div class="glass-card text-center scroll-animate" style="padding: 4rem 2rem;">
        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="color: var(--text-muted); margin: 0 auto 1rem;"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
        <h3 style="margin-bottom: 0.5rem;">No listings found</h3>
        <p class="text-muted mb-2">We couldn't find any opportunities matching your search.</p>
        <a href="{{ route('listings.index') }}" class="btn btn-outline">Clear Search</a>
    </div>
@else
    <div class="grid grid-3 mb-4">
        @foreach($listings as $index => $listing)
            <div class="glass-card flex flex-col justify-between scroll-animate" style="padding: 1.5rem; transition-delay: {{ $index * 50 }}ms;">
                <div>
                    <div class="flex justify-between items-center mb-2">
                        <span class="badge badge-{{ $listing->type }}">{{ ucfirst($listing->type) }}</span>
                        <span class="badge badge-{{ $listing->status }}">{{ ucfirst($listing->status) }}</span>
                    </div>
                    <h3 style="margin-bottom: 0.5rem; font-size: 1.1rem; line-height: 1.3;">{{ $listing->title }}</h3>
                    <div class="flex items-center gap-1 mb-2">
                        <img src="{{ $logos[$listing->company->name] ?? 'https://ui-avatars.com/api/?name='.urlencode($listing->company->name).'&background=f1f1ef&color=37352f&rounded=true' }}" 
                             alt="{{ $listing->company->name }} Logo" 
                             style="width: 24px; height: 24px; border-radius: 4px; object-fit: contain;">
                        <p style="color: var(--text-main); font-weight: 500; font-size: 0.9rem; margin: 0;">{{ $listing->company->name }}</p>
                    </div>
                    <div style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1rem; display: flex; align-items: center; gap: 0.25rem;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                        {{ $listing->location ?? 'Remote' }}
                    </div>
                    <p class="mb-1" style="color: var(--text-muted); font-size: 0.9rem;">
                        {{ Str::limit($listing->description, 100) }}
                    </p>
                </div>
                <a href="{{ route('listings.show', $listing) }}" class="btn btn-outline" style="width: 100%; margin-top: auto;">View Details</a>
            </div>
        @endforeach
    </div>
    
    <div class="flex justify-center mt-4 mb-4 scroll-animate">
        {{ $listings->links('pagination::bootstrap-4') }}
    </div>
@endif
@endsection
