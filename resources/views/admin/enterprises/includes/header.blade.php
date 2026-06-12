<header class="topbar">
    <div class="brand">
        TalentHub
        <span class="rms-badge">RMS</span>
    </div>
    <nav class="nav-links">
        <a href="{{ route('admin.enterprises.index') }}" @class(['active' => request()->routeIs('admin.enterprises.index')])>Dashboard</a>
        <a href="{{ route('admin.enterprises.applicants') }}" @class(['active' => request()->routeIs('admin.enterprises.applicants')])>Applicants</a>
        <a href="{{ route('admin.enterprises.reports') }}" @class(['active' => request()->routeIs('admin.enterprises.reports')])>Reports</a>
        <a href="{{ route('admin.enterprises.interviews') }}" @class(['active' => request()->routeIs('admin.enterprises.interviews')])>Interviews</a>
    </nav>
    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
        @csrf
        <button type="submit" class="logout-button">Logout</button>
    </form>
</header>
@include('partials.logout-confirmation')
