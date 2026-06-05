<header class="topbar">
    <div class="brand">
        TalentHub
        <span class="rms-badge">RMS</span>
    </div>
    <nav class="nav-links">
        <a href="{{ route('dashboard') }}" @class(['active' => request()->routeIs('dashboard')])>Dashboard</a>
        <a href="{{ route('jobs') }}" @class(['active' => request()->routeIs('jobs')])>Jobs</a>
        <a href="{{ route('interviews') }}" @class(['active' => request()->routeIs('interviews')])>Interviews</a>
        <a href="{{ route('reports') }}" @class(['active' => request()->routeIs('reports')])>Reports</a>
    </nav>
    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
        @csrf
        <button type="submit" class="logout-button">Logout</button>
    </form>
</header>
@include('partials.logout-confirmation')
