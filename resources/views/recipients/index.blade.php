@extends('layouts.app')

@section('title', 'Recipients List')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Recipients List</h4>
                <div class="card-header-action">
                    <a href="{{ route('recipients.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add New Recipient
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>RPT</th>
                                <th>App Password</th>
                                <th>Status</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recipients as $recipient)
                                <tr>
                                    <td>{{ $recipient->id }}</td>
                                    <td>{{ $recipient->rpt ?? 'N/A' }}</td>
                                    <td>
                                        @if($recipient->app_password)
                                            <span class="text-muted">••••••••</span>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($recipient->is_active)
                                            <span class="badge badge-success">Active</span>
                                        @else
                                            <span class="badge badge-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td>{{ $recipient->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('recipients.show', $recipient->id) }}"
                                               class="btn btn-sm btn-info" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('recipients.edit', $recipient->id) }}"
                                               class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('recipients.destroy', $recipient->id) }}"
                                                  method="POST" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger"
                                                        title="Delete"
                                                        onclick="return confirm('Are you sure you want to delete this recipient?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No recipients found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($recipients->hasPages())
                    <div class="d-flex justify-content-center">
                        {{ $recipients->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
