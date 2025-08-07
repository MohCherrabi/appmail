<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\VerificationId;

class VerificationIdSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Generate 20 random verification IDs
        for ($i = 0; $i < 20; $i++) {
            $verificationId = $this->generateRandomVerificationId();

            VerificationId::create([
                'verification_id' => $verificationId,
                'is_used' => false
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
}
