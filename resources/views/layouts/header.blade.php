<!-- Start app top navbar -->
<nav class="navbar navbar-expand-lg main-navbar">
    <form class="form-inline mr-auto">
        <ul class="navbar-nav mr-3">
            <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg"><i class="fas fa-bars"></i></a></li>
            <li><a href="#" data-toggle="search" class="nav-link nav-link-lg d-sm-none"><i class="fas fa-search"></i></a></li>
        </ul>
        <div class="search-element">
            <input class="form-control" type="search" placeholder="Search" aria-label="Search" data-width="250">
            <button class="btn" type="submit"><i class="fas fa-search"></i></button>
            <div class="search-backdrop"></div>
            <div class="search-result">
                <div class="search-header">Quick Actions</div>
                <div class="search-item">
                    <a href="{{ route('campaigns.create') }}">Create New Campaign</a>
                    <a href="#" class="search-close"><i class="fas fa-times"></i></a>
                </div>
                <div class="search-item">
                    <a href="{{ route('campaigns.index') }}">View All Campaigns</a>
                    <a href="#" class="search-close"><i class="fas fa-times"></i></a>
                </div>
                <div class="search-item">
                    <a href="{{ route('recipients.index') }}">Manage Recipients</a>
                    <a href="#" class="search-close"><i class="fas fa-times"></i></a>
                </div>
            </div>
        </div>
    </form>
    <ul class="navbar-nav navbar-right">
        @auth
            <li class="dropdown dropdown-list-toggle">
                <a href="#" data-toggle="dropdown" class="nav-link nav-link-lg message-toggle beep">
                    <i class="far fa-envelope"></i>
                </a>
                <div class="dropdown-menu dropdown-list dropdown-menu-right">
                    <div class="dropdown-header">Campaigns
                        <div class="float-right">
                            <a href="{{ route('campaigns.index') }}">View All</a>
                        </div>
                    </div>
                    <div class="dropdown-list-content dropdown-list-message">
                        @php
                            $recentCampaigns = \App\Models\Campaign::latest()->take(3)->get();
                        @endphp
                        @forelse($recentCampaigns as $campaign)
                            <a href="{{ route('campaigns.show', $campaign->id) }}" class="dropdown-item">
                                <div class="dropdown-item-avatar">
                                    <i class="fas fa-envelope text-primary"></i>
                                </div>
                                <div class="dropdown-item-desc">
                                    <b>{{ $campaign->subject }}</b>
                                    <p>Status: {{ ucfirst($campaign->status) }}</p>
                                    <div class="time">{{ $campaign->created_at->diffForHumans() }}</div>
                                </div>
                            </a>
                        @empty
                            <div class="dropdown-item">
                                <div class="dropdown-item-desc text-muted">
                                    No campaigns yet
                                </div>
                            </div>
                        @endforelse
                    </div>
                    <div class="dropdown-footer text-center">
                        <a href="{{ route('campaigns.index') }}">View All <i class="fas fa-chevron-right"></i></a>
                    </div>
                </div>
            </li>
            <li class="dropdown">
                <a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user">
                    <img alt="image" src="{{ asset('assets/img/avatar/avatar-1.png') }}" class="rounded-circle mr-1">
                    <div class="d-sm-none d-lg-inline-block">Hi, {{ Auth::user()->name }}</div>
                </a>
                <div class="dropdown-menu dropdown-menu-right">
                    <div class="dropdown-title">Logged in {{ Auth::user()->created_at->diffForHumans() }}</div>
                    <a href="{{ route('dashboard') }}" class="dropdown-item has-icon">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                    <a href="{{ route('campaigns.index') }}" class="dropdown-item has-icon">
                        <i class="fas fa-envelope"></i> Campaigns
                    </a>
                    <a href="{{ route('recipients.index') }}" class="dropdown-item has-icon">
                        <i class="fas fa-users"></i> Recipients
                    </a>
                    <div class="dropdown-divider"></div>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="dropdown-item has-icon text-danger" style="background: none; border: none; width: 100%; text-align: left;">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div>
            </li>
        @else
            <li class="nav-item">
                <a href="{{ route('login') }}" class="nav-link">
                    <i class="fas fa-sign-in-alt"></i> Login
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('register') }}" class="nav-link">
                    <i class="fas fa-user-plus"></i> Register
                </a>
            </li>
        @endauth
    </ul>
</nav>
