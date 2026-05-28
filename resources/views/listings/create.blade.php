@extends('layouts.app')

@section('content')
<div class="mb-4">
    <a href="{{ route('dashboard') }}" style="color: var(--text-muted);">&larr; Back to Dashboard</a>
</div>

<div class="flex justify-center">
    <div class="glass-card" style="width: 100%; max-width: 600px;">
        <h2 class="text-center mb-2" style="color: white;">Post a New Listing</h2>
        <form method="POST" action="{{ route('listings.store') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" required value="{{ old('title') }}">
                @error('title') <div class="error-text">{{ $message }}</div> @enderror
            </div>
            
            <div class="grid grid-2" style="gap: 1rem;">
                <div class="form-group">
                    <label class="form-label">Type</label>
                    <select name="type" class="form-control" required>
                        <option value="internship" {{ old('type') == 'internship' ? 'selected' : '' }}>Internship</option>
                        <option value="project" {{ old('type') == 'project' ? 'selected' : '' }}>Project</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Location (Optional)</label>
                    <input type="text" name="location" class="form-control" value="{{ old('location') }}" placeholder="e.g. Remote, New York">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="5" required>{{ old('description') }}</textarea>
                @error('description') <div class="error-text">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Requirements (Optional)</label>
                <textarea name="requirements" class="form-control" rows="4">{{ old('requirements') }}</textarea>
            </div>

            <button type="submit" class="btn" style="width: 100%;">Create Listing</button>
        </form>
    </div>
</div>
@endsection
