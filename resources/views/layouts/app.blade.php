<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TalentHub')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    @stack('styles')
</head>
<body class="bg-black">
    <!-- Navigation -->
        <nav class="topbar">
            <div class="brand">
                TalentHub
                <span class="rms-badge">RMS</span>
            </div>
            @auth
            <div class="nav-links">
                <a href="{{ route('home') }}" @class(['active' => request()->routeIs('home')])>Home</a>
                <a href="{{ route('dashboard') }}" @class(['active' => request()->routeIs('dashboard')])>Dashboard</a>
                <a href="{{ route('jobs') }}" @class(['active' => request()->routeIs('jobs')])>Jobs</a>
                <a href="{{ route('candidates') }}" @class(['active' => request()->routeIs('candidates')])>Candidates</a>
                <a href="{{ route('applications') }}" @class(['active' => request()->routeIs('applications')])>Applications</a>
                <a href="{{ route('interviews') }}" @class(['active' => request()->routeIs('interviews')])>Interviews</a>
                <a href="{{ route('offers') }}" @class(['active' => request()->routeIs('offers')])>Offers</a>
                <a href="{{ route('reports') }}" @class(['active' => request()->routeIs('reports')])>Reports</a>
                <a href="/upwork">Upwork</a>
                <a href="/details">Details</a>
            </div>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="logout-button">Logout</button>
            </form>
            @endauth
        </nav>

    <!-- Main Content -->
    <main class="py-6">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-12">
        <div class="container mx-auto px-4 py-8">
            <div class="grid grid-cols-4 gap-6 mb-8">
                <div>
                    <h4 class="font-bold mb-4">About Us</h4>
                    <p class="text-gray-400 text-sm">TalentHub connects enterprises with talented freelancers worldwide.</p>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Quick Links</h4>
                    <ul class="text-gray-400 text-sm space-y-2">
                        <li><a href="/" class="hover:text-white">Home</a></li>
                        <li><a href="/upwork" class="hover:text-white">Jobs</a></li>
                        <li><a href="/about" class="hover:text-white">About</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Company</h4>
                    <ul class="text-gray-400 text-sm space-y-2">
                        <li><a href="/contact" class="hover:text-white">Contact</a></li>
                        <li><a href="/blog" class="hover:text-white">Blog</a></li>
                        <li><a href="/terms" class="hover:text-white">Terms</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Support</h4>
                    <ul class="text-gray-400 text-sm space-y-2">
                        <li><a href="/help" class="hover:text-white">Help Center</a></li>
                        <li><a href="/privacy" class="hover:text-white">Privacy</a></li>
                        <li><a href="/security" class="hover:text-white">Security</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-700 pt-6 text-center text-gray-400 text-sm">
                <p>&copy; 2026 TalentHub. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @include('partials.logout-confirmation')
    @stack('scripts')
</body>
</html>
