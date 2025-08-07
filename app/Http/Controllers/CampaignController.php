<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Recipient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;

class CampaignController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $campaigns = Campaign::latest()->paginate(10);
        return view('campaigns.index', compact('campaigns'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('campaigns.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'from_name' => 'required|string|max:255',
            'from_email' => 'required|email|max:255',
            'reply_to' => 'nullable|email|max:255',
            'daily_per_minute' => 'required|integer|min:1|max:1000',
            'subject' => 'required|string|max:255',
            'content' => 'required|string',
            'message_type' => 'required|in:text,html',
            'file1' => 'nullable|file|mimes:pdf,doc,docx,txt,jpg,jpeg,png,gif|max:2048',
            'file2' => 'nullable|file|mimes:pdf,doc,docx,txt,jpg,jpeg,png,gif|max:2048',
            'file3' => 'nullable|file|mimes:pdf,doc,docx,txt,jpg,jpeg,png,gif|max:2048',
            'status' => 'required|in:draft,active,paused,completed',
            'is_active' => 'boolean',
            'data' => 'nullable|string'
        ]);

        // Custom validation for data field (email addresses)
        if ($request->filled('data')) {
            $emails = array_filter(array_map('trim', explode(';', $request->data)));
            foreach ($emails as $email) {
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $validator->errors()->add('data', 'Invalid email format: ' . $email);
                }
            }
        }

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $file1Path = null;
            $file2Path = null;
            $file3Path = null;

            // Handle file uploads
            if ($request->hasFile('file1')) {
                $file1Path = $request->file('file1')->store('campaigns', 'public');
            }
            if ($request->hasFile('file2')) {
                $file2Path = $request->file('file2')->store('campaigns', 'public');
            }
            if ($request->hasFile('file3')) {
                $file3Path = $request->file('file3')->store('campaigns', 'public');
            }

            $campaign = Campaign::create([
                'from_name' => $request->from_name,
                'from_email' => $request->from_email,
                'reply_to' => $request->reply_to,
                'daily_per_minute' => $request->daily_per_minute,
                'subject' => $request->subject,
                'content' => $request->content,
                'message_type' => $request->message_type,
                'file1' => $file1Path,
                'file2' => $file2Path,
                'file3' => $file3Path,
                'status' => $request->status,
                'is_active' => $request->has('is_active'),
                'data' => $request->data
            ]);

            return redirect()->route('campaigns.index')
                ->with('success', 'Campaign created successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to create campaign. Please try again.')
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $campaign = Campaign::findOrFail($id);
        return view('campaigns.show', compact('campaign'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $campaign = Campaign::findOrFail($id);
        return view('campaigns.edit', compact('campaign'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $campaign = Campaign::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'from_name' => 'required|string|max:255',
            'from_email' => 'required|email|max:255',
            'reply_to' => 'nullable|email|max:255',
            'daily_per_minute' => 'required|integer|min:1|max:1000',
            'subject' => 'required|string|max:255',
            'content' => 'required|string',
            'message_type' => 'required|in:text,html',
            'file1' => 'nullable|file|mimes:pdf,doc,docx,txt,jpg,jpeg,png,gif|max:2048',
            'file2' => 'nullable|file|mimes:pdf,doc,docx,txt,jpg,jpeg,png,gif|max:2048',
            'file3' => 'nullable|file|mimes:pdf,doc,docx,txt,jpg,jpeg,png,gif|max:2048',
            'status' => 'required|in:draft,active,paused,completed',
            'is_active' => 'boolean',
            'data' => 'nullable|string'
        ]);

        // Custom validation for data field (email addresses)
        if ($request->filled('data')) {
            $emails = array_filter(array_map('trim', explode(';', $request->data)));
            foreach ($emails as $email) {
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $validator->errors()->add('data', 'Invalid email format: ' . $email);
                }
            }
        }

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $updateData = [
                'from_name' => $request->from_name,
                'from_email' => $request->from_email,
                'reply_to' => $request->reply_to,
                'daily_per_minute' => $request->daily_per_minute,
                'subject' => $request->subject,
                'content' => $request->content,
                'message_type' => $request->message_type,
                'status' => $request->status,
                'is_active' => $request->has('is_active'),
                'data' => $request->data
            ];

            // Handle file uploads
            if ($request->hasFile('file1')) {
                $updateData['file1'] = $request->file('file1')->store('campaigns', 'public');
            }
            if ($request->hasFile('file2')) {
                $updateData['file2'] = $request->file('file2')->store('campaigns', 'public');
            }
            if ($request->hasFile('file3')) {
                $updateData['file3'] = $request->file('file3')->store('campaigns', 'public');
            }

            $campaign->update($updateData);

            return redirect()->route('campaigns.index')
                ->with('success', 'Campaign updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to update campaign. Please try again.')
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $campaign = Campaign::findOrFail($id);
            $campaign->delete();

            return redirect()->route('campaigns.index')
                ->with('success', 'Campaign deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to delete campaign. Please try again.');
        }
    }

    /**
     * Send campaign emails
     */
    public function sendCampaign(string $id)
    {
        try {
            $campaign = Campaign::findOrFail($id);

            // Get active recipients
            $recipients = Recipient::where('is_active', true)->get();

            if ($recipients->isEmpty()) {
                return redirect()->back()
                    ->with('error', 'No active recipients found. Please add recipients first.');
            }

            // Get emails from campaign data field
            $campaignEmails = [];
            if ($campaign->data) {
                $campaignEmails = array_filter(array_map('trim', explode(';', $campaign->data)));
            }

            // Combine recipients and campaign emails
            $allEmails = [];

            // Add recipients from recipients table (using rpt field)
            foreach ($recipients as $recipient) {
                if ($recipient->rpt) {
                    $allEmails[] = $recipient->rpt;
                }
            }

            // Add emails from campaign data
            $allEmails = array_merge($allEmails, $campaignEmails);

            // Remove duplicates
            $allEmails = array_unique($allEmails);

            if (empty($allEmails)) {
                return redirect()->back()
                    ->with('error', 'No valid email addresses found to send campaign.');
            }

            $sentCount = 0;
            $failedCount = 0;
            $recipientIndex = 0;

            // Send emails with recipient rotation
            foreach ($allEmails as $targetEmail) {
                // Get current recipient for rotation
                $currentRecipient = $recipients[$recipientIndex % $recipients->count()];

                if (!$currentRecipient->rpt || !$currentRecipient->app_password) {
                    $recipientIndex++;
                    continue;
                }

                // Configure mail settings for this recipient
                Config::set('mail.mailers.smtp.host', 'smtp.gmail.com');
                Config::set('mail.mailers.smtp.port', 587);
                Config::set('mail.mailers.smtp.encryption', 'tls');
                Config::set('mail.mailers.smtp.username', $currentRecipient->rpt);
                Config::set('mail.mailers.smtp.password', $currentRecipient->app_password);
                Config::set('mail.from.address', $currentRecipient->rpt);
                Config::set('mail.from.name', $campaign->from_name);

                try {
                    if ($campaign->message_type === 'html') {
                        // Send HTML email
                        Mail::html($campaign->content, function ($message) use ($campaign, $targetEmail, $currentRecipient) {
                            $message->to($targetEmail)
                                   ->subject($campaign->subject)
                                   ->replyTo($campaign->reply_to ?: $currentRecipient->rpt);

                            // Attach files if they exist
                            if ($campaign->file1) {
                                $message->attach(storage_path('app/public/' . $campaign->file1));
                            }
                            if ($campaign->file2) {
                                $message->attach(storage_path('app/public/' . $campaign->file2));
                            }
                            if ($campaign->file3) {
                                $message->attach(storage_path('app/public/' . $campaign->file3));
                            }
                        });
                    } else {
                        // Send text email
                        Mail::raw($campaign->content, function ($message) use ($campaign, $targetEmail, $currentRecipient) {
                            $message->to($targetEmail)
                                   ->subject($campaign->subject)
                                   ->replyTo($campaign->reply_to ?: $currentRecipient->rpt);

                            // Attach files if they exist
                            if ($campaign->file1) {
                                $message->attach(storage_path('app/public/' . $campaign->file1));
                            }
                            if ($campaign->file2) {
                                $message->attach(storage_path('app/public/' . $campaign->file2));
                            }
                            if ($campaign->file3) {
                                $message->attach(storage_path('app/public/' . $campaign->file3));
                            }
                        });
                    }

                    $sentCount++;

                    // Add delay to respect daily_per_minute limit
                    if ($campaign->daily_per_minute > 0) {
                        $delaySeconds = 60 / $campaign->daily_per_minute;
                        sleep($delaySeconds);
                    }

                } catch (\Exception $e) {
                    $failedCount++;
                    Log::error('Failed to send email to ' . $targetEmail . ' via ' . $currentRecipient->rpt . ': ' . $e->getMessage());
                }

                // Rotate to next recipient
                $recipientIndex++;
            }

            // Update campaign status
            $campaign->update(['status' => 'completed']);

            $message = "Campaign sent successfully! Sent: {$sentCount}, Failed: {$failedCount}";

            return redirect()->route('campaigns.index')
                ->with('success', $message);

        } catch (\Exception $e) {
            Log::error('Campaign send error: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Failed to send campaign: ' . $e->getMessage());
        }
    }
}
