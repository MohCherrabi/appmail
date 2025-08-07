<?php

namespace App\Http\Controllers;

use App\Models\VerificationId;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class VerificationIdController extends Controller
{
    /**
     * Display a listing of verification IDs
     */
    public function index()
    {
        $verificationIds = VerificationId::latest()->paginate(20);
        return view('verification-ids.index', compact('verificationIds'));
    }

    /**
     * Show the form for creating a new verification ID
     */
    public function create()
    {
        return view('verification-ids.create');
    }

    /**
     * Store a newly created verification ID
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'verification_id' => 'required|string|max:255|unique:verification_ids,verification_id',
            'count' => 'nullable|integer|min:1|max:100',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        if ($request->has('count') && $request->count > 1) {
            // Generate multiple random IDs
            for ($i = 0; $i < $request->count; $i++) {
                $verificationId = $this->generateRandomVerificationId();

                // Ensure uniqueness
                while (VerificationId::where('verification_id', $verificationId)->exists()) {
                    $verificationId = $this->generateRandomVerificationId();
                }

                VerificationId::create([
                    'verification_id' => $verificationId,
                    'is_used' => false
                ]);
            }

            $message = "Successfully generated {$request->count} verification IDs!";
        } else {
            // Create single ID
            VerificationId::create([
                'verification_id' => $request->verification_id,
                'is_used' => false
            ]);

            $message = "Verification ID '{$request->verification_id}' created successfully!";
        }

        return redirect()->route('verification-ids.index')
            ->with('success', $message);
    }

    /**
     * Remove the specified verification ID
     */
    public function destroy($id)
    {
        $verificationId = VerificationId::findOrFail($id);

        if ($verificationId->is_used) {
            return redirect()->back()
                ->with('error', 'Cannot delete a verification ID that has been used.');
        }

        $verificationId->delete();

        return redirect()->route('verification-ids.index')
            ->with('success', 'Verification ID deleted successfully!');
    }

    /**
     * Generate random verification IDs
     */
    public function generate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'count' => 'required|integer|min:1|max=100',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $count = $request->count;
        $generated = 0;

        for ($i = 0; $i < $count; $i++) {
            $verificationId = $this->generateRandomVerificationId();

            // Ensure uniqueness
            while (VerificationId::where('verification_id', $verificationId)->exists()) {
                $verificationId = $this->generateRandomVerificationId();
            }

            VerificationId::create([
                'verification_id' => $verificationId,
                'is_used' => false
            ]);

            $generated++;
        }

        return redirect()->route('verification-ids.index')
            ->with('success', "Successfully generated {$generated} random verification IDs!");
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
}
