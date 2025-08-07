@extends('layouts.app')

@section('title', 'Campaign Details')

@section('content')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Campaign Details</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="{{ route('campaigns.index') }}">Campaigns</a></div>
                <div class="breadcrumb-item">Campaign Details</div>
            </div>
        </div>

        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Campaign Information</h4>
                            <div class="card-header-action">
                                @if($campaign->status != 'completed')
                                    <form action="{{ route('campaigns.send', $campaign->id) }}"
                                          method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-success"
                                                onclick="return confirm('Are you sure you want to send this campaign? This action cannot be undone.')">
                                            <i class="fas fa-paper-plane"></i> Send Campaign
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('campaigns.edit', $campaign->id) }}" class="btn btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="{{ route('campaigns.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Back
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>From Name:</strong></label>
                                        <p>{{ $campaign->from_name }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>From Email:</strong></label>
                                        <p>{{ $campaign->from_email }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Reply To Email:</strong></label>
                                        <p>{{ $campaign->reply_to ?: 'Not set' }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Daily Per Minute:</strong></label>
                                        <p>{{ $campaign->daily_per_minute }} emails per minute</p>
                                        <small class="text-muted">Sending rate to avoid email provider blocks</small>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label><strong>Subject:</strong></label>
                                <p>{{ $campaign->subject }}</p>
                            </div>

                            <div class="form-group">
                                <label><strong>Message Type:</strong></label>
                                <span class="badge badge-{{ $campaign->message_type == 'html' ? 'success' : 'info' }}">
                                    {{ strtoupper($campaign->message_type) }}
                                </span>
                            </div>

                            <div class="form-group">
                                <label><strong>Email Content:</strong></label>
                                <div class="border rounded p-3 bg-light">
                                    @if($campaign->message_type == 'html')
                                        {!! $campaign->content !!}
                                    @else
                                        {!! nl2br(e($campaign->content)) !!}
                                    @endif
                                </div>
                            </div>

                            @if($campaign->file1 || $campaign->file2 || $campaign->file3)
                                <div class="form-group">
                                    <label><strong>File Attachments:</strong></label>
                                    <div class="border rounded p-3 bg-light">
                                        <div class="row">
                                            @if($campaign->file1)
                                                <div class="col-md-4">
                                                    <div class="card">
                                                        <div class="card-body text-center">
                                                            <i class="fas fa-file fa-2x text-primary mb-2"></i>
                                                            <p class="mb-1">{{ basename($campaign->file1) }}</p>
                                                            <a href="{{ asset('storage/' . $campaign->file1) }}"
                                                               class="btn btn-sm btn-primary" target="_blank">
                                                                <i class="fas fa-download"></i> Download
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                            @if($campaign->file2)
                                                <div class="col-md-4">
                                                    <div class="card">
                                                        <div class="card-body text-center">
                                                            <i class="fas fa-file fa-2x text-primary mb-2"></i>
                                                            <p class="mb-1">{{ basename($campaign->file2) }}</p>
                                                            <a href="{{ asset('storage/' . $campaign->file2) }}"
                                                               class="btn btn-sm btn-primary" target="_blank">
                                                                <i class="fas fa-download"></i> Download
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                            @if($campaign->file3)
                                                <div class="col-md-4">
                                                    <div class="card">
                                                        <div class="card-body text-center">
                                                            <i class="fas fa-file fa-2x text-primary mb-2"></i>
                                                            <p class="mb-1">{{ basename($campaign->file3) }}</p>
                                                            <a href="{{ asset('storage/' . $campaign->file3) }}"
                                                               class="btn btn-sm btn-primary" target="_blank">
                                                                <i class="fas fa-download"></i> Download
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if($campaign->data)
                                <div class="form-group">
                                    <label><strong>Email Addresses:</strong></label>
                                    <div class="border rounded p-3 bg-light">
                                        @php
                                            $emails = array_filter(array_map('trim', explode(';', $campaign->data)));
                                        @endphp
                                        @if(count($emails) > 0)
                                            <div class="row">
                                                @foreach($emails as $index => $email)
                                                    <div class="col-md-6 mb-2">
                                                        <span class="badge badge-info">{{ $index + 1 }}. {{ $email }}</span>
                                                    </div>
                                                @endforeach
                                            </div>
                                            <hr>
                                            <small class="text-muted">Total: {{ count($emails) }} email(s)</small>
                                        @else
                                            <p class="text-muted mb-0">No email addresses found</p>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Status:</strong></label>
                                        <span class="badge badge-{{ $campaign->status == 'active' ? 'success' : ($campaign->status == 'draft' ? 'warning' : ($campaign->status == 'paused' ? 'info' : 'secondary')) }}">
                                            {{ ucfirst($campaign->status) }}
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Active:</strong></label>
                                        <span class="badge badge-{{ $campaign->is_active ? 'success' : 'danger' }}">
                                            {{ $campaign->is_active ? 'Yes' : 'No' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Created At:</strong></label>
                                        <p>{{ $campaign->created_at->format('M d, Y H:i:s') }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Updated At:</strong></label>
                                        <p>{{ $campaign->updated_at->format('M d, Y H:i:s') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
