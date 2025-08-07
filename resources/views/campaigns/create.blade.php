@extends('layouts.app')

@section('title', 'Create Campaign')

@section('content')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Create New Campaign</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="{{ route('campaigns.index') }}">Campaigns</a></div>
                <div class="breadcrumb-item">Create Campaign</div>
            </div>
        </div>

        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Campaign Details</h4>
                        </div>
                        <div class="card-body">
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('campaigns.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="from_name">From Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('from_name') is-invalid @enderror"
                                                   id="from_name" name="from_name" value="{{ old('from_name') }}" required>
                                            @error('from_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="from_email">From Email <span class="text-danger">*</span></label>
                                            <input type="email" class="form-control @error('from_email') is-invalid @enderror"
                                                   id="from_email" name="from_email" value="{{ old('from_email') }}" required>
                                            @error('from_email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="reply_to">Reply To Email</label>
                                            <input type="email" class="form-control @error('reply_to') is-invalid @enderror"
                                                   id="reply_to" name="reply_to" value="{{ old('reply_to') }}">
                                            @error('reply_to')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="daily_per_minute">Daily Per Minute <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control @error('daily_per_minute') is-invalid @enderror"
                                                   id="daily_per_minute" name="daily_per_minute" value="{{ old('daily_per_minute', 60) }}"
                                                   min="1" max="1000" required>
                                            <small class="form-text text-muted">
                                                Number of emails to send per minute. This controls the sending rate to avoid being blocked by email providers.
                                            </small>
                                            @error('daily_per_minute')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="subject">Subject <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('subject') is-invalid @enderror"
                                           id="subject" name="subject" value="{{ old('subject') }}" required>
                                    @error('subject')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="message_type">Message Type <span class="text-danger">*</span></label>
                                    <select class="form-control @error('message_type') is-invalid @enderror"
                                            id="message_type" name="message_type" required>
                                        <option value="">Select Message Type</option>
                                        <option value="text" {{ old('message_type') == 'text' ? 'selected' : '' }}>Plain Text</option>
                                        <option value="html" {{ old('message_type') == 'html' ? 'selected' : '' }}>HTML</option>
                                    </select>
                                    <small class="form-text text-muted">
                                        Choose whether to send as plain text or HTML format.
                                    </small>
                                    @error('message_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="content">Email Content <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('content') is-invalid @enderror"
                                              id="content" name="content" rows="10" required>{{ old('content') }}</textarea>
                                    @error('content')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>File Attachments (Optional)</label>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="file1">File 1</label>
                                                <input type="file" class="form-control @error('file1') is-invalid @enderror"
                                                       id="file1" name="file1" accept=".pdf,.doc,.docx,.txt,.jpg,.jpeg,.png,.gif">
                                                <small class="form-text text-muted">Max 2MB: PDF, DOC, TXT, Images</small>
                                                @error('file1')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="file2">File 2</label>
                                                <input type="file" class="form-control @error('file2') is-invalid @enderror"
                                                       id="file2" name="file2" accept=".pdf,.doc,.docx,.txt,.jpg,.jpeg,.png,.gif">
                                                <small class="form-text text-muted">Max 2MB: PDF, DOC, TXT, Images</small>
                                                @error('file2')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="file3">File 3</label>
                                                <input type="file" class="form-control @error('file3') is-invalid @enderror"
                                                       id="file3" name="file3" accept=".pdf,.doc,.docx,.txt,.jpg,.jpeg,.png,.gif">
                                                <small class="form-text text-muted">Max 2MB: PDF, DOC, TXT, Images</small>
                                                @error('file3')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="data">Email Addresses (Additional Data)</label>
                                    <textarea class="form-control @error('data') is-invalid @enderror"
                                              id="data" name="data" rows="3"
                                              placeholder="Enter email addresses separated by semicolons (;)&#10;Example: email1@gmail.com;email2@gmail.com;email3@gmail.com">{{ old('data') }}</textarea>
                                    <small class="form-text text-muted">
                                        Enter email addresses separated by semicolons (;). Each email will be validated.
                                    </small>
                                    @error('data')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="status">Status <span class="text-danger">*</span></label>
                                            <select class="form-control @error('status') is-invalid @enderror"
                                                    id="status" name="status" required>
                                                <option value="">Select Status</option>
                                                <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                                <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                                                <option value="paused" {{ old('status') == 'paused' ? 'selected' : '' }}>Paused</option>
                                                <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                            </select>
                                            @error('status')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <div class="custom-control custom-switch">
                                                <input type="checkbox" class="custom-control-input"
                                                       id="is_active" name="is_active" value="1"
                                                       {{ old('is_active', true) ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="is_active">Active Campaign</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary">Create Campaign</button>
                                    <a href="{{ route('campaigns.index') }}" class="btn btn-secondary">Cancel</a>
                                </div>
                            </form>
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
    // Add any JavaScript for form enhancement here
    $(document).ready(function() {
        // Initialize any form plugins or validations
    });
</script>
@endpush
