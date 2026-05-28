@extends('layouts.app')

@section('content')
<div class="flex justify-center items-center mt-4 mb-4">
    <div class="glass-card" style="width: 100%; max-width: 450px;">
        <h2 class="text-center mb-2" style="color: white;">Create an Account</h2>
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">I am a...</label>
                <select name="role" class="form-control" required>
                    <option value="student" {{ old('role') == 'student' ? 'selected' : '' }}>Student</option>
                    <option value="company" {{ old('role') == 'company' ? 'selected' : '' }}>Company</option>
                </select>
                @error('role') <div class="error-text">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Name / Company Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                @error('name') <div class="error-text">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                @error('email') <div class="error-text">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
                @error('password') <div class="error-text">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
            <button type="submit" class="btn" style="width: 100%">Register</button>
        </form>
        <p class="text-center mt-1" style="font-size: 0.9rem;">
            Already have an account? <a href="{{ route('login') }}">Login</a>
        </p>
    </div>
</div>
@endsection
