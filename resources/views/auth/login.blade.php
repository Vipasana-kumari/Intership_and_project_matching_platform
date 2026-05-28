@extends('layouts.app')

@section('content')
<div class="flex justify-center items-center mt-4 mb-4">
    <div class="glass-card" style="width: 100%; max-width: 400px;">
        <h2 class="text-center mb-2" style="color: white;">Welcome Back</h2>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                @error('email') <div class="error-text">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn" style="width: 100%">Login</button>
        </form>
        <p class="text-center mt-1" style="font-size: 0.9rem;">
            Don't have an account? <a href="{{ route('register') }}">Sign up</a>
        </p>
    </div>
</div>
@endsection
