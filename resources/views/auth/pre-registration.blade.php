@extends('layouts.app')

@section('title', 'Pre-Registration')

@section('content')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Start Registration Process</h1>
        </div>

        <div class="section-body">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h4>Step 1: Submit Your Information</h4>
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

                            @if(session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif

                            <div class="alert alert-info">
                                <h6><i class="fas fa-info-circle"></i> How it works:</h6>
                                <ol class="mb-0">
                                    <li>Submit your information below</li>
                                    <li>Admin will review and send you a verification ID</li>
                                    <li>Use that ID to complete your registration</li>
                                </ol>
                            </div>

                            <form method="POST" action="{{ route('pre-registration') }}">
                                @csrf

                                <div class="form-group">
                                    <label for="name">Full Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                                           id="name" name="name" value="{{ old('name') }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="email">Email Address <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                           id="email" name="email" value="{{ old('email') }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        You will receive your verification ID at this email address.
                                    </small>
                                </div>

                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary btn-block">
                                        <i class="fas fa-paper-plane"></i> Submit Registration Request
                                    </button>
                                </div>

                                <div class="text-center">
                                    <a href="{{ route('login') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-sign-in-alt"></i> Back to Login
                                    </a>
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
