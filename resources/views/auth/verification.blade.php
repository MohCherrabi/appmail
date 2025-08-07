<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification - AppMail</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .verify-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            width: 100%;
            max-width: 500px;
        }
        .verify-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .verify-body {
            padding: 40px 30px;
        }
        .btn-verify {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-verify:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .verification-code {
            font-family: 'Courier New', monospace;
            font-size: 24px;
            font-weight: bold;
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            letter-spacing: 2px;
        }
        .user-info {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="verify-card">
        <div class="verify-header">
            <h2><i class="fas fa-shield-alt"></i> AppMail</h2>
            <p class="mb-0">Email Verification</p>
        </div>

        <div class="verify-body">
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

            @if(session('info'))
                <div class="alert alert-info">
                    {{ session('info') }}
                </div>
            @endif

            <div class="text-center mb-4">
                <i class="fas fa-envelope-open fa-3x text-primary mb-3"></i>
                <h4>Verify Your Email Address</h4>
                <p class="text-muted">
                    Welcome, <strong>{{ Auth::user()->name }}</strong>!
                </p>
            </div>

            @if(Auth::user()->email_verified_at)
                <div class="alert alert-success text-center">
                    <i class="fas fa-check-circle fa-2x mb-2"></i>
                    <h5>Email Already Verified!</h5>
                    <p class="mb-0">Your email address has been successfully verified.</p>
                </div>
                <div class="d-grid">
                    <a href="{{ route('dashboard') }}" class="btn btn-primary btn-verify">
                        <i class="fas fa-home"></i> Go to Dashboard
                    </a>
                </div>
            @else
                <div class="user-info">
                    <h6><i class="fas fa-user"></i> Account Information</h6>
                    <p class="mb-1"><strong>Name:</strong> {{ Auth::user()->name }}</p>
                    <p class="mb-1"><strong>Email:</strong> {{ Auth::user()->email }}</p>
                    <p class="mb-0"><strong>Status:</strong> <span class="badge bg-warning">Pending Verification</span></p>
                </div>

                <div class="alert alert-info">
                    <h6><i class="fas fa-info-circle"></i> Instructions:</h6>
                    <ul class="mb-0 mt-2">
                        <li>Check your email at <strong>{{ Auth::user()->email }}</strong></li>
                        <li>Find the verification code in the email from AppMail</li>
                        <li>Enter the 8-digit code below to verify your account</li>
                    </ul>
                </div>

                <form method="POST" action="{{ route('verify.code') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="verification_code" class="form-label">Verification Code</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-key"></i></span>
                            <input type="text" class="form-control verification-code @error('verification_code') is-invalid @enderror"
                                   id="verification_code" name="verification_code"
                                   value="{{ old('verification_code') }}"
                                   placeholder="Enter 8-digit code"
                                   maxlength="8"
                                   style="text-transform: uppercase;"
                                   required autofocus>
                        </div>
                        @error('verification_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-verify">
                            <i class="fas fa-check-circle"></i> Verify Email
                        </button>

                        <form method="POST" action="{{ route('verification.resend') }}" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-outline-secondary">
                                <i class="fas fa-paper-plane"></i> Resend Verification Email
                            </button>
                        </form>

                        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Dashboard
                        </a>
                    </div>
                </form>
            @endif
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-uppercase the verification code
        document.getElementById('verification_code').addEventListener('input', function() {
            this.value = this.value.toUpperCase();
        });
    </script>
</body>
</html>
