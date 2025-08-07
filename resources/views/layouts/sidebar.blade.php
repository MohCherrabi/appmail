<!-- Start main left sidebar menu -->
<div class="main-sidebar sidebar-style-3">
    <aside id="sidebar-wrapper">
        <div class="sidebar-brand ">
            <a href="/"><img src="{{ asset('assets/img/logopremuimadvice.png') }}" alt="logo" width="100" class=" rounded-circle"></a>
        </div>
        <div class="sidebar-brand sidebar-brand-sm">
            <a href="/"><img src="{{ asset('assets/img/premiumadvicetraining-logo.png') }}" alt="logo" width="50" class=" rounded-circle"></a>
        </div>
        <ul class="sidebar-menu">
            <li class="menu-header">Dashboard</li>
            <li class="dropdown {{ request()->routeIs('/') ? 'active' : '' }}">
                <a href="/" class="nav-link"><i class="fas fa-home"></i><span>Dashboard</span></a>
            </li>

            @if(auth()->check() && !Auth::user()->email_verified_at)
                <li class="menu-header">Account</li>
                <li class="dropdown {{ request()->routeIs('verify.*') ? 'active' : '' }}">
                    <a href="{{ route('verify.show') }}" class="nav-link">
                        <i class="fas fa-shield-alt"></i>
                        <span>Verify Email</span>
                        <span class="badge badge-warning">Required</span>
                    </a>
                </li>
            @endif

            <li class="menu-header">Campagnes</li>
            <li class="dropdown {{ request()->routeIs('campaigns.*') ? 'active' : '' }}">
                    <a href="#" class="nav-link has-dropdown">
                    <i class="fas fa-bullhorn"></i>
                    <span>Campagnes</span>
                    </a>
                    <ul class="dropdown-menu">
                    <li><a class="nav-link" href="{{ route('campaigns.create') }}">Nouvelle Campagne</a></li>
                    <li><a class="nav-link" href="{{ route('campaigns.index') }}">Liste des Campagnes</a></li>
                    </ul>
                </li>
            <li class="dropdown {{ request()->routeIs('recipients.*') ? 'active' : '' }}">
                <a href="#" class="nav-link has-dropdown">
                    <i class="fas fa-users"></i>
                    <span>Recipients</span>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="{{ route('recipients.create') }}">Nouvelle Recipient</a></li>
                    <li><a class="nav-link" href="{{ route('recipients.index') }}">Liste des Recipients</a></li>
                </ul>
            </li>
        </ul>
    </aside>
</div>
