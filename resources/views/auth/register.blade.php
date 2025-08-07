@extends('layouts.app')

@section('title', 'Complete Registration')

@section('content')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Complete Registration</h1>
        </div>

        <div class="section-body">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h4>Step 2: Complete Registration with Verification ID</h4>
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

                            <div class="alert alert-info">
                                <h6><i class="fas fa-info-circle"></i> Instructions:</h6>
                                <ol class="mb-0">
                                    <li>Enter the same information you submitted in Step 1</li>
                                    <li>Enter the verification ID you received from admin</li>
                                    <li>Create your password to complete registration</li>
                                </ol>
                            </div>

                            <form method="POST" action="{{ route('register') }}">
                                @csrf

                                <div class="form-group">
                                    <label for="name">Full Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                                           id="name" name="name" value="{{ old('name') }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Must match the name you submitted in Step 1.
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label for="email">Email Address <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                           id="email" name="email" value="{{ old('email') }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Must match the email you submitted in Step 1.
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label for="verification_id">Verification ID <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('verification_id') is-invalid @enderror"
                                           id="verification_id" name="verification_id" value="{{ old('verification_id') }}"
                                           placeholder="Enter the verification ID from admin" required>
                                    @error('verification_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Enter the verification ID you received from the admin.
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label for="password">Password <span class="text-danger">*</span></label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                                           id="password" name="password" required>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Minimum 8 characters.
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label for="password_confirmation">Confirm Password <span class="text-danger">*</span></label>
                                    <input type="password" class="form-control"
                                           id="password_confirmation" name="password_confirmation" required>
                                </div>

                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary btn-block">
                                        <i class="fas fa-user-plus"></i> Complete Registration
                                    </button>
                                </div>

                                <div class="text-center">
                                    <a href="{{ route('pre-registration') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-arrow-left"></i> Back to Step 1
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
