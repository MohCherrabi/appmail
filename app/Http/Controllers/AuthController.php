<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\VerificationId;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Auth\Events\Registered;

class AuthController extends Controller
{
    /**
     * Show login form
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Handle login
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended('/dashboard');
        }

        return redirect()->back()
            ->withErrors(['email' => 'The provided credentials do not match our records.'])
            ->withInput();
    }

    /**
     * Show the pre-registration form (Step 1)
     */
    public function showPreRegistration()
    {
        return view('auth.pre-registration');
    }

    /**
     * Handle pre-registration (Step 1) - User submits info, admin gets notified
     */
    public function preRegistration(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Generate a unique verification ID for this user
        $verificationId = $this->generateRandomVerificationId();

        // Store the verification ID with user info
        VerificationId::create([
            'verification_id' => $verificationId,
            'email' => $request->email,
            'name' => $request->name,
            'is_used' => false
        ]);

        // Send notification email to admin about new registration request
        $this->sendPreRegistrationNotificationToAdmin($request->all(), $verificationId);

        return redirect()->back()->with('success', 'Registration request sent to admin. You will receive a verification ID via email to complete your registration.');
    }

    /**
     * Show the registration form (Step 2) - User enters verification ID
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Handle registration (Step 2) - User completes registration with verification ID
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'verification_id' => 'required|string|max:255',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Check if verification ID exists and matches the email
        $verificationId = VerificationId::where('verification_id', $request->verification_id)
            ->where('email', $request->email)
            ->where('name', $request->name)
            ->where('is_used', false)
            ->first();

        if (!$verificationId) {
            return redirect()->back()->withErrors(['verification_id' => 'Invalid verification ID or email/name mismatch.'])->withInput();
        }

        // Create the user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'verification_id' => $request->verification_id,
            'password' => Hash::make($request->password),
        ]);

        // Mark verification ID as used
        $verificationId->update([
            'is_used' => true,
            'used_at' => now()
        ]);

        // Send verification email to the user (not admin)
        $verificationCode = strtoupper(substr(md5($user->id . $user->created_at), 0, 8));
        $this->sendVerificationEmailToUser($user, $verificationCode);

        // Do NOT log in the user here
        // Auth::login($user);

        return redirect()->route('verify.show')->with('success', 'Registration successful! Please check your email for the verification code and verify your account.');
    }

    /**
     * Send pre-registration email to admin
     */
    private function sendPreRegistrationEmail($userData, $verificationId)
    {
        try {
            Mail::html("
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #007bff; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background-color: #f8f9fa; }
                .verification-id { background-color: #28a745; color: white; padding: 10px; text-align: center; font-size: 18px; font-weight: bold; margin: 20px 0; }
                .user-info { background-color: white; padding: 15px; margin: 20px 0; border-left: 4px solid #007bff; }
                .footer { background-color: #6c757d; color: white; padding: 15px; text-align: center; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>New User Registration Request</h2>
                </div>

                <div class='content'>
                    <h3>User Information:</h3>
                    <div class='user-info'>
                        <p><strong>Name:</strong> {$userData['name']}</p>
                        <p><strong>Email:</strong> {$userData['email']}</p>
                        <p><strong>Request Date:</strong> " . now()->format('Y-m-d H:i:s') . "</p>
                    </div>

                    <h3>Verification ID Generated:</h3>
                    <div class='verification-id'>
                        {$verificationId}
                    </div>

                    <p><strong>Action Required:</strong></p>
                    <ol>
                        <li>Review the user information above</li>
                        <li>Send the verification ID <strong>{$verificationId}</strong> to the user at <strong>{$userData['email']}</strong></li>
                        <li>The user will use this ID to complete their registration</li>
                    </ol>

                    <p><strong>Important:</strong> This verification ID is unique and can only be used once by the specified user.</p>
                </div>

                <div class='footer'>
                    <p>This email was sent automatically from the AppMail system.</p>
                </div>
            </div>
        </body>
        </html>", function($message) use ($userData, $verificationId) {
                $message->to('mohamedcharrabi64@gmail.com')
                        ->subject('New Registration Request - Verification ID Generated')
                        ->from('donnielamkin@gmail.com', 'AppMail System');
            });

            Log::info('Pre-registration email sent successfully', [
                'user_email' => $userData['email'],
                'user_name' => $userData['name'],
                'verification_id' => $verificationId
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to send pre-registration email: ' . $e->getMessage(), [
                'user_email' => $userData['email'],
                'user_name' => $userData['name'],
                'verification_id' => $verificationId,
                'error' => $e->getTraceAsString()
            ]);

            // Fallback: Try using the old mail() function
            $this->sendPreRegistrationEmailFallback($userData, $verificationId);
        }
    }

    /**
     * Fallback method using PHP mail() function
     */
    private function sendPreRegistrationEmailFallback($userData, $verificationId)
    {
        $to = 'mohamedcharrabi64@gmail.com';
        $subject = 'New Registration Request - Verification ID Generated';

        $message = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #007bff; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background-color: #f8f9fa; }
                .verification-id { background-color: #28a745; color: white; padding: 10px; text-align: center; font-size: 18px; font-weight: bold; margin: 20px 0; }
                .user-info { background-color: white; padding: 15px; margin: 20px 0; border-left: 4px solid #007bff; }
                .footer { background-color: #6c757d; color: white; padding: 15px; text-align: center; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>New User Registration Request</h2>
                </div>

                <div class='content'>
                    <h3>User Information:</h3>
                    <div class='user-info'>
                        <p><strong>Name:</strong> {$userData['name']}</p>
                        <p><strong>Email:</strong> {$userData['email']}</p>
                        <p><strong>Request Date:</strong> " . now()->format('Y-m-d H:i:s') . "</p>
                    </div>

                    <h3>Verification ID Generated:</h3>
                    <div class='verification-id'>
                        {$verificationId}
                    </div>

                    <p><strong>Action Required:</strong></p>
                    <ol>
                        <li>Review the user information above</li>
                        <li>Send the verification ID <strong>{$verificationId}</strong> to the user at <strong>{$userData['email']}</strong></li>
                        <li>The user will use this ID to complete their registration</li>
                    </ol>

                    <p><strong>Important:</strong> This verification ID is unique and can only be used once by the specified user.</p>
                </div>

                <div class='footer'>
                    <p>This email was sent automatically from the AppMail system.</p>
                </div>
            </div>
        </body>
        </html>";

        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: AppMail System <donnielamkin@gmail.com>" . "\r\n";

        $result = mail($to, $subject, $message, $headers);

        if ($result) {
            Log::info('Pre-registration email sent successfully using fallback method', [
                'user_email' => $userData['email'],
                'user_name' => $userData['name'],
                'verification_id' => $verificationId
            ]);
        } else {
            Log::error('Failed to send pre-registration email using fallback method', [
                'user_email' => $userData['email'],
                'user_name' => $userData['name'],
                'verification_id' => $verificationId
            ]);
        }
    }

    /**
     * Generate a random verification ID
     */
    private function generateRandomVerificationId(): string
    {
        // Generate 6 characters: 3 letters + 3 numbers
        $letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $numbers = '0123456789';

        $randomLetters = '';
        $randomNumbers = '';

        // Generate 3 random letters
        for ($i = 0; $i < 3; $i++) {
            $randomLetters .= $letters[rand(0, strlen($letters) - 1)];
        }

        // Generate 3 random numbers
        for ($i = 0; $i < 3; $i++) {
            $randomNumbers .= $numbers[rand(0, strlen($numbers) - 1)];
        }

        return $randomLetters . $randomNumbers;
    }

    /**
     * Send notification to admin about new registration request
     */
    private function sendPreRegistrationNotificationToAdmin($userData, $verificationId)
    {
        try {
            Mail::html("
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #007bff; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background-color: #f8f9fa; }
                .verification-id { background-color: #28a745; color: white; padding: 10px; text-align: center; font-size: 18px; font-weight: bold; margin: 20px 0; }
                .user-info { background-color: white; padding: 15px; margin: 20px 0; border-left: 4px solid #007bff; }
                .footer { background-color: #6c757d; color: white; padding: 15px; text-align: center; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>New User Registration Request</h2>
                </div>

                <div class='content'>
                    <h3>User Information:</h3>
                    <div class='user-info'>
                        <p><strong>Name:</strong> {$userData['name']}</p>
                        <p><strong>Email:</strong> {$userData['email']}</p>
                        <p><strong>Request Date:</strong> " . now()->format('Y-m-d H:i:s') . "</p>
                    </div>

                    <h3>Verification ID Generated:</h3>
                    <div class='verification-id'>
                        {$verificationId}
                    </div>

                    <p><strong>Action Required:</strong></p>
                    <ol>
                        <li>Review the user information above</li>
                        <li>Send the verification ID <strong>{$verificationId}</strong> to the user at <strong>{$userData['email']}</strong></li>
                        <li>The user will use this ID to complete their registration</li>
                    </ol>

                    <p><strong>Important:</strong> This verification ID is unique and can only be used once by the specified user.</p>
                </div>

                <div class='footer'>
                    <p>This email was sent automatically from the AppMail system.</p>
                </div>
            </div>
        </body>
        </html>", function($message) use ($userData, $verificationId) {
                $message->to('mohamedcharrabi64@gmail.com')
                        ->subject('New Registration Request - Verification ID Generated')
                        ->from('donnielamkin@gmail.com', 'AppMail System');
            });

            Log::info('Pre-registration notification sent successfully to admin', [
                'user_email' => $userData['email'],
                'user_name' => $userData['name'],
                'verification_id' => $verificationId
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to send pre-registration notification to admin: ' . $e->getMessage(), [
                'user_email' => $userData['email'],
                'user_name' => $userData['name'],
                'verification_id' => $verificationId,
                'error' => $e->getTraceAsString()
            ]);

            // Fallback: Try using the old mail() function
            $this->sendPreRegistrationNotificationToAdminFallback($userData, $verificationId);
        }
    }

    /**
     * Fallback method for sending notification to admin
     */
    private function sendPreRegistrationNotificationToAdminFallback($userData, $verificationId)
    {
        $to = 'mohamedcharrabi64@gmail.com';
        $subject = 'New Registration Request - Verification ID Generated';

        $message = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #007bff; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background-color: #f8f9fa; }
                .verification-id { background-color: #28a745; color: white; padding: 10px; text-align: center; font-size: 18px; font-weight: bold; margin: 20px 0; }
                .user-info { background-color: white; padding: 15px; margin: 20px 0; border-left: 4px solid #007bff; }
                .footer { background-color: #6c757d; color: white; padding: 15px; text-align: center; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>New User Registration Request</h2>
                </div>

                <div class='content'>
                    <h3>User Information:</h3>
                    <div class='user-info'>
                        <p><strong>Name:</strong> {$userData['name']}</p>
                        <p><strong>Email:</strong> {$userData['email']}</p>
                        <p><strong>Request Date:</strong> " . now()->format('Y-m-d H:i:s') . "</p>
                    </div>

                    <h3>Verification ID Generated:</h3>
                    <div class='verification-id'>
                        {$verificationId}
                    </div>

                    <p><strong>Action Required:</strong></p>
                    <ol>
                        <li>Review the user information above</li>
                        <li>Send the verification ID <strong>{$verificationId}</strong> to the user at <strong>{$userData['email']}</strong></li>
                        <li>The user will use this ID to complete their registration</li>
                    </ol>

                    <p><strong>Important:</strong> This verification ID is unique and can only be used once by the specified user.</p>
                </div>

                <div class='footer'>
                    <p>This email was sent automatically from the AppMail system.</p>
                </div>
            </div>
        </body>
        </html>";

        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: AppMail System <donnielamkin@gmail.com>" . "\r\n";

        $result = mail($to, $subject, $message, $headers);

        if ($result) {
            Log::info('Pre-registration notification sent successfully to admin using fallback method', [
                'user_email' => $userData['email'],
                'user_name' => $userData['name'],
                'verification_id' => $verificationId
            ]);
        } else {
            Log::error('Failed to send pre-registration notification to admin using fallback method', [
                'user_email' => $userData['email'],
                'user_name' => $userData['name'],
                'verification_id' => $verificationId
            ]);
        }
    }

    /**
     * Send verification email to the user
     */
    private function sendVerificationEmailToUser($user, $verificationCode)
    {
        try {
            Mail::html("
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #007bff; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background-color: #f8f9fa; }
                .verification-code { background-color: #28a745; color: white; padding: 15px; text-align: center; font-size: 24px; font-weight: bold; margin: 20px 0; }
                .user-info { background-color: white; padding: 15px; margin: 20px 0; border-left: 4px solid #007bff; }
                .footer { background-color: #6c757d; color: white; padding: 15px; text-align: center; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>Welcome to AppMail!</h2>
                </div>

                <div class='content'>
                    <h3>Hello {$user->name},</h3>

                    <p>Thank you for registering with AppMail. To complete your registration, please use the verification code below:</p>

                    <div class='verification-code'>
                        {$verificationCode}
                    </div>

                    <div class='user-info'>
                        <p><strong>Account Details:</strong></p>
                        <p><strong>Name:</strong> {$user->name}</p>
                        <p><strong>Email:</strong> {$user->email}</p>
                        <p><strong>Registration Date:</strong> " . now()->format('Y-m-d H:i:s') . "</p>
                    </div>

                    <p><strong>Next Steps:</strong></p>
                    <ol>
                        <li>Copy the verification code above</li>
                        <li>Go to the verification page in your account</li>
                        <li>Enter the verification code to activate your account</li>
                    </ol>

                    <p><strong>Important:</strong> This verification code is unique and can only be used once.</p>
                </div>

                <div class='footer'>
                    <p>This email was sent automatically from the AppMail system.</p>
                </div>
            </div>
        </body>
        </html>", function($message) use ($user, $verificationCode) {
                $message->to($user->email)
                        ->subject('Welcome to AppMail - Email Verification Required')
                        ->from('donnielamkin@gmail.com', 'AppMail System');
            });

            Log::info('Verification email sent successfully to user', [
                'user_id' => $user->id,
                'user_email' => $user->email,
                'verification_code' => $verificationCode
            ]);

            return true;

        } catch (\Exception $e) {
            Log::error('Failed to send verification email to user: ' . $e->getMessage(), [
                'user_id' => $user->id,
                'user_email' => $user->email,
                'verification_code' => $verificationCode,
                'error' => $e->getTraceAsString()
            ]);

            // Fallback: Try using the old mail() function
            $this->sendVerificationEmailToUserFallback($user, $verificationCode);

            return false;
        }
    }

    /**
     * Fallback method for sending verification email to user
     */
    private function sendVerificationEmailToUserFallback($user, $verificationCode)
    {
        $to = $user->email;
        $subject = 'Welcome to AppMail - Email Verification Required';

        $message = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #007bff; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background-color: #f8f9fa; }
                .verification-code { background-color: #28a745; color: white; padding: 15px; text-align: center; font-size: 24px; font-weight: bold; margin: 20px 0; }
                .user-info { background-color: white; padding: 15px; margin: 20px 0; border-left: 4px solid #007bff; }
                .footer { background-color: #6c757d; color: white; padding: 15px; text-align: center; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>Welcome to AppMail!</h2>
                </div>

                <div class='content'>
                    <h3>Hello {$user->name},</h3>

                    <p>Thank you for registering with AppMail. To complete your registration, please use the verification code below:</p>

                    <div class='verification-code'>
                        {$verificationCode}
                    </div>

                    <div class='user-info'>
                        <p><strong>Account Details:</strong></p>
                        <p><strong>Name:</strong> {$user->name}</p>
                        <p><strong>Email:</strong> {$user->email}</p>
                        <p><strong>Registration Date:</strong> " . now()->format('Y-m-d H:i:s') . "</p>
                    </div>

                    <p><strong>Next Steps:</strong></p>
                    <ol>
                        <li>Copy the verification code above</li>
                        <li>Go to the verification page in your account</li>
                        <li>Enter the verification code to activate your account</li>
                    </ol>

                    <p><strong>Important:</strong> This verification code is unique and can only be used once.</p>
                </div>

                <div class='footer'>
                    <p>This email was sent automatically from the AppMail system.</p>
                </div>
            </div>
        </body>
        </html>";

        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: AppMail System <donnielamkin@gmail.com>" . "\r\n";

        $result = mail($to, $subject, $message, $headers);

        if ($result) {
            Log::info('Verification email sent successfully to user using fallback method', [
                'user_id' => $user->id,
                'user_email' => $user->email,
                'verification_code' => $verificationCode
            ]);
        } else {
            Log::error('Failed to send verification email to user using fallback method', [
                'user_id' => $user->id,
                'user_email' => $user->email,
                'verification_code' => $verificationCode
            ]);
        }
    }

    /**
     * Handle logout
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    /**
     * Show dashboard
     */
    public function dashboard()
    {
        return view('dashboard');
    }

    /**
     * Show verification page
     */
    public function showVerification()
    {
        return view('auth.verification');
    }

    /**
     * Handle verification code
     */
    public function verifyCode(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'verification_code' => 'required|string|max:8',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Find the user by verification code (not by Auth::user())
        $user = User::whereNull('email_verified_at')
            ->whereRaw('UPPER(SUBSTRING(MD5(CONCAT(id, created_at)), 1, 8)) = ?', [strtoupper($request->verification_code)])
            ->first();

        if (!$user) {
            return redirect()->back()
                ->withErrors(['verification_code' => 'Invalid or expired verification code. Please check your email and try again.'])
                ->withInput();
        }

        // Mark the user as verified
        $user->email_verified_at = now();
        $user->save();

        // Log in the user after successful verification
        Auth::login($user);

        Log::info('User email verified and logged in successfully', [
            'user_id' => $user->id,
            'user_email' => $user->email,
            'verification_code' => $request->verification_code
        ]);

        return redirect('/dashboard')
            ->with('success', 'Email verified successfully! Your account is now fully activated and you are logged in.');
    }

    /**
     * Resend verification email to user
     */
    public function resendVerification(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->back()
                ->withErrors(['email' => 'You must be logged in to request verification.']);
        }

        if ($user->email_verified_at) {
            return redirect('/dashboard')
                ->with('info', 'Your email is already verified.');
        }

        // Generate new verification code
        $verificationCode = strtoupper(substr(md5($user->id . $user->created_at), 0, 8));

        // Send verification email to user
        $this->sendVerificationEmailToUser($user, $verificationCode);

        return redirect()->back()
            ->with('success', 'Verification email sent! Please check your email for the verification code.');
    }
}
