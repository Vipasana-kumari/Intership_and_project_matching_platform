<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SkillBridge Platform</title>
    <meta name="description" content="Find the best internships and projects.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav class="navbar">
        <div class="container flex justify-between items-center">
            <a href="{{ route('home') }}" style="font-size: 1.25rem; color: var(--text-main); display: flex; align-items: center; gap: 0.5rem; letter-spacing: -0.03em;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="2" y="4" width="8" height="16" rx="2" fill="currentColor"/>
                    <rect x="14" y="4" width="8" height="16" rx="2" fill="var(--text-muted)"/>
                </svg>
                <span><span style="font-weight: 700;">Skill</span><span style="font-weight: 400; color: var(--text-muted);">Bridge</span></span>
            </a>
            <div class="nav-links flex items-center">
                <a href="{{ route('listings.index') }}">Browse</a>
                @auth
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}" style="display:inline; margin-left:1.5rem;">
                        @csrf
                        <button type="submit" style="background:none; border:none; color:var(--text-muted); cursor:pointer; font-weight:400; font-family:inherit; font-size:0.95rem;" onmouseover="this.style.color='var(--text-main)'" onmouseout="this.style.color='var(--text-muted)'">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Log in</a>
                    <a href="{{ route('register') }}" class="btn" style="margin-left: 1.5rem; color: white;">Get started</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container mt-2 mb-4">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

    <footer class="footer" style="padding: 4rem 0 2rem; margin-top: 4rem;">
        <div class="container grid grid-3" style="margin-bottom: 3rem; text-align: left;">
            <div>
                <a href="{{ route('home') }}" style="font-size: 1.25rem; color: var(--text-main); display: flex; align-items: center; gap: 0.5rem; letter-spacing: -0.03em; margin-bottom: 1rem;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="2" y="4" width="8" height="16" rx="2" fill="currentColor"/><rect x="14" y="4" width="8" height="16" rx="2" fill="var(--text-muted)"/></svg>
                    <span><span style="font-weight: 700;">Skill</span><span style="font-weight: 400; color: var(--text-muted);">Bridge</span></span>
                </a>
                <p style="color: var(--text-muted); font-size: 0.9rem; max-width: 80%;">Connecting ambitious students with innovative companies for the best internships and projects.</p>
            </div>
            <div>
                <h4 style="margin-bottom: 1rem; font-size: 1rem; font-weight: 600;">Platform</h4>
                <div class="flex-col gap-1" style="font-size: 0.9rem;">
                    <a href="{{ route('listings.index') }}" style="display:block; margin-bottom: 0.5rem; color: var(--text-muted);">Browse Opportunities</a>
                    <a href="{{ route('register') }}" style="display:block; margin-bottom: 0.5rem; color: var(--text-muted);">Create Account</a>
                    <a href="{{ route('login') }}" style="display:block; margin-bottom: 0.5rem; color: var(--text-muted);">Employer Sign In</a>
                </div>
            </div>
            <div>
                <h4 style="margin-bottom: 1rem; font-size: 1rem; font-weight: 600;">Resources</h4>
                <div class="flex-col gap-1" style="font-size: 0.9rem;">
                    <a href="#" style="display:block; margin-bottom: 0.5rem; color: var(--text-muted);">Help Center</a>
                    <a href="#" style="display:block; margin-bottom: 0.5rem; color: var(--text-muted);">Terms of Service</a>
                    <a href="#" style="display:block; margin-bottom: 0.5rem; color: var(--text-muted);">Privacy Policy</a>
                </div>
            </div>
        </div>
        <div class="container text-center" style="border-top: 1px solid var(--border-color); padding-top: 2rem;">
            <p style="color: var(--text-muted); font-size: 0.85rem;">&copy; {{ date('Y') }} SkillBridge. All rights reserved.</p>
        </div>
    </footer>

    <!-- Intersection Observer for Scroll Animations -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: "0px 0px -50px 0px"
            });

            document.querySelectorAll('.scroll-animate').forEach((element) => {
                observer.observe(element);
            });
        });
    </script>
</body>
</html>
