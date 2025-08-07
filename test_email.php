<?php

require_once 'vendor/autoload.php';

use Illuminate\Support\Facades\Mail;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Testing email functionality...\n";

try {
    // Test the email sending
    Mail::raw('This is a test email to verify email functionality is working.', function($message) {
        $message->to('mohamedcharrabi64@gmail.com')
                ->subject('Test Email from AppMail')
                ->from('noreply@appmail.com', 'AppMail System');
    });

    echo "✅ Test email sent successfully!\n";
    echo "Check your email at mohamedcharrabi64@gmail.com\n";

} catch (\Exception $e) {
    echo "❌ Failed to send test email: " . $e->getMessage() . "\n";
    echo "Error details: " . $e->getTraceAsString() . "\n";
}

echo "\nTesting message bot functionality...\n";

try {
    // Test the message bot (verification email to admin)
    $user = new stdClass();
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

    echo "✅ Message bot email sent successfully!\n";
    echo "Check your email at mohamedcharrabi64@gmail.com\n";

} catch (\Exception $e) {
    echo "❌ Failed to send message bot email: " . $e->getMessage() . "\n";
    echo "Error details: " . $e->getTraceAsString() . "\n";
}
