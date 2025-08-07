@extends('layouts.app')

@section('title', 'Campaigns')

@section('content')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Campaigns</h1>
            <div class="section-header-button">
                <a href="{{ route('campaigns.create') }}" class="btn btn-primary">Create New Campaign</a>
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

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible show fade">
                    <div class="alert-body">
                        <button class="close" data-dismiss="alert">
                            <span>&times;</span>
                        </button>
                        {{ session('error') }}
                    </div>
                </div>
            @endif

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>All Campaigns</h4>
                        </div>
                        <div class="card-body">
                            @if($campaigns->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>From Name</th>
                                                <th>From Email</th>
                                                <th>Subject</th>
                                                <th>Status</th>
                                                <th>Active</th>
                                                <th>Created</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($campaigns as $campaign)
                                                <tr>
                                                    <td>{{ $campaign->id }}</td>
                                                    <td>{{ $campaign->from_name }}</td>
                                                    <td>{{ $campaign->from_email }}</td>
                                                    <td>{{ Str::limit($campaign->subject, 50) }}</td>
                                                    <td>
                                                        <span class="badge badge-{{ $campaign->status == 'active' ? 'success' : ($campaign->status == 'draft' ? 'warning' : ($campaign->status == 'paused' ? 'info' : 'secondary')) }}">
                                                            {{ ucfirst($campaign->status) }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="badge badge-{{ $campaign->is_active ? 'success' : 'danger' }}">
                                                            {{ $campaign->is_active ? 'Yes' : 'No' }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $campaign->created_at->format('M d, Y H:i') }}</td>
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            <a href="{{ route('campaigns.show', $campaign->id) }}"
                                                               class="btn btn-sm btn-info" title="View">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                            <a href="{{ route('campaigns.edit', $campaign->id) }}"
                                                               class="btn btn-sm btn-warning" title="Edit">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                            @if($campaign->status != 'completed')
                                                                <form action="{{ route('campaigns.send', $campaign->id) }}"
                                                                      method="POST" style="display: inline;">
                                                                    @csrf
                                                                    <button type="submit" class="btn btn-sm btn-success"
                                                                            title="Send Campaign"
                                                                            onclick="return confirm('Are you sure you want to send this campaign? This action cannot be undone.')">
                                                                        <i class="fas fa-paper-plane"></i>
                                                                    </button>
                                                                </form>
                                                            @endif
                                                            <form action="{{ route('campaigns.destroy', $campaign->id) }}"
                                                                  method="POST" style="display: inline;">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-danger"
                                                                        title="Delete"
                                                                        onclick="return confirm('Are you sure you want to delete this campaign?')">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div class="d-flex justify-content-center">
                                    {{ $campaigns->links() }}
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">No campaigns found</h5>
                                    <p class="text-muted">Create your first campaign to get started.</p>
                                    <a href="{{ route('campaigns.create') }}" class="btn btn-primary">
                                        Create Campaign
                                    </a>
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

@push('scripts')
<script>
    $(document).ready(function() {
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);
    });
</script>
@endpush
