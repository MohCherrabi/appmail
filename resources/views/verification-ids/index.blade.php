@extends('layouts.app')

@section('title', 'Verification IDs Management')

@section('content')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Verification IDs Management</h1>
            <div class="section-header-button">
                <a href="{{ route('verification-ids.create') }}" class="btn btn-primary">Create New ID</a>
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
                            <h4>Generate Random IDs</h4>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('verification-ids.generate') }}" method="POST" class="form-inline">
                                @csrf
                                <div class="form-group mr-3">
                                    <label for="count" class="mr-2">Number of IDs:</label>
                                    <input type="number" class="form-control" id="count" name="count"
                                           value="10" min="1" max="100" required>
                                </div>
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-magic"></i> Generate Random IDs
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>All Verification IDs</h4>
                        </div>
                        <div class="card-body">
                            @if($verificationIds->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Verification ID</th>
                                                <th>Status</th>
                                                <th>Used By</th>
                                                <th>Used At</th>
                                                <th>Created</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($verificationIds as $vid)
                                                <tr>
                                                    <td>{{ $vid->id }}</td>
                                                    <td>
                                                        <code class="bg-light px-2 py-1 rounded">{{ $vid->verification_id }}</code>
                                                    </td>
                                                    <td>
                                                        @if($vid->is_used)
                                                            <span class="badge badge-danger">Used</span>
                                                        @else
                                                            <span class="badge badge-success">Available</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($vid->email)
                                                            <div>{{ $vid->name }}</div>
                                                            <small class="text-muted">{{ $vid->email }}</small>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($vid->used_at)
                                                            {{ $vid->used_at->format('M d, Y H:i') }}
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $vid->created_at->format('M d, Y H:i') }}</td>
                                                    <td>
                                                        @if(!$vid->is_used)
                                                            <form action="{{ route('verification-ids.destroy', $vid->id) }}"
                                                                  method="POST" style="display: inline;">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-danger"
                                                                        onclick="return confirm('Are you sure you want to delete this verification ID?')">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            </form>
                                                        @else
                                                            <span class="text-muted">Cannot delete used ID</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div class="d-flex justify-content-center">
                                    {{ $verificationIds->links() }}
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-key fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">No verification IDs found</h5>
                                    <p class="text-muted">Create your first verification ID to get started.</p>
                                    <a href="{{ route('verification-ids.create') }}" class="btn btn-primary">
                                        Create Verification ID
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
