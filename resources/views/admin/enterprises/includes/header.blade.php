<header class="topbar">
    <div class="brand">
        TalentHub
        <span class="rms-badge">RMS</span>
    </div>
    <nav class="nav-links">
        <a href="{{ route('home') }}" @class(['active' => request()->routeIs('home')])>Home</a>
        <a href="{{ route('dashboard') }}" @class(['active' => request()->routeIs('dashboard')])>Dashboard</a>
        <a href="{{ route('admin.enterprises.index') }}" @class(['active' => request()->routeIs('admin.enterprises.*')])>Enterprises</a>
        <a href="{{ route('admin.enterprises.upwork') }}">Upwork</a>
        <a href="{{ route('admin.enterprises.details') }}">Details</a>
    </nav>
    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
        @csrf
        <button type="submit" class="logout-button">Logout</button>
    </form>
</header>
@include('partials.logout-confirmation')
