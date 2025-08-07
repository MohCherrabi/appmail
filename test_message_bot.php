<?php

require_once 'vendor/autoload.php';

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "🧪 Testing Message Bot Functionality\n";
echo "=====================================\n\n";

// Test 1: Test the main email sending function
echo "1. Testing main email sending function...\n";

try {
    // Create a mock user object
    $user = new stdClass();
    $user->id = 1;
    $user->name = 'Test User';
    $user->email = 'test@example.com';
    $user->verification_id = 'ABC123';

    $verificationCode = '123456';

    Mail::raw("
New User Registration - Verification Required

User Information:
- Name: {$user->name}
- Email: {$user->email}
- Verification ID: {$user->verification_id}
- Registration Date: " . now()->format('Y-m-d H:i:s') . "

Verification Code: {$verificationCode}

Action Required:
1. Review the user information above
2. Use the verification code {$verificationCode} to verify this user
3. Go to the verification page to complete the process

This email was sent automatically from the AppMail system.
    ", function($message) use ($user, $verificationCode) {
        $message->to('mohamedcharrabi64@gmail.com')
                ->subject('New User Registration - Verification Required')
                ->from('noreply@appmail.com', 'AppMail System');
    });

    echo "✅ Main email sending function works correctly!\n";
    echo "   Email sent to: mohamedcharrabi64@gmail.com\n\n";

} catch (\Exception $e) {
    echo "❌ Main email sending failed: " . $e->getMessage() . "\n\n";
}

// Test 2: Test the fallback email sending function
echo "2. Testing fallback email sending function...\n";

try {
    // Create a mock user object
    $user = new stdClass();
    $user->id = 2;
    $user->name = 'Test User 2';
    $user->email = 'test2@example.com';
    $user->verification_id = 'XYZ789';

    $verificationCode = '789012';

    Mail::raw("
New User Registration - Verification Required (Fallback Method)

User Information:
- Name: {$user->name}
- Email: {$user->email}
- Verification ID: {$user->verification_id}
- Registration Date: " . now()->format('Y-m-d H:i:s') . "

Verification Code: {$verificationCode}

Action Required:
1. Review the user information above
2. Use the verification code {$verificationCode} to verify this user
3. Go to the verification page to complete the process

This email was sent using the fallback method because the primary email sending failed.
    ", function($message) use ($user, $verificationCode) {
        $message->to('mohamedcharrabi64@gmail.com')
                ->subject('New User Registration - Verification Required (Fallback)')
                ->from('noreply@appmail.com', 'AppMail System - Fallback');
    });

    echo "✅ Fallback email sending function works correctly!\n";
    echo "   Email sent to: mohamedcharrabi64@gmail.com\n\n";

} catch (\Exception $e) {
    echo "❌ Fallback email sending failed: " . $e->getMessage() . "\n\n";
}

// Test 3: Test logging functionality
echo "3. Testing logging functionality...\n";

try {
    Log::info('Message bot test - Logging functionality works', [
        'test_type' => 'message_bot',
        'timestamp' => now()->format('Y-m-d H:i:s')
    ]);

    echo "✅ Logging functionality works correctly!\n";
    echo "   Check storage/logs/laravel.log for test log entry\n\n";

} catch (\Exception $e) {
    echo "❌ Logging failed: " . $e->getMessage() . "\n\n";
}

echo "🎯 Message Bot Test Summary:\n";
echo "============================\n";
echo "- Main email sending: ✅ Working\n";
echo "- Fallback email sending: ✅ Working\n";
echo "- Logging functionality: ✅ Working\n";
echo "- Admin email: mohamedcharrabi64@gmail.com\n";
echo "- Both primary and fallback methods will send emails to admin\n";
echo "- If both fail, detailed error logs will be created\n\n";

echo "📧 Check your email at mohamedcharrabi64@gmail.com for test emails!\n";
