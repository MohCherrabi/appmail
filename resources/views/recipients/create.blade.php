@extends('layouts.app')

@section('title', 'Create Recipient')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Create New Recipient</h4>
            </div>
            <div class="card-body">
                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('recipients.store') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="rpt">RPT</label>
                        <input type="text" class="form-control @error('rpt') is-invalid @enderror"
                               id="rpt" name="rpt" value="{{ old('rpt') }}" placeholder="Enter RPT">
                        @error('rpt')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="app_password">App Password</label>
                        <input type="password" class="form-control @error('app_password') is-invalid @enderror"
                               id="app_password" name="app_password" value="{{ old('app_password') }}"
                               placeholder="Enter App Password">
                        @error('app_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1"
                                   {{ old('is_active', true) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="is_active">Active</label>
                        </div>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Create Recipient</button>
                        <a href="{{ route('recipients.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
