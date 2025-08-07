@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Dashboard</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active">Dashboard</div>
            </div>
        </div>

        <div class="section-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible show fade">
                    <div class="alert-body">
                        <button class="close" data-dismiss="alert">
                            <span>&times;</span>
                        </button>
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info alert-dismissible show fade">
                    <div class="alert-body">
                        <button class="close" data-dismiss="alert">
                            <span>&times;</span>
                        </button>
                        {{ session('info') }}
                    </div>
                </div>
            @endif

            @if(!Auth::user()->email_verified_at)
                <div class="alert alert-warning alert-dismissible show fade">
                    <div class="alert-body">
                        <button class="close" data-dismiss="alert">
                            <span>&times;</span>
                        </button>
                        <h6><i class="fas fa-exclamation-triangle"></i> Email Verification Required</h6>
                        <p class="mb-2">Please verify your email address to access all features. Check your email for a verification code.</p>
                        <div class="mt-3">
                            <a href="{{ route('verify.show') }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-shield-alt"></i> Verify Email
                            </a>
                            <form method="POST" action="{{ route('verification.resend') }}" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-outline-warning btn-sm">
                                    <i class="fas fa-paper-plane"></i> Resend Code
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif

            @if(Auth::user()->email_verified_at)
                <div class="row">
                    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                        <div class="card card-statistic-1">
                            <div class="card-icon bg-primary">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="card-wrap">
                                <div class="card-header">
                                    <h4>Total Campaigns</h4>
                                </div>
                                <div class="card-body">
                                    {{ \App\Models\Campaign::count() }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                        <div class="card card-statistic-1">
                            <div class="card-icon bg-success">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="card-wrap">
                                <div class="card-header">
                                    <h4>Active Recipients</h4>
                                </div>
                                <div class="card-body">
                                    {{ \App\Models\Recipient::where('is_active', true)->count() }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                        <div class="card card-statistic-1">
                            <div class="card-icon bg-warning">
                                <i class="fas fa-paper-plane"></i>
                            </div>
                            <div class="card-wrap">
                                <div class="card-header">
                                    <h4>Active Campaigns</h4>
                                </div>
                                <div class="card-body">
                                    {{ \App\Models\Campaign::where('status', 'active')->count() }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                        <div class="card card-statistic-1">
                            <div class="card-icon bg-info">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="card-wrap">
                                <div class="card-header">
                                    <h4>Completed Campaigns</h4>
                                </div>
                                <div class="card-body">
                                    {{ \App\Models\Campaign::where('status', 'completed')->count() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Welcome, {{ Auth::user()->name }}!</h4>
                        </div>
                        <div class="card-body">
                            @if(Auth::user()->email_verified_at)
                                <!-- Content for verified users -->
                                <div class="row">
                                    <div class="col-md-6">
                                        <h5>Quick Actions</h5>
                                        <div class="list-group">
                                            <a href="{{ route('campaigns.create') }}" class="list-group-item list-group-item-action">
                                                <i class="fas fa-plus"></i> Create New Campaign
                                            </a>
                                            <a href="{{ route('campaigns.index') }}" class="list-group-item list-group-item-action">
                                                <i class="fas fa-list"></i> View All Campaigns
                                            </a>
                                            <a href="{{ route('recipients.index') }}" class="list-group-item list-group-item-action">
                                                <i class="fas fa-users"></i> Manage Recipients
                                            </a>
                                            <a href="{{ route('verification-ids.index') }}" class="list-group-item list-group-item-action">
                                                <i class="fas fa-key"></i> Manage Verification IDs
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h5>Recent Activity</h5>
                                        <div class="list-group">
                                            @php
                                                $recentCampaigns = \App\Models\Campaign::latest()->take(5)->get();
                                            @endphp
                                            @forelse($recentCampaigns as $campaign)
                                                <div class="list-group-item">
                                                    <div class="d-flex w-100 justify-content-between">
                                                        <h6 class="mb-1">{{ $campaign->subject }}</h6>
                                                        <small class="text-muted">{{ $campaign->created_at->diffForHumans() }}</small>
                                                    </div>
                                                    <p class="mb-1">Status:
                                                        <span class="badge badge-{{ $campaign->status == 'active' ? 'success' : ($campaign->status == 'draft' ? 'warning' : ($campaign->status == 'paused' ? 'info' : 'secondary')) }}">
                                                            {{ ucfirst($campaign->status) }}
                                                        </span>
                                                    </p>
                                                </div>
                                            @empty
                                                <div class="list-group-item text-muted">
                                                    No campaigns yet. Create your first campaign!
                                                </div>
                                            @endforelse
                                        </div>
                                    </div>
                                </div>
                            @else
                                <!-- Content for unverified users -->
                                <div class="row">
                                    <div class="col-md-6">
                                        <h5>Account Status</h5>
                                        <div class="alert alert-warning">
                                            <h6><i class="fas fa-exclamation-triangle"></i> Email Verification Required</h6>
                                            <p class="mb-2">Your account is not fully activated yet. Please verify your email address to access all features.</p>
                                            <div class="mt-3">
                                                <a href="{{ route('verify.show') }}" class="btn btn-warning btn-sm">
                                                    <i class="fas fa-shield-alt"></i> Verify Email Now
                                                </a>
                                            </div>
                                        </div>

                                        <h5>What You Can Do After Verification</h5>
                                        <div class="list-group">
                                            <div class="list-group-item list-group-item-secondary">
                                                <i class="fas fa-envelope"></i> Create Email Campaigns
                                            </div>
                                            <div class="list-group-item list-group-item-secondary">
                                                <i class="fas fa-users"></i> Manage Recipients
                                            </div>
                                            <div class="list-group-item list-group-item-secondary">
                                                <i class="fas fa-chart-line"></i> View Analytics
                                            </div>
                                            <div class="list-group-item list-group-item-secondary">
                                                <i class="fas fa-cog"></i> Access Settings
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h5>Account Information</h5>
                                        <div class="card">
                                            <div class="card-body">
                                                <p><strong>Name:</strong> {{ Auth::user()->name }}</p>
                                                <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
                                                <p><strong>Registration Date:</strong> {{ Auth::user()->created_at->format('M d, Y') }}</p>
                                                <p><strong>Status:</strong>
                                                    <span class="badge bg-warning">Pending Verification</span>
                                                </p>
                                            </div>
                                        </div>

                                        <h5 class="mt-4">Need Help?</h5>
                                        <div class="alert alert-info">
                                            <h6><i class="fas fa-question-circle"></i> Verification Process</h6>
                                            <ol class="mb-0">
                                                <li>Check your email for the verification code</li>
                                                <li>Click "Verify Email Now" above</li>
                                                <li>Enter the 8-digit code from your email</li>
                                                <li>Your account will be fully activated</li>
                                            </ol>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
